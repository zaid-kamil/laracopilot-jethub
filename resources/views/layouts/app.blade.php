<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TechBlog Pro - Technology Insights & Tutorials')</title>
    <meta name="description" content="@yield('description', 'Stay updated with the latest technology trends, development tutorials, and digital marketing insights.')">
    
    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=GA-XXXXXXXXX"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'GA-XXXXXXXXX');
    </script>
    
    <!-- Google AdSense -->
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-XXXXXXXXX" crossorigin="anonymous"></script>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            900: '#1e3a8a'
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-text { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hover-lift { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .hover-lift:hover { transform: translateY(-8px); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
        .glass-effect { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .animate-fade-in { animation: fadeIn 0.6s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-slide-in { animation: slideIn 0.8s ease-out; }
        @keyframes slideIn { from { opacity: 0; transform: translateX(-30px); } to { opacity: 1; transform: translateX(0); } }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen">
    <!-- Header Banner Ad -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-center py-2">
        <ins class="adsbygoogle block" data-ad-client="ca-pub-XXXXXXXXX" data-ad-slot="XXXXXXXXX" data-ad-format="banner" data-full-width-responsive="true"></ins>
    </div>

    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-200/50 sticky top-0 z-50 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300">
                            <i class="fas fa-blog text-white text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold gradient-text">TechBlog Pro</h1>
                            <p class="text-xs text-gray-500">Technology Insights</p>
                        </div>
                    </a>
                    
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-200 {{ request()->routeIs('home') ? 'text-blue-600 border-b-2 border-blue-600 pb-1' : '' }}">Home</a>
                        <a href="{{ route('blog.index') }}" class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-200 {{ request()->routeIs('blog.*') ? 'text-blue-600 border-b-2 border-blue-600 pb-1' : '' }}">Blog</a>
                        <div class="relative group">
                            <button class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-200 flex items-center space-x-1">
                                <span>Categories</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div class="absolute top-full left-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2">
                                <div class="py-2">
                                    <a href="{{ route('blog.category', 'technology') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-200">Technology</a>
                                    <a href="{{ route('blog.category', 'development') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-200">Development</a>
                                    <a href="{{ route('blog.category', 'marketing') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-200">Marketing</a>
                                    <a href="{{ route('blog.category', 'design') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-200">Design</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center space-x-6">
                    <!-- Search -->
                    <form action="{{ route('blog.search') }}" method="GET" class="hidden md:block">
                        <div class="relative">
                            <input type="text" name="q" placeholder="Search articles..." class="w-64 pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white/80 backdrop-blur-sm">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                    </form>

                    <!-- Auth Links -->
                    @if(session('user_logged_in'))
                        <div class="relative group">
                            <button class="flex items-center space-x-2 text-gray-700 hover:text-blue-600 transition-colors duration-200">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-sm font-medium">
                                    {{ substr(session('user.name'), 0, 1) }}
                                </div>
                                <span class="hidden md:block font-medium">{{ session('user.name') }}</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div class="absolute top-full right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                                <div class="py-2">
                                    <a href="{{ route('user.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-200">
                                        <i class="fas fa-tachometer-alt w-4"></i> Dashboard
                                    </a>
                                    <a href="{{ route('user.profile') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-200">
                                        <i class="fas fa-user w-4"></i> Profile
                                    </a>
                                    <form action="{{ route('logout') }}" method="POST" class="block">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-red-50 hover:text-red-600 transition-colors duration-200">
                                            <i class="fas fa-sign-out-alt w-4"></i> Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-200">Login</a>
                            <a href="{{ route('register') }}" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2 rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl">Get Started</a>
                        </div>
                    @endif

                    <!-- Admin Link -->
                    <a href="{{ route('admin.login') }}" class="hidden md:flex items-center space-x-2 text-gray-600 hover:text-blue-600 transition-colors duration-200">
                        <i class="fas fa-cog"></i>
                        <span class="text-sm">Admin</span>
                    </a>

                    <!-- Mobile Menu Button -->
                    <button class="md:hidden text-gray-700 hover:text-blue-600" onclick="toggleMobileMenu()">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="md:hidden bg-white border-t border-gray-200 hidden">
            <div class="px-4 py-4 space-y-4">
                <form action="{{ route('blog.search') }}" method="GET" class="mb-4">
                    <div class="relative">
                        <input type="text" name="q" placeholder="Search articles..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </form>
                <a href="{{ route('home') }}" class="block text-gray-700 hover:text-blue-600 font-medium">Home</a>
                <a href="{{ route('blog.index') }}" class="block text-gray-700 hover:text-blue-600 font-medium">Blog</a>
                <div class="space-y-2 pl-4">
                    <a href="{{ route('blog.category', 'technology') }}" class="block text-gray-600 hover:text-blue-600">Technology</a>
                    <a href="{{ route('blog.category', 'development') }}" class="block text-gray-600 hover:text-blue-600">Development</a>
                    <a href="{{ route('blog.category', 'marketing') }}" class="block text-gray-600 hover:text-blue-600">Marketing</a>
                    <a href="{{ route('blog.category', 'design') }}" class="block text-gray-600 hover:text-blue-600">Design</a>
                </div>
                @if(!session('user_logged_in'))
                    <div class="border-t border-gray-200 pt-4 space-y-2">
                        <a href="{{ route('login') }}" class="block text-gray-700 hover:text-blue-600 font-medium">Login</a>
                        <a href="{{ route('register') }}" class="block bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-lg font-medium text-center">Get Started</a>
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-br from-gray-900 via-blue-900 to-indigo-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-blog text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold">TechBlog Pro</h3>
                            <p class="text-blue-300 text-sm">Technology Insights</p>
                        </div>
                    </div>
                    <p class="text-gray-300 leading-relaxed">
                        Your premier destination for technology insights, development tutorials, and digital marketing strategies. Stay ahead of the curve with expert content.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-blue-600 hover:bg-blue-700 rounded-lg flex items-center justify-center transition-colors duration-200">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-sky-500 hover:bg-sky-600 rounded-lg flex items-center justify-center transition-colors duration-200">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-blue-700 hover:bg-blue-800 rounded-lg flex items-center justify-center transition-colors duration-200">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 hover:bg-gray-800 rounded-lg flex items-center justify-center transition-colors duration-200">
                            <i class="fab fa-github"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="space-y-6">
                    <h4 class="text-xl font-semibold text-white">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center space-x-2"><i class="fas fa-home w-4"></i><span>Home</span></a></li>
                        <li><a href="{{ route('blog.index') }}" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center space-x-2"><i class="fas fa-blog w-4"></i><span>Blog</span></a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center space-x-2"><i class="fas fa-info-circle w-4"></i><span>About Us</span></a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center space-x-2"><i class="fas fa-envelope w-4"></i><span>Contact</span></a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center space-x-2"><i class="fas fa-rss w-4"></i><span>RSS Feed</span></a></li>
                    </ul>
                </div>

                <!-- Categories -->
                <div class="space-y-6">
                    <h4 class="text-xl font-semibold text-white">Categories</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('blog.category', 'technology') }}" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center space-x-2"><i class="fas fa-microchip w-4"></i><span>Technology</span></a></li>
                        <li><a href="{{ route('blog.category', 'development') }}" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center space-x-2"><i class="fas fa-code w-4"></i><span>Development</span></a></li>
                        <li><a href="{{ route('blog.category', 'marketing') }}" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center space-x-2"><i class="fas fa-chart-line w-4"></i><span>Marketing</span></a></li>
                        <li><a href="{{ route('blog.category', 'design') }}" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center space-x-2"><i class="fas fa-palette w-4"></i><span>Design</span></a></li>
                        <li><a href="{{ route('blog.category', 'business') }}" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center space-x-2"><i class="fas fa-briefcase w-4"></i><span>Business</span></a></li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div class="space-y-6">
                    <h4 class="text-xl font-semibold text-white">Stay Updated</h4>
                    <p class="text-gray-300">Subscribe to our newsletter for the latest tech insights and tutorials.</p>
                    <form class="space-y-4">
                        <div>
                            <input type="email" placeholder="Enter your email" class="w-full px-4 py-3 rounded-lg bg-white/10 border border-white/20 text-white placeholder-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-sm">
                        </div>
                        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                            Subscribe Now
                        </button>
                    </form>
                    <p class="text-xs text-gray-400">We respect your privacy. Unsubscribe at any time.</p>
                </div>
            </div>

            <!-- Bottom Footer -->
            <div class="border-t border-white/10 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                <div class="text-gray-300 text-sm">
                    © {{ date('Y') }} TechBlog Pro. All rights reserved.
                </div>
                <div class="flex items-center space-x-6 text-sm text-gray-300">
                    <a href="#" class="hover:text-white transition-colors duration-200">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition-colors duration-200">Terms of Service</a>
                    <a href="#" class="hover:text-white transition-colors duration-200">Cookie Policy</a>
                </div>
                <div class="text-gray-400 text-sm">
                    Made with ❤️ by <span class="text-blue-400">LaraCopilot</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        // Initialize AdSense
        (adsbygoogle = window.adsbygoogle || []).push({});

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Page view tracking
        gtag('event', 'page_view', {
            page_title: document.title,
            page_location: window.location.href
        });
    </script>
</body>
</html>