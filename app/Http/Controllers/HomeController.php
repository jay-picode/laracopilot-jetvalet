<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredMovies = [
            [
                'id' => 1,
                'title' => 'Avengers: Endgame',
                'year' => 2019,
                'genre' => 'Action, Adventure, Drama',
                'rating' => 8.4,
                'poster' => 'https://images.unsplash.com/photo-1518676590629-3dcbd9c5a5c9?w=400&h=600&fit=crop',
                'backdrop' => 'https://images.unsplash.com/photo-1489599510025-c4d2e5c7e0ce?w=1200&h=600&fit=crop',
                'description' => 'After the devastating events of Avengers: Infinity War, the universe is in ruins.',
                'duration' => '181 min',
                'director' => 'Anthony Russo, Joe Russo'
            ],
            [
                'id' => 2,
                'title' => 'The Dark Knight',
                'year' => 2008,
                'genre' => 'Action, Crime, Drama',
                'rating' => 9.0,
                'poster' => 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=400&h=600&fit=crop',
                'backdrop' => 'https://images.unsplash.com/photo-1489599510025-c4d2e5c7e0ce?w=1200&h=600&fit=crop',
                'description' => 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham.',
                'duration' => '152 min',
                'director' => 'Christopher Nolan'
            ],
            [
                'id' => 3,
                'title' => 'Inception',
                'year' => 2010,
                'genre' => 'Action, Sci-Fi, Thriller',
                'rating' => 8.8,
                'poster' => 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=400&h=600&fit=crop',
                'backdrop' => 'https://images.unsplash.com/photo-1489599510025-c4d2e5c7e0ce?w=1200&h=600&fit=crop',
                'description' => 'A thief who steals corporate secrets through dream-sharing technology.',
                'duration' => '148 min',
                'director' => 'Christopher Nolan'
            ]
        ];

        $latestMovies = [
            [
                'id' => 4,
                'title' => 'Spider-Man: No Way Home',
                'year' => 2021,
                'genre' => 'Action, Adventure, Fantasy',
                'rating' => 8.2,
                'poster' => 'https://images.unsplash.com/photo-1635863138275-d9864d29c275?w=400&h=600&fit=crop',
                'backdrop' => 'https://images.unsplash.com/photo-1489599510025-c4d2e5c7e0ce?w=1200&h=600&fit=crop',
                'description' => 'With Spider-Mans identity now revealed, Peter asks Doctor Strange for help.',
                'duration' => '148 min',
                'director' => 'Jon Watts'
            ],
            [
                'id' => 5,
                'title' => 'Dune',
                'year' => 2021,
                'genre' => 'Action, Adventure, Drama',
                'rating' => 8.0,
                'poster' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400&h=600&fit=crop',
                'backdrop' => 'https://images.unsplash.com/photo-1489599510025-c4d2e5c7e0ce?w=1200&h=600&fit=crop',
                'description' => 'Feature adaptation of Frank Herberts science fiction novel.',
                'duration' => '155 min',
                'director' => 'Denis Villeneuve'
            ],
            [
                'id' => 6,
                'title' => 'Top Gun: Maverick',
                'year' => 2022,
                'genre' => 'Action, Drama',
                'rating' => 8.3,
                'poster' => 'https://images.unsplash.com/photo-1583512603805-3cc6b41f3edb?w=400&h=600&fit=crop',
                'backdrop' => 'https://images.unsplash.com/photo-1489599510025-c4d2e5c7e0ce?w=1200&h=600&fit=crop',
                'description' => 'After thirty years, Maverick is still pushing the envelope as a top naval aviator.',
                'duration' => '130 min',
                'director' => 'Joseph Kosinski'
            ]
        ];

        return view('welcome', compact('featuredMovies', 'latestMovies'));
    }
}