<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = auth()->user()->devices()->with('subscriptions', 'webhooks')->get();
        return view('user.devices.index', compact('devices'));
    }

    public function create()
    {
        return view('user.devices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'cloud_id' => 'required|string|unique:devices',
            'name' => 'required|string|max:255',
        ]);

        $device = Device::create([
            'cloud_id' => $request->cloud_id,
            'name' => $request->name,
            'status' => true,
        ]);

        // Attach to user
        auth()->user()->devices()->attach($device->id);

        return redirect()->route('user.devices.index')->with('success', 'Device successfully added!');
    }

    public function show(Device $device)
    {
        $this->authorizeAccess($device);
        $device->load('webhooks', 'employees', 'activeSubscription');
        return view('user.devices.show', compact('device'));
    }

    public function updateWebhook(Request $request, Device $device)
    {
        $this->authorizeAccess($device);
        
        $request->validate([
            'url' => 'required|url',
        ]);

        $webhook = $device->webhooks()->firstOrNew();
        $webhook->url = $request->url;
        $webhook->is_active = $request->has('is_active');
        $webhook->save();

        return back()->with('success', 'Webhook URL updated successfully!');
    }

    public function destroy(Device $device)
    {
        $this->authorizeAccess($device);
        
        // Only detach, don't delete if other users might be tied to it (in a real app)
        // For now, we will just delete the device if desired, or just detach. Let's delete it.
        $device->delete();

        return redirect()->route('user.devices.index')->with('success', 'Device deleted.');
    }

    private function authorizeAccess(Device $device)
    {
        if (!auth()->user()->devices->contains($device->id) && !auth()->user()->isSuperadmin()) {
            abort(403);
        }
    }
}
