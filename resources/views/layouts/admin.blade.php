<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page-title', 'Money Transfer App')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #17073b;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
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
            position: relative;
        }
        .active-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 60%;
            background-color: #7c3aed;
            border-radius: 0 4px 4px 0;
        }
        .chart-container {
            position: relative;
            width: 100%;
            height: 320px;
        }
        .chart-grid {
            background: 
                linear-gradient(to bottom, transparent 95%, #3e1b76 95%) 0 0 / 100% 20%,
                linear-gradient(to right, transparent 95%, #3e1b76 95%) 0 0 / 10% 100%;
            background-repeat: repeat;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1;
        }
        .chart-y-axis-labels {
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: flex-end;
            padding-right: 8px;
            pointer-events: none;
            z-index: 2;
            width: 50px;
        }
        .chart-x-axis-labels {
            position: absolute;
            bottom: -25px;
            left: 50px;
            right: 0;
            display: grid;
            grid-template-columns: repeat(10, 1fr);
            justify-items: center;
        }
        
        /* Mobile sidebar */
        .mobile-sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
        }
        .mobile-sidebar.active {
            transform: translateX(0);
        }
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 40;
        }
        .sidebar-overlay.active {
            display: block;
        }
        
        /* Smooth transitions */
        .transition-all {
            transition: all 0.3s ease;
        }
        
        /* Fix for flex children */
        .flex-1 {
            flex: 1 1 0%;
        }
        
        /* Better scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #1f0a4d;
        }
        ::-webkit-scrollbar-thumb {
            background: #3e1b76;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #7c3aed;
        }
    </style>
    
    @yield('extra-css')
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-dark': '#17073b',
                        'sidebar-dark': '#1f0a4d',
                        'card-dark': '#2e0d65',
                        'accent-green': '#10b981',
                        'accent-red': '#ef4444',
                        'accent-purple': '#7c3aed',
                    }
                }
            }
        }
    </script>
    
    @yield('extra-head-scripts')
</head>
<body class="text-white">

    <!-- Mobile Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="flex h-screen overflow-hidden">
        <!-- Desktop Sidebar -->
        <div class="sidebar w-64 p-4 flex flex-col justify-between fixed h-full z-30 hidden lg:flex rounded-r-xl">
            <div class="flex-1 overflow-y-auto">
                <!-- Logo -->
                <div class="text-2xl font-extrabold mb-8 flex items-center p-2">
                    <svg class="w-8 h-8 mr-2 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.5m-11 5h11"></path>
                    </svg>
                    <span class="text-purple-200">Money</span> <span class="text-purple-400 ml-1">Transfer</span>
                </div>

                <!-- Navigation -->
                <nav class="space-y-1">
                    <!-- Dashboard Link -->
                    <a href="{{ route('admin.dashboard') }}" 
                    class="flex items-center p-3 rounded-xl transition-all duration-200 {{ request()->is('admin/dashboard') || request()->is('admin') ? 'active-link text-purple-200 font-semibold' : 'hover:bg-card-dark text-gray-300' }}">
                        <i class="fas fa-home w-5 mr-3 text-center"></i>
                        Dashboard
                    </a>

                    <!-- Agents Link -->
                    <a href="{{ route('admin.agents') }}" 
                    class="flex items-center p-3 rounded-xl transition-all duration-200 {{ request()->is('admin/agents*') ? 'active-link text-purple-200 font-semibold' : 'hover:bg-card-dark text-gray-300' }}">
                        <i class="fas fa-user-friends w-5 mr-3 text-center"></i>
                        Agents
                    </a>

                    <!-- Users Link -->
                    <a href="{{ route('admin.users.list') }}" 
                    class="flex items-center p-3 rounded-xl transition-all duration-200 {{ request()->is('admin/users*') ? 'active-link text-purple-200 font-semibold' : 'hover:bg-card-dark text-gray-300' }}">
                        <i class="fas fa-handshake w-5 mr-3 text-center"></i>
                        Users
                    </a>

                    <!-- Transactions Link -->
                    <a href="{{ route('admin.transfers.index') }}" 
                    class="flex items-center p-3 rounded-xl transition-all duration-200 {{ request()->is('admin/transfers*') ? 'active-link text-purple-200 font-semibold' : 'hover:bg-card-dark text-gray-300' }}">
                        <i class="fas fa-exchange-alt w-5 mr-3 text-center"></i>
                        Transactions
                    </a>

                    <div class="border-t border-purple-800 my-4"></div>

                    <!-- Exchange Rates Link -->
                    <a href="{{ route('admin.exchange-rates.index') }}" 
                    class="flex items-center p-3 rounded-xl transition-all duration-200 {{ request()->is('admin/exchange-rates*') ? 'active-link text-purple-200 font-semibold' : 'hover:bg-card-dark text-gray-300' }}">
                        <i class="fas fa-dollar-sign w-5 mr-3 text-center"></i>
                        Exchange Rates
                    </a>

                    <!-- Transfer Fees Link -->
                    <a href="{{ route('admin.transfer-fees.index') }}" 
                    class="flex items-center p-3 rounded-xl transition-all duration-200 {{ request()->is('admin/transfer-fees*') ? 'active-link text-purple-200 font-semibold' : 'hover:bg-card-dark text-gray-300' }}">
                        <i class="fas fa-piggy-bank w-5 mr-3 text-center"></i>
                        Transfer Fees
                    </a>
                </nav>

                <!-- Reports Section -->
                <div class="border-t border-purple-800 my-4"></div>
                <p class="text-gray-400 text-xs uppercase tracking-wider mb-2 ml-2">Reports</p>
                
                <nav class="space-y-1">
                    <!-- Platform Usage -->
                    <a href="{{ route('admin.reports.platform') }}" 
                    class="flex items-center p-3 rounded-xl transition-all duration-200 {{ request()->is('admin/reports/platform-usage') ? 'active-link text-purple-200 font-semibold' : 'hover:bg-card-dark text-gray-300' }}">
                        <i class="fas fa-chart-pie w-5 mr-3 text-center"></i>
                        Platform Usage
                    </a>

                    <!-- Agent Requests -->
                    <a href="{{ route('admin.reports.agent_requests') }}" 
                    class="flex items-center p-3 rounded-xl transition-all duration-200 {{ request()->is('admin/reports/agent-requests') ? 'active-link text-purple-200 font-semibold' : 'hover:bg-card-dark text-gray-300' }}">
                        <i class="fas fa-users-cog w-5 mr-3 text-center"></i>
                        Agent Requests
                    </a>

                    <!-- User Feedback -->
                    <a href="{{ route('admin.reports.feedback') }}" 
                    class="flex items-center p-3 rounded-xl transition-all duration-200 {{ request()->is('admin/reports/feedback') ? 'active-link text-purple-200 font-semibold' : 'hover:bg-card-dark text-gray-300' }}">
                        <i class="fas fa-comment-dots w-5 mr-3 text-center"></i>
                        User Feedback
                    </a>
                </nav>

                <div class="border-t border-purple-800 my-4"></div>
                
                <nav class="space-y-1">
                    <!-- Fraud Prevention Link -->
                    @if(auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('admin.fraud-detection.index') }}" 
                    class="flex items-center p-3 rounded-xl transition-all duration-200 {{ request()->is('admin/fraud-detection*') ? 'active-link text-purple-200 font-semibold' : 'hover:bg-card-dark text-gray-300' }}">
                        <i class="fas fa-shield-alt w-5 mr-3 text-center"></i>
                        Fraud Prevention
                    </a>
                    @endif

                </nav>
            </div>

            <!-- Logout Button -->
            <div class="mt-auto pt-4 border-t border-purple-800">
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="flex items-center justify-center w-full p-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-semibold transition-all duration-200">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Mobile Sidebar -->
        <div class="mobile-sidebar sidebar w-64 p-4 flex flex-col justify-between fixed h-full z-50 lg:hidden">
            <div class="flex-1 overflow-y-auto">
                <!-- Logo -->
                <div class="text-2xl font-extrabold mb-8 flex items-center p-2">
                    <svg class="w-8 h-8 mr-2 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.5m-11 5h11"></path>
                    </svg>
                    <span class="text-purple-200">Money</span> <span class="text-purple-400 ml-1">Transfer</span>
                </div>

                <!-- Navigation (same as desktop) -->
                <nav class="space-y-1">
                    <!-- Add mobile navigation items (same as desktop sidebar) -->
                    <!-- ... navigation links ... -->
                </nav>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 lg:ml-64 overflow-y-auto main-content-bg">
            <!-- Header -->
            <header class="p-4 flex justify-between items-center border-b border-purple-800 sticky top-0 z-20 bg-primary-dark shadow-lg">
                <div class="flex items-center space-x-4">
                    <!-- Mobile Menu Button -->
                    <button class="lg:hidden text-purple-300 focus:outline-none" id="mobileMenuButton">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    
                    <!-- Breadcrumb or Page Title -->
                    <h1 class="text-lg font-semibold text-gray-200">
                        @hasSection('page-heading')
                            @yield('page-heading')
                        @else
                            Dashboard
                        @endif
                    </h1>
                </div>

                <!-- User Profile -->
                <div class="flex items-center space-x-3">
                    <div class="hidden sm:block text-right leading-tight mr-4">
                        <div class="font-semibold text-sm text-gray-200">
                            {{ Auth::check() ? Auth::user()->name : 'ADMIN' }}
                        </div>
                        <div class="text-xs text-green-400">Active</div>
                    </div>
                    @if(Auth::check())
                    <a href="{{ route('admin.profile', Auth::user()->id) }}" class="hover:opacity-80 transition-opacity">
                        <img src="https://placehold.co/40x40/7c3aed/ffffff?text={{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}" 
                             alt="Admin Profile" 
                             class="rounded-full w-10 h-10 object-cover border-2 border-purple-400">
                    </a>
                    @endif
                </div>
            </header>

            <!-- Dashboard Content -->
            <main class="p-4 md:p-6 lg:p-8">
                @yield('page-content')
            </main>
        </div>
    </div>

    <script>
        // Mobile sidebar toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobileMenuButton');
            const mobileSidebar = document.querySelector('.mobile-sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            
            if (mobileMenuButton && mobileSidebar && sidebarOverlay) {
                // Open sidebar
                mobileMenuButton.addEventListener('click', function() {
                    mobileSidebar.classList.add('active');
                    sidebarOverlay.classList.add('active');
                    document.body.style.overflow = 'hidden';
                });
                
                // Close sidebar
                function closeSidebar() {
                    mobileSidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                    document.body.style.overflow = '';
                }
                
                // Close on overlay click
                sidebarOverlay.addEventListener('click', closeSidebar);
                
                // Close on escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        closeSidebar();
                    }
                });
            }
            
            // Add active state to current page links
            document.querySelectorAll('nav a').forEach(link => {
                if (link.href === window.location.href) {
                    link.classList.add('active-link', 'text-purple-200', 'font-semibold');
                    link.classList.remove('hover:bg-card-dark', 'text-gray-300');
                }
            });
        });
    </script>

    @yield('extra-js')
</body>
</html>