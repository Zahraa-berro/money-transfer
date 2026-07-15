<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transfer;
use App\Models\Agent;
use App\Models\Location; 
use PDF;
use App\Models\User;
use App\Notifications\MoneyCollectedNotification;

use function PHPUnit\Framework\isEmpty;

class AgentController extends Controller
{
    // -----------------------------------------------------
    // AGENT DASHBOARD
    // -----------------------------------------------------
    public function dashboard()
    {
        $agentUser = Auth::user();

        if (!$agentUser || !$agentUser->agent) {
            abort(403, 'Unauthorized');
        }

        $agentId = $agentUser->agent->id;
        $agent = $agentUser->agent;

        // Total transfers assigned to this agent
        $totalTransfers = Transfer::where('agent_id', $agentId)
            ->where('payout_method', 'agent')
            ->count();

        // Transfers completed today with amounts
        $todayTransfers = Transfer::where('agent_id', $agentId)
            ->where('payout_method', 'agent')
            ->where('status', 'completed')
            ->whereDate('completed_at', today())
            ->get();

        $completedToday = $todayTransfers->count();
        $todayAmount = $todayTransfers->sum('amount');
        $todayCommission = $todayTransfers->sum('fee') * ($agent->commission_rate / 100);

        // Pending transfers with amounts
        $pendingTransfersData = Transfer::where('agent_id', $agentId)
            ->where('payout_method', 'agent')
            ->where('status', 'pending')
            ->get();

        $pendingTransfers = $pendingTransfersData->count();
        $pendingAmount = $pendingTransfersData->sum('amount');

        // Total completed transfers (all time) with financial data
        $allCompletedTransfers = Transfer::where('agent_id', $agentId)
            ->where('payout_method', 'agent')
            ->where('status', 'completed')
            ->get();

        $totalCompletedAmount = $allCompletedTransfers->sum('amount');
        $totalCommissionEarned = $allCompletedTransfers->sum('fee') * ($agent->commission_rate / 100);
        $totalFeesProcessed = $allCompletedTransfers->sum('fee');

        // Recent transfers (last 5)
        $recentTransfers = Transfer::where('agent_id', $agentId)
            ->where('payout_method', 'agent')
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Monthly earnings data (for chart if needed)
        $monthlyEarnings = Transfer::where('agent_id', $agentId)
            ->where('payout_method', 'agent')
            ->where('status', 'completed')
            ->whereYear('completed_at', now()->year)
            ->whereMonth('completed_at', now()->month)
            ->get();

        $monthlyAmount = $monthlyEarnings->sum('amount');
        $monthlyCommission = $monthlyEarnings->sum('fee') * ($agent->commission_rate / 100);

        return view('agent.dashboard', compact(
            'totalTransfers',
            'completedToday',
            'pendingTransfers',
            'recentTransfers',
            'todayAmount',
            'todayCommission',
            'pendingAmount',
            'totalCompletedAmount',
            'totalCommissionEarned',
            'totalFeesProcessed',
            'monthlyAmount',
            'monthlyCommission',
            'agent'
        ));
    }

