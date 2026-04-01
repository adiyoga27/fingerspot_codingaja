<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\User;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::with(['users', 'subscriptions'])->latest()->paginate(20);
        return view('admin.devices.index', compact('devices'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.devices.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cloud_id' => 'required|string|unique:devices',
            'name' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'expired_at' => 'nullable|date',
        ]);

        $device = Device::create([
            'cloud_id' => $request->cloud_id,
            'name' => $request->name,
            'status' => true,
            'expired_at' => $request->expired_at,
        ]);

        $device->users()->attach($request->user_id);

        return redirect()->route('admin.devices.index')->with('success', 'Device created and assigned successfully.');
    }

    public function edit(Device $device)
    {
        return view('admin.devices.edit', compact('device'));
    }

    public function update(Request $request, Device $device)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'expired_at' => 'nullable|date',
        ]);

        $device->update([
            'name' => $request->name,
            'expired_at' => $request->expired_at,
        ]);

        return redirect()->route('admin.devices.index')->with('success', 'Device updated successfully.');
    }
}
