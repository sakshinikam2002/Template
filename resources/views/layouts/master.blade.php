<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website - Tailwind</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'fade-in-down': 'fadeInDown 0.6s ease-out forwards',
                        'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
                        'fade-in': 'fadeIn 0.5s ease-out forwards',
                        'float': 'float 6s ease-in-out infinite',
                        'shimmer': 'shimmer 3s infinite',
                    },
                }
            }
        }
    </script>
    
    <style type="text/tailwindcss">
        @keyframes fadeInDown {
            0% { opacity: 0; transform: translateY(-20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0.5; }
            50% { transform: translateY(-20px) rotate(180deg); opacity: 0.8; }
        }
        @keyframes shimmer {
            0%, 100% { transform: rotate(0deg); }
            50% { transform: rotate(180deg); }
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            @apply bg-gray-900;
        }
        ::-webkit-scrollbar-thumb {
            @apply bg-gradient-to-b from-purple-600 to-pink-500 rounded-full;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen font-sans">

    <!-- Floating Background Shapes -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute w-20 h-20 bg-gradient-to-r from-purple-500/10 to-pink-500/10 rounded-full top-[10%] left-[10%] animate-float"></div>
        <div class="absolute w-16 h-16 bg-gradient-to-r from-purple-500/10 to-pink-500/10 rounded-full top-[20%] right-[15%] animate-float" style="animation-delay: 1s;"></div>
        <div class="absolute w-24 h-24 bg-gradient-to-r from-purple-500/10 to-pink-500/10 rounded-full bottom-[20%] left-[5%] animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute w-12 h-12 bg-gradient-to-r from-purple-500/10 to-pink-500/10 rounded-full bottom-[30%] right-[10%] animate-float" style="animation-delay: 3s;"></div>
    </div>

    <!-- Main Container -->
    <div class="container mx-auto px-4 py-6 relative z-10">

        <!-- Header -->
        <div class="animate-fade-in-down">
            <div class="bg-gradient-to-r from-purple-600 via-pink-500 to-purple-600 text-white py-12 px-8 rounded-3xl shadow-2xl shadow-purple-500/30 text-center mb-8 relative overflow-hidden">
                
                <!-- Shimmer Effect -->
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent animate-shimmer"></div>
                
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-wide drop-shadow-lg relative z-10">
                    ❤️ Welcome to My Website ❤️
                </h1>
                <p class="text-lg md:text-xl mt-4 font-light tracking-widest uppercase opacity-90 relative z-10">
                    🚀 Laravel Dynamic Website with Tailwind CSS 🚀
                </p>
            </div>
        </div>

        <!-- Navbar -->
        <nav class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 rounded-2xl shadow-xl shadow-black/30 mb-8 animate-fade-in-up">
            <div class="flex flex-wrap items-center justify-between p-4">
                
                <!-- Brand -->
                <a href="/" class="text-2xl font-bold bg-gradient-to-r from-purple-400 via-pink-500 to-purple-400 bg-clip-text text-transparent hover:scale-110 transition-transform duration-300">
                    🎯 Dashboard
                </a>
                
                <!-- Mobile Menu Button -->
                <button id="menu-toggle" class="md:hidden text-white p-2 rounded-lg hover:bg-gray-700 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                
                <!-- Nav Links -->
                <div id="nav-menu" class="hidden md:flex flex-col md:flex-row w-full md:w-auto mt-4 md:mt-0 gap-2">
                    <a href="/" class="text-white font-medium px-5 py-2.5 rounded-full hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-500 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-purple-500/30">
                        🏠 Home
                    </a>
                    <a href="/about" class="text-white font-medium px-5 py-2.5 rounded-full hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-500 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-purple-500/30">
                        📋 About
                    </a>
                    <a href="/contact" class="text-white font-medium px-5 py-2.5 rounded-full hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-500 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-purple-500/30">
                        📞 Contact
                    </a>
                    <a href="/students" class="text-white font-medium px-5 py-2.5 rounded-full hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-500 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-purple-500/30">
                        🎓 Students
                    </a>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="animate-fade-in-up">
            <div class="bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl p-6 md:p-8 relative overflow-hidden">
                
                <!-- Top Gradient Border -->
                <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-purple-600 via-pink-500 to-purple-600"></div>
                
                @yield('content')
                
            </div>
        </div>

        <!-- Footer -->
        <footer class="mt-8 animate-fade-in-up">
            <div class="bg-gradient-to-r from-purple-600 via-pink-500 to-purple-600 text-white py-8 px-6 rounded-3xl shadow-2xl shadow-purple-500/30 text-center relative overflow-hidden">
                
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent"></div>
                
                <h5 class="text-xl font-semibold tracking-wide relative z-10">
                    💜 All rights reserved to Sakshi © 2026 💜
                </h5>
                <p class="mt-2 text-sm opacity-90 relative z-10">
                    Made with ❤️ using Laravel & Tailwind CSS
                </p>
            </div>
        </footer>

    </div>

    <!-- Mobile Menu Script -->
    <script>
        document.getElementById('menu-toggle').addEventListener('click', function() {
            const menu = document.getElementById('nav-menu');
            menu.classList.toggle('hidden');
        });
    </script>

</body>
</html>