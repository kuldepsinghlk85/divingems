<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSignup;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:150',
            'source' => 'nullable|string|max:50',
        ]);

        $email = strtolower(trim($request->email));

        NewsletterSignup::firstOrCreate(
            ['email' => $email],
            [
                'source' => $request->source ?: 'footer',
                'is_active' => true,
                'ip_address' => $request->ip(),
            ]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for subscribing to DIVINGEMS stories and updates.',
            ]);
        }

        return back()->with('success', 'Thank you for subscribing to DIVINGEMS stories and updates.');
    }
}
