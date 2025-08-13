@extends('layouts.admin')

@section('title', 'Dashboard - CinemaHub Admin')
@section('page-title', 'Dashboard')

@section('content')
<div class="p-6">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-8 text-white mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">Welcome back, {{ session('admin_user')['name'] ?? 'Admin' }}!</h1>
                <p class="text-blue-100">Here's what's happening with your movie platform today.</p>
            </div>
            <div class="hidden md:block">
                <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fas fa-chart-line text-white text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Movies -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Movies</p>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($stats['total_movies']) }}</p>
                    <p class="text-sm text-green-600 mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>+{{ $stats['new_movies_today'] }} today
                    </p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-film text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Downloads -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Downloads</p>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($stats['total_downloads']) }}</p>
                    <p class="text-sm text-green-600 mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>+{{ number_format($stats['downloads_today']) }} today
                    </p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-download text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Active Users -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Active Users</p>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($stats['active_users']) }}</p>
                    <p class="text-sm text-green-600 mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>+{{ number_format($stats['new_users_today']) }} today
                    </p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Server Uptime -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Server Uptime</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['server_uptime'] }}</p>
                    <p class="text-sm text-green-600 mt-1">
                        <i class="fas fa-check-circle mr-1"></i>Excellent
                    </p>
                </div>
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-server text-emerald-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Downloads Chart -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Downloads Analytics</h3>
            <div class="w-full overflow-x-auto">
                <div style="width: 500px; height: 300px; min-width: 500px;">
                    <canvas id="downloadsChart" width="500" height="300"></canvas>
                </div>
            </div>
            <p class="text-sm text-gray-500 mt-4">*Fixed dimensions for desktop viewing - scroll horizontally on smaller screens</p>
        </div>

        <!-- Popular Movies Chart -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Top Downloaded Movies</h3>
            <div class="w-full overflow-x-auto">
                <div style="width: 500px; height: 300px; min-width: 500px;">
                    <canvas id="moviesChart" width="500" height="300"></canvas>
                </div>
            </div>
            <p class="text-sm text-gray-500 mt-4">*Fixed dimensions for desktop viewing - scroll horizontally on smaller screens</p>
        </div>
    </div>

    <!-- Data Tables Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Movies -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Recent Movies</h3>
                <a href="{{ route('admin.movies') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">View All</a>
            </div>
            <div class="space-y-4">
                @foreach($recentMovies as $movie)
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-film text-white"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $movie['title'] }}</p>
                            <p class="text-sm text-gray-500">{{ $movie['uploaded'] }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-gray-800">{{ number_format($movie['downloads']) }}</p>
                        <p class="text-sm text-gray-500">downloads</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Top Downloads -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Top Downloads</h3>
                <a href="{{ route('admin.downloads') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">View All</a>
            </div>
            <div class="space-y-4">
                @foreach($topDownloads as $index => $download)
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                    <div class="flex items-center space-x-4">
                        <div class="w-8 h-8 bg-gradient-to-r from-amber-500 to-red-600 rounded-full flex items-center justify-center">
                            <span class="text-white font-bold text-sm">{{ $index + 1 }}</span>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $download['title'] }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-gray-800">{{ number_format($download['downloads']) }}</p>
                        <p class="text-sm text-gray-500">downloads</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.movies.create') }}" class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white p-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl text-center">
                <i class="fas fa-plus mb-2 text-2xl block"></i>
                Add New Movie
            </a>
            <a href="{{ route('admin.users') }}" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white p-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl text-center">
                <i class="fas fa-users mb-2 text-2xl block"></i>
                Manage Users
            </a>
            <a href="{{ route('admin.analytics') }}" class="bg-gradient-to-r from-amber-500 to-red-600 hover:from-amber-600 hover:to-red-700 text-white p-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl text-center">
                <i class="fas fa-chart-bar mb-2 text-2xl block"></i>
                View Analytics
            </a>
            <a href="{{ route('admin.settings') }}" class="bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white p-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl text-center">
                <i class="fas fa-cog mb-2 text-2xl block"></i>
                Settings
            </a>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Downloads Chart
    const downloadsCtx = document.getElementById('downloadsChart').getContext('2d');
    new Chart(downloadsCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
            datasets: [{
                label: 'Downloads',
                data: [12000, 15000, 18000, 16000, 22000, 25000, 28000],
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: false,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Movies Chart
    const moviesCtx = document.getElementById('moviesChart').getContext('2d');
    new Chart(moviesCtx, {
        type: 'doughnut',
        data: {
            labels: ['Action', 'Drama', 'Comedy', 'Thriller', 'Sci-Fi'],
            datasets: [{
                data: [35, 25, 20, 12, 8],
                backgroundColor: [
                    'rgb(239, 68, 68)',
                    'rgb(59, 130, 246)',
                    'rgb(34, 197, 94)',
                    'rgb(168, 85, 247)',
                    'rgb(245, 158, 11)'
                ]
            }]
        },
        options: {
            responsive: false,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>
@endsection