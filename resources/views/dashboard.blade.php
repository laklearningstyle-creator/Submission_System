@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 p-8">
    
    <!-- Welcome Section -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            Welcome back, {{ Auth::user()->name ?? 'User' }}! 👋
        </h1>
        <p class="text-gray-500 mt-2">Here's what's happening with your learning journey today.</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Courses Card -->
        <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <span class="text-3xl font-bold text-gray-800 group-hover:text-blue-600 transition-colors">12</span>
                </div>
                <h3 class="text-gray-600 font-semibold text-lg mb-1">Active Courses</h3>
                <p class="text-sm text-gray-400">2 new this week</p>
                <div class="mt-4 w-full bg-gray-100 rounded-full h-2">
                    <div class="bg-gradient-to-r from-blue-400 to-blue-600 h-2 rounded-full" style="width: 75%"></div>
                </div>
            </div>
        </div>

        <!-- Assignments Card -->
        <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-green-400 to-emerald-600 rounded-xl shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                    <span class="text-3xl font-bold text-gray-800 group-hover:text-green-600 transition-colors">8</span>
                </div>
                <h3 class="text-gray-600 font-semibold text-lg mb-1">Assignments</h3>
                <p class="text-sm text-gray-400">3 due this week</p>
                <div class="mt-4 w-full bg-gray-100 rounded-full h-2">
                    <div class="bg-gradient-to-r from-green-400 to-emerald-600 h-2 rounded-full" style="width: 60%"></div>
                </div>
            </div>
        </div>
        <!-- Submissions Card -->
        <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-purple-400 to-purple-600 rounded-xl shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="text-3xl font-bold text-gray-800 group-hover:text-purple-600 transition-colors">24</span>
                </div>
                <h3 class="text-gray-600 font-semibold text-lg mb-1">Submissions</h3>
                <p class="text-sm text-gray-400">92% completion rate</p>
                <div class="mt-4 w-full bg-gray-100 rounded-full h-2">
                    <div class="bg-gradient-to-r from-purple-400 to-purple-600 h-2 rounded-full" style="width: 92%"></div>
                </div>
            </div>
        </div>

        <!-- Reports Card -->
        <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-orange-400 to-red-600 rounded-xl shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <span class="text-3xl font-bold text-gray-800 group-hover:text-orange-600 transition-colors">6</span>
                </div>
                <h3 class="text-gray-600 font-semibold text-lg mb-1">Reports</h3>
                <p class="text-sm text-gray-400">Last updated 2h ago</p>
                <div class="mt-4 w-full bg-gray-100 rounded-full h-2">
                    <div class="bg-gradient-to-r from-orange-400 to-red-600 h-2 rounded-full" style="width: 85%"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- Recent Activity Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Courses -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Recent Courses</h2>
            <div class="space-y-4">
                <div class="flex items-center p-3 bg-gradient-to-r from-blue-50 to-transparent rounded-lg hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                        <span class="text-blue-600 font-bold">WD</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-700">Web Development</h3>
                        <p class="text-sm text-gray-500">Progress: 75%</p>
                    </div>
                    <span class="text-blue-600 font-semibold">→</span>
                </div>
                <div class="flex items-center p-3 bg-gradient-to-r from-green-50 to-transparent rounded-lg hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                        <span class="text-green-600 font-bold">DS</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-700">Data Science</h3>
                        <p class="text-sm text-gray-500">Progress: 45%</p>
                    </div>
                    <span class="text-green-600 font-semibold">→</span>
                </div>
            </div>
        </div>

        <!-- Upcoming Deadlines -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Upcoming Deadlines</h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-red-50 to-transparent rounded-lg">
                    <div>
                        <h3 class="font-semibold text-gray-700">React Project</h3>
                        <p class="text-sm text-gray-500">Web Development</p>
                    </div>
                    <span class="text-red-600 font-semibold text-sm">Due in 2 days</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-yellow-50 to-transparent rounded-lg">
                    <div>
                        <h3 class="font-semibold text-gray-700">Data Analysis Report</h3>
                        <p class="text-sm text-gray-500">Data Science</p>
                    </div>
                    <span class="text-yellow-600 font-semibold text-sm">Due in 5 days</span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection