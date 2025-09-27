<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PayPalController extends Controller
{
    public function createPayPal(Request $request)
{
    $amount = $request->input('amount', '10.00'); // get from JSON payload

    $paypal = new PayPalClient;
    $paypal->setApiCredentials(config('paypal'));
    $paypal->getAccessToken();

    $order = $paypal->createOrder([
        "intent" => "CAPTURE",
        "purchase_units" => [
            [
                "amount" => [
                    "currency_code" => "USD",
                    "value" => $amount
                ]
            ]
        ],
        "application_context" => [
            "cancel_url" => route('index'), // your cancel URL
            "return_url" => route('index'), // your return URL
        ]
    ]);

    return response()->json($order); // return JSON to JS
}


   public function completePayPal(Request $request)
{
    $token = $request->input('token');

    $paypal = new PayPalClient;
    $paypal->setApiCredentials(config('paypal'));
    $paypal->getAccessToken();

    $capture = $paypal->capturePaymentOrder($token);

    if (isset($capture['status']) && $capture['status'] === 'COMPLETED') {
        // Save payment info in DB
        return response()->json(['status' => 'success', 'details' => $capture]);
    }

    return response()->json(['status' => 'error'], 400);
}

    public function cancelPayment()
    {
        return view('index');
    }
}
