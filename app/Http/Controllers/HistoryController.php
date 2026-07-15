<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transfer;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        $query = Transfer::with(['beneficiary', 'sender'])
            ->where(function ($q) use ($userId) {

                // OUTGOING: user is the sender
                $q->where('sender_id', $userId)

                // INCOMING: user is the beneficiary → account_id matches user
                  ->orWhereHas('beneficiary', function ($b) use ($userId) {
                      $b->where('account_id', $userId);
                  });
            });

        // ===============================
        // 🔎 SEARCH (name or country)
        // ===============================
        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {

                $q->whereHas('beneficiary', function ($b) use ($search) {
                    $b->where('full_name', 'LIKE', "%$search%")
                      ->orWhere('country', 'LIKE', "%$search%");
                })

                ->orWhereHas('sender', function ($s) use ($search) {
                    $s->where('name', 'LIKE', "%$search%")
                      ->orWhere('country', 'LIKE', "%$search%");
                });

            });
        }

        // ===============================
        // 📌 STATUS FILTER
        // ===============================
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // ===============================
        // 🔄 INCOMING / OUTGOING FILTER
        // ===============================
        if ($request->direction == 'incoming') {

            $query->whereHas('beneficiary', function ($b) use ($userId) {
                $b->where('account_id', $userId);
            });

        } elseif ($request->direction == 'outgoing') {

            $query->where('sender_id', $userId);
        }

        // ===============================
        // 📅 DATE FILTERS
        // ===============================
        if ($request->date_from) {
            $query->whereDate('initiated_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('initiated_at', '<=', $request->date_to);
        }

        // ===============================
        // PAGINATION
        // ===============================
        $transfers = $query->orderBy('initiated_at', 'desc')
                           ->paginate(10)
                           ->appends($request->all());

        return view('user.history', compact('transfers'));
    }
    public function details($id)
    {
        $transfer = Transfer::with(['beneficiary.account', 'sender', 'agent'])
            ->where('id', $id)
            ->where(function ($q) {
                $q->where('sender_id', Auth::id())
                ->orWhereHas('beneficiary', function ($x) {
                    $x->where('account_id', Auth::id());
                });
            })
            ->firstOrFail();

        return view('user.payments.details', compact('transfer'));
    }

}
