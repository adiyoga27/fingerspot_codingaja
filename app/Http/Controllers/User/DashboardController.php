<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $devices = auth()->user()->devices;
        
        $activeDevices = 0;
        $totalEmployees = 0;
        $weeklyAttendanceLogs = 0;

        foreach ($devices as $device) {
            if ($device->activeSubscription()) {
                $activeDevices++;
            }
            $totalEmployees += $device->employees()->count();
            $weeklyAttendanceLogs += $device->attendanceLogs()->where('scan_time', '>=', now()->subDays(7))->count();
        }

        return view('user.dashboard', compact('devices', 'activeDevices', 'totalEmployees', 'weeklyAttendanceLogs'));
    }
}
