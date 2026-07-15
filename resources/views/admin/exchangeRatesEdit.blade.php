@extends('layouts.admin')

@section('page-title', isset($exchangeRate) ? 'Edit Exchange Rate' : 'Create Exchange Rate')

@section('page-content')
<div class="p-6">
    <div class="mb-6">
        <a href="{{ route('admin.exchange-rates.index') }}" 
           class="text-purple-400 hover:text-purple-300 transition duration-200">
            <i class="fas fa-arrow-left mr-2"></i>Back to Exchange Rates
        </a>
        <h1 class="text-2xl font-bold text-white mt-2">
            {{ isset($exchangeRate) ? 'Edit Exchange Rate' : 'Create New Exchange Rate' }}
        </h1>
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
    <div class="stat-card rounded-xl p-6 max-w-2xl">
        <form action="{{ isset($exchangeRate) ? route('admin.exchange-rates.update', $exchangeRate->id) : route('admin.exchange-rates.store') }}" 
              method="POST">
            @csrf
            @if(isset($exchangeRate))
                @method('PUT')
            @endif

            @if($errors->any())
                <div class="bg-red-600 text-white p-4 rounded-lg mb-6">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- From Currency -->
                <div>
                    <label for="from_currency" class="block text-sm font-medium text-gray-300 mb-2">
                        From Currency *
                    </label>
                    <input type="text" 
                           name="from_currency" 
                           id="from_currency"
                           value="{{ old('from_currency', $exchangeRate->from_currency ?? '') }}"
                           class="w-full bg-card-dark border border-purple-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           placeholder="from currency e.g. USD"
                           maxlength="3"
                           required>
                </div>

                <!-- To Currency -->
                <div>
                    <label for="to_currency" class="block text-sm font-medium text-gray-300 mb-2">
                        To Currency *
                    </label>
                    <input type="text" 
                           name="to_currency" 
                           id="to_currency"
                           value="{{ old('to_currency', $exchangeRate->to_currency ?? '') }}"
                           class="w-full bg-card-dark border border-purple-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           placeholder="to currency e.g. EUR"
                           maxlength="3"
                           required>
                </div>

                <!-- Exchange Rate -->
                <div class="md:col-span-2">
                    <label for="rate" class="block text-sm font-medium text-gray-300 mb-2">
                        Exchange Rate *
                    </label>
                    <input type="number" 
                           name="rate" 
                           id="rate"
                           step="0.000001"
                           min="0.000001"
                           value="{{ old('rate', $exchangeRate->rate ?? '') }}"
                           class="w-full bg-card-dark border border-purple-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           placeholder="0.000000"
                           required>
                </div>
            </div>

            <div class="mt-8">
                <button type="submit" 
                        class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg transition duration-200 font-semibold">
                    {{ isset($exchangeRate) ? 'Update Exchange Rate' : 'Create Exchange Rate' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection