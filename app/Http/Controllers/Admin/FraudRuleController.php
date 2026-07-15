<?php
// app/Http/Controllers/Admin/FraudRuleController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FraudRule;
use Illuminate\Http\Request;

class FraudRuleController extends Controller
{
    public function index()
    {
        $fraudRules = FraudRule::orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.fraud-rules.index', compact('fraudRules'));
    }

    public function create()
    {
        return view('admin.fraud-rules.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'rule_type' => 'required|string',
            'action' => 'required|string',
            'priority' => 'required|integer',
            'description' => 'nullable|string',
            'conditions' => 'required|array'
        ]);

        $validated['active'] = $request->has('active');
        $validated['conditions'] = json_encode($validated['conditions']);

        FraudRule::create($validated);

        return redirect()->route('admin.fraud-rules.index')
            ->with('success', 'Fraud rule created successfully');
    }

    public function edit(FraudRule $fraudRule)
    {
        return view('admin.fraud-rules.edit', compact('fraudRule'));
    }

    public function update(Request $request, FraudRule $fraudRule)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'rule_type' => 'required|string',
            'action' => 'required|string',
            'priority' => 'required|integer',
            'description' => 'nullable|string',
            'conditions' => 'required|array'
        ]);

        $validated['active'] = $request->has('active');
        $validated['conditions'] = json_encode($validated['conditions']);

        $fraudRule->update($validated);

        return redirect()->route('admin.fraud-rules.index')
            ->with('success', 'Fraud rule updated successfully');
    }

    public function destroy(FraudRule $fraudRule)
    {
        $fraudRule->delete();

        return redirect()->route('admin.fraud-rules.index')
            ->with('success', 'Fraud rule deleted successfully');
    }

    public function toggle(FraudRule $fraudRule)
    {
        $fraudRule->update(['active' => !$fraudRule->active]);

        $status = $fraudRule->active ? 'enabled' : 'disabled';

        return redirect()->route('admin.fraud-rules.index')
            ->with('success', "Fraud rule {$status} successfully");
    }
}