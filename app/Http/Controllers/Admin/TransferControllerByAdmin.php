<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use App\Models\TransferFee;
use Illuminate\Http\Request;

class TransferControllerByAdmin extends Controller
{
    /**
     * LIST TRANSFERS + COMMISSION
     */
    public function index(Request $request)
    {
        // ❗ removed 'receiver'
        $query = Transfer::with(['sender', 'beneficiary', 'agent']);

        // 🔍 Search
        if ($request->search) {
            $search = $request->search;

            $query->where(function($q) use ($search) {
                $q->where('tracking_code', $search)
                  ->orWhere('amount', 'LIKE', "%$search%")
                  ->orWhereHas('sender', function($q) use ($search) {
                      $q->where('name', 'LIKE', "%$search%")
                        ->orWhere('email', 'LIKE', "%$search%");
                  });
            });
        }

        // Filters
        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->payout_method) {
            $query->where('payout_method', $request->payout_method);
        }

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Pagination
        $transfers = $query->latest()->paginate(20);

        // Attach commission display
        foreach ($transfers as $t) {
            $fee = TransferFee::where('transfer_type', $t->payout_method)->first();
            $t->commission_display = $fee
                ? "{$fee->fixed_fee} + {$fee->percentage_fee}%"
                : "N/A";
        }

        return view('admin.transfers.index', compact('transfers'));
    }

    /**
     * EXPORT PDF WITH SAME FILTERS
     */
    public function exportPdf(Request $request)
    {
        // ❗ removed 'receiver'
        $query = Transfer::with(['sender', 'beneficiary', 'agent']);

        // Apply same filters as index()
        if ($request->search) {
            $search = $request->search;

            $query->where(function($q) use ($search) {
                $q->where('tracking_code', $search)
                  ->orWhere('amount', 'LIKE', "%$search%")
                  ->orWhereHas('sender', function($q) use ($search) {
                      $q->where('name', 'LIKE', "%$search%")
                        ->orWhere('email', 'LIKE', "%$search%");
                  });
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->payout_method) {
            $query->where('payout_method', $request->payout_method);
        }

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transfers = $query->orderBy('created_at', 'desc')->get();

        // Attach commission display
        foreach ($transfers as $t) {
            $fee = TransferFee::where('transfer_type', $t->payout_method)->first();
            $t->commission_display = $fee
                ? "{$fee->fixed_fee} + {$fee->percentage_fee}%"
                : "N/A";
        }

        // Generate PDF
        $pdf = \PDF::loadView('admin.transfers.pdf', compact('transfers'));
        return $pdf->download('transfers_report.pdf');
    }

    /**
     * SHOW A SINGLE TRANSFER
     */
    public function show($id)
    {
        // ❗ removed 'receiver'
        $transfer = Transfer::with(['sender', 'beneficiary', 'agent'])
                            ->findOrFail($id);

        return view('admin.transfers.show', compact('transfer'));
    }

    /**
     * DASHBOARD STATS
     */
    public function statistics()
    {
        $stats = [
            'total_transfers'     => Transfer::count(),
            'pending_transfers'   => Transfer::where('status', 'pending')->count(),
            'completed_transfers' => Transfer::where('status', 'completed')->count(),
            'rejected_transfers'  => Transfer::where('status', 'rejected')->count(),
            'total_volume'        => Transfer::where('status', 'completed')->sum('amount'),
            'total_fees'          => Transfer::where('status', 'completed')->sum('fee'),
        ];

        // ❗ removed 'receiver'
        $recentTransfers = Transfer::with(['sender', 'beneficiary'])
                                   ->latest()
                                   ->limit(5)
                                   ->get();

        $agentCount = \App\Models\Agent::count();

        return view('admin.dashboard', compact('stats', 'recentTransfers', 'agentCount'));
    }
}
