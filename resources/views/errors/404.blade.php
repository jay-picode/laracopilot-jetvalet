@extends('layouts.app')

@section('title', '404 - Movie Not Found')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 flex items-center justify-center px-4">
    <div class="text-center max-w-2xl mx-auto">
        <!-- 404 Icon -->
        <div class="mb-8">
            <div class="w-32 h-32 bg-gradient-to-r from-amber-500 to-red-600 rounded-full flex items-center justify-center mx-auto mb-6 animate-pulse">
                <i class="fas fa-film text-white text-6xl"></i>
            </div>
        </div>

        <!-- Error Content -->
        <h1 class="text-6xl md:text-8xl font-bold gradient-text mb-4">404</h1>
        <h2 class="text-3xl md:text-4xl font-semibold text-white mb-6">Movie Not Found</h2>
        <p class="text-lg text-gray-300 mb-8 leading-relaxed">
            Sorry, the movie you're looking for seems to have gone off-screen! 
            Let's get you back to the show.
        </p>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center mb-8">
            <a href="/" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-amber-500 to-red-600 hover:from-amber-600 hover:to-red-700 text-white rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                <i class="fas fa-home mr-3"></i>
                Back to Home
            </a>
            <a href="{{ route('movies.index') }}" class="inline-flex items-center px-8 py-4 bg-white/10 border border-white/20 hover:bg-white/20 text-white rounded-xl font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                <i class="fas fa-film mr-3"></i>
                Browse Movies
            </a>
        </div>

        <!-- Search Box -->
        <div class="max-w-md mx-auto">
            <form action="{{ route('movies.search') }}" method="GET" class="relative">
                <input type="text" name="q" placeholder="Search for movies..." class="w-full px-6 py-4 pl-14 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                <i class="fas fa-search absolute left-5 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
            </form>
        </div>
    </div>
</div>
@endsection