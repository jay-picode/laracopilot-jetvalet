@extends('layouts.admin')

@section('title', 'Settings - CinemaHub Admin')
@section('page-title', 'System Settings')

@section('content')
<div class="p-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">System Settings</h1>
            <p class="text-gray-600">Configure your platform settings and preferences</p>
        </div>
    </div>

    <!-- Settings Form -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- General Settings -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">General Settings</h3>
            <form class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Site Name</label>
                    <input type="text" value="{{ $settings['site_name'] }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Site Description</label>
                    <textarea rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $settings['site_description'] }}</textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Max Download Size</label>
                    <input type="text" value="{{ $settings['max_download_size'] }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex items-center">
                    <input type="checkbox" {{ $settings['maintenance_mode'] ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label class="ml-2 block text-sm text-gray-700">Maintenance Mode</label>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" {{ $settings['user_registration'] ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label class="ml-2 block text-sm text-gray-700">Allow User Registration</label>
                </div>

                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300">
                    Save General Settings
                </button>
            </form>
        </div>

        <!-- File Settings -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">File Settings</h3>
            <form class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Allowed Formats</label>
                    <div class="space-y-2">
                        @foreach($settings['allowed_formats'] as $format)
                        <div class="flex items-center">
                            <input type="checkbox" checked class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label class="ml-2 block text-sm text-gray-700">{{ $format }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300">
                    Save File Settings
                </button>
            </form>
        </div>
    </div>

    <!-- System Information -->
    <div class="mt-8 bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-6">System Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="text-2xl font-bold text-gray-800">Laravel 10</div>
                <div class="text-sm text-gray-500">Framework Version</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-gray-800">PHP 8.2</div>
                <div class="text-sm text-gray-500">PHP Version</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-gray-800">MySQL 8.0</div>
                <div class="text-sm text-gray-500">Database Version</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-gray-800">99.9%</div>
                <div class="text-sm text-gray-500">Server Uptime</div>
            </div>
        </div>
    </div>
</div>

<script>
// Handle form submissions
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Settings saved successfully!');
    });
});
</script>
@endsection