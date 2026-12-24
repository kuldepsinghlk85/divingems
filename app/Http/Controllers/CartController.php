<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Coupon;
use App\Models\StoreSetting;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * View shopping bag
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $couponCode = session()->get('applied_coupon');
        $coupon = $couponCode ? Coupon::where('code', $couponCode)->where('is_active', true)->first() : null;
        $discount = 0;
        if ($coupon && $coupon->isValidFor($subtotal)) {
            $discount = $coupon->calculateDiscount($subtotal);
        } else {
            session()->forget('applied_coupon');
        }

        $flatRate = (float) StoreSetting::get('shipping_flat_rate', 150);
        $freeThreshold = (float) StoreSetting::get('free_shipping_threshold', 2000);
        $shipping = ($subtotal >= $freeThreshold || $subtotal == 0) ? 0 : $flatRate;
        $total = max(0, $subtotal - $discount + $shipping);

        return view('cart.index', compact('cart', 'subtotal', 'coupon', 'discount', 'shipping', 'total'));
    }

    /**
     * Add product to cart (STRICT: only fixed price products with numeric price allowed)
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1|max:10',
            'variant_id' => 'nullable|exists:product_variants,id',
            'size' => 'nullable|string|max:50',
            'ratti_weight' => 'nullable|numeric|min:0.25|max:100',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Strict rule: "Price on request" products MUST use enquiries; never add to cart!
        if (!$product->is_per_ratti && ($product->price_type === 'on_request' || empty($product->price))) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This handcrafted piece is Price on Request. Please use the Enquiry form.',
                    'action' => 'enquire',
                ], 422);
            }
            return redirect()->route('products.show', $product->slug)->with('error', 'This piece is Price on Request. Please use the enquiry form.');
        }

        $quantity = (int) ($request->quantity ?: 1);
        $variant = null;
        $size = $request->size;
        $rattiWeight = null;
        $pricePerRatti = null;

        if ($product->is_per_ratti) {
            $cfg = $product->ratti_config;
            $rattiWeight = $request->filled('ratti_weight')
                ? (float) $request->ratti_weight
                : (float) $cfg['base_weight'];

            $rattiWeight = max((float) $cfg['min_weight'], min((float) $cfg['max_weight'], round($rattiWeight, 2)));
            $pricePerRatti = (float) $cfg['price_per_ratti'];
            $price = $product->calculateRattiPrice($rattiWeight);
            $cleanWeight = rtrim(rtrim(number_format($rattiWeight, 2, '.', ''), '0'), '.');
            $size = $cleanWeight . ' Ratti';
        } else {
            if ($request->filled('variant_id')) {
                $variant = ProductVariant::find($request->variant_id);
                if ($variant) {
                    $size = $variant->size ?: $variant->name;
                }
            }

            $price = $product->sale_price ?: $product->price;
            if ($variant && $variant->price) {
                $price = $variant->price;
            }
        }

        $cart = session()->get('cart', []);
        $cartKey = $product->id . '-' . ($product->is_per_ratti ? ('ratti-' . number_format((float) $rattiWeight, 2, '.', '')) : ($size ?: 'standard'));

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
            if ($product->is_per_ratti) {
                $cart[$cartKey]['price'] = (float) $price;
                $cart[$cartKey]['price_per_ratti'] = $pricePerRatti;
            }
        } else {
            $cart[$cartKey] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => (float) $price,
                'quantity' => $quantity,
                'size' => $size ?: 'Standard',
                'ratti_weight' => $rattiWeight,
                'price_per_ratti' => $pricePerRatti,
                'image' => $product->main_image_url,
            ];
        }

        session()->put('cart', $cart);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Added to your shopping bag!',
                'cart_count' => array_sum(array_column($cart, 'quantity')),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Product added to your shopping bag.');
    }

    /**
     * Update item quantity
     */
    public function update(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
            'quantity' => 'required|integer|min:0|max:20',
        ]);

        $cart = session()->get('cart', []);
        $key = $request->key;

        if (isset($cart[$key])) {
            if ($request->quantity > 0) {
                $cart[$key]['quantity'] = $request->quantity;
            } else {
                unset($cart[$key]);
            }
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Shopping bag updated.');
    }

    /**
     * Remove item from cart
     */
    public function remove(Request $request)
    {
        $request->validate(['key' => 'required|string']);
        $cart = session()->get('cart', []);
        unset($cart[$request->key]);
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Item removed from bag.');
    }

    /**
     * Apply discount coupon
     */
    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string|max:50']);
        $code = strtoupper(trim($request->code));

        $coupon = Coupon::where('code', $code)->where('is_active', true)->first();
        if (!$coupon) {
            return back()->with('error', 'Invalid or expired coupon code.');
        }

        $cart = session()->get('cart', []);
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        if (!$coupon->isValidFor($subtotal)) {
            return back()->with('error', 'Coupon conditions not met (e.g. minimum spend ₹' . $coupon->min_spend . ').');
        }

        session()->put('applied_coupon', $coupon->code);
        return back()->with('success', "Coupon {$coupon->code} applied successfully!");
    }
}
