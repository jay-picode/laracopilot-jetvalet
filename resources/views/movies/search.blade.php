@extends('layouts.app')

@section('title', 'Search Movies - CinemaHub')

@section('content')
<!-- Search Header -->
<section class="pt-24 pb-12 bg-gradient-to-br from-gray-900 via-gray-800 to-black">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold gradient-text mb-4">Search Movies</h1>
            <p class="text-xl text-gray-300 mb-8">Find your favorite movies from our vast collection</p>
            
            <!-- Enhanced Search Bar -->
            <div class="max-w-4xl mx-auto">
                <form action="{{ route('movies.search') }}" method="GET" class="relative">
                    <div class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1 relative">
                            <input type="text" name="q" value="{{ $query }}" placeholder="Search by title, genre, director, or cast..." class="w-full px-6 py-4 pl-14 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent text-lg">
                            <i class="fas fa-search absolute left-5 top-1/2 transform -translate-y-1/2 text-gray-400 text-xl"></i>
                        </div>
                        <button type="submit" class="bg-gradient-to-r from-amber-500 to-red-600 hover:from-amber-600 hover:to-red-700 text-white px-8 py-4 rounded-xl font-bold text-lg transition-all duration-300 shadow-lg hover:shadow-xl">
                            <i class="fas fa-search mr-2"></i>Search
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Search Filters -->
<section class="py-8 bg-gray-800 border-b border-gray-700">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <!-- Quick Search Tags -->
            <div class="flex flex-wrap gap-2">
                <span class="text-gray-300 text-sm mr-4">Popular searches:</span>
                <a href="{{ route('movies.search', ['q' => 'action']) }}" class="bg-gray-700 hover:bg-amber-600 text-white px-3 py-1 rounded-full text-sm transition-all duration-300">Action</a>
                <a href="{{ route('movies.search', ['q' => 'comedy']) }}" class="bg-gray-700 hover:bg-amber-600 text-white px-3 py-1 rounded-full text-sm transition-all duration-300">Comedy</a>
                <a href="{{ route('movies.search', ['q' => 'drama']) }}" class="bg-gray-700 hover:bg-amber-600 text-white px-3 py-1 rounded-full text-sm transition-all duration-300">Drama</a>
                <a href="{{ route('movies.search', ['q' => '2023']) }}" class="bg-gray-700 hover:bg-amber-600 text-white px-3 py-1 rounded-full text-sm transition-all duration-300">2023</a>
                <a href="{{ route('movies.search', ['q' => 'marvel']) }}" class="bg-gray-700 hover:bg-amber-600 text-white px-3 py-1 rounded-full text-sm transition-all duration-300">Marvel</a>
            </div>

            <!-- Results Count -->
            @if($query)
            <div class="text-gray-300 text-sm">
                Found <span class="text-amber-400 font-semibold">{{ count($movies) }}</span> results for "<span class="text-white font-semibold">{{ $query }}</span>"
            </div>
            @endif
        </div>
    </div>
</section>

