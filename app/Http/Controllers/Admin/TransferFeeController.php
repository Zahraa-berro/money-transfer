<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TransferFee;
use Illuminate\Http\Request;

class TransferFeeController extends Controller
{

    public function index()
    {
        $fees = TransferFee::all();
        return view('admin.transferFees', compact('fees'));
    }

    public function update(Request $request, $id)
    {
        $fee = TransferFee::findOrFail($id);
        
        $validated = $request->validate([
            'fixed_fee' => 'required|numeric|min:0',
            'percentage_fee' => 'required|numeric|min:0|max:100'
        ]);

        $fee->update($validated);

        return redirect()->route('admin.transfer-fees.index')
            ->with('success', 'Transfer fee updated successfully.');
    }
}