<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CinemaHub - Your Ultimate Movie Destination')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        .glass-effect { backdrop-filter: blur(20px); background: rgba(255, 255, 255, 0.1); }
        .movie-card:hover { transform: translateY(-10px); }
        .gradient-text { background: linear-gradient(45deg, #f59e0b, #ef4444); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>
<body class="bg-gray-900 text-white">
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 glass-effect border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="/" class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-amber-500 to-red-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-film text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold gradient-text">CinemaHub</span>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="/" class="text-white hover:text-amber-400 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-300">Home</a>
                        <a href="{{ route('movies.index') }}" class="text-gray-300 hover:text-amber-400 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-300">Movies</a>
                        <a href="{{ route('movies.search') }}" class="text-gray-300 hover:text-amber-400 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-300">Search</a>
                        <a href="#" class="text-gray-300 hover:text-amber-400 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-300">Categories</a>
                        <a href="#" class="text-gray-300 hover:text-amber-400 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-300">Top Rated</a>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="hidden md:block flex-1 max-w-md mx-8">
                    <form action="{{ route('movies.search') }}" method="GET" class="relative">
                        <input type="text" name="q" placeholder="Search movies..." class="w-full bg-white/10 border border-white/20 rounded-lg px-4 py-2 pl-10 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </form>
                </div>

                <!-- Admin Link -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.login') }}" class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                        <i class="fas fa-cog mr-2"></i>Admin
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button type="button" class="mobile-menu-btn bg-gray-800 inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div class="mobile-menu hidden md:hidden">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-gray-900/95 backdrop-blur-md">
                <a href="/" class="text-white block px-3 py-2 rounded-md text-base font-medium">Home</a>
                <a href="{{ route('movies.index') }}" class="text-gray-300 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Movies</a>
                <a href="{{ route('movies.search') }}" class="text-gray-300 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Search</a>
                <a href="#" class="text-gray-300 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Categories</a>
                <a href="#" class="text-gray-300 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Top Rated</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 border-t border-gray-800 py-16">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Four Column Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                
                <!-- Column 1: Company Info -->
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-r from-amber-500 to-red-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-film text-white text-xl"></i>
                        </div>
                        <span class="text-xl font-bold gradient-text">CinemaHub</span>
                    </div>
                    <p class="text-gray-300 text-sm mb-4 leading-relaxed">
                        Your ultimate destination for high-quality movie downloads. Discover, stream, and download your favorite films in HD quality.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-amber-400 transition-colors duration-300">
                            <i class="fab fa-facebook-f text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-amber-400 transition-colors duration-300">
                            <i class="fab fa-twitter text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-amber-400 transition-colors duration-300">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-amber-400 transition-colors duration-300">
                            <i class="fab fa-youtube text-lg"></i>
                        </a>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-white">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-gray-300 hover:text-amber-400 transition-colors duration-300 text-sm">Home</a></li>
                        <li><a href="{{ route('movies.index') }}" class="text-gray-300 hover:text-amber-400 transition-colors duration-300 text-sm">All Movies</a></li>
                        <li><a href="{{ route('movies.search') }}" class="text-gray-300 hover:text-amber-400 transition-colors duration-300 text-sm">Search</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-amber-400 transition-colors duration-300 text-sm">Top Rated</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-amber-400 transition-colors duration-300 text-sm">New Releases</a></li>
                    </ul>
                </div>

                <!-- Column 3: Categories -->
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-white">Categories</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-amber-400 transition-colors duration-300 text-sm">Action Movies</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-amber-400 transition-colors duration-300 text-sm">Drama Films</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-amber-400 transition-colors duration-300 text-sm">Comedy Shows</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-amber-400 transition-colors duration-300 text-sm">Thriller Movies</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-amber-400 transition-colors duration-300 text-sm">Sci-Fi Collection</a></li>
                    </ul>
                </div>

                <!-- Column 4: Contact Info -->
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-white">Contact Info</h3>
                    <div class="space-y-3">
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-map-marker-alt text-amber-400 mt-1"></i>
                            <div>
                                <p class="text-gray-300 text-sm">123 Cinema Street</p>
                                <p class="text-gray-300 text-sm">Hollywood, CA 90028</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-phone text-amber-400"></i>
                            <p class="text-gray-300 text-sm">+1 (555) 123-FILM</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-amber-400"></i>
                            <p class="text-gray-300 text-sm">contact@cinemahub.com</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-clock text-amber-400"></i>
                            <p class="text-gray-300 text-sm">24/7 Support</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Border and Copyright -->
            <div class="border-t border-gray-700 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <!-- Left: Copyright -->
                    <div class="text-sm text-gray-400 mb-4 md:mb-0">
                        © {{ date('Y') }} CinemaHub. All rights reserved.
                    </div>
                    
                    <!-- Center: Privacy Links -->
                    <div class="flex space-x-6 mb-4 md:mb-0">
                        <a href="#" class="text-gray-400 hover:text-amber-400 transition-colors duration-300 text-sm">Privacy Policy</a>
                        <a href="#" class="text-gray-400 hover:text-amber-400 transition-colors duration-300 text-sm">Terms of Service</a>
                        <a href="#" class="text-gray-400 hover:text-amber-400 transition-colors duration-300 text-sm">DMCA</a>
                    </div>
                    
                    <!-- Right: LaraCopilot Branding -->
                    <div class="text-sm text-gray-400">
                        Made with ❤️ <span class="text-amber-400 font-medium">LaraCopilot</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        $('.mobile-menu-btn').click(function() {
            $('.mobile-menu').toggleClass('hidden');
        });

        // Smooth scrolling for anchor links
        $('a[href^="#"]').on('click', function(event) {
            var target = $(this.getAttribute('href'));
            if( target.length ) {
                event.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 80
                }, 1000);
            }
        });

        // Add scroll effect to navbar
        $(window).scroll(function() {
            if ($(this).scrollTop() > 50) {
                $('nav').addClass('bg-gray-900/95');
            } else {
                $('nav').removeClass('bg-gray-900/95');
            }
        });
    </script>
</body>
</html>