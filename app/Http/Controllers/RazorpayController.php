<?php
namespace App\Http\Controllers;
use Razorpay\Api\Api;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RazorpayController extends Controller
{
public function createRazorpayOrder(Request $request)
{
    $amount = intval($request->amount ?? 100); // in INR
    $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

    try {
        $order = $api->order->create([
            'receipt'  => 'rcpt_' . time(),
            'amount'   => $amount * 100, // convert to paise
            'currency' => 'INR'
        ]);

        return response()->json([
            'id'       => $order['id'],
            'currency' => $order['currency'],
            'amount'   => $order['amount'],
            'key'      => env('RAZORPAY_KEY')
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
}
