<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\AttendanceLog;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $devices = auth()->user()->devices;
        
        $query = AttendanceLog::with(['device', 'employee'])
            ->whereIn('device_id', $devices->pluck('id'));
            
        if ($request->filled('device_id')) {
            $query->where('device_id', $request->device_id);
        }
        
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('scan_time', [
                $request->start_date . ' 00:00:00', 
                $request->end_date . ' 23:59:59'
            ]);
        }
        
        $logs = $query->latest('scan_time')->paginate(20);
        
        return view('user.attendance.index', compact('logs', 'devices'));
    }
}
