@extends('layouts.admin')

@section('title', 'Movies Management - CinemaHub Admin')
@section('page-title', 'Movies Management')

@section('content')
<div class="p-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Movies Management</h1>
            <p class="text-gray-600">Manage your movie catalog and content library</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="{{ route('admin.movies.create') }}" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                <i class="fas fa-plus mr-2"></i>Add New Movie
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Movies</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['total_movies'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-film text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Active Movies</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['active_movies'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Downloads</p>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($stats['total_downloads']) }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-download text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Avg. Rating</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['avg_rating'] }}/10</p>
                </div>
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-star text-amber-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-8">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" id="searchMovies" placeholder="Search movies by title, genre, or year..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div class="flex gap-2">
                <select class="px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Genres</option>
                    <option value="action">Action</option>
                    <option value="drama">Drama</option>
                    <option value="comedy">Comedy</option>
                    <option value="thriller">Thriller</option>
                    <option value="sci-fi">Sci-Fi</option>
                </select>
                <select class="px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Movies Table -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Movie Library</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Movie</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Genre</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rating</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Downloads</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="moviesTableBody">
                    @foreach($movies as $movie)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-film text-white"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $movie['title'] }}</div>
                                    <div class="text-sm text-gray-500">ID: {{ $movie['id'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $movie['year'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">{{ $movie['genre'] }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <i class="fas fa-star text-amber-400 mr-1"></i>
                                <span class="text-sm font-medium text-gray-900">{{ $movie['rating'] }}/10</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($movie['downloads']) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $movie['status'] === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $movie['status'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <button onclick="viewMovie({{ $movie['id'] }})" class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="{{ route('admin.movies.edit', $movie['id']) }}" class="text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="deleteMovie({{ $movie['id'] }}, '{{ $movie['title'] }}')" class="text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Showing <span class="font-medium">1</span> to <span class="font-medium">{{ count($movies) }}</span> of <span class="font-medium">{{ count($movies) }}</span> results
                </div>
                <div class="flex space-x-2">
                    <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50" disabled>
                        Previous
                    </button>
                    <button class="px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                        1
                    </button>
                    <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50" disabled>
                        Next
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Movie View Modal -->
<div id="movieViewModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-8 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-800">Movie Details</h3>
            <button onclick="closeModal('movieViewModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div id="movieDetails">
            <!-- Movie details will be loaded here -->
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
        <div class="text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-trash text-red-600 text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Delete Movie</h3>
            <p class="text-gray-600 mb-6">Are you sure you want to delete "<span id="movieTitle"></span>"? This action cannot be undone.</p>
            
            <div class="flex space-x-4">
                <button onclick="closeModal('deleteModal')" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg font-semibold transition-all duration-300">
                    Cancel
                </button>
                <button onclick="confirmDelete()" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300">
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let deleteMovieId = null;

function viewMovie(movieId) {
    // Simulate movie details loading
    const movieDetails = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <img src="https://images.unsplash.com/photo-1518676590629-3dcbd9c5a5c9?w=400&h=600&fit=crop" alt="Movie Poster" class="w-full rounded-lg">
            </div>
            <div>
                <h4 class="text-xl font-bold text-gray-800 mb-4">Movie Title ${movieId}</h4>
                <div class="space-y-3">
                    <div><span class="font-semibold">Year:</span> 2023</div>
                    <div><span class="font-semibold">Genre:</span> Action</div>
                    <div><span class="font-semibold">Rating:</span> 8.5/10</div>
                    <div><span class="font-semibold">Duration:</span> 120 min</div>
                    <div><span class="font-semibold">Director:</span> Sample Director</div>
                    <div><span class="font-semibold">Downloads:</span> 15,420</div>
                </div>
                <div class="mt-6">
                    <h5 class="font-semibold mb-2">Description:</h5>
                    <p class="text-gray-600">This is a sample movie description that would contain the plot summary and other relevant details about the movie.</p>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('movieDetails').innerHTML = movieDetails;
    document.getElementById('movieViewModal').classList.remove('hidden');
}

function deleteMovie(movieId, movieTitle) {
    deleteMovieId = movieId;
    document.getElementById('movieTitle').textContent = movieTitle;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function confirmDelete() {
    if (deleteMovieId) {
        // Simulate delete request
        fetch(`/admin/movies/${deleteMovieId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        }).then(response => {
            if (response.ok) {
                location.reload();
            }
        });
    }
    closeModal('deleteModal');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
}

// Search functionality
document.getElementById('searchMovies').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('#moviesTableBody tr');
    
    rows.forEach(row => {
        const title = row.querySelector('td:first-child .text-sm.font-medium').textContent.toLowerCase();
        const genre = row.querySelector('td:nth-child(3) span').textContent.toLowerCase();
        const year = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
        
        if (title.includes(searchTerm) || genre.includes(searchTerm) || year.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Close modals when clicking outside
document.getElementById('movieViewModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal('movieViewModal');
    }
});

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal('deleteModal');
    }
});
</script>
@endsection