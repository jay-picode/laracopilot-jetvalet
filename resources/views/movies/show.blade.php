@extends('layouts.app')

@section('title', $movie['title'] . ' - CinemaHub')

@section('content')
<!-- Movie Hero Section -->
<section class="relative min-h-screen">
    <!-- Background Image -->
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ $movie['backdrop'] }}');"></div>
    <div class="absolute inset-0 bg-black/70"></div>
    
    <!-- Content -->
    <div class="relative z-10 pt-24 pb-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-start">
                <!-- Movie Poster -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24">
                        <img src="{{ $movie['poster'] }}" alt="{{ $movie['title'] }}" class="w-full max-w-md mx-auto rounded-2xl shadow-2xl">
                        
                        <!-- Download Buttons -->
                        <div class="mt-8 space-y-4">
                            <a href="{{ route('movies.download', $movie['id']) }}" class="w-full bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-6 py-4 rounded-xl font-bold text-lg transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center">
                                <i class="fas fa-download mr-3"></i>Download Movie
                            </a>
                            
                            <button class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-4 rounded-xl font-bold text-lg transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center" onclick="toggleTrailer()">
                                <i class="fas fa-play mr-3"></i>Watch Trailer
                            </button>
                            
                            <button class="w-full bg-gradient-to-r from-amber-500 to-red-600 hover:from-amber-600 hover:to-red-700 text-white px-6 py-4 rounded-xl font-bold text-lg transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center">
                                <i class="fas fa-heart mr-3"></i>Add to Favorites
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Movie Details -->
                <div class="lg:col-span-2">
                    <div class="space-y-8">
                        <!-- Title and Basic Info -->
                        <div>
                            <h1 class="text-4xl md:text-6xl font-bold text-white mb-4">{{ $movie['title'] }}</h1>
                            <div class="flex flex-wrap items-center gap-4 text-gray-300 mb-6">
                                <span class="flex items-center">
                                    <i class="fas fa-calendar mr-2 text-amber-400"></i>{{ $movie['year'] }}
                                </span>
                                <span class="flex items-center">
                                    <i class="fas fa-clock mr-2 text-amber-400"></i>{{ $movie['duration'] }}
                                </span>
                                <span class="flex items-center">
                                    <i class="fas fa-star mr-2 text-amber-400"></i>{{ $movie['rating'] }}/10
                                </span>
                            </div>
                            
                            <!-- Genres -->
                            <div class="flex flex-wrap gap-2 mb-6">
                                @foreach(explode(', ', $movie['genre']) as $genre)
                                <span class="bg-gradient-to-r from-amber-500 to-red-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                    {{ $genre }}
                                </span>
                                @endforeach
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="bg-white/5 backdrop-blur-md rounded-2xl p-6 border border-white/10">
                            <h2 class="text-2xl font-bold text-white mb-4">Synopsis</h2>
                            <p class="text-gray-300 leading-relaxed text-lg">{{ $movie['description'] }}</p>
                        </div>

                        <!-- Movie Info Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Director & Cast -->
                            <div class="bg-white/5 backdrop-blur-md rounded-2xl p-6 border border-white/10">
                                <h3 class="text-xl font-bold text-white mb-4">Director</h3>
                                <p class="text-amber-400 font-semibold">{{ $movie['director'] }}</p>
                                
                                <h3 class="text-xl font-bold text-white mb-4 mt-6">Cast</h3>
                                <p class="text-gray-300">{{ $movie['cast'] }}</p>
                            </div>

                            <!-- Download Info -->
                            <div class="bg-white/5 backdrop-blur-md rounded-2xl p-6 border border-white/10">
                                <h3 class="text-xl font-bold text-white mb-4">Available Formats</h3>
                                <div class="space-y-3">
                                    @foreach($movie['download_links'] as $quality => $link)
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-300">{{ $quality }} Quality</span>
                                        <span class="text-amber-400 font-semibold">{{ $movie['size'][$quality] }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Trailer Section -->
                        <div id="trailer-section" class="hidden bg-white/5 backdrop-blur-md rounded-2xl p-6 border border-white/10">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-bold text-white">Movie Trailer</h3>
                                <button onclick="toggleTrailer()" class="text-gray-400 hover:text-white">
                                    <i class="fas fa-times text-xl"></i>
                                </button>
                            </div>
                            <div class="relative aspect-video rounded-xl overflow-hidden">
                                <iframe id="trailer-iframe" src="" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Movies -->
<section class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-12 text-center">Related Movies</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($relatedMovies as $relatedMovie)
            <div class="movie-card bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl overflow-hidden shadow-xl transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 border border-gray-700">
                <div class="relative group">
                    <img src="{{ $relatedMovie['poster'] }}" alt="{{ $relatedMovie['title'] }}" class="w-full h-72 object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <!-- Rating Badge -->
                    <div class="absolute top-3 right-3">
                        <span class="bg-gradient-to-r from-amber-500 to-red-600 text-white px-2 py-1 rounded-full text-xs font-bold">
                            <i class="fas fa-star mr-1"></i>{{ $relatedMovie['rating'] }}
                        </span>
                    </div>

                    <!-- Hover Actions -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="flex space-x-2">
                            <a href="{{ route('movies.show', $relatedMovie['id']) }}" class="bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-full transition-all duration-300 transform hover:scale-110">
                                <i class="fas fa-info-circle"></i>
                            </a>
                            <a href="{{ route('movies.download', $relatedMovie['id']) }}" class="bg-green-600 hover:bg-green-700 text-white p-3 rounded-full transition-all duration-300 transform hover:scale-110">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="text-white font-bold text-sm mb-1 line-clamp-2">{{ $relatedMovie['title'] }}</h3>
                    <p class="text-gray-400 text-xs mb-2">{{ $relatedMovie['year'] }} • {{ $relatedMovie['duration'] }}</p>
                    <p class="text-amber-400 text-xs font-medium">{{ $relatedMovie['genre'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<script>
function toggleTrailer() {
    const trailerSection = document.getElementById('trailer-section');
    const trailerIframe = document.getElementById('trailer-iframe');
    
    if (trailerSection.classList.contains('hidden')) {
        trailerSection.classList.remove('hidden');
        trailerIframe.src = '{{ $movie["trailer"] }}';
        trailerSection.scrollIntoView({ behavior: 'smooth' });
    } else {
        trailerSection.classList.add('hidden');
        trailerIframe.src = '';
    }
}

$(document).ready(function() {
    // Animate elements on scroll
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