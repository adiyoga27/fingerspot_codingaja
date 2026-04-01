<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\Device;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::with(['user', 'device'])->latest()->paginate(20);
        $devices = Device::with('users')->get();
        return view('admin.subscriptions.index', compact('subscriptions', 'devices'));
    }

    public function override(Request $request, Device $device)
    {
        $request->validate([
            'months' => 'required|integer|min:1',
        ]);

        $activeSub = $device->activeSubscription;
        $startDate = $activeSub ? $activeSub->expired_at : now();
        $expiredDate = clone $startDate;
        $expiredDate->addMonths($request->months);

        Subscription::create([
            'device_id' => $device->id,
            'user_id' => $device->users()->first()->id ?? auth()->id(),
            'started_at' => $startDate,
            'expired_at' => $expiredDate,
            'price' => 0, // Manual override usually means free or paid outside system
            'status' => 'active'
        ]);

        $device->update(['expired_at' => $expiredDate]);

        return back()->with('success', 'Subscription manually extended for ' . $request->months . ' months.');
    }
}
