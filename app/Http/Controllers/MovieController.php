<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MovieController extends Controller
{
    private function getAllMovies()
    {
        return [
            [
                'id' => 1,
                'title' => 'Avengers: Endgame',
                'year' => 2019,
                'genre' => 'Action, Adventure, Drama',
                'rating' => 8.4,
                'poster' => 'https://images.unsplash.com/photo-1518676590629-3dcbd9c5a5c9?w=400&h=600&fit=crop',
                'backdrop' => 'https://images.unsplash.com/photo-1489599510025-c4d2e5c7e0ce?w=1200&h=600&fit=crop',
                'description' => 'After the devastating events of Avengers: Infinity War, the universe is in ruins due to the efforts of the Mad Titan, Thanos. With the help of remaining allies, the Avengers must assemble once more in order to undo Thanos actions and restore order to the universe once and for all.',
                'duration' => '181 min',
                'director' => 'Anthony Russo, Joe Russo',
                'cast' => 'Robert Downey Jr., Chris Evans, Mark Ruffalo, Chris Hemsworth',
                'download_links' => [
                    '720p' => 'https://example.com/download/endgame-720p.mp4',
                    '1080p' => 'https://example.com/download/endgame-1080p.mp4',
                    '4K' => 'https://example.com/download/endgame-4k.mp4'
                ],
                'trailer' => 'https://www.youtube.com/embed/TcMBFSGVi1c',
                'size' => ['720p' => '1.2GB', '1080p' => '2.8GB', '4K' => '8.5GB']
            ],
            [
                'id' => 2,
                'title' => 'The Dark Knight',
                'year' => 2008,
                'genre' => 'Action, Crime, Drama',
                'rating' => 9.0,
                'poster' => 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=400&h=600&fit=crop',
                'backdrop' => 'https://images.unsplash.com/photo-1489599510025-c4d2e5c7e0ce?w=1200&h=600&fit=crop',
                'description' => 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.',
                'duration' => '152 min',
                'director' => 'Christopher Nolan',
                'cast' => 'Christian Bale, Heath Ledger, Aaron Eckhart, Michael Caine',
                'download_links' => [
                    '720p' => 'https://example.com/download/darkknight-720p.mp4',
                    '1080p' => 'https://example.com/download/darkknight-1080p.mp4',
                    '4K' => 'https://example.com/download/darkknight-4k.mp4'
                ],
                'trailer' => 'https://www.youtube.com/embed/EXeTwQWrcwY',
                'size' => ['720p' => '1.5GB', '1080p' => '3.2GB', '4K' => '9.1GB']
            ],
            [
                'id' => 3,
                'title' => 'Inception',
                'year' => 2010,
                'genre' => 'Action, Sci-Fi, Thriller',
                'rating' => 8.8,
                'poster' => 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=400&h=600&fit=crop',
                'backdrop' => 'https://images.unsplash.com/photo-1489599510025-c4d2e5c7e0ce?w=1200&h=600&fit=crop',
                'description' => 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.',
                'duration' => '148 min',
                'director' => 'Christopher Nolan',
                'cast' => 'Leonardo DiCaprio, Marion Cotillard, Tom Hardy, Ellen Page',
                'download_links' => [
                    '720p' => 'https://example.com/download/inception-720p.mp4',
                    '1080p' => 'https://example.com/download/inception-1080p.mp4',
                    '4K' => 'https://example.com/download/inception-4k.mp4'
                ],
                'trailer' => 'https://www.youtube.com/embed/YoHD9XEInc0',
                'size' => ['720p' => '1.4GB', '1080p' => '3.0GB', '4K' => '8.8GB']
            ],
            [
                'id' => 4,
                'title' => 'Spider-Man: No Way Home',
                'year' => 2021,
                'genre' => 'Action, Adventure, Fantasy',
                'rating' => 8.2,
                'poster' => 'https://images.unsplash.com/photo-1635863138275-d9864d29c275?w=400&h=600&fit=crop',
                'backdrop' => 'https://images.unsplash.com/photo-1489599510025-c4d2e5c7e0ce?w=1200&h=600&fit=crop',
                'description' => 'With Spider-Mans identity now revealed, Peter asks Doctor Strange for help. When a spell goes wrong, dangerous foes from other worlds start to appear.',
                'duration' => '148 min',
                'director' => 'Jon Watts',
                'cast' => 'Tom Holland, Zendaya, Benedict Cumberbatch, Jacob Batalon',
                'download_links' => [
                    '720p' => 'https://example.com/download/spiderman-720p.mp4',
                    '1080p' => 'https://example.com/download/spiderman-1080p.mp4',
                    '4K' => 'https://example.com/download/spiderman-4k.mp4'
                ],
                'trailer' => 'https://www.youtube.com/embed/JfVOs4VSpmA',
                'size' => ['720p' => '1.3GB', '1080p' => '2.9GB', '4K' => '8.7GB']
            ],
            [
                'id' => 5,
                'title' => 'Dune',
                'year' => 2021,
                'genre' => 'Action, Adventure, Drama',
                'rating' => 8.0,
                'poster' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400&h=600&fit=crop',
                'backdrop' => 'https://images.unsplash.com/photo-1489599510025-c4d2e5c7e0ce?w=1200&h=600&fit=crop',
                'description' => 'Feature adaptation of Frank Herberts science fiction novel about the son of a noble family entrusted with the protection of the most valuable asset.',
                'duration' => '155 min',
                'director' => 'Denis Villeneuve',
                'cast' => 'Timothée Chalamet, Rebecca Ferguson, Oscar Isaac, Josh Brolin',
                'download_links' => [
                    '720p' => 'https://example.com/download/dune-720p.mp4',
                    '1080p' => 'https://example.com/download/dune-1080p.mp4',
                    '4K' => 'https://example.com/download/dune-4k.mp4'
                ],
                'trailer' => 'https://www.youtube.com/embed/8g18jFHCLXk',
                'size' => ['720p' => '1.6GB', '1080p' => '3.4GB', '4K' => '9.8GB']
            ],
            [
                'id' => 6,
                'title' => 'Top Gun: Maverick',
                'year' => 2022,
                'genre' => 'Action, Drama',
                'rating' => 8.3,
                'poster' => 'https://images.unsplash.com/photo-1583512603805-3cc6b41f3edb?w=400&h=600&fit=crop',
                'backdrop' => 'https://images.unsplash.com/photo-1489599510025-c4d2e5c7e0ce?w=1200&h=600&fit=crop',
                'description' => 'After thirty years, Maverick is still pushing the envelope as a top naval aviator, but must confront ghosts of his past when he leads TOP GUNs elite graduates.',
                'duration' => '130 min',
                'director' => 'Joseph Kosinski',
                'cast' => 'Tom Cruise, Miles Teller, Jennifer Connelly, Jon Hamm',
                'download_links' => [
                    '720p' => 'https://example.com/download/topgun-720p.mp4',
                    '1080p' => 'https://example.com/download/topgun-1080p.mp4',
                    '4K' => 'https://example.com/download/topgun-4k.mp4'
                ],
                'trailer' => 'https://www.youtube.com/embed/giXco2jaZ_4',
                'size' => ['720p' => '1.1GB', '1080p' => '2.6GB', '4K' => '7.9GB']
            ]
        ];
    }

    public function index()
    {
        $movies = $this->getAllMovies();
        return view('movies.index', compact('movies'));
    }

    public function show($id)
    {
        $movies = $this->getAllMovies();
        $movie = collect($movies)->firstWhere('id', (int)$id);
        
        if (!$movie) {
            abort(404);
        }

        $relatedMovies = collect($movies)->where('id', '!=', (int)$id)->take(4)->values()->all();
        
        return view('movies.show', compact('movie', 'relatedMovies'));
    }

    public function download($id)
    {
        $movies = $this->getAllMovies();
        $movie = collect($movies)->firstWhere('id', (int)$id);
        
        if (!$movie) {
            abort(404);
        }
        
        return view('movies.download', compact('movie'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $movies = $this->getAllMovies();
        
        if ($query) {
            $movies = collect($movies)->filter(function ($movie) use ($query) {
                return stripos($movie['title'], $query) !== false ||
                       stripos($movie['genre'], $query) !== false ||
                       stripos($movie['director'], $query) !== false ||
                       stripos($movie['cast'], $query) !== false;
            })->values()->all();
        }
        
        return view('movies.search', compact('movies', 'query'));
    }
}