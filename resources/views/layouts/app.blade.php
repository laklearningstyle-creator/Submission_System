<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Assignment Submission System</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
      @theme {
        --color-clifford: #da373d;
      }
    </style>
    <style>
        /* Custom animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }

        .sidebar-link {
            animation: slideIn 0.5s ease-out forwards;
            opacity: 0;
        }

        .sidebar-link:nth-child(1) { animation-delay: 0.1s; }
        .sidebar-link:nth-child(2) { animation-delay: 0.2s; }
        .sidebar-link:nth-child(3) { animation-delay: 0.3s; }
        .sidebar-link:nth-child(4) { animation-delay: 0.4s; }
        .sidebar-link:nth-child(5) { animation-delay: 0.5s; }
        .sidebar-link:nth-child(6) { animation-delay: 0.6s; }

        .notification-badge {
            animation: pulse 2s infinite;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #1e293b;
        }

        ::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }

        /* Active link styling */
        .nav-link.active {
            background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);
            transform: translateX(8px);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-blue-50">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="w-72 bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 text-white shadow-2xl relative">
        
        {{-- Decorative gradient overlay --}}
        <div class="absolute inset-0 bg-gradient-to-b from-blue-600/10 to-purple-600/10 pointer-events-none"></div>
        
        {{-- Logo Section --}}
        <div class="relative p-8 border-b border-slate-700/50">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center shadow-lg transform hover:rotate-12 transition-transform">
                    <i class="fas fa-graduation-cap text-2xl text-white"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-blue-200 bg-clip-text text-transparent">
                        Assignment Pro
                    </h1>
                    <p class="text-xs text-slate-400 mt-1">Learning Management</p>
                </div>
            </div>
        </div>
        {{-- User Profile Section --}}
        <div class="relative px-6 py-4 border-b border-slate-700/50">
            <div class="flex items-center space-x-3">
                <div class="relative">
                    <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-emerald-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold">JD</span>
                    </div>
                    <div class="absolute -bottom-1 -right-1 w-3 h-3 bg-green-400 rounded-full border-2 border-slate-800"></div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name ?? 'John Doe' }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ Auth::user()->role ?? 'Student' }}</p>
                </div>
                <button class="text-slate-400 hover:text-white transition-colors">
                    <i class="fas fa-chevron-down text-xs"></i>
                </button>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="relative p-5 space-y-2">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4 px-4">Main Menu</p>
            
            <a href="/dashboard" class="sidebar-link nav-link {{ request()->is('dashboard') ? 'active' : '' }} flex items-center space-x-3 p-4 rounded-xl transition-all duration-300 hover:bg-gradient-to-r hover:from-blue-600/20 hover:to-transparent group">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center group-hover:bg-blue-600/20 transition-all">
                    <i class="fas fa-th-large text-lg {{ request()->is('dashboard') ? 'text-blue-400' : 'text-slate-400' }} group-hover:text-blue-400 transition-colors"></i>
                </div>
                <span class="font-medium {{ request()->is('dashboard') ? 'text-white' : 'text-slate-300' }} group-hover:text-white transition-colors">Dashboard</span>
                @if(request()->is('dashboard'))
                    <span class="ml-auto w-2 h-2 bg-blue-400 rounded-full notification-badge"></span>
                @endif
            </a>

            <a href="/courses" class="sidebar-link nav-link {{ request()->is('courses') ? 'active' : '' }} flex items-center space-x-3 p-4 rounded-xl transition-all duration-300 hover:bg-gradient-to-r hover:from-green-600/20 hover:to-transparent group">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center group-hover:bg-green-600/20 transition-all">
                    <i class="fas fa-book text-lg {{ request()->is('courses') ? 'text-green-400' : 'text-slate-400' }} group-hover:text-green-400 transition-colors"></i>
                </div>
                <span class="font-medium {{ request()->is('courses') ? 'text-white' : 'text-slate-300' }} group-hover:text-white transition-colors">Courses</span>
                <span class="ml-auto bg-green-500/20 text-green-400 text-xs font-semibold px-2 py-1 rounded-full">12</span>
            </a>

            <a href="/assignments" class="sidebar-link nav-link {{ request()->is('assignments') ? 'active' : '' }} flex items-center space-x-3 p-4 rounded-xl transition-all duration-300 hover:bg-gradient-to-r hover:from-purple-600/20 hover:to-transparent group">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center group-hover:bg-purple-600/20 transition-all">
                    <i class="fas fa-tasks text-lg {{ request()->is('assignments') ? 'text-purple-400' : 'text-slate-400' }} group-hover:text-purple-400 transition-colors"></i>
                </div>
                <span class="font-medium {{ request()->is('assignments') ? 'text-white' : 'text-slate-300' }} group-hover:text-white transition-colors">Assignments</span>
                <span class="ml-auto bg-purple-500/20 text-purple-400 text-xs font-semibold px-2 py-1 rounded-full">8</span>
            </a>
            <a href="/submissions" class="sidebar-link nav-link {{ request()->is('submissions') ? 'active' : '' }} flex items-center space-x-3 p-4 rounded-xl transition-all duration-300 hover:bg-gradient-to-r hover:from-orange-600/20 hover:to-transparent group">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center group-hover:bg-orange-600/20 transition-all">
                    <i class="fas fa-paper-plane text-lg {{ request()->is('submissions') ? 'text-orange-400' : 'text-slate-400' }} group-hover:text-orange-400 transition-colors"></i>
                </div>
                <span class="font-medium {{ request()->is('submissions') ? 'text-white' : 'text-slate-300' }} group-hover:text-white transition-colors">Submissions</span>
                <span class="ml-auto bg-orange-500/20 text-orange-400 text-xs font-semibold px-2 py-1 rounded-full">24</span>
            </a>

            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4 px-4 mt-8">Analytics</p>

            <a href="/grades" class="sidebar-link nav-link {{ request()->is('grades') ? 'active' : '' }} flex items-center space-x-3 p-4 rounded-xl transition-all duration-300 hover:bg-gradient-to-r hover:from-pink-600/20 hover:to-transparent group">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center group-hover:bg-pink-600/20 transition-all">
                    <i class="fas fa-star text-lg {{ request()->is('grades') ? 'text-pink-400' : 'text-slate-400' }} group-hover:text-pink-400 transition-colors"></i>
                </div>
                <span class="font-medium {{ request()->is('grades') ? 'text-white' : 'text-slate-300' }} group-hover:text-white transition-colors">Grades</span>
            </a>

            <a href="/reports" class="sidebar-link nav-link {{ request()->is('reports') ? 'active' : '' }} flex items-center space-x-3 p-4 rounded-xl transition-all duration-300 hover:bg-gradient-to-r hover:from-teal-600/20 hover:to-transparent group">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center group-hover:bg-teal-600/20 transition-all">
                    <i class="fas fa-chart-bar text-lg {{ request()->is('reports') ? 'text-teal-400' : 'text-slate-400' }} group-hover:text-teal-400 transition-colors"></i>
                </div>
                <span class="font-medium {{ request()->is('reports') ? 'text-white' : 'text-slate-300' }} group-hover:text-white transition-colors">Reports</span>
            </a>
        </nav>

        {{-- Sidebar Footer --}}
        <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-slate-700/50">
            <a href="/logout" class="flex items-center space-x-3 p-3 rounded-xl text-slate-400 hover:text-red-400 hover:bg-red-500/10 transition-all group">
                <i class="fas fa-sign-out-alt group-hover:translate-x-1 transition-transform"></i>
                <span class="font-medium">Logout</span>
            </a>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 overflow-y-auto">
        {{-- Top Navigation Bar --}}
        <header class="bg-white/80 backdrop-blur-lg border-b border-gray-200 sticky top-0 z-10">
            <div class="flex items-center justify-between px-8 py-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        @yield('page-title', 'Dashboard')
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">Welcome back to your learning dashboard</p>
                </div>
                
                <div class="flex items-center space-x-4">
                    {{-- Search Bar --}}
                    <div class="relative">
                        <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all w-64">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    {{-- Notifications --}}
                    <button class="relative p-2 text-gray-600 hover:text-blue-600 transition-colors">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute top-0 right-0 w-4 h-4 bg-red-500 rounded-full text-xs text-white flex items-center justify-center">3</span>
                    </button>

                    {{-- Messages --}}
                    <button class="relative p-2 text-gray-600 hover:text-blue-600 transition-colors">
                        <i class="fas fa-envelope text-xl"></i>
                        <span class="absolute top-0 right-0 w-4 h-4 bg-green-500 rounded-full text-xs text-white flex items-center justify-center">5</span>
                    </button>

                    {{-- User Menu --}}
                    <div class="flex items-center space-x-2 border-l pl-4 ml-2">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-purple-600 rounded-full flex items-center justify-center">
                            <span class="text-white font-bold text-sm">JD</span>
                        </div>
                        <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <div class="p-8">
            @yield('content')
        </div>
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Add active class highlighting with smooth transition
    document.addEventListener('DOMContentLoaded', function() {
        const currentPath = window.location.pathname;
        const navLinks = document.querySelectorAll('.nav-link');
        
        navLinks.forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
            }
        });
    });
</script>

</body>

</html>