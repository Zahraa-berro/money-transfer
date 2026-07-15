@extends('layouts.admin')

@section('page-content')

<div class="mb-6">
    <h1 class="text-3xl font-bold text-purple-200">User Feedback Report</h1>
</div>

<!-- PDF Export Button -->
<a href="{{ route('admin.reports.feedback.pdf', request()->query()) }}"
   class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg mb-6 inline-block shadow">
    Export Feedback PDF
</a>

<!-- Filter Form -->
<form method="GET" action="{{ route('admin.reports.feedback') }}"
      class="bg-card-dark p-6 rounded-xl mb-8 w-full max-w-4xl text-gray-200 shadow">

    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">

        <!-- Quick Filter -->
        <div class="col-span-2">
            <label class="block text-sm mb-1">Quick Filter:</label>
            <select name="filter"
                    class="w-full px-3 py-2 bg-primary-dark text-white border border-purple-700 rounded-lg">
                <option value="">-- None --</option>
                <option value="7_days"  {{ request('filter') == '7_days' ? 'selected' : '' }}>Last 7 Days</option>
                <option value="1_month" {{ request('filter') == '1_month' ? 'selected' : '' }}>Last 1 Month</option>
                <option value="3_months" {{ request('filter') == '3_months' ? 'selected' : '' }}>Last 3 Months</option>
            </select>
        </div>

        <!-- From -->
        <div>
            <label class="block text-sm mb-1">From:</label>
            <input type="date" name="from" value="{{ request('from') }}"
                   class="w-full px-3 py-2 bg-primary-dark text-white border border-purple-700 rounded-lg">
        </div>

        <!-- To -->
        <div>
            <label class="block text-sm mb-1">To:</label>
            <input type="date" name="to" value="{{ request('to') }}"
                   class="w-full px-3 py-2 bg-primary-dark text-white border border-purple-700 rounded-lg">
        </div>

        <!-- Submit -->
        <div class="flex items-end">
            <button type="submit"
                    class="w-full px-4 py-2 bg-purple-600 hover:bg-purple-700 rounded-lg text-white font-semibold shadow">
                Apply
            </button>
        </div>

    </div>
</form>

<!-- Feedback Table -->
<div class="bg-card-dark p-6 rounded-xl shadow overflow-x-auto">
    <table class="w-full border border-purple-800 rounded-lg overflow-hidden">
        <thead class="bg-purple-900 text-purple-200">
            <tr>
                <th class="p-3 text-left">User</th>
                <th class="p-3 text-left">Description</th>
                <th class="p-3 text-left">Rate</th>
                <th class="p-3 text-left">Created At</th>
            </tr>
        </thead>

        <tbody class="text-gray-200">
            @forelse($feedback as $f)
                <tr class="border-t border-purple-800 hover:bg-purple-800/20 transition">
                    <td class="p-3">{{ $f->user->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ $f->description }}</td>
                    <td class="p-3">{{ $f->rate ?? '-' }}/5</td>
                    <td class="p-3">{{ $f->created_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-4 text-center text-gray-400">
                        No feedback found for this period.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
