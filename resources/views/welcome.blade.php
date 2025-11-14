@extends('layouts.app')

@section('title', 'TechBlog Pro - Latest Technology Insights & Tutorials')
@section('description', 'Discover the latest in technology, web development, and digital marketing with expert insights and comprehensive tutorials.')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-blue-900 via-indigo-900 to-purple-900 text-white overflow-hidden">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="absolute inset-0">
        <div class="absolute top-20 left-20 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-20 right-20 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl animate-pulse delay-1000"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-8 animate-fade-in">
                <div class="space-y-6">
                    <h1 class="text-5xl lg:text-7xl font-bold leading-tight">
                        Stay Ahead in
                        <span class="bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">
                            Technology
                        </span>
                    </h1>
                    <p class="text-xl lg:text-2xl text-blue-100 leading-relaxed">
                        Discover cutting-edge insights, expert tutorials, and the latest trends in web development, AI, and digital innovation.
                    </p>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('blog.index') }}" class="group bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-4 rounded-xl font-semibold text-lg hover:from-blue-700 hover:to-purple-700 transition-all duration-300 shadow-2xl hover:shadow-blue-500/25 flex items-center space-x-2">
                        <span>Explore Articles</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                    </a>
                    <a href="{{ route('register') }}" class="group bg-white/10 backdrop-blur-sm text-white px-8 py-4 rounded-xl font-semibold text-lg hover:bg-white/20 transition-all duration-300 border border-white/20 flex items-center space-x-2">
                        <span>Join Community</span>
                        <i class="fas fa-users group-hover:scale-110 transition-transform duration-300"></i>
                    </a>
                </div>

                <div class="flex items-center space-x-8 text-blue-200">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-white">500+</div>
                        <div class="text-sm">Articles</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-white">50K+</div>
                        <div class="text-sm">Readers</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-white">95%</div>
                        <div class="text-sm">Satisfaction</div>
                    </div>
                </div>
            </div>

            <div class="relative animate-slide-in">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop" alt="Technology Dashboard" class="rounded-2xl shadow-2xl">
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-900/50 to-transparent rounded-2xl"></div>
                </div>
                <div class="absolute -bottom-6 -left-6 bg-white rounded-xl p-4 shadow-xl">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                        <span class="text-gray-700 font-medium">Live Updates</span>
                    </div>
                </div>
                <div class="absolute -top-6 -right-6 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl p-4 shadow-xl">
                    <div class="text-2xl font-bold">24/7</div>
                    <div class="text-sm opacity-90">Content</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Articles -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-fade-in">
            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                Featured <span class="gradient-text">Articles</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Dive deep into the latest technology trends with our expertly crafted articles and comprehensive tutorials.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @foreach($featuredPosts as $index => $post)
            <article class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden hover-lift animate-fade-in" style="animation-delay: {{ $index * 0.2 }}s">
                <div class="relative overflow-hidden">
                    <img src="{{ $post['featured_image'] }}" alt="{{ $post['title'] }}" class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                            {{ $post['category'] }}
                        </span>
                    </div>
                    <div class="absolute bottom-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="bg-white/90 backdrop-blur-sm rounded-lg px-3 py-1 text-sm font-medium text-gray-800">
                            {{ $post['read_time'] }}
                        </div>
                    </div>
                </div>
                
                <div class="p-8">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="flex items-center space-x-2 text-gray-500 text-sm">
                            <i class="fas fa-user"></i>
                            <span>{{ $post['author'] }}</span>
                        </div>
                        <div class="flex items-center space-x-2 text-gray-500 text-sm">
                            <i class="fas fa-calendar"></i>
                            <span>{{ date('M j, Y', strtotime($post['published_at'])) }}</span>
                        </div>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-blue-600 transition-colors duration-300 line-clamp-2">
                        {{ $post['title'] }}
                    </h3>
                    
                    <p class="text-gray-600 mb-6 line-clamp-3">
                        {{ $post['excerpt'] }}
                    </p>
                    
                    <div class="flex items-center justify-between">
                        <a href="{{ route('blog.show', $post['slug']) }}" class="group/link inline-flex items-center space-x-2 text-blue-600 hover:text-blue-700 font-medium transition-colors duration-200">
                            <span>Read More</span>
                            <i class="fas fa-arrow-right group-hover/link:translate-x-1 transition-transform duration-200"></i>
                        </a>
                        
                        <div class="flex items-center space-x-4 text-gray-400 text-sm">
                            <div class="flex items-center space-x-1">
                                <i class="fas fa-eye"></i>
                                <span>{{ number_format($post['views']) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

<!-- Ad Section -->
<section class="py-8 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <ins class="adsbygoogle block" data-ad-client="ca-pub-XXXXXXXXX" data-ad-slot="XXXXXXXXX" data-ad-format="horizontal" data-full-width-responsive="true"></ins>
    </div>
</section>

<!-- Categories Section -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-fade-in">
            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                Explore <span class="gradient-text">Categories</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Find content tailored to your interests across our comprehensive range of technology topics.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
            @foreach($categories as $index => $category)
            <a href="{{ route('blog.category', $category['slug']) }}" class="group relative bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden hover-lift animate-fade-in" style="animation-delay: {{ $index * 0.1 }}s">
                <div class="absolute inset-0 {{ $category['color'] }} opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                <div class="relative z-10">
                    <div class="w-16 h-16 {{ $category['color'] }} rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-{{ $category['slug'] === 'technology' ? 'microchip' : ($category['slug'] === 'development' ? 'code' : ($category['slug'] === 'marketing' ? 'chart-line' : ($category['slug'] === 'design' ? 'palette' : 'briefcase'))) }} text-white text-2xl"></i>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors duration-300">
                        {{ $category['name'] }}
                    </h3>
                    
                    <p class="text-gray-600 text-sm mb-4">
                        {{ $category['count'] }} articles
                    </p>
                    
                    <div class="flex items-center text-blue-600 group-hover:text-blue-700 font-medium text-sm">
                        <span>Explore</span>
                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform duration-200"></i>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Recent Posts -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-16">
            <div class="animate-fade-in">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                    Recent <span class="gradient-text">Posts</span>
                </h2>
                <p class="text-xl text-gray-600">
                    Stay updated with our latest insights and tutorials.
                </p>
            </div>
            <a href="{{ route('blog.index') }}" class="hidden md:inline-flex items-center space-x-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-xl font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                <span>View All</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($recentPosts as $index => $post)
            <article class="group flex space-x-6 bg-gray-50 hover:bg-white rounded-2xl p-6 hover:shadow-xl transition-all duration-300 animate-fade-in" style="animation-delay: {{ $index * 0.2 }}s">
                <div class="flex-shrink-0">
                    <img src="{{ $post['featured_image'] }}" alt="{{ $post['title'] }}" class="w-32 h-32 object-cover rounded-xl group-hover:scale-105 transition-transform duration-300">
                </div>
                
                <div class="flex-1 space-y-4">
                    <div class="flex items-center space-x-4">
                        <span class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                            {{ $post['category'] }}
                        </span>
                        <span class="text-gray-500 text-sm">{{ $post['read_time'] }}</span>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors duration-300 line-clamp-2">
                        {{ $post['title'] }}
                    </h3>
                    
                    <p class="text-gray-600 line-clamp-2">
                        {{ $post['excerpt'] }}
                    </p>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2 text-gray-500 text-sm">
                            <span>{{ $post['author'] }}</span>
                            <span>•</span>
                            <span>{{ date('M j', strtotime($post['published_at'])) }}</span>
                        </div>
                        
                        <a href="{{ route('blog.show', $post['slug']) }}" class="group/link inline-flex items-center space-x-2 text-blue-600 hover:text-blue-700 font-medium transition-colors duration-200">
                            <span>Read</span>
                            <i class="fas fa-arrow-right group-hover/link:translate-x-1 transition-transform duration-200"></i>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <div class="text-center mt-12 md:hidden">
            <a href="{{ route('blog.index') }}" class="inline-flex items-center space-x-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-xl font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                <span>View All Posts</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-20 bg-gradient-to-br from-blue-900 via-indigo-900 to-purple-900 text-white relative overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute top-20 left-20 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-20 right-20 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl animate-pulse delay-1000"></div>
    </div>
    
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="animate-fade-in">
            <h2 class="text-4xl lg:text-5xl font-bold mb-6">
                Never Miss an <span class="bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">Update</span>
            </h2>
            <p class="text-xl text-blue-100 mb-12 max-w-2xl mx-auto">
                Join over 50,000 developers and tech enthusiasts who get our latest articles and tutorials delivered straight to their inbox.
            </p>
        </div>

        <form class="max-w-md mx-auto space-y-6 animate-fade-in" style="animation-delay: 0.2s">
            <div class="relative">
                <input type="email" placeholder="Enter your email address" class="w-full px-6 py-4 rounded-xl bg-white/10 border border-white/20 text-white placeholder-blue-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-sm text-lg">
                <div class="absolute right-2 top-2">
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2 rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                        Subscribe
                    </button>
                </div>
            </div>
            <p class="text-blue-200 text-sm">
                <i class="fas fa-shield-alt mr-1"></i>
                We respect your privacy. Unsubscribe at any time.
            </p>
        </form>

        <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 animate-fade-in" style="animation-delay: 0.4s">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-newspaper text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Weekly Digest</h3>
                <p class="text-blue-200">Get the best articles from the week</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-rocket text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Early Access</h3>
                <p class="text-blue-200">Be the first to read new content</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-pink-500 to-red-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-gift text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Exclusive Content</h3>
                <p class="text-blue-200">Subscriber-only tutorials and guides</p>
            </div>
        </div>
    </div>
</section>

<script>
// Initialize ads
(adsbygoogle = window.adsbygoogle || []).push({});

// Animate elements on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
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