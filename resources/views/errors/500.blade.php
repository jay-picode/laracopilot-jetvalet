@extends('layouts.app')

@section('title', '500 - Server Error')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-red-900 via-gray-900 to-gray-800 flex items-center justify-center px-4">
    <div class="text-center max-w-2xl mx-auto">
        <!-- 500 Icon -->
        <div class="mb-8">
            <div class="w-32 h-32 bg-gradient-to-r from-red-500 to-orange-600 rounded-full flex items-center justify-center mx-auto mb-6 animate-bounce">
                <i class="fas fa-exclamation-triangle text-white text-6xl"></i>
            </div>
        </div>

        <!-- Error Content -->
        <h1 class="text-6xl md:text-8xl font-bold text-red-400 mb-4">500</h1>
        <h2 class="text-3xl md:text-4xl font-semibold text-white mb-6">Server Error</h2>
        <p class="text-lg text-gray-300 mb-8 leading-relaxed">
            Our servers are having some technical difficulties. We're working hard to fix this issue. 
            Please try again in a few moments.
        </p>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center mb-8">
            <button onclick="location.reload()" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-red-500 to-orange-600 hover:from-red-600 hover:to-orange-700 text-white rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                <i class="fas fa-redo mr-3"></i>
                Try Again
            </button>
            <a href="/" class="inline-flex items-center px-8 py-4 bg-white/10 border border-white/20 hover:bg-white/20 text-white rounded-xl font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                <i class="fas fa-home mr-3"></i>
                Go Home
            </a>
        </div>

        <!-- Contact Support -->
        <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10">
            <h3 class="text-lg font-semibold text-white mb-2">Need immediate help?</h3>
            <p class="text-gray-300 mb-4">Contact our technical support team if this problem persists.</p>
            <a href="mailto:support@cinemahub.com" class="text-amber-400 hover:text-amber-300 font-medium">support@cinemahub.com</a>
        </div>
    </div>
</div>
@endsection