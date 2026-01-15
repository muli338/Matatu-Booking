<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MpesaController extends Controller
{
    public function stkPush(Request $request)
    {
        $amount = $request->amount;
        $phone = $request->phone; // format: 2547XXXXXXXX

        $accessToken = $this->getAccessToken();

        $timestamp = date('YmdHis');
        $password = base64_encode(env('MPESA_SHORTCODE') . env('MPESA_PASSKEY') . $timestamp);

        $response = Http::withToken($accessToken)->post(env('MPESA_BASE_URL') . '/mpesa/stkpush/v1/processrequest', [
            "BusinessShortCode" => env('MPESA_SHORTCODE'),
            "Password" => $password,
            "Timestamp" => $timestamp,
            "TransactionType" => "CustomerPayBillOnline",
            "Amount" => $amount,
            "PartyA" => $phone,
            "PartyB" => env('MPESA_SHORTCODE'),
            "PhoneNumber" => $phone,
            "CallBackURL" => route('mpesa.callback'),
            "AccountReference" => "MatatuBooking",
            "TransactionDesc" => "Payment for trip"
        ]);

        return response()->json($response->json());
    }

    public function getAccessToken()
    {
        $response = Http::withBasicAuth(env('MPESA_CONSUMER_KEY'), env('MPESA_CONSUMER_SECRET'))
            ->get(env('MPESA_BASE_URL') . '/oauth/v1/generate?grant_type=client_credentials');

        return $response['access_token'];
    }

    public function stkCallback(Request $request)
    {
        // Save payment confirmation or log
        // You can mark booking as "paid" here

        \Log::info("M-PESA Callback:", $request->all());

        return response()->json(["ResultCode" => 0, "ResultDesc" => "Received"]);
    }
}
