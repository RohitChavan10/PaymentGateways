<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StripeController extends Controller
{
    public function stripeindex()
    {
        return view('index');
    }

    public function stripecheckout(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            // accept comma or dot decimals — we'll normalize below
            'amount' => ['required', 'string'],
        ]);

        // Normalize amount string to a float safely
        $raw = trim($validated['amount']);
        // Replace commas with dots (e.g. "1,50" -> "1.50")
        $normalized = str_replace(',', '.', $raw);

        // If not a valid numeric value, return back with error
        if (!is_numeric($normalized)) {
            return back()->withErrors(['amount' => 'Enter a valid number like 19.99'])->withInput();
        }

        // Convert to float and enforce bounds
        $floatAmount = (float) $normalized;

        // Minimum and maximum amounts (change as you need)
        $min = 0.50;     // $0.50
        $max = 10000.00; // $10,000.00

        if ($floatAmount < $min || $floatAmount > $max) {
            return back()->withErrors(['amount' => "Amount must be between $min and $max USD"])->withInput();
        }

        // Convert to cents (integer required by Stripe)
        $amountCents = (int) round($floatAmount * 100);

        try {
            \Stripe\Stripe::setApiKey(env('STRIPE_SK')); // use config file (recommended)

            $session = \Stripe\Checkout\Session::create([
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => 'Payment',
                        ],
                        'unit_amount' => $amountCents,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('success'),
                'cancel_url' => route('index'),
            ]);
            if ($request->wantsJson()) {
    return response()->json(['url' => $session->url]);
}

            return redirect()->away($session->url);
        } catch (\Throwable $e) {
            // Log full exception for debug (don’t show stack trace to user)
            Log::error('Stripe checkout failed: '.$e->getMessage(), [
                'exception' => (string) $e
            ]);

            return back()->with('error', 'Payment initiation failed. Try again later.')->withInput();
        }
    }

    public function stripesuccess()
    {
         // Flash a one-time success flag
    session()->flash('success', true);
     return view('index');
    }
}
