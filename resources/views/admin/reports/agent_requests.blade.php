@extends('layouts.admin')

@section('page-content')

<h1 class="text-3xl font-bold mb-6 text-purple-200">Agent Requests Report</h1>

<!-- PDF EXPORT BUTTON -->
<a href="{{ route('admin.reports.agent_requests.pdf', request()->query()) }}"
   class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg text-white mb-6 inline-block shadow">
    Export Agent Requests PDF
</a>

<!-- FILTER BOX -->
<div class="bg-card-dark p-6 rounded-xl shadow mb-8">

    <form method="GET" action="{{ route('admin.reports.agent_requests') }}"
          class="grid grid-cols-1 md:grid-cols-4 gap-4">

        <!-- QUICK FILTER -->
        <div>
            <label class="block text-sm text-gray-300 mb-1">Quick Filter:</label>
            <select name="filter"
                    class="w-full bg-primary-dark border border-purple-700 text-white rounded-lg p-2">
                <option value="">-- None --</option>
                <option value="7_days"  {{ request('filter') == '7_days' ? 'selected' : '' }}>Last 7 Days</option>
                <option value="1_month" {{ request('filter') == '1_month' ? 'selected' : '' }}>Last 1 Month</option>
                <option value="3_months" {{ request('filter') == '3_months' ? 'selected' : '' }}>Last 3 Months</option>
            </select>
        </div>

        <!-- FROM -->
        <div>
            <label class="block text-sm text-gray-300 mb-1">From:</label>
            <input type="date" name="from" value="{{ request('from') }}"
                   class="w-full bg-primary-dark border border-purple-700 text-white rounded-lg p-2">
        </div>

        <!-- TO -->
        <div>
            <label class="block text-sm text-gray-300 mb-1">To:</label>
            <input type="date" name="to" value="{{ request('to') }}"
                   class="w-full bg-primary-dark border border-purple-700 text-white rounded-lg p-2">
        </div>

        <!-- APPLY BUTTON -->
        <div class="flex items-end">
            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold">
                Apply
            </button>
        </div>

    </form>

</div>

<!-- TABLE -->
<div class="bg-card-dark p-6 rounded-xl shadow">

    <table class="w-full border-collapse text-left">
        <thead>
            <tr class="border-b border-purple-800 text-purple-300 text-sm">
                <th class="p-3">ID</th>
                <th class="p-3">User</th>
                <th class="p-3">Store Name</th>
                <th class="p-3">Status</th>
                <th class="p-3">Created At</th>
            </tr>
        </thead>

        <tbody class="text-gray-200">

            @forelse($agentRequests as $req)
                <tr class="border-b border-purple-900 hover:bg-primary-dark/40 transition">
                    <td class="p-3">{{ $req->id }}</td>
                    <td class="p-3">{{ $req->user->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ $req->store_name ?? '-' }}</td>
                    <td class="p-3">{{ ucfirst($req->status) }}</td>
                    <td class="p-3">{{ $req->created_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-400">
                        No agent requests found for this period.
                    </td>
                </tr>
            @endforelse

        </tbody>
    </table>

</div>

@endsection
