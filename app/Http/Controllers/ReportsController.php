<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transfer;
use App\Models\AgentRequest;
use App\Models\Feedback;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    // ---------------------------------------------------------
    // 1️⃣ PLATFORM USAGE REPORT
    // ---------------------------------------------------------
    public function platformUsage(Request $request)
{
    $totalUsers = User::count();

    // Active users = users active (updated profile or did anything) in last 30 days
    $activeUsers = User::where('updated_at', '>=', now()->subDays(30))->count();

    $totalTransfers = Transfer::count();
    $totalAgents = User::where('role', 'agent')->count();

    $recentSignups = User::selectRaw('DATE(created_at) as date, COUNT(*) as total')
        ->groupBy('date')
        ->orderBy('date', 'desc')
        ->take(7)
        ->get();

    return view('admin.reports.platform', compact(
        'totalUsers',
        'activeUsers',
        'totalTransfers',
        'totalAgents',
        'recentSignups'
    ));
}

    // ---------------------------------------------------------
    // 2️⃣ TRANSACTIONS REPORT (with filters)
    // ---------------------------------------------------------
    public function transactions(Request $request)
    {
        $query = Transfer::with(['sender', 'beneficiary', 'agent']);

        // Custom date range
        if ($request->from && $request->to) {
            $query->whereBetween('created_at', [$request->from, $request->to]);
        }

        // Quick filter: 7 days
        if ($request->filter == '7_days') {
            $query->where('created_at', '>=', now()->subDays(7));
        }

        // Quick filter: 1 month
        if ($request->filter == '1_month') {
            $query->where('created_at', '>=', now()->subMonth());
        }

        // Quick filter: 3 months
        if ($request->filter == '3_months') {
            $query->where('created_at', '>=', now()->subMonths(3));
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();

        return view('admin.reports.transactions', compact('transactions'));
    }

    // ---------------------------------------------------------
    // 3️⃣ AGENT REQUESTS REPORT (with filters)
    // ---------------------------------------------------------
    public function agentRequests(Request $request)
    {
        $query = AgentRequest::with('user');

        if ($request->from && $request->to) {
            $query->whereBetween('created_at', [$request->from, $request->to]);
        }

        if ($request->filter == '7_days') {
            $query->where('created_at', '>=', now()->subDays(7));
        }

        if ($request->filter == '1_month') {
            $query->where('created_at', '>=', now()->subMonth());
        }

        if ($request->filter == '3_months') {
            $query->where('created_at', '>=', now()->subMonths(3));
        }

        $agentRequests = $query->orderBy('created_at', 'desc')->get();

        return view('admin.reports.agent_requests', compact('agentRequests'));
    }

    // ---------------------------------------------------------
    // 4️⃣ USER FEEDBACK REPORT (with filters)
    // ---------------------------------------------------------
    public function feedback(Request $request)
    {
        $query = Feedback::with('user');

        if ($request->from && $request->to) {
            $query->whereBetween('created_at', [$request->from, $request->to]);
        }

        if ($request->filter == '7_days') {
            $query->where('created_at', '>=', now()->subDays(7));
        }

        if ($request->filter == '1_month') {
            $query->where('created_at', '>=', now()->subMonth());
        }

        if ($request->filter == '3_months') {
            $query->where('created_at', '>=', now()->subMonths(3));
        }

        $feedback = $query->orderBy('created_at', 'desc')->get();

        return view('admin.reports.feedback', compact('feedback'));
    }


    // ---------------------------------------------------------
    // 🔥 5️⃣ EXPORT TRANSACTIONS PDF
    // ---------------------------------------------------------
    public function exportTransactionsPdf(Request $request)
    {
        $query = Transfer::with(['sender', 'beneficiary', 'agent']);

        if ($request->from && $request->to) {
            $query->whereBetween('created_at', [$request->from, $request->to]);
        }
        if ($request->filter == '7_days') {
            $query->where('created_at', '>=', now()->subDays(7));
        }
        if ($request->filter == '1_month') {
            $query->where('created_at', '>=', now()->subMonth());
        }
        if ($request->filter == '3_months') {
            $query->where('created_at', '>=', now()->subMonths(3));
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();

        $pdf = \PDF::loadView('admin.reports.pdf.transactions', [
            'transactions' => $transactions,
            'from' => $request->from,
            'to' => $request->to
        ]);

        return $pdf->download('transactions_report.pdf');
    }


    // ---------------------------------------------------------
    // 🔥 6️⃣ EXPORT AGENT REQUESTS PDF
    // ---------------------------------------------------------
    public function exportAgentRequestsPdf(Request $request)
    {
        $query = AgentRequest::with('user');

        if ($request->from && $request->to) {
            $query->whereBetween('created_at', [$request->from, $request->to]);
        }
        if ($request->filter == '7_days') {
            $query->where('created_at', '>=', now()->subDays(7));
        }
        if ($request->filter == '1_month') {
            $query->where('created_at', '>=', now()->subMonth());
        }
        if ($request->filter == '3_months') {
            $query->where('created_at', '>=', now()->subMonths(3));
        }

        $agentRequests = $query->orderBy('created_at', 'desc')->get();

        $pdf = \PDF::loadView('admin.reports.pdf.agent_requests', [
            'agentRequests' => $agentRequests,
            'from' => $request->from,
            'to' => $request->to
        ]);

        return $pdf->download('agent_requests_report.pdf');
    }


    // ---------------------------------------------------------
    // 🔥 7️⃣ EXPORT FEEDBACK PDF
    // ---------------------------------------------------------
    public function exportFeedbackPdf(Request $request)
    {
        $query = Feedback::with('user');

        if ($request->from && $request->to) {
            $query->whereBetween('created_at', [$request->from, $request->to]);
        }
        if ($request->filter == '7_days') {
            $query->where('created_at', '>=', now()->subDays(7));
        }
        if ($request->filter == '1_month') {
            $query->where('created_at', '>=', now()->subMonth());
        }
        if ($request->filter == '3_months') {
            $query->where('created_at', '>=', now()->subMonths(3));
        }

        $feedback = $query->orderBy('created_at', 'desc')->get();

        $pdf = \PDF::loadView('admin.reports.pdf.feedback', [
            'feedback' => $feedback,
            'from' => $request->from,
            'to' => $request->to
        ]);

        return $pdf->download('feedback_report.pdf');
    }


public function exportPlatformPdf(Request $request)
{
    $totalUsers = User::count();

    // Active users = users who made at least one transfer
    $activeUsers = User::whereHas('sentTransfers')->count();

    $totalTransfers = Transfer::count();
    $totalAgents = User::where('role', 'agent')->count();

    $recentSignups = User::selectRaw('DATE(created_at) as date, COUNT(*) as total')
        ->groupBy('date')
        ->orderBy('date', 'desc')
        ->take(7)
        ->get();

    $pdf = \PDF::loadView('admin.reports.pdf.platform', compact(
        'totalUsers',
        'activeUsers',
        'totalTransfers',
        'totalAgents',
        'recentSignups'
    ));

    return $pdf->download('platform_usage_report.pdf');
}

}

