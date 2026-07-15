@extends('layouts.admin')

@section('page-title', 'Exchange Rates Management')

@section('page-content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Exchange Rates</h1>
        <a href="{{ route('admin.exchange-rates.create') }}" 
           class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition duration-200">
            <i class="fas fa-plus mr-2"></i>Add New Rate
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-600 text-white p-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-600 text-white p-4 rounded-lg mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="stat-card rounded-xl p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-white">
                <thead>
                    <tr class="border-b border-purple-800">
                        <th class="py-3 px-4 text-left">Currency Pair</th>
                        <th class="py-3 px-4 text-left">Rate</th>
                        <th class="py-3 px-4 text-left">Updated</th>
                        <th class="py-3 px-4 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exchangeRates as $rate)
                    <tr class="border-b border-purple-800/50 hover:bg-purple-900/20">
                        <td class="py-3 px-4 font-semibold">{{ $rate->from_currency }}/{{ $rate->to_currency }}</td>
                        <td class="py-3 px-4">{{ $rate->formatted_rate }}</td>
                        <td class="py-3 px-4">{{ $rate->updated_at->format('M d, Y') }}</td>
                        <td class="py-3 px-4">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.exchange-rates.edit', $rate->id) }}" 
                                   class="text-blue-400 hover:text-blue-300 transition duration-200">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.exchange-rates.destroy', $rate->id) }}" 
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-400 hover:text-red-300 transition duration-200"
                                            onclick="return confirm('Are you sure you want to delete this exchange rate?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-4 px-4 text-center text-gray-400">
                            No exchange rates found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection