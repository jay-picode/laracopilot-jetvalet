@extends('layouts.admin')

@section('title', 'Analytics - CinemaHub Admin')
@section('page-title', 'Analytics & Reports')

@section('content')
<div class="p-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Analytics & Reports</h1>
            <p class="text-gray-600">Comprehensive insights into your platform performance</p>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-2">
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300">
                <i class="fas fa-download mr-2"></i>Export Report
            </button>
        </div>
    </div>

    <!-- Analytics Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Monthly Downloads Chart -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Monthly Downloads Trend</h3>
            <div class="w-full overflow-x-auto">
                <div style="width: 600px; height: 400px; min-width: 600px;">
                    <canvas id="monthlyChart" width="600" height="400"></canvas>
                </div>
            </div>
            <p class="text-sm text-gray-500 mt-4">*Fixed dimensions for desktop viewing - scroll horizontally on smaller screens</p>
        </div>

        <!-- Popular Genres Chart -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Popular Genres Distribution</h3>
            <div class="w-full overflow-x-auto">
                <div style="width: 600px; height: 400px; min-width: 600px;">
                    <canvas id="genresChart" width="600" height="400"></canvas>
                </div>
            </div>
            <p class="text-sm text-gray-500 mt-4">*Fixed dimensions for desktop viewing - scroll horizontally on smaller screens</p>
        </div>
    </div>

    <!-- User Activity Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Active Now</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $analytics['user_activity']['active_now'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Peak Hours</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $analytics['user_activity']['peak_hours'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Avg. Session</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $analytics['user_activity']['avg_session'] }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-stopwatch text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Bounce Rate</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $analytics['user_activity']['bounce_rate'] }}</p>
                </div>
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-chart-line text-amber-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Monthly Downloads Chart
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($analytics['monthly_downloads'])) !!},
            datasets: [{
                label: 'Downloads',
                data: {!! json_encode(array_values($analytics['monthly_downloads'])) !!},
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

    // Popular Genres Chart
    const genresCtx = document.getElementById('genresChart').getContext('2d');
    new Chart(genresCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($analytics['popular_genres'])) !!},
            datasets: [{
                data: {!! json_encode(array_values($analytics['popular_genres'])) !!},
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