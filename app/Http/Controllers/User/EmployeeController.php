<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $devices = auth()->user()->devices;
        
        $query = Employee::with('device')->whereIn('device_id', $devices->pluck('id'));
        
        if ($request->filled('device_id')) {
            $query->where('device_id', $request->device_id);
        }
        
        $employees = $query->get();
        
        return view('user.employees.index', compact('employees', 'devices'));
    }

    public function create()
    {
        $devices = auth()->user()->devices;
        return view('user.employees.create', compact('devices'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'device_id' => 'required|exists:devices,id',
            'pin' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'privilege' => 'nullable|integer',
        ]);

        $device = Device::findOrFail($request->device_id);
        
        if (!auth()->user()->devices->contains($device->id)) {
            abort(403);
        }

        Employee::updateOrCreate(
            ['device_id' => $device->id, 'pin' => $request->pin],
            [
                'name' => $request->name,
                'privilege' => $request->privilege ?? 0,
            ]
        );

        return redirect()->route('user.employees.index')->with('success', 'Employee saved successfully.');
    }

    // Usually we sync this from webhook or manually
}
