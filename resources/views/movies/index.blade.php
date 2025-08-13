@extends('layouts.app')

@section('title', 'All Movies - CinemaHub')

@section('content')
<!-- Header Section -->
<section class="pt-24 pb-12 bg-gradient-to-br from-gray-900 via-gray-800 to-black">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold gradient-text mb-4">Movie Collection</h1>
            <p class="text-xl text-gray-300 mb-8">Discover thousands of movies in HD quality</p>
            
            <!-- Search Bar -->
            <div class="max-w-2xl mx-auto">
                <form action="{{ route('movies.search') }}" method="GET" class="relative">
                    <input type="text" name="q" placeholder="Search for movies, genres, directors..." class="w-full px-6 py-4 pl-14 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                    <i class="fas fa-search absolute left-5 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
                    <button type="submit" class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-gradient-to-r from-amber-500 to-red-600 hover:from-amber-600 hover:to-red-700 text-white px-6 py-2 rounded-lg font-semibold transition-all duration-300">
                        Search
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section class="py-8 bg-gray-800 border-b border-gray-700">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <!-- Genre Filters -->
            <div class="flex flex-wrap gap-2">
                <button class="filter-btn active bg-gradient-to-r from-amber-500 to-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300" data-filter="all">
                    All Genres
                </button>
                <button class="filter-btn bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300" data-filter="action">
                    Action
                </button>
                <button class="filter-btn bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300" data-filter="drama">
                    Drama
                </button>
                <button class="filter-btn bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300" data-filter="comedy">
                    Comedy
                </button>
                <button class="filter-btn bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300" data-filter="thriller">
                    Thriller
                </button>
                <button class="filter-btn bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300" data-filter="sci-fi">
                    Sci-Fi
                </button>
            </div>

            <!-- Sort Options -->
            <div class="flex items-center space-x-4">
                <span class="text-gray-300 text-sm">Sort by:</span>
                <select class="bg-gray-700 text-white px-4 py-2 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="newest">Newest First</option>
                    <option value="oldest">Oldest First</option>
                    <option value="rating">Highest Rated</option>
                    <option value="title">Title A-Z</option>
                </select>
            </div>
        </div>
    </div>
</section>

<!-- Movies Grid -->
<section class="py-16 bg-gray-900">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6" id="movies-grid">
            @foreach($movies as $movie)
            <div class="movie-card bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl overflow-hidden shadow-xl transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 border border-gray-700" data-genre="{{ strtolower(explode(',', $movie['genre'])[0]) }}">
                <div class="relative group">
                    <img src="{{ $movie['poster'] }}" alt="{{ $movie['title'] }}" class="w-full h-72 object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <!-- Rating Badge -->
                    <div class="absolute top-3 right-3">
                        <span class="bg-gradient-to-r from-amber-500 to-red-600 text-white px-2 py-1 rounded-full text-xs font-bold">
                            <i class="fas fa-star mr-1"></i>{{ $movie['rating'] }}
                        </span>
                    </div>

                    <!-- Hover Actions -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="flex space-x-2">
                            <a href="{{ route('movies.show', $movie['id']) }}" class="bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-full transition-all duration-300 transform hover:scale-110">
                                <i class="fas fa-info-circle"></i>
                            </a>
                            <a href="{{ route('movies.download', $movie['id']) }}" class="bg-green-600 hover:bg-green-700 text-white p-3 rounded-full transition-all duration-300 transform hover:scale-110">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="text-white font-bold text-sm mb-1 line-clamp-2">{{ $movie['title'] }}</h3>
                    <p class="text-gray-400 text-xs mb-2">{{ $movie['year'] }} • {{ $movie['duration'] }}</p>
                    <p class="text-amber-400 text-xs font-medium">{{ $movie['genre'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Load More Button -->
        <div class="text-center mt-12">
            <button class="bg-gradient-to-r from-amber-500 to-red-600 hover:from-amber-600 hover:to-red-700 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                <i class="fas fa-plus mr-2"></i>Load More Movies
            </button>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    // Filter functionality
    $('.filter-btn').click(function() {
        $('.filter-btn').removeClass('active bg-gradient-to-r from-amber-500 to-red-600').addClass('bg-gray-700');
        $(this).addClass('active bg-gradient-to-r from-amber-500 to-red-600').removeClass('bg-gray-700');
        
        var filter = $(this).data('filter');
        
        if (filter === 'all') {
            $('.movie-card').show();
        } else {
            $('.movie-card').hide();
            $('.movie-card[data-genre*="' + filter + '"]').show();
        }
    });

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