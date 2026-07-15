@extends('layouts.admin')

@section('page-content')

<div class="mb-6">
    <h1 class="text-3xl font-bold text-purple-300 mb-4">Platform Usage Report</h1>

    <!-- Export Button -->
    <a href="{{ route('admin.reports.platform.pdf', request()->query()) }}"
       class="px-4 py-2 bg-red-600 hover:bg-red-700 rounded-lg text-white font-semibold inline-block mb-6">
        Export Platform Usage PDF
    </a>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        <div class="p-5 bg-card-dark rounded-xl shadow-lg">
            <p class="text-gray-300 text-sm">Total Users</p>
            <h2 class="text-2xl font-bold text-white">{{ $totalUsers }}</h2>
        </div>

        <div class="p-5 bg-card-dark rounded-xl shadow-lg">
            <p class="text-gray-300 text-sm">Active Users (Last 30 Days)</p>
            <h2 class="text-2xl font-bold text-green-400">{{ $activeUsers }}</h2>
        </div>

        <div class="p-5 bg-card-dark rounded-xl shadow-lg">
            <p class="text-gray-300 text-sm">Total Transfers</p>
            <h2 class="text-2xl font-bold text-purple-300">{{ $totalTransfers }}</h2>
        </div>

      
    </div>
</div>

<!-- Recent Signups -->
<div class="mt-10">
    <h3 class="text-2xl font-semibold text-purple-200 mb-3">Recent Signups (Last 7 Days)</h3>

    <table class="min-w-full bg-card-dark text-white rounded-xl overflow-hidden">
        <thead>
            <tr class="bg-purple-800 text-left text-gray-200 text-sm">
                <th class="py-3 px-4">Date</th>
                <th class="py-3 px-4">Signups</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($recentSignups as $day)
                <tr class="border-b border-purple-700 hover:bg-purple-900">
                    <td class="py-3 px-4">{{ $day->date }}</td>
                    <td class="py-3 px-4">{{ $day->total }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
