<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminEnquiryController;
use App\Http\Controllers\Admin\AdminArticleController;
use App\Http\Controllers\Admin\AdminContentController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminHomepageDesignerController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\AdminInvoiceDesignerController;
use App\Http\Controllers\Admin\AdminDeliveryController;
use App\Http\Controllers\Admin\AdminClientController;
use App\Http\Controllers\Admin\AdminOrderQueryController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Public Store Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/mobile', [HomeController::class, 'mobile'])->name('mobile.home');

// Collections & Catalog
Route::get('/collections', [ProductController::class, 'index'])->name('collections');
Route::get('/collection/{slug}', [ProductController::class, 'index'])->name('collection.show');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('products.show');

// The DIVINGEMS Journal
Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');
Route::get('/journal/{slug}', [JournalController::class, 'show'])->name('journal.show');
Route::get('/care-guide', fn() => app(JournalController::class)->show('small-rituals-for-lasting-beauty'))->name('care.guide');

// Community
Route::get('/community', function () {
    return redirect()->route('home', '#community');
})->name('community');

// Cart & Wishlist
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');

// Checkout & Orders
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/order/confirmation/{orderNumber}', [CheckoutController::class, 'confirmation'])->name('order.confirmation');
Route::get('/payment/cashfree/pay/{orderNumber}', [CheckoutController::class, 'cashfreePay'])->name('payment.cashfree.pay');
Route::get('/payment/cashfree/return', [CheckoutController::class, 'cashfreeReturn'])->name('payment.cashfree.return');
Route::post('/webhooks/cashfree', [CheckoutController::class, 'cashfreeWebhook'])->name('webhooks.cashfree');
Route::get('/order/track', [CheckoutController::class, 'track'])->name('order.track');
Route::post('/order/track/query', [CheckoutController::class, 'submitTrackQuery'])->name('order.track.query');

// Customer Authentication, Password & Forgot Password
Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.post');
Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.post');
Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [CustomerAuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [CustomerAuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [CustomerAuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [CustomerAuthController::class, 'resetPassword'])->name('password.update');

// Authenticated Customer Account, Addresses, Order Tracking & Queries
Route::prefix('account')->middleware('auth')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [AccountController::class, 'orderDetail'])->name('orders.show');
    Route::post('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::post('/password', [AccountController::class, 'updatePassword'])->name('password.update');

    // Saved Multiple Addresses
    Route::post('/addresses', [AccountController::class, 'storeAddress'])->name('addresses.store');
    Route::post('/addresses/{id}/default', [AccountController::class, 'setDefaultAddress'])->name('addresses.default');
    Route::delete('/addresses/{id}', [AccountController::class, 'deleteAddress'])->name('addresses.destroy');

    // Customer Order Queries
    Route::get('/queries', [AccountController::class, 'queries'])->name('queries');
    Route::post('/orders/{orderId}/queries', [AccountController::class, 'storeOrderQuery'])->name('orders.query');
    Route::post('/queries/{queryId}/reply', [AccountController::class, 'replyOrderQuery'])->name('queries.reply');
});

// Delivery Pincode Check & Logistics Webhook (no shiprocket/sr/kr keywords in webhook URI)
Route::post('/delivery/check-pincode', [DeliveryController::class, 'checkPincode'])->name('delivery.check_pincode');
Route::post('/webhooks/logistics/status', [DeliveryController::class, 'webhook'])->name('webhooks.logistics.status');

// Public Enquiries & Newsletter
Route::post('/enquire', [EnquiryController::class, 'store'])->name('enquire.store');
Route::post('/newsletter', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// Information, Editorial & Policy Pages
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/returns', [PageController::class, 'returns'])->name('returns');
Route::get('/shipping', [PageController::class, 'shipping'])->name('shipping');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/disclaimer', [PageController::class, 'disclaimer'])->name('disclaimer');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('contact.submit');

/*
|--------------------------------------------------------------------------
| Admin Portal Authentication
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'authenticate'])->name('admin.authenticate');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Protected Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['admin'])->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', fn() => redirect()->route('admin.dashboard'));

    // Category Management (कैटेगरी मैनेजमेंट)
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{id}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::post('/categories/toggle/{id}', [AdminCategoryController::class, 'toggleVisibility'])->name('categories.toggle');
    Route::delete('/categories/{id}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    // Catalogue: Products
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('products.update');
    Route::post('/products/{id}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('products.toggle');
    Route::post('/products/{id}/assign-category', [AdminProductController::class, 'assignCategory'])->name('products.assign_category');
    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    
    // Dedicated Related Products Management
    Route::get('/related-products', [AdminProductController::class, 'manageRelated'])->name('products.related');
    Route::post('/related-products', [AdminProductController::class, 'updateRelated'])->name('products.related.update');

    // Smart AI Visual & CSV Import
    Route::get('/products/import', [AdminProductController::class, 'importForm'])->name('products.import');
    Route::post('/products/import', [AdminProductController::class, 'processImport'])->name('products.import.process');
    Route::post('/products/smart-analyze', [AdminProductController::class, 'smartAnalyze'])->name('products.smart.analyze');
    Route::post('/products/smart-store', [AdminProductController::class, 'smartStore'])->name('products.smart.store');

    // Orders & Invoices
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{id}/resend-notifications', [AdminOrderController::class, 'resendNotifications'])->name('orders.resend_notifications');
    Route::get('/orders/{id}/invoice', [AdminOrderController::class, 'invoice'])->name('orders.invoice');

    // Delivery & Shiprocket Logistics Module
    Route::get('/delivery', [AdminDeliveryController::class, 'index'])->name('delivery.index');
    Route::get('/delivery/settings', [AdminDeliveryController::class, 'settings'])->name('delivery.settings');
    Route::post('/delivery/settings', [AdminDeliveryController::class, 'updateSettings'])->name('delivery.settings.update');
    Route::post('/delivery/test-connection', [AdminDeliveryController::class, 'testConnection'])->name('delivery.test_connection');
    Route::post('/delivery/pickup-location', [AdminDeliveryController::class, 'addPickupLocation'])->name('delivery.pickup.store');
    Route::post('/delivery/check-rates', [AdminDeliveryController::class, 'checkRates'])->name('delivery.check_rates');
    Route::post('/delivery/orders/{orderId}/push', [AdminDeliveryController::class, 'pushOrder'])->name('delivery.push');
    Route::post('/delivery/shipments/{shipmentId}/assign-awb', [AdminDeliveryController::class, 'assignAwb'])->name('delivery.assign_awb');
    Route::post('/delivery/shipments/{shipmentId}/pickup', [AdminDeliveryController::class, 'requestPickup'])->name('delivery.pickup');
    Route::post('/delivery/shipments/{shipmentId}/label', [AdminDeliveryController::class, 'generateLabel'])->name('delivery.label');
    Route::post('/delivery/shipments/{shipmentId}/manifest', [AdminDeliveryController::class, 'generateManifest'])->name('delivery.manifest');
    Route::post('/delivery/shipments/{shipmentId}/invoice', [AdminDeliveryController::class, 'generateInvoice'])->name('delivery.invoice');
    Route::post('/delivery/shipments/{shipmentId}/track', [AdminDeliveryController::class, 'syncTracking'])->name('delivery.track');
    Route::post('/delivery/shipments/{shipmentId}/cancel', [AdminDeliveryController::class, 'cancelShipment'])->name('delivery.cancel');
    Route::post('/delivery/orders/{orderId}/return', [AdminDeliveryController::class, 'createReturn'])->name('delivery.return');
    Route::get('/delivery/ndr', [AdminDeliveryController::class, 'ndr'])->name('delivery.ndr');
    Route::post('/delivery/ndr/action', [AdminDeliveryController::class, 'actionNdr'])->name('delivery.ndr.action');

    // Client Registrations & Profiles
    Route::get('/clients', [AdminClientController::class, 'index'])->name('clients.index');
    Route::post('/clients', [AdminClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{id}', [AdminClientController::class, 'show'])->name('clients.show');
    Route::put('/clients/{id}', [AdminClientController::class, 'update'])->name('clients.update');
    Route::post('/clients/{id}/address', [AdminClientController::class, 'storeAddress'])->name('clients.address.store');

    // Order Queries & Support Desk
    Route::get('/order-queries', [AdminOrderQueryController::class, 'index'])->name('order_queries.index');
    Route::get('/order-queries/{id}', [AdminOrderQueryController::class, 'show'])->name('order_queries.show');
    Route::post('/order-queries/{id}/reply', [AdminOrderQueryController::class, 'reply'])->name('order_queries.reply');

    // Product Enquiries
    Route::get('/enquiries', [AdminEnquiryController::class, 'index'])->name('enquiries.index');
    Route::get('/enquiries/{id}', [AdminEnquiryController::class, 'show'])->name('enquiries.show');
    Route::put('/enquiries/{id}', [AdminEnquiryController::class, 'update'])->name('enquiries.update');
    Route::post('/enquiries/{id}/convert-to-order', [AdminEnquiryController::class, 'convertToOrder'])->name('enquiries.convert');
    Route::delete('/enquiries/{id}', [AdminEnquiryController::class, 'destroy'])->name('enquiries.destroy');

    // Content: Articles
    Route::get('/articles', [AdminArticleController::class, 'index'])->name('articles.index');
    Route::get('/articles/create', [AdminArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [AdminArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{id}/edit', [AdminArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{id}', [AdminArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{id}', [AdminArticleController::class, 'destroy'])->name('articles.destroy');

    // Content: Slider, Social, Media
    Route::get('/slider', [AdminContentController::class, 'slider'])->name('slider');
    Route::post('/slider', [AdminContentController::class, 'updateSlider'])->name('slider.update');
    Route::post('/slider/settings', [AdminContentController::class, 'updateSliderSettings'])->name('slider.settings');
    Route::post('/slider/store', [AdminContentController::class, 'storeSlide'])->name('slider.store');
    Route::delete('/slider/{id}', [AdminContentController::class, 'destroySlide'])->name('slider.destroy');
    Route::get('/trust', [AdminContentController::class, 'trustBanners'])->name('trust');
    Route::post('/trust', [AdminContentController::class, 'updateTrustBanners'])->name('trust.update');
    Route::get('/mission', [AdminContentController::class, 'mission'])->name('mission');
    Route::post('/mission', [AdminContentController::class, 'updateMission'])->name('mission.update');
    Route::get('/header-themes', [AdminContentController::class, 'headerThemes'])->name('header_themes');
    Route::post('/header-themes', [AdminContentController::class, 'updateHeaderThemes'])->name('header_themes.update');
    Route::get('/social', [AdminContentController::class, 'social'])->name('social');
    Route::post('/social', [AdminContentController::class, 'updateSocial'])->name('social.update');
    Route::post('/social/profiles', [AdminContentController::class, 'updateSocialProfiles'])->name('social.profiles.update');
    Route::post('/social/log-post', [AdminContentController::class, 'logSocialPost'])->name('social.log_post');
    Route::get('/media', [AdminContentController::class, 'media'])->name('media');
    Route::get('/media/json', [AdminContentController::class, 'mediaJson'])->name('media.json');
    Route::post('/media/upload', [AdminContentController::class, 'uploadMedia'])->name('media.upload');

    // Homepage Designer Module (होम पेज डिजाइनर)
    Route::get('/homepage-designer', [AdminHomepageDesignerController::class, 'index'])->name('designer.index');
    Route::post('/homepage-designer/toggle/{id}', [AdminHomepageDesignerController::class, 'toggleVisibility'])->name('designer.toggle');
    Route::post('/homepage-designer/move/{id}/{direction}', [AdminHomepageDesignerController::class, 'move'])->name('designer.move');
    Route::post('/homepage-designer/sections', [AdminHomepageDesignerController::class, 'storeSection'])->name('designer.sections.store');
    Route::put('/homepage-designer/sections/{id}', [AdminHomepageDesignerController::class, 'updateSection'])->name('designer.sections.update');
    Route::delete('/homepage-designer/sections/{id}', [AdminHomepageDesignerController::class, 'destroySection'])->name('designer.sections.destroy');
    Route::post('/homepage-designer/categories', [AdminHomepageDesignerController::class, 'storeCategory'])->name('designer.categories.store');
    Route::put('/homepage-designer/categories/{id}', [AdminHomepageDesignerController::class, 'updateCategory'])->name('designer.categories.update');

    // Business & Settings
    Route::get('/settings', [AdminSettingController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminSettingController::class, 'updateSettings'])->name('settings.update');
    Route::post('/settings/cashfree/test', [AdminSettingController::class, 'testCashfree'])->name('settings.cashfree.test');
    Route::get('/coupons', [AdminSettingController::class, 'coupons'])->name('coupons');
    Route::post('/coupons', [AdminSettingController::class, 'storeCoupon'])->name('coupons.store');
    Route::post('/coupons/reset', [AdminSettingController::class, 'resetCoupons'])->name('coupons.reset');
    Route::delete('/coupons/{id}', [AdminSettingController::class, 'destroyCoupon'])->name('coupons.destroy');

    Route::get('/subscriptions', [AdminSettingController::class, 'subscriptions'])->name('subscriptions');
    Route::post('/subscriptions', [AdminSettingController::class, 'updateSubscriptions'])->name('subscriptions.update');
    Route::post('/subscriptions/reminder', [AdminSettingController::class, 'storeReminder'])->name('subscriptions.reminder.store');
    Route::post('/subscriptions/reminder/{id}/toggle', [AdminSettingController::class, 'toggleReminder'])->name('subscriptions.reminder.toggle');

    // Notifications & WhatsApp Templates
    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [AdminNotificationController::class, 'markAllRead'])->name('notifications.read_all');
    Route::post('/notifications/clear', [AdminNotificationController::class, 'clearAll'])->name('notifications.clear');
    Route::post('/notifications/settings', [AdminNotificationController::class, 'updateSettings'])->name('notifications.settings');
    Route::post('/notifications/test', [AdminNotificationController::class, 'sendTest'])->name('notifications.test');
    Route::get('/templates', [AdminNotificationController::class, 'templates'])->name('templates');
    Route::post('/templates', [AdminNotificationController::class, 'updateTemplate'])->name('templates.update');
    Route::post('/templates/reset', [AdminNotificationController::class, 'resetTemplate'])->name('templates.reset');

    // Receipt & Invoice Designer
    Route::get('/invoice-designer', [AdminInvoiceDesignerController::class, 'index'])->name('invoice_designer.index');
    Route::post('/invoice-designer', [AdminInvoiceDesignerController::class, 'update'])->name('invoice_designer.update');
    Route::post('/invoice-designer/reset', [AdminInvoiceDesignerController::class, 'reset'])->name('invoice_designer.reset');

    // Activity Logs
    Route::get('/activity', [AdminSettingController::class, 'activity'])->name('activity');
    Route::post('/activity/clear', [AdminSettingController::class, 'clearActivity'])->name('activity.clear');
});