    // -----------------------------------------------------
    // AGENT VIEW OF TRANSFERS
    // -----------------------------------------------------
    public function transfers()
    {
        $agentUser = Auth::user();

        if (!$agentUser->agent) {
            abort(403);
        }

        $agentId = $agentUser->agent->id;

        $agentTransfers = Transfer::where('payout_method', 'agent')
            ->where('agent_id', $agentId) // FIXED: Added agent_id filter
            ->with(['sender', 'beneficiary'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('agent.transfers', compact('agentTransfers'));
    }

    // public function searchTransfers(Request $request)
    // {
    //     $trackingCode = trim($request->tracking_code);
    //     $agentUser = Auth::user();

    //     if (!$agentUser->agent) {
    //         abort(403);
    //     }

    //     $agentId = $agentUser->agent->id;

    //     $query = Transfer::where('payout_method', 'agent')
    //         ->where('agent_id', $agentId)
    //         ->with(['sender', 'beneficiary'])
    //         ->orderBy('created_at', 'desc');

    //     if ($trackingCode !== null && $trackingCode !== '') {
    //         $query->where('tracking_code', $trackingCode);
            
    //         $agentTransfers = $query->get();

    //         return view('agent.transfers', [
    //             'agentTransfers' => $agentTransfers,
    //             'searchQuery' => $trackingCode
    //         ]);
    //     }

    //     // If no tracking code provided, return EMPTY results
    //     $agentTransfers = collect(); // Empty collection

    //     return view('agent.transfers', [
    //         'agentTransfers' => $agentTransfers,
    //         'searchQuery' => $trackingCode
    //     ]);
    // }

    public function searchTransfers(Request $request)
    {
        $trackingCode = trim($request->tracking_code);
        $agentUser = Auth::user();

        if (!$agentUser->agent) {
            abort(403);
        }

        $agentId = $agentUser->agent->id;

        // Start with empty collection
        $agentTransfers = collect();

        // Only search if tracking code is provided and not empty
        if ($trackingCode !== null && $trackingCode !== '') {
            // Search for transfers by EXACT tracking code (any agent or no agent)
            $agentTransfers = Transfer::where('payout_method', 'agent')
                ->where('tracking_code', $trackingCode) // Exact match only
                ->with(['sender', 'beneficiary'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('agent.transfers', [
            'agentTransfers' => $agentTransfers,
            'searchQuery' => $trackingCode
        ]);
    }


    // -----------------------------------------------------
    // AGENT COMPLETES TRANSFER (BENEFICIARY COLLECTS MONEY)
    // -----------------------------------------------------
    // public function completeTransfer($id)
    // {
    //     $agentUser = Auth::user();

    //     if (!$agentUser->agent) {
    //         abort(403, 'Unauthorized');
    //     }

    //     $agentId = $agentUser->agent->id;

    //     // Fetch the transfer assigned to this agent - FIXED: Added agent_id filter
    //     $transfer = Transfer::where('id', $id)
    //         ->where('payout_method', 'agent')
    //         ->first();

    //     if (!$transfer) {
    //         return redirect()->back()->with('error', 'Transfer not found or not assigned to you.');
    //     }

    //     // Update transfer status
    //     $transfer->status = 'completed';
    //     $transfer->agent_id = $agentId;
    //     $transfer->completed_at = now();
    //     $transfer->save();

    //     // Send notification to the SENDER
    //     $sender = $transfer->sender;
    //     if ($sender) {
    //         $sender->notify(new MoneyCollectedNotification($transfer));
    //     }

    //     return redirect()->back()->with('success', 'Transfer marked as completed.');
    // }



    public function completeTransfer($id)
    {
        $agentUser = Auth::user();

        if (!$agentUser->agent) {
            abort(403, 'Unauthorized');
        }

        $agentId = $agentUser->agent->id;

        // Find transfer by ID (regardless of current agent assignment)
        $transfer = Transfer::where('id', $id)
            ->where('payout_method', 'agent')
            ->first();

        if (!$transfer) {
            return redirect()->back()->with('error', 'Transfer not found.');
        }

        // Check if transfer is already completed by another agent
        if ($transfer->status === 'completed') {
            return redirect()->back()->with('error', 'Transfer already completed by another agent.');
        }

        // Update transfer status and assign to current agent
        $transfer->status = 'completed';
        $transfer->agent_id = $agentId; // Assign to current agent
        $transfer->completed_at = now();
        $transfer->save();

        // Send notification to the SENDER
        $sender = $transfer->sender;
        if ($sender) {
            $sender->notify(new MoneyCollectedNotification($transfer));
        }

        return redirect()->back()->with('success', 'Transfer marked as completed and assigned to you.');
    }

    // -----------------------------------------------------
    // PRINT RECEIPT
    // -----------------------------------------------------
    public function printTransferReceipt($id)
    {
        $agentUser = Auth::user();

        if (!$agentUser || !$agentUser->agent) {
            abort(403, 'Unauthorized');
        }

        $agentId = $agentUser->agent->id;

        $transfer = Transfer::with(['sender', 'beneficiary', 'agent'])
            ->where('id', $id)
            ->where('agent_id', $agentId)
            ->where('payout_method', 'agent')
            ->where('status', 'completed')
            ->firstOrFail();

        $data = [
            'transfer' => $transfer,
            'agent' => $transfer->agent,
            'sender' => $transfer->sender,
            'beneficiary' => $transfer->beneficiary,
        ];

        $pdf = PDF::loadView('agent.receipts.transfer-receipt', $data)
                ->setPaper('A4', 'portrait');

        return $pdf->stream('Receipt_' . $transfer->tracking_code . '.pdf');
    }

    // -----------------------------------------------------
    // LOCATION MANAGEMENT 
    // -----------------------------------------------------
    public function location()
    {
        $agentUser = Auth::user();
        
        if (!$agentUser || !$agentUser->agent) {
            abort(403, 'Unauthorized');
        }

        $agent = $agentUser->agent;
        $location = $agent->location;

        return view('agent.location', compact('agent', 'location'));
    }

    public function updateLocation(Request $request)
    {
        $agentUser = Auth::user();
        
        if (!$agentUser || !$agentUser->agent) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'store_name' => 'required|string|max:255'
        ]);

        $agent = $agentUser->agent;

        // Update or create location
        if ($agent->location) {
            $agent->location->update([
                'location_lat' => $request->latitude,
                'location_lng' => $request->longitude,
            ]);
        } else {
            $location = Location::create([
                'location_lat' => $request->latitude,
                'location_lng' => $request->longitude,
            ]);
            $agent->location()->associate($location);
        }

        // Update store name
        $agent->update([
            'store_name' => $request->store_name
        ]);

        $agent->save();

        return redirect()->route('agent.location')->with('success', 'Location updated successfully!');
    }

    public function getLocationData()
    {
        $agentUser = Auth::user();
        
        if (!$agentUser || !$agentUser->agent) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $agent = $agentUser->agent;
        $location = $agent->location;

        return response()->json([
            'store_name' => $agent->store_name,
            'latitude' => $location ? $location->location_lat : null,
            'longitude' => $location ? $location->location_lng : null,
            'location_name' => $location ? $location->location_name : 'Not set'
        ]);
    }

    // -----------------------------------------------------
    // WORKING HOURS MANAGEMENT 
    // -----------------------------------------------------
    public function workingHours()
    {
        $agentUser = Auth::user();
        
        if (!$agentUser || !$agentUser->agent) {
            abort(403, 'Unauthorized');
        }

        $agent = $agentUser->agent;

        return view('agent.working-hours', compact('agent'));
    }

    public function updateWorkingHours(Request $request)
    {
        $agentUser = Auth::user();
        
        if (!$agentUser || !$agentUser->agent) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'opening_time' => 'required|date_format:H:i',
            'closing_time' => 'required|date_format:H:i|after:opening_time',
        ]);

        $agent = $agentUser->agent;
        
        $agent->update([
            'opening_time' => $request->opening_time,
            'closing_time' => $request->closing_time,
        ]);

        return redirect()->route('agent.working-hours')->with('success', 'Working hours updated successfully!');
    }


//////////////////////////////////////////////////////////////////////////////////////


    public function settings()
    {
        $agentUser = Auth::user();
        
        if (!$agentUser || !$agentUser->agent) {
            abort(403, 'Unauthorized');
        }

        $agent = $agentUser->agent;

        // Get some stats for the settings page
        $totalTransfers = Transfer::where('agent_id', $agent->id)
            ->where('payout_method', 'agent')
            ->count();

        $totalCommission = Transfer::where('agent_id', $agent->id)
            ->where('payout_method', 'agent')
            ->where('status', 'completed')
            ->get()
            ->sum('fee') * ($agent->commission_rate / 100);

        return view('agent.settings', compact('agent', 'totalTransfers', 'totalCommission'));
    }
}