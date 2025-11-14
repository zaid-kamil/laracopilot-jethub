@extends('layouts.app')

@section('title', 'Blog - TechBlog Pro')
@section('description', 'Browse our comprehensive collection of technology articles, tutorials, and insights.')

@section('content')
<div class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen">
    <!-- Header -->
    <section class="bg-gradient-to-r from-blue-900 via-indigo-900 to-purple-900 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center animate-fade-in">
                <h1 class="text-5xl lg:text-6xl font-bold mb-6">
                    Technology <span class="bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">Blog</span>
                </h1>
                <p class="text-xl text-blue-100 max-w-3xl mx-auto mb-8">
                    Explore our comprehensive collection of articles covering the latest in technology, development, and digital innovation.
                </p>
                
                <!-- Search Bar -->
                <form action="{{ route('blog.search') }}" method="GET" class="max-w-2xl mx-auto">
                    <div class="relative">
                        <input type="text" name="q" placeholder="Search articles, tutorials, and guides..." class="w-full px-6 py-4 pl-14 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-blue-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-sm text-lg">
                        <i class="fas fa-search absolute left-5 top-5 text-blue-300"></i>
                        <button type="submit" class="absolute right-2 top-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2 rounded-xl font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-200">
                            Search
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Categories Filter -->
    <section class="py-8 bg-white/80 backdrop-blur-sm border-b border-gray-200/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('blog.index') }}" class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg">
                    All Posts
                </a>
                @foreach($categories as $category)
                <a href="{{ route('blog.category', $category['slug']) }}" class="px-6 py-3 rounded-xl bg-white text-gray-700 hover:bg-blue-50 hover:text-blue-600 font-medium transition-all duration-200 shadow-md hover:shadow-lg border border-gray-200">
                    {{ $category['name'] }} ({{ $category['count'] }})
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Blog Posts -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    @foreach($posts as $index => $post)
                    <article class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden hover-lift animate-fade-in" style="animation-delay: {{ $index * 0.1 }}s">
                        <div class="md:flex">
                            <div class="md:w-1/3 relative overflow-hidden">
                                <img src="{{ $post['featured_image'] }}" alt="{{ $post['title'] }}" class="w-full h-64 md:h-full object-cover hover:scale-110 transition-transform duration-500">
                                <div class="absolute top-4 left-4">
                                    <span class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                                        {{ $post['category'] }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="md:w-2/3 p-8">
                                <div class="flex items-center space-x-4 mb-4">
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ $post['author_avatar'] }}" alt="{{ $post['author'] }}" class="w-8 h-8 rounded-full">
                                        <span class="text-gray-600 text-sm font-medium">{{ $post['author'] }}</span>
                                    </div>
                                    <div class="flex items-center space-x-2 text-gray-500 text-sm">
                                        <i class="fas fa-calendar"></i>
                                        <span>{{ date('M j, Y', strtotime($post['published_at'])) }}</span>
                                    </div>
                                    <div class="flex items-center space-x-2 text-gray-500 text-sm">
                                        <i class="fas fa-clock"></i>
                                        <span>{{ $post['read_time'] }}</span>
                                    </div>
                                </div>
                                
                                <h2 class="text-2xl font-bold text-gray-900 mb-4 hover:text-blue-600 transition-colors duration-300 line-clamp-2">
                                    <a href="{{ route('blog.show', $post['slug']) }}">{{ $post['title'] }}</a>
                                </h2>
                                
                                <p class="text-gray-600 mb-6 line-clamp-3">
                                    {{ $post['excerpt'] }}
                                </p>
                                
                                <div class="flex items-center justify-between">
                                    <a href="{{ route('blog.show', $post['slug']) }}" class="group inline-flex items-center space-x-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-xl font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                                        <span>Read Article</span>
                                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-200"></i>
                                    </a>
                                    
                                    <div class="flex items-center space-x-6 text-gray-400">
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-eye"></i>
                                            <span class="text-sm">{{ number_format($post['views']) }}</span>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-comment"></i>
                                            <span class="text-sm">{{ $post['comments_count'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                    @endforeach

                    <!-- Pagination -->
                    <div class="flex justify-center space-x-2 pt-8">
                        <button class="px-4 py-2 rounded-lg bg-gray-200 text-gray-400 cursor-not-allowed">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="px-4 py-2 rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium">1</button>
                        <button class="px-4 py-2 rounded-lg bg-white text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-200">2</button>
                        <button class="px-4 py-2 rounded-lg bg-white text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-200">3</button>
                        <button class="px-4 py-2 rounded-lg bg-white text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-200">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-8">
                    <!-- Ad Space -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <p class="text-gray-500 text-sm mb-4 text-center">Advertisement</p>
                        <ins class="adsbygoogle block" data-ad-client="ca-pub-XXXXXXXXX" data-ad-slot="XXXXXXXXX" data-ad-format="rectangle" data-full-width-responsive="true"></ins>
                    </div>

                    <!-- Categories -->
                    <div class="bg-white rounded-2xl p-8 shadow-lg">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Categories</h3>
                        <div class="space-y-3">
                            @foreach($categories as $category)
                            <a href="{{ route('blog.category', $category['slug']) }}" class="flex items-center justify-between p-3 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition-all duration-200 group">
                                <span class="font-medium">{{ $category['name'] }}</span>
                                <span class="bg-gray-100 group-hover:bg-blue-100 text-gray-600 group-hover:text-blue-600 px-3 py-1 rounded-full text-sm transition-colors duration-200">{{ $category['count'] }}</span>
                            </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Newsletter Signup -->
                    <div class="bg-gradient-to-br from-blue-600 to-purple-700 rounded-2xl p-8 text-white shadow-lg">
                        <h3 class="text-2xl font-bold mb-4">Stay Updated</h3>
                        <p class="text-blue-100 mb-6">Get the latest articles delivered to your inbox.</p>
                        <form class="space-y-4">
                            <input type="email" placeholder="Your email address" class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-blue-200 focus:ring-2 focus:ring-blue-400 focus:border-transparent backdrop-blur-sm">
                            <button type="submit" class="w-full bg-white text-blue-600 px-6 py-3 rounded-xl font-semibold hover:bg-blue-50 transition-colors duration-200">
                                Subscribe Now
                            </button>
                        </form>
                    </div>

                    <!-- Popular Posts -->
                    <div class="bg-white rounded-2xl p-8 shadow-lg">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Popular Posts</h3>
                        <div class="space-y-6">
                            @foreach($posts->take(3) as $post)
                            <div class="flex space-x-4 group">
                                <img src="{{ $post['featured_image'] }}" alt="{{ $post['title'] }}" class="w-16 h-16 object-cover rounded-lg flex-shrink-0 group-hover:scale-105 transition-transform duration-200">
                                <div>
                                    <h4 class="font-semibold text-gray-900 group-hover:text-blue-600 transition-colors duration-200 line-clamp-2 mb-2">
                                        <a href="{{ route('blog.show', $post['slug']) }}">{{ $post['title'] }}</a>
                                    </h4>
                                    <p class="text-gray-500 text-sm">{{ date('M j, Y', strtotime($post['published_at'])) }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
// Initialize ads
(adsbygoogle = window.adsbygoogle || []).push({});

// Animate elements on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.animate-fade-in').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
});
</script>
@endsection