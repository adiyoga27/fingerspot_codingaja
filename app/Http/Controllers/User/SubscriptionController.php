<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    private $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    public function index()
    {
        $devices = auth()->user()->devices()->with('activeSubscription')->get();
        $transactions = auth()->user()->transactions()->with('subscription.device')->latest()->paginate(10);
        return view('user.subscriptions.index', compact('devices', 'transactions'));
    }

    public function checkout(Request $request, Device $device)
    {
        if (!auth()->user()->devices->contains($device->id)) {
            abort(403);
        }

        $pricePerMonth = config('fingerspot.subscription.price_per_month', 50000);
        $months = $request->input('months', 1);
        $totalPrice = $pricePerMonth * $months;

        // Determine subscription dates
        $activeSub = $device->activeSubscription;
        $startDate = $activeSub ? $activeSub->expired_at : now();
        $expiredDate = clone $startDate;
        $expiredDate->addMonths($months);

        $subscription = Subscription::create([
            'device_id' => $device->id,
            'user_id' => auth()->id(),
            'started_at' => clone $startDate, // Just tracking when it supposed to cover
            'expired_at' => $expiredDate,
            'price' => $totalPrice,
            'status' => 'pending'
        ]);

        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'subscription_id' => $subscription->id,
            'order_id' => 'TRX-' . time() . '-' . Str::random(5),
            'amount' => $totalPrice,
            'status' => 'pending'
        ]);

        $snapToken = $this->midtransService->createSnapToken($transaction, auth()->user(), $subscription);

        if (!$snapToken) {
            return back()->with('error', 'Failed to generate payment token. Please check Midtrans configuration.');
        }

        return view('user.subscriptions.checkout', compact('transaction', 'device', 'snapToken'));
    }
}
