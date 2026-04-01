<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalDevices = Device::count();
        $totalRevenue = Transaction::where('status', 'success')->sum('amount');
        
        $monthlyRevenue = Transaction::where('status', 'success')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');

        $apiTestStats = \App\Models\ApiTestLog::where('created_at', '>=', now()->subDays(30))->count();
        
        $recentTransactions = Transaction::with(['user', 'subscription.device'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('totalUsers', 'totalDevices', 'totalRevenue', 'monthlyRevenue', 'apiTestStats', 'recentTransactions'));
    }
}
