<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExchangeRate;
use Illuminate\Http\Request;

class ExchangeRateController extends Controller
{
    
    public function index()
{
    $exchangeRates = ExchangeRate::latest()->get(); 
    return view('admin.exchangeRates', compact('exchangeRates'));
}

    public function create()
    {
        return view('admin.exchangeRatesEdit');
    }

  
    public function store(Request $request)
    {
        $validated = $request->validate([
            'from_currency' => 'required|string|size:3',
            'to_currency' => 'required|string|size:3|different:from_currency',
            'rate' => 'required|numeric|min:0.000001'
        ]);

        try {
            ExchangeRate::create($validated);
            return redirect()->route('admin.exchange-rates.index')
                ->with('success', 'Exchange rate created successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.exchange-rates.create')
                ->with('error', 'Error creating exchange rate. Currency pair may already exist.')
                ->withInput();
        }
    }

    
    public function edit(ExchangeRate $exchangeRate)
    {
        return view('admin.exchangeRatesEdit', compact('exchangeRate'));
    }

    public function update(Request $request, ExchangeRate $exchangeRate)
    {
        $validated = $request->validate([
            'from_currency' => 'required|string|size:3',
            'to_currency' => 'required|string|size:3|different:from_currency',
            'rate' => 'required|numeric|min:0.000001'
        ]);

        try {
            $exchangeRate->update($validated);
            return redirect()->route('admin.exchange-rates.index')
                ->with('success', 'Exchange rate updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating exchange rate.')
                ->withInput();
        }
    }

    public function destroy(ExchangeRate $exchangeRate)
    {
        $exchangeRate->delete();
        return redirect()->route('admin.exchange-rates.index') 
            ->with('success', 'Exchange rate deleted successfully.');
    }
}