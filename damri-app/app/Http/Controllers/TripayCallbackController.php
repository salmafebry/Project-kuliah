<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Log;

class TripayCallbackController extends Controller
{
    public function handle(Request $request)
    {
        if ($request->isMethod('get')) {
            return response()->json([
                'status' => 'active',
                'message' => 'Tripay Callback is alive and waiting for POST requests from Tripay server.'
            ]);
        }

        $callbackSignature = $request->header('X-Callback-Signature');
        $json = $request->getContent();
        $privateKey = config('services.tripay.private_key');

        $signature = hash_hmac('sha256', $json, $privateKey);

        if ($signature !== $callbackSignature) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid signature',
            ], 400);
        }

        if ($request->header('X-Callback-Event') !== 'payment_status') {
            return response()->json([
                'success' => false,
                'message' => 'Unrecognized event',
            ], 400);
        }

        $data = json_decode($json);
        $merchantRef = $data->merchant_ref;
        $status = strtoupper($data->status);

        if ($status === 'PAID') {
            $transaksi = Transaksi::where('kode_pembayaran', $merchantRef)->first();

            if ($transaksi) {
                $transaksi->update(['status' => 'completed']);

                // If it's a driver deposit or something later, we can add logic here
                Log::info("Payment Received for Ref: $merchantRef");
            }
        }

        return response()->json(['success' => true]);
    }
}
