@extends('layouts.app')

@section('title', 'CinemaHub - Your Ultimate Movie Destination')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-900 via-gray-800 to-black">
    <div class="absolute inset-0 bg-black/60"></div>
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1489599510025-c4d2e5c7e0ce?w=1920&h=1080&fit=crop');"></div>
    
    <div class="relative z-10 text-center text-white max-w-6xl mx-auto px-4">
        <h1 class="text-5xl md:text-7xl font-bold mb-6 gradient-text">
            Your Ultimate Movie Experience
        </h1>
        <p class="text-xl md:text-2xl mb-8 text-gray-200">
            Discover, stream, and download thousands of movies in stunning HD quality
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('movies.index') }}" class="bg-gradient-to-r from-amber-500 to-red-600 hover:from-amber-600 hover:to-red-700 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <i class="fas fa-play mr-2"></i>Browse Movies
            </a>
            <a href="{{ route('movies.search') }}" class="bg-white/20 backdrop-blur-md border border-white/30 text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/30 transition-all duration-300">
                <i class="fas fa-search mr-2"></i>Search Movies
            </a>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <i class="fas fa-chevron-down text-white text-2xl"></i>
    </div>
</section>

<!-- Featured Movies -->
<section class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">Featured Movies</h2>
            <p class="text-xl text-gray-300">Handpicked selections from our premium collection</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredMovies as $movie)
            <div class="movie-card bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl overflow-hidden shadow-2xl transition-all duration-500 hover:shadow-3xl border border-gray-700">
                <div class="relative">
                    <img src="{{ $movie['poster'] }}" alt="{{ $movie['title'] }}" class="w-full h-80 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                    <div class="absolute top-4 right-4">
                        <span class="bg-gradient-to-r from-amber-500 to-red-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            <i class="fas fa-star mr-1"></i>{{ $movie['rating'] }}
                        </span>
                    </div>
                    <div class="absolute bottom-4 left-4 right-4">
                        <h3 class="text-xl font-bold text-white mb-2">{{ $movie['title'] }}</h3>
                        <p class="text-gray-300 text-sm">{{ $movie['year'] }} • {{ $movie['duration'] }}</p>
                    </div>
                </div>
                <div class="p-6">
                    <p class="text-gray-300 text-sm mb-4 line-clamp-3">{{ $movie['description'] }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-amber-400 text-sm font-medium">{{ $movie['genre'] }}</span>
                        <div class="flex space-x-2">
                            <a href="{{ route('movies.show', $movie['id']) }}" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300">
                                <i class="fas fa-info-circle mr-1"></i>Details
                            </a>
                            <a href="{{ route('movies.download', $movie['id']) }}" class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300">
                                <i class="fas fa-download mr-1"></i>Download
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('movies.index') }}" class="bg-gradient-to-r from-amber-500 to-red-600 hover:from-amber-600 hover:to-red-700 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                <i class="fas fa-film mr-2"></i>View All Movies
            </a>
        </div>
    </div>
</section>

<!-- Latest Releases -->
<section class="py-20 bg-gradient-to-br from-gray-800 to-gray-900">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">Latest Releases</h2>
            <p class="text-xl text-gray-300">Fresh content added daily</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($latestMovies as $movie)
            <div class="movie-card bg-white/5 backdrop-blur-md rounded-2xl overflow-hidden shadow-2xl transition-all duration-500 hover:shadow-3xl border border-white/10">
                <div class="relative">
                    <img src="{{ $movie['poster'] }}" alt="{{ $movie['title'] }}" class="w-full h-80 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-gradient-to-r from-green-500 to-emerald-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            <i class="fas fa-plus mr-1"></i>NEW
                        </span>
                    </div>
                    <div class="absolute top-4 right-4">
                        <span class="bg-gradient-to-r from-amber-500 to-red-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            <i class="fas fa-star mr-1"></i>{{ $movie['rating'] }}
                        </span>
                    </div>
                    <div class="absolute bottom-4 left-4 right-4">
                        <h3 class="text-xl font-bold text-white mb-2">{{ $movie['title'] }}</h3>
                        <p class="text-gray-300 text-sm">{{ $movie['year'] }} • {{ $movie['duration'] }}</p>
                    </div>
                </div>
                <div class="p-6">
                    <p class="text-gray-300 text-sm mb-4 line-clamp-3">{{ $movie['description'] }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-amber-400 text-sm font-medium">{{ $movie['genre'] }}</span>
                        <div class="flex space-x-2">
                            <a href="{{ route('movies.show', $movie['id']) }}" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300">
                                <i class="fas fa-info-circle mr-1"></i>Details
                            </a>
                            <a href="{{ route('movies.download', $movie['id']) }}" class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300">
                                <i class="fas fa-download mr-1"></i>Download
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">Why Choose CinemaHub?</h2>
            <p class="text-xl text-gray-300">Premium features for the ultimate movie experience</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-hd-video text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-4">HD Quality</h3>
                <p class="text-gray-300">Watch and download movies in stunning 720p, 1080p, and 4K resolution</p>
            </div>

            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-download text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-4">Fast Downloads</h3>
                <p class="text-gray-300">Lightning-fast download speeds with multiple server options</p>
            </div>

            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-amber-500 to-red-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-shield-alt text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-4">Safe & Secure</h3>
                <p class="text-gray-300">Virus-free downloads with SSL encryption and secure servers</p>
            </div>

            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-clock text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-4">24/7 Access</h3>
                <p class="text-gray-300">Access your favorite movies anytime, anywhere with unlimited downloads</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-20 bg-gradient-to-r from-amber-500 to-red-600">
    <div class="max-w-4xl mx-auto text-center px-4">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Ready to Start Watching?</h2>
        <p class="text-xl text-white/90 mb-8">Join thousands of movie lovers and start your cinematic journey today</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('movies.index') }}" class="bg-white text-gray-900 px-8 py-4 rounded-xl font-bold text-lg hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <i class="fas fa-film mr-2"></i>Explore Movies
            </a>
            <a href="{{ route('movies.search') }}" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white hover:text-gray-900 transition-all duration-300">
                <i class="fas fa-search mr-2"></i>Search Now
            </a>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    // Animate cards on scroll
    $(window).scroll(function() {
        $('.movie-card').each(function() {
            var elementTop = $(this).offset().top;
            var elementBottom = elementTop + $(this).outerHeight();
            var viewportTop = $(window).scrollTop();
            var viewportBottom = viewportTop + $(window).height();

            if (elementBottom > viewportTop && elementTop < viewportBottom) {
                $(this).addClass('animate-fadeInUp');
            }
        });
    });
});
</script>
@endsection