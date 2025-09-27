<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CashAppController extends Controller
{
    private string $accessToken;
    private string $locationId;
    private string $baseUrl;

    public function __construct()
    {
        $this->accessToken = env('SQUARE_ACCESS_TOKEN', '');
        $this->locationId  = env('SQUARE_LOCATION_ID', '');
        // set env SQUARE_ENV to 'production' in production, otherwise we use sandbox
        $this->baseUrl = (env('SQUARE_ENV', 'sandbox') === 'production')
            ? 'https://connect.squareup.com'
            : 'https://connect.squareupsandbox.com';
    }

    /**
     * Create a Square-hosted checkout (payment link).
     * Request: POST /create-payment with { amount: 1.99 } (amount in dollars)
     */
    public function createCashAppPayment(Request $request)
    {
        // Accept amount as float/string (dollars). Default $1.00
        $amount = $request->input('amount', 1.00);
        $amountCents = (int) round(floatval($amount) * 100);

        if (empty($this->accessToken) || empty($this->locationId)) {
            Log::error('Square config missing', [
                'SQUARE_ACCESS_TOKEN' => !empty($this->accessToken),
                'SQUARE_LOCATION_ID' => !empty($this->locationId),
            ]);
            return response()->json(['error' => 'Square access token or location id not configured'], 500);
        }

        $endpoint = $this->baseUrl . '/v2/online-checkout/payment-links';

        $payload = [
            'idempotency_key' => (string) Str::uuid(),
            'quick_pay' => [
                'name' => 'Demo Payment',
                'price_money' => [
                    'amount' => $amountCents,
                    'currency' => 'USD',
                ],
                'location_id' => $this->locationId,
            ],
            'checkout_options' => [
                // use a callback/redirect on your site; url() uses app URL
                'redirect_url' => url('/cashapp/callback'),
            ],
            // optional: 'description' => 'Order #1234',
            // optional custom_fields, etc.
        ];

        try {
            $response = Http::withToken($this->accessToken)
                ->acceptJson()
                ->post($endpoint, $payload);

            if ($response->successful()) {
                // try the most likely fields
                $url = $response->json('payment_link.url')
                    ?? $response->json('payment_link.checkout_page_url')
                    ?? null;

                if ($url) {
                    return response()->json(['payment_url' => $url]);
                }

                // Unexpected: successful response but no URL
                Log::error('Square returned success but no payment_link.url', ['body' => $response->body()]);
                return response()->json(['error' => 'Payment link created but no URL returned', 'raw' => $response->json()], 500);
            }

            // Non-2xx response
            Log::error('Square API error', ['status' => $response->status(), 'body' => $response->body()]);
            return response()->json([
                'error' => 'Square API error',
                'status' => $response->status(),
                'body' => $response->json()
            ], 500);

        } catch (\Throwable $e) {
            Log::error('Exception creating Square payment link: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Square redirect target after successful checkout (you can also use webhooks)
     */
    public function cashAppCallback(Request $request)
    {
        // Square typically redirects with query params such as transactionId and orderId
        Log::info('Square checkout redirect callback', $request->all());
        return view('cashapp-success', ['data' => $request->all()]);
    }
}
