<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Agent Panel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #17073b;
        }
        .sidebar {
            background-color: #1f0a4d;
        }
        .main-content-bg {
            background-color: #17073b;
        }
        .stat-card {
            background-color: #2e0d65;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        }
        .active-link {
            background-color: #3e1b76;
        }
        .status-pending { color: #f59e0b; }
        .status-completed { color: #10b981; }
        .status-cancelled { color: #ef4444; }
    </style>
</head>
<body class="text-white">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="sidebar w-64 p-4 flex flex-col justify-between fixed h-full z-10 hidden lg:flex rounded-r-xl">
            <div>
                <div class="text-2xl font-extrabold mb-8 flex items-center p-2">
                    <svg class="w-8 h-8 mr-2 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="text-purple-200">Money</span>
                    <span class="text-purple-400 ml-1">Transfer</span>
                </div>

                <nav>
                    {{-- Dashboard --}}
                    <a href="{{ route('agent.dashboard') }}"
                       class="flex items-center p-3 mb-2 rounded-xl
                              {{ request()->routeIs('agent.dashboard') ? 'active-link text-purple-200 font-semibold' : 'hover:bg-card-dark text-gray-300' }}">
                        <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                        Dashboard
                    </a>

                    {{-- Transfers (list + search results) --}}
                    <a href="{{ route('agent.transfers') }}"
                       class="flex items-center p-3 mb-2 rounded-xl
                              {{ request()->routeIs('agent.transfers', 'agent.search-transfers') ? 'active-link text-purple-200 font-semibold' : 'hover:bg-card-dark text-gray-300' }}">
                        <i class="fas fa-exchange-alt w-5 mr-3"></i>
                        Transactions
                    </a>

                    <!-- {{-- Commissions --}}
                    <a href="#"
                       class="flex items-center p-3 mb-2 rounded-xl
                              {{ request()->routeIs('agent.commissions') ? 'active-link text-purple-200 font-semibold' : 'hover:bg-card-dark text-gray-300' }}">
                        <i class="fas fa-money-bill-wave w-5 mr-3"></i>
                        Commissions
                    </a> -->
                    {{-- My Location --}}
                    <a href="{{ route('agent.location') }}"
                    class="flex items-center p-3 mb-2 rounded-xl
                            {{ request()->routeIs('agent.location') ? 'active-link text-purple-200 font-semibold' : 'hover:bg-card-dark text-gray-300' }}">
                        <i class="fas fa-map-marker-alt w-5 mr-3"></i>
                        My Location
                    </a>
                    {{-- Working Hours --}}
                    <a href="{{ route('agent.working-hours') }}"
                    class="flex items-center p-3 mb-2 rounded-xl
                            {{ request()->routeIs('agent.working-hours') ? 'active-link text-purple-200 font-semibold' : 'hover:bg-card-dark text-gray-300' }}">
                        <i class="fas fa-clock w-5 mr-3"></i>
                        Working Hours
                    </a>
                    {{-- Settings --}}
                    <a href="{{ route('agent.settings') }}"
                    class="flex items-center p-3 mb-2 rounded-xl
                            {{ request()->routeIs('agent.settings') ? 'active-link text-purple-200 font-semibold' : 'hover:bg-card-dark text-gray-300' }}">
                        <i class="fas fa-cog w-5 mr-3"></i>
                        Settings
                    </a>
                </nav>
            </div>
                <!-- Footer -->
           <div class="logout">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">➜] &nbsp;  Logout</button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 lg:ml-64 overflow-y-auto main-content-bg pb-10">
            <!-- Header -->
            <header class="p-4 flex justify-between items-center border-b border-purple-800 sticky top-0 z-20 bg-primary-dark shadow-lg">
                <div class="flex items-center space-x-4">
                    <button class="lg:hidden text-purple-300">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h1 class="text-xl font-semibold">
                        @yield('header', 'Agent Panel')
                    </h1>
                </div>
                <div class="flex items-center space-x-3">
                    <img src="https://placehold.co/40x40/7c3aed/ffffff?text=A"
                         alt="Agent"
                         class="rounded-full w-10 h-10 object-cover border-2 border-purple-400">
                </div>
            </header>

            <!-- Page Body -->
            <div class="p-6">
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
