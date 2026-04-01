<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['user', 'subscription.device'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $totalRevenue = Transaction::whereIn('status', ['success', 'settlement', 'capture'])->sum('amount');
        $pendingRevenue = Transaction::where('status', 'pending')->sum('amount');
        
        $transactions = $query->paginate(20);

        return view('admin.transactions.index', compact('transactions', 'totalRevenue', 'pendingRevenue'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'subscription.device']);
        return view('admin.transactions.show', compact('transaction'));
    }
}
