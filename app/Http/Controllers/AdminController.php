<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    private function checkAuth()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        return null;
    }

    public function dashboard()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $stats = [
            'total_movies' => 847,
            'total_downloads' => 125420,
            'active_users' => 8934,
            'monthly_revenue' => 45780,
            'new_movies_today' => 12,
            'downloads_today' => 2847,
            'new_users_today' => 234,
            'server_uptime' => '99.8%'
        ];

        $recentMovies = [
            ['id' => 1, 'title' => 'Avengers: Endgame', 'uploaded' => '2024-01-15', 'downloads' => 15420, 'rating' => 8.4],
            ['id' => 2, 'title' => 'The Dark Knight', 'uploaded' => '2024-01-14', 'downloads' => 12890, 'rating' => 9.0],
            ['id' => 3, 'title' => 'Inception', 'uploaded' => '2024-01-13', 'downloads' => 11250, 'rating' => 8.8],
            ['id' => 4, 'title' => 'Spider-Man: No Way Home', 'uploaded' => '2024-01-12', 'downloads' => 18750, 'rating' => 8.2]
        ];

        $topDownloads = [
            ['title' => 'Avengers: Endgame', 'downloads' => 25420],
            ['title' => 'Spider-Man: No Way Home', 'downloads' => 23890],
            ['title' => 'The Dark Knight', 'downloads' => 21250],
            ['title' => 'Inception', 'downloads' => 19750],
            ['title' => 'Top Gun: Maverick', 'downloads' => 18420]
        ];

        return view('admin.dashboard', compact('stats', 'recentMovies', 'topDownloads'));
    }

    public function movies()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $movies = [
            ['id' => 1, 'title' => 'Avengers: Endgame', 'year' => 2019, 'genre' => 'Action', 'rating' => 8.4, 'downloads' => 15420, 'status' => 'Active'],
            ['id' => 2, 'title' => 'The Dark Knight', 'year' => 2008, 'genre' => 'Action', 'rating' => 9.0, 'downloads' => 12890, 'status' => 'Active'],
            ['id' => 3, 'title' => 'Inception', 'year' => 2010, 'genre' => 'Sci-Fi', 'rating' => 8.8, 'downloads' => 11250, 'status' => 'Active'],
            ['id' => 4, 'title' => 'Spider-Man: No Way Home', 'year' => 2021, 'genre' => 'Action', 'rating' => 8.2, 'downloads' => 18750, 'status' => 'Active'],
            ['id' => 5, 'title' => 'Dune', 'year' => 2021, 'genre' => 'Sci-Fi', 'rating' => 8.0, 'downloads' => 9420, 'status' => 'Active'],
            ['id' => 6, 'title' => 'Top Gun: Maverick', 'year' => 2022, 'genre' => 'Action', 'rating' => 8.3, 'downloads' => 13580, 'status' => 'Active']
        ];

        $stats = [
            'total_movies' => count($movies),
            'active_movies' => collect($movies)->where('status', 'Active')->count(),
            'total_downloads' => collect($movies)->sum('downloads'),
            'avg_rating' => round(collect($movies)->avg('rating'), 1)
        ];

        return view('admin.movies', compact('movies', 'stats'));
    }

    public function createMovie()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        return view('admin.movies.create');
    }

    public function storeMovie(Request $request)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // In a real application, this would save to database
        return redirect()->route('admin.movies')->with('success', 'Movie uploaded successfully!');
    }

    public function editMovie($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $movie = ['id' => $id, 'title' => 'Sample Movie', 'year' => 2023, 'genre' => 'Action'];
        return view('admin.movies.edit', compact('movie'));
    }

    public function updateMovie(Request $request, $id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        return redirect()->route('admin.movies')->with('success', 'Movie updated successfully!');
    }

    public function deleteMovie($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        return redirect()->route('admin.movies')->with('success', 'Movie deleted successfully!');
    }

    public function categories()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $categories = [
            ['id' => 1, 'name' => 'Action', 'movies_count' => 125, 'status' => 'Active'],
            ['id' => 2, 'name' => 'Drama', 'movies_count' => 98, 'status' => 'Active'],
            ['id' => 3, 'name' => 'Comedy', 'movies_count' => 87, 'status' => 'Active'],
            ['id' => 4, 'name' => 'Thriller', 'movies_count' => 76, 'status' => 'Active'],
            ['id' => 5, 'name' => 'Sci-Fi', 'movies_count' => 65, 'status' => 'Active'],
            ['id' => 6, 'name' => 'Horror', 'movies_count' => 54, 'status' => 'Active']
        ];

        return view('admin.categories', compact('categories'));
    }

    public function users()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $users = [
            ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com', 'joined' => '2024-01-15', 'downloads' => 45, 'status' => 'Active'],
            ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@example.com', 'joined' => '2024-01-10', 'downloads' => 32, 'status' => 'Active'],
            ['id' => 3, 'name' => 'Mike Johnson', 'email' => 'mike@example.com', 'joined' => '2024-01-08', 'downloads' => 67, 'status' => 'Active'],
            ['id' => 4, 'name' => 'Sarah Wilson', 'email' => 'sarah@example.com', 'joined' => '2024-01-05', 'downloads' => 23, 'status' => 'Inactive']
        ];

        $stats = [
            'total_users' => 8934,
            'active_users' => 8456,
            'new_today' => 234,
            'premium_users' => 1247
        ];

        return view('admin.users', compact('users', 'stats'));
    }

    public function downloads()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $downloads = [
            ['id' => 1, 'movie' => 'Avengers: Endgame', 'user' => 'john@example.com', 'quality' => '1080p', 'date' => '2024-01-15 14:30', 'size' => '2.8GB'],
            ['id' => 2, 'movie' => 'The Dark Knight', 'user' => 'jane@example.com', 'quality' => '720p', 'date' => '2024-01-15 13:45', 'size' => '1.5GB'],
            ['id' => 3, 'movie' => 'Inception', 'user' => 'mike@example.com', 'quality' => '4K', 'date' => '2024-01-15 12:20', 'size' => '8.8GB'],
            ['id' => 4, 'movie' => 'Spider-Man: No Way Home', 'user' => 'sarah@example.com', 'quality' => '1080p', 'date' => '2024-01-15 11:15', 'size' => '2.9GB']
        ];

        $stats = [
            'total_downloads' => 125420,
            'today_downloads' => 2847,
            'bandwidth_used' => '847.2TB',
            'avg_download_size' => '3.2GB'
        ];

        return view('admin.downloads', compact('downloads', 'stats'));
    }

    public function analytics()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $analytics = [
            'monthly_downloads' => [
                'Jan' => 15420,
                'Feb' => 18750,
                'Mar' => 22340,
                'Apr' => 19850,
                'May' => 25670,
                'Jun' => 28490
            ],
            'popular_genres' => [
                'Action' => 35,
                'Drama' => 25,
                'Comedy' => 18,
                'Thriller' => 12,
                'Sci-Fi' => 10
            ],
            'user_activity' => [
                'active_now' => 1247,
                'peak_hours' => '8PM - 11PM',
                'avg_session' => '45 minutes',
                'bounce_rate' => '23%'
            ]
        ];

        return view('admin.analytics', compact('analytics'));
    }

    public function settings()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $settings = [
            'site_name' => 'CinemaHub',
            'site_description' => 'Your ultimate movie download destination',
            'max_download_size' => '10GB',
            'allowed_formats' => ['MP4', 'MKV', 'AVI'],
            'maintenance_mode' => false,
            'user_registration' => true
        ];

        return view('admin.settings', compact('settings'));
    }
}