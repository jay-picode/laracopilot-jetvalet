@extends('layouts.app')

@section('title', 'Download ' . $movie['title'] . ' - CinemaHub')

@section('content')
<!-- Download Header -->
<section class="pt-24 pb-12 bg-gradient-to-br from-gray-900 via-gray-800 to-black">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold gradient-text mb-4">Download Movie</h1>
            <p class="text-xl text-gray-300">Choose your preferred quality and start downloading</p>
        </div>
    </div>
</section>

<!-- Download Content -->
<section class="py-16 bg-gray-900">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Movie Info -->
            <div class="lg:col-span-1">
                <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-6 border border-gray-700 sticky top-24">
                    <img src="{{ $movie['poster'] }}" alt="{{ $movie['title'] }}" class="w-full rounded-xl mb-6">
                    
                    <h2 class="text-2xl font-bold text-white mb-4">{{ $movie['title'] }}</h2>
                    
                    <div class="space-y-3 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-400">Year:</span>
                            <span class="text-white">{{ $movie['year'] }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-400">Duration:</span>
                            <span class="text-white">{{ $movie['duration'] }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-400">Rating:</span>
                            <span class="text-amber-400 font-semibold">
                                <i class="fas fa-star mr-1"></i>{{ $movie['rating'] }}/10
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-400">Genre:</span>
                            <span class="text-white">{{ $movie['genre'] }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-400">Director:</span>
                            <span class="text-white">{{ $movie['director'] }}</span>
                        </div>
                    </div>

                    <!-- Back to Movie Button -->
                    <div class="mt-6">
                        <a href="{{ route('movies.show', $movie['id']) }}" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Movie
                        </a>
                    </div>
                </div>
            </div>

            <!-- Download Options -->
            <div class="lg:col-span-2">
                <div class="space-y-8">
                    <!-- Download Notice -->
                    <div class="bg-gradient-to-r from-amber-500/20 to-red-600/20 border border-amber-500/30 rounded-2xl p-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-amber-500 to-red-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-info-circle text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white mb-2">Download Instructions</h3>
                                <ul class="text-gray-300 space-y-1 text-sm">
                                    <li>• Choose your preferred video quality below</li>
                                    <li>• Click the download button to start downloading</li>
                                    <li>• Ensure you have sufficient storage space</li>
                                    <li>• Use a stable internet connection for best results</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Download Options -->
                    <div class="space-y-6">
                        <h2 class="text-3xl font-bold text-white mb-6">Available Download Options</h2>
                        
                        @foreach($movie['download_links'] as $quality => $link)
                        <div class="bg-white/5 backdrop-blur-md rounded-2xl p-6 border border-white/10 hover:border-amber-500/50 transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-download text-white text-2xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-white">{{ $quality }} Quality</h3>
                                        <p class="text-gray-300">File Size: {{ $movie['size'][$quality] }}</p>
                                        <div class="flex items-center space-x-4 mt-2">
                                            @if($quality === '720p')
                                            <span class="text-green-400 text-sm">
                                                <i class="fas fa-check-circle mr-1"></i>Good Quality
                                            </span>
                                            @elseif($quality === '1080p')
                                            <span class="text-blue-400 text-sm">
                                                <i class="fas fa-star mr-1"></i>HD Quality
                                            </span>
                                            @elseif($quality === '4K')
                                            <span class="text-purple-400 text-sm">
                                                <i class="fas fa-crown mr-1"></i>Ultra HD
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex flex-col space-y-2">
                                    <button onclick="startDownload('{{ $quality }}', '{{ $link }}')" class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-8 py-3 rounded-xl font-bold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                        <i class="fas fa-download mr-2"></i>Download {{ $quality }}
                                    </button>
                                    <button onclick="copyLink('{{ $link }}')" class="bg-gray-700 hover:bg-gray-600 text-white px-8 py-2 rounded-lg text-sm font-semibold transition-all duration-300">
                                        <i class="fas fa-copy mr-2"></i>Copy Link
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Additional Info -->
                    <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-6 border border-gray-700">
                        <h3 class="text-xl font-bold text-white mb-4">Technical Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                            <div>
                                <h4 class="text-amber-400 font-semibold mb-2">Video Details</h4>
                                <ul class="text-gray-300 space-y-1">
                                    <li>Format: MP4</li>
                                    <li>Codec: H.264</li>
                                    <li>Audio: AAC 5.1</li>
                                    <li>Subtitles: English</li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="text-amber-400 font-semibold mb-2">Download Info</h4>
                                <ul class="text-gray-300 space-y-1">
                                    <li>Server: High Speed</li>
                                    <li>Mirrors: 3 Available</li>
                                    <li>Resume: Supported</li>
                                    <li>Expiry: 24 Hours</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Similar Movies -->
                    <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-6 border border-gray-700">
                        <h3 class="text-xl font-bold text-white mb-4">You Might Also Like</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach(['Action Movies', 'Thriller Films', 'Latest Releases', 'Top Rated'] as $category)
                            <a href="#" class="bg-gradient-to-r from-amber-500 to-red-600 hover:from-amber-600 hover:to-red-700 text-white px-4 py-2 rounded-lg text-sm font-semibold text-center transition-all duration-300">
                                {{ $category }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Download Progress Modal -->
<div id="downloadModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 hidden">
    <div class="bg-gray-800 rounded-2xl p-8 max-w-md w-full mx-4 border border-gray-700">
        <div class="text-center">
            <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-download text-white text-2xl animate-pulse"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2">Download Started</h3>
            <p class="text-gray-300 mb-6">Your download will begin shortly...</p>
            
            <!-- Progress Bar -->
            <div class="bg-gray-700 rounded-full h-3 mb-4">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 h-3 rounded-full transition-all duration-300" style="width: 0%" id="progressBar"></div>
            </div>
            
            <button onclick="closeModal()" class="bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white px-6 py-2 rounded-lg font-semibold transition-all duration-300">
                Close
            </button>
        </div>
    </div>
</div>

<script>
function startDownload(quality, link) {
    // Show download modal
    document.getElementById('downloadModal').classList.remove('hidden');
    
    // Simulate download progress
    let progress = 0;
    const progressBar = document.getElementById('progressBar');
    
    const interval = setInterval(() => {
        progress += Math.random() * 10;
        if (progress >= 100) {
            progress = 100;
            clearInterval(interval);
            
            // Simulate actual download
            setTimeout(() => {
                window.open(link, '_blank');
                closeModal();
            }, 1000);
        }
        progressBar.style.width = progress + '%';
    }, 200);
}

function copyLink(link) {
    navigator.clipboard.writeText(link).then(() => {
        // Show success message
        const toast = document.createElement('div');
        toast.className = 'fixed top-24 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg z-50';
        toast.innerHTML = '<i class="fas fa-check mr-2"></i>Link copied to clipboard!';
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 3000);
    });
}

function closeModal() {
    document.getElementById('downloadModal').classList.add('hidden');
    document.getElementById('progressBar').style.width = '0%';
}

// Close modal when clicking outside
document.getElementById('downloadModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>
@endsection