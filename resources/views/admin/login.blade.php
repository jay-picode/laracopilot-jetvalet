<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - CinemaHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        .gradient-text { background: linear-gradient(45deg, #f59e0b, #ef4444); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-black min-h-screen">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center space-x-3 mb-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-amber-500 to-red-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-film text-white text-2xl"></i>
                    </div>
                    <span class="text-3xl font-bold gradient-text">CinemaHub</span>
                </div>
                <h1 class="text-2xl font-bold text-white mb-2">Admin Portal</h1>
                <p class="text-gray-300">Manage your movie platform</p>
            </div>

            <!-- Login Form -->
            <div class="bg-white/5 backdrop-blur-md rounded-2xl p-8 border border-white/10">
                @if(session('success'))
                <div class="bg-green-600/20 border border-green-500/30 text-green-400 px-4 py-3 rounded-lg mb-6">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
                @endif

                @if($errors->any())
                <div class="bg-red-600/20 border border-red-500/30 text-red-400 px-4 py-3 rounded-lg mb-6">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $errors->first() }}
                </div>
                @endif

                <form action="/admin/login" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-gray-300 text-sm font-semibold mb-2">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent" placeholder="Enter admin email">
                    </div>

                    <div>
                        <label class="block text-gray-300 text-sm font-semibold mb-2">Password</label>
                        <div class="relative">
                            <input type="password" name="password" required class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent pr-12" placeholder="Enter password">
                            <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-white" onclick="togglePassword()">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-amber-500 to-red-600 hover:from-amber-600 hover:to-red-700 text-white font-bold py-3 px-4 rounded-lg transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-sign-in-alt mr-2"></i>Sign In to Admin Panel
                    </button>
                </form>
            </div>

            <!-- Demo Credentials -->
            <div class="mt-8 bg-gradient-to-r from-blue-600/20 to-purple-600/20 border border-blue-500/30 rounded-2xl p-6">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center">
                    <i class="fas fa-key mr-3 text-blue-400"></i>Demo Credentials
                </h3>
                <div class="space-y-3">
                    @foreach($credentials as $cred)
                    <div class="bg-white/5 rounded-lg p-3 border border-white/10">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-white font-semibold">{{ $cred['name'] }}</p>
                                <p class="text-gray-300 text-sm">{{ $cred['role'] }}</p>
                            </div>
                            <button onclick="fillCredentials('{{ $cred['email'] }}', '{{ $cred['password'] }}')" class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-3 py-1 rounded-md text-sm font-semibold transition-all duration-300">
                                Use
                            </button>
                        </div>
                        <div class="mt-2 text-xs text-gray-400">
                            <span class="block">Email: {{ $cred['email'] }}</span>
                            <span class="block">Password: {{ $cred['password'] }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Back to Website -->
            <div class="text-center mt-8">
                <a href="/" class="inline-flex items-center text-gray-300 hover:text-amber-400 transition-colors duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Website
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.querySelector('input[name="password"]');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        function fillCredentials(email, password) {
            document.querySelector('input[name="email"]').value = email;
            document.querySelector('input[name="password"]').value = password;
        }

        // Auto-focus email input
        document.querySelector('input[name="email"]').focus();
    </script>
</body>
</html>