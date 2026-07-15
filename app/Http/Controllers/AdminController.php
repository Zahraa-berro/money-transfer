<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\AgentRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function dashboard()
    {
        $admin = Auth::user();
        $agentCount = Agent::count();
        $pendingRequestCount = AgentRequest::where('status', 'pending')->count();
    
         return view('admin.dashboard', compact('agentCount', 'pendingRequestCount', 'admin'));
     
    }

    public function profile($id)
    {
        $admin = User::findOrFail($id);
        return view('admin.profile', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $admin = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'dob' => 'required|date',
        ]);

        $admin->name = $request->input('name');
        if ($request->filled('password')) {
            $admin->password = bcrypt($request->input('password'));
        }
        $admin->role = $request->input('role');
        $admin->country = $request->input('country');
        $admin->phone = $request->input('phone');
        $admin->gender = $request->input('gender');
        $admin->dob = $request->input('dob');
        $admin->save();

        // Redirect back to the profile page with the admin's ID
        return redirect()->route('admin.profile', $admin->id)->with('success', 'Profile updated successfully.');
    }


    public function listAgents(){
    $agents = Agent::with('location')->get();
    
    return view('admin.agent.agentsList', compact('agents'));
    }

    public function search(Request $request) {
    $query = $request->input('query');
    $agents = collect();
    $resultsCount = 0;

    if ($query) {
        $agents = Agent::whereHas('location', function($q) use ($query) {
            $q->where('location_lat', 'LIKE', "%{$query}%")
              ->orWhere('location_lng', 'LIKE', "%{$query}%");
        })->with('location')->get();
        
        $resultsCount = $agents->count();
    }

    return view('admin.agent.searchAgent', [
        'agents' => $agents,
        'query' => $query,
        'resultsCount' => $resultsCount
    ]);
    }

    public function edit($id){
        $agent=Agent::findOrFail($id);
        return view( 'admin.agent.agentEdit',compact('agent'));
    }

   public function editAgent(Request $request, $id)
{
    $agent = Agent::findOrFail($id);

    $validator = Validator::make($request->all(), [
        'store_name'       => 'sometimes|required|string|max:255',
        'opening_time'     => 'sometimes|required|date_format:H:i',
        'closing_time'     => 'sometimes|required|date_format:H:i',
        'commission_rate'  => 'sometimes|required|numeric|min:0|max:100',
    ]);

    // Custom validation for time logic
    $validator->after(function ($validator) use ($request) {
        if ($request->has('opening_time') && $request->has('closing_time')) {
            if (strtotime($request->closing_time) <= strtotime($request->opening_time)) {
                $validator->errors()->add(
                    'closing_time', 
                    'Closing time must be after opening time'
                );
            }
        }
    });

    if ($validator->fails()) {
        return redirect()
            ->back()
            ->withErrors($validator)
            ->withInput();
    }

    // Update fields
    $fields = ['store_name', 'opening_time', 'closing_time', 'commission_rate'];
    
    foreach ($fields as $field) {
        if ($request->has($field)) {
            $agent->$field = $request->input($field);
        }
    }

    $agent->save();

    return redirect()
        ->route('admin.editAgent.display', $agent->id)
        ->with('success', 'Agent updated successfully.');
}


    public function viewAgent($id){
            $agent=Agent::with('location')->findOrFail($id);
            return view( 'admin.agent.agentView',compact('agent'));
    }

    public function viewRequests(){
        $agentRequests = AgentRequest::where('status', 'pending')
                                    ->with('user', 'agent', 'location')
                                    ->get();
        return view('admin.agent.agentRequests', compact('agentRequests'));

    }

    public function destroy($id)
    {
        $agent = Agent::findOrFail($id);
        $agent->delete();

        return redirect()->route('admin.agents')->with('success', 'Agent deleted successfully.');

    }


  public function approveRequest($id)
{
    $agentRequest = AgentRequest::findOrFail($id);
    $agentRequest->status = 'approved';
    
    // Create the agent
    $agent = Agent::create([
        'user_id' => $agentRequest->user_id,
        'store_name' => $agentRequest->store_name,
        'location_id' => $agentRequest->location_id,
        'opening_time'    => $agentRequest->opening_time,   // ✅ FIXED
        'closing_time'    => $agentRequest->closing_time,   // ✅ FIXED
        'commission_rate' => $agentRequest->commission_rate,
    ]);

    $agentRequest->agent_id = $agent->id;
    $agentRequest->save();

    // Update user role to 'agent'
    $user = User::findOrFail($agentRequest->user_id);
    $user->role = 'agent';
    $user->save();

    return redirect()->route('admin.agents.requests')->with('success', 'Agent request approved successfully.');
}

public function rejectRequest($id)
{
    $agentRequest = AgentRequest::findOrFail($id);
    $agentRequest->status = 'rejected';
    $agentRequest->save();

    return redirect()->route('admin.agents.requests')->with('success', 'Agent request rejected successfully.');
}

}