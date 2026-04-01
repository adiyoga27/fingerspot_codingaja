<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Subscription;

class MidtransCallbackController extends Controller
{
    public function handleNotification(Request $request)
    {
        $payload = $request->all();
        \Log::info('Midtrans Webhook: ', $payload);
        
        $orderId = $payload['order_id'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;
        
        if (!$orderId) {
            return response()->json(['message' => 'Invalid order ID'], 400);
        }

        $transaction = Transaction::where('order_id', $orderId)->first();
        
        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        $transaction->update(['midtrans_response' => $payload]);

        if ($transactionStatus == 'capture') {
            if ($fraudStatus == 'challenge') {
                $transaction->update(['status' => 'challenge']);
            } else if ($fraudStatus == 'accept') {
                $transaction->update(['status' => 'success']);
                $this->activateSubscription($transaction->subscription_id);
            }
        } else if ($transactionStatus == 'settlement') {
            $transaction->update(['status' => 'success']);
            $this->activateSubscription($transaction->subscription_id);
        } else if ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
            $transaction->update(['status' => 'failed']);
            $this->cancelSubscription($transaction->subscription_id);
        } else if ($transactionStatus == 'pending') {
            $transaction->update(['status' => 'pending']);
        }

        return response()->json(['success' => true]);
    }

    private function activateSubscription($subscriptionId)
    {
        $subscription = Subscription::find($subscriptionId);
        if ($subscription) {
            $subscription->update(['status' => 'active']);
            $device = $subscription->device;
            $device->update(['expired_at' => $subscription->expired_at]);
        }
    }

    private function cancelSubscription($subscriptionId)
    {
        $subscription = Subscription::find($subscriptionId);
        if ($subscription && $subscription->status == 'pending') {
            $subscription->update(['status' => 'cancelled']);
        }
    }
}
