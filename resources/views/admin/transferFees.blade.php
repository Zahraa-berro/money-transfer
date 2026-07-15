@extends('layouts.admin')

@section('page-title', 'Transfer Fees Management')

@section('page-content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Transfer Fees</h1>
        <p class="text-gray-400 mt-2">Manage fees for different transfer methods</p>
    </div>

    @if(session('success'))
        <div class="bg-green-600 text-white p-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="stat-card rounded-xl p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @foreach($fees as $fee)
            <div class="bg-card-dark rounded-xl p-6 border border-purple-800">
                <form action="{{ route('admin.transfer-fees.update', $fee->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-semibold text-white capitalize">
                            {{ $fee->transfer_type }} Transfer
                        </h3>
                        <div class="p-2 bg-purple-600/30 rounded-full">
                            @if($fee->transfer_type == 'wallet')
                                <i class="fas fa-wallet text-purple-400 text-lg"></i>
                            @elseif($fee->transfer_type == 'agent')
                                <i class="fas fa-user-tie text-purple-400 text-lg"></i>
                            @else
                                <i class="fas fa-university text-purple-400 text-lg"></i>
                            @endif
                        </div>
                    </div>

                    <!-- Fixed Fee -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            Fixed Fee ($)
                        </label>
                        <input type="number" 
                               name="fixed_fee" 
                               value="{{ old('fixed_fee', $fee->fixed_fee) }}"
                               step="0.01"
                               min="0"
                               class="w-full bg-primary-dark border border-purple-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                               required>
                    </div>

                    <!-- Percentage Fee -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            Percentage Fee (%)
                        </label>
                        <input type="number" 
                               name="percentage_fee" 
                               value="{{ old('percentage_fee', $fee->percentage_fee) }}"
                               step="0.01"
                               min="0"
                               max="100"
                               class="w-full bg-primary-dark border border-purple-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                               required>
                    </div>

                    <!-- Examples -->
                    <div class="bg-primary-dark rounded-lg p-4 mb-4">
                        <h4 class="text-sm font-medium text-gray-300 mb-2">Fee Examples:</h4>
                        <div class="text-xs text-gray-400 space-y-1">
                            <div>$100 transfer → Fee: ${{ number_format($fee->fixed_fee + (100 * $fee->percentage_fee / 100), 2) }}</div>
                            <div>$500 transfer → Fee: ${{ number_format($fee->fixed_fee + (500 * $fee->percentage_fee / 100), 2) }}</div>
                            <div>$1000 transfer → Fee: ${{ number_format($fee->fixed_fee + (1000 * $fee->percentage_fee / 100), 2) }}</div>
                        </div>
                    </div>

                    <button type="submit" 
                            class="w-full bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-lg transition duration-200 font-semibold">
                        Update {{ ucfirst($fee->transfer_type) }} Fees
                    </button>
                </form>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection