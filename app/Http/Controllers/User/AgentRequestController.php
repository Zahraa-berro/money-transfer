<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AgentRequest;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgentRequestController extends Controller
{
    /**
     * Show the agent application form.
     */
    public function create()
    {
        // 🟢 Fetch existing application with related location (if any)
        $existingRequest = AgentRequest::where('user_id', Auth::id())
            ->with('location')
            ->first();

        return view('user.apply', compact('existingRequest'));
    }

    /**
     * Store a new agent request in the database.
     */
    public function store(Request $request)
    {
        // 🛑 Prevent duplicate submissions
        if (AgentRequest::where('user_id', Auth::id())->exists()) {
            return redirect()
                ->route('agent.apply')
                ->with('error', '⚠️ You have already submitted an application. Please wait for admin approval.');
        }

        // ✅ Validate input data
        $validated = $request->validate([
            'store_name'      => 'required|string|max:255',
            'opening_time'    => 'required|date_format:H:i',
            'closing_time'    => 'required|date_format:H:i|after:opening_time',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'location_lat'    => 'nullable|numeric|between:-90,90',
            'location_lng'    => 'nullable|numeric|between:-180,180',
        ]);

        // ✅ Save location if provided
        $location = null;
        if ($request->filled('location_lat') && $request->filled('location_lng')) {
            $location = Location::create([
                'location_lat' => $request->location_lat,
                'location_lng' => $request->location_lng,
            ]);
        }

        // ✅ Create the agent request
        $agentRequest = AgentRequest::create([
            'user_id'         => Auth::id(),
            'agent_id'        => null,
            'location_id'     => $location?->id,
            'store_name'      => $validated['store_name'],
            'opening_time'    => $validated['opening_time'],
            'closing_time'    => $validated['closing_time'],
            'commission_rate' => $validated['commission_rate'] ?? null,
            'status'          => 'pending',
        ]);

        // ✅ Redirect with success message and summary data
        return redirect()
            ->route('agent.apply')
            ->with('success', '✅ Your application has been submitted and is awaiting admin approval.')
            ->with('summary', [
                'store_name'      => $validated['store_name'],
                'opening_time'    => $validated['opening_time'],
                'closing_time'    => $validated['closing_time'],
                'commission_rate' => $validated['commission_rate'],
                'location_lat'    => $validated['location_lat'],
                'location_lng'    => $validated['location_lng'],
            ]);
    }
}