<!-- Search Results -->
<section class="py-16 bg-gray-900 min-h-screen">
    <div class="max-w-7xl mx-auto px-4">
        @if($query && count($movies) > 0)
            <!-- Results Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                @foreach($movies as $movie)
                <div class="movie-card bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl overflow-hidden shadow-xl transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 border border-gray-700">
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

        @elseif($query && count($movies) === 0)
            <!-- No Results -->
            <div class="text-center py-20">
                <div class="w-32 h-32 bg-gradient-to-r from-gray-600 to-gray-700 rounded-full flex items-center justify-center mx-auto mb-8">
                    <i class="fas fa-search text-white text-4xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-white mb-4">No Movies Found</h2>
                <p class="text-gray-300 mb-8 max-w-2xl mx-auto">
                    We couldn't find any movies matching "<span class="text-amber-400 font-semibold">{{ $query }}</span>". 
                    Try searching with different keywords or browse our categories below.
                </p>
                
                <!-- Search Suggestions -->
                <div class="space-y-4">
                    <p class="text-gray-400">Try searching for:</p>
                    <div class="flex flex-wrap justify-center gap-3">
                        <a href="{{ route('movies.search', ['q' => 'action movies']) }}" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300">Action Movies</a>
                        <a href="{{ route('movies.search', ['q' => 'latest 2023']) }}" class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300">Latest 2023</a>
                        <a href="{{ route('movies.search', ['q' => 'top rated']) }}" class="bg-gradient-to-r from-amber-500 to-red-600 hover:from-amber-600 hover:to-red-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300">Top Rated</a>
                    </div>
                </div>
                
                <div class="mt-8">
                    <a href="{{ route('movies.index') }}" class="bg-gradient-to-r from-amber-500 to-red-600 hover:from-amber-600 hover:to-red-700 text-white px-8 py-4 rounded-xl font-bold text-lg transition-all duration-300 shadow-lg hover:shadow-xl">
                        <i class="fas fa-film mr-2"></i>Browse All Movies
                    </a>
                </div>
            </div>

        @else
            <!-- Search Landing -->
            <div class="text-center py-20">
                <div class="w-32 h-32 bg-gradient-to-r from-amber-500 to-red-600 rounded-full flex items-center justify-center mx-auto mb-8 animate-pulse">
                    <i class="fas fa-search text-white text-4xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-white mb-4">Discover Amazing Movies</h2>
                <p class="text-gray-300 mb-12 max-w-2xl mx-auto">
                    Search through our extensive collection of high-quality movies. Find exactly what you're looking for using our powerful search engine.
                </p>

                <!-- Featured Search Categories -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 max-w-6xl mx-auto">
                    <div class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl p-6 text-center group hover:scale-105 transition-transform duration-300">
                        <i class="fas fa-fist-raised text-white text-3xl mb-4"></i>
                        <h3 class="text-xl font-bold text-white mb-2">Action</h3>
                        <p class="text-blue-100 text-sm mb-4">Explosive adventures and thrilling sequences</p>
                        <a href="{{ route('movies.search', ['q' => 'action']) }}" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300">
                            Explore Action
                        </a>
                    </div>

                    <div class="bg-gradient-to-br from-green-600 to-emerald-600 rounded-2xl p-6 text-center group hover:scale-105 transition-transform duration-300">
                        <i class="fas fa-laugh text-white text-3xl mb-4"></i>
                        <h3 class="text-xl font-bold text-white mb-2">Comedy</h3>
                        <p class="text-green-100 text-sm mb-4">Hilarious films to brighten your day</p>
                        <a href="{{ route('movies.search', ['q' => 'comedy']) }}" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300">
                            Explore Comedy
                        </a>
                    </div>

                    <div class="bg-gradient-to-br from-purple-600 to-pink-600 rounded-2xl p-6 text-center group hover:scale-105 transition-transform duration-300">
                        <i class="fas fa-heart text-white text-3xl mb-4"></i>
                        <h3 class="text-xl font-bold text-white mb-2">Romance</h3>
                        <p class="text-purple-100 text-sm mb-4">Love stories that touch your heart</p>
                        <a href="{{ route('movies.search', ['q' => 'romance']) }}" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300">
                            Explore Romance
                        </a>
                    </div>

                    <div class="bg-gradient-to-br from-red-600 to-orange-600 rounded-2xl p-6 text-center group hover:scale-105 transition-transform duration-300">
                        <i class="fas fa-robot text-white text-3xl mb-4"></i>
                        <h3 class="text-xl font-bold text-white mb-2">Sci-Fi</h3>
                        <p class="text-red-100 text-sm mb-4">Futuristic adventures and space exploration</p>
                        <a href="{{ route('movies.search', ['q' => 'sci-fi']) }}" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300">
                            Explore Sci-Fi
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<script>
$(document).ready(function() {
    // Auto-focus search input
    $('input[name="q"]').focus();
    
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

    // Search suggestions on input
    $('input[name="q"]').on('input', function() {
        const query = $(this).val().toLowerCase();
        // Here you could implement live search suggestions
    });
});
</script>
@endsection