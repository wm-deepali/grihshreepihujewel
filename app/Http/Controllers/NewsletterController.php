<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    // POST /newsletter/subscribe (JSON) - the home page subscribe form
    public function subscribe(Request $request)
    {
        // honeypot: real visitors never fill this hidden field
        if ($request->filled('website')) {
            return response()->json(['status' => true, 'message' => 'Thank you for subscribing!']);
        }

        $data = $request->validate([
            'email' => 'required|email:rfc|max:150',
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email'    => 'Please enter a valid email address.',
        ]);

        $subscriber = NewsletterSubscriber::firstOrCreate(
            ['email' => Str::lower(trim($data['email']))],
            ['status' => 1, 'ip_address' => $request->ip()]
        );

        // previously unsubscribed / deactivated -> subscribe again
        if (!$subscriber->wasRecentlyCreated && !$subscriber->status) {
            $subscriber->update(['status' => 1]);

            return response()->json([
                'status'  => true,
                'message' => 'Welcome back! You have been subscribed again.',
            ]);
        }

        return response()->json([
            'status'  => true,
            'message' => $subscriber->wasRecentlyCreated
                ? 'Thank you for subscribing!'
                : "You're already subscribed with this email.",
        ]);
    }
}