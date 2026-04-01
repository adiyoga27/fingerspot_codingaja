<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use App\Models\Transaction;

class MidtransService
{
    public function __construct()
    {
        // Set Midtrans configuration
        Config::$serverKey = config('fingerspot.midtrans.server_key');
        Config::$clientKey = config('fingerspot.midtrans.client_key');
        Config::$isProduction = config('fingerspot.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function createSnapToken(Transaction $transaction, $user, $subscription)
    {
        $params = [
            'transaction_details' => [
                'order_id' => $transaction->order_id,
                'gross_amount' => (int) $transaction->amount,
            ],
            'customer_details' => [
                'first_name' => collect(explode(' ', $user->name))->first(),
                'last_name' => collect(explode(' ', $user->name))->last() ?? '',
                'email' => $user->email,
            ],
            'item_details' => [
                [
                    'id' => 'SUB-' . $subscription->id,
                    'price' => (int) $transaction->amount,
                    'quantity' => 1,
                    'name' => 'Langganan Mesin Absensi (' . $subscription->device->name . ')'
                ]
            ]
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $transaction->update(['snap_token' => $snapToken]);
            return $snapToken;
        } catch (\Exception $e) {
            \Log::error('Midtrans Snap Error: ' . $e->getMessage());
            return null;
        }
    }
}
