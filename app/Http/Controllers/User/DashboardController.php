<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Transfer;
use App\Models\Beneficiary;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Summary stats
        $totalTransfers = Transfer::where('sender_id', $user->id)->sum('total_amount');
        $pendingCount = Transfer::where('sender_id', $user->id)->where('status', 'pending')->count();

        // FIXED: renamed to beneficiaryCount
        $beneficiaryCount = Beneficiary::where('user_id', $user->id)->count();

        $walletBalance = $user->wallet_balance;

        // Recent transfers
        $transfers = Transfer::where('sender_id', $user->id)
            ->latest()
            ->take(5)
            ->get();


        // Summary stats
        $totalTransfers = $transfers->sum('amount');
        $pendingCount = $transfers->where('status', 'pending')->count();
        $beneficiaries = $transfers->pluck('beneficiary_id')->unique()->count();
        $walletBalance = $user->wallet_balance ?? 0;
        $currency = $user->currency ??"USD";

        return view('user.home', compact(
            'totalTransfers',
            'pendingCount',
             'transfers',
             'beneficiaryCount',
            'beneficiaries',
            'walletBalance',
            'currency',
        ));
    }
}
