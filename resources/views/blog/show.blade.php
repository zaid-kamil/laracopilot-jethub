@extends('layouts.app')

@section('title', $post['title'] . ' - TechBlog Pro')
@section('description', $post['excerpt'])

@section('content')
<div class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    <!-- Article Header -->
    <section class="relative bg-gradient-to-br from-blue-900 via-indigo-900 to-purple-900 text-white py-20 overflow-hidden">
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="absolute inset-0">
            <img src="{{ $post['featured_image'] }}" alt="{{ $post['title'] }}" class="w-full h-full object-cover opacity-30">
        </div>
        
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="animate-fade-in">
                <!-- Breadcrumb -->
                <nav class="mb-8">
                    <div class="flex items-center space-x-2 text-blue-200">
                        <a href="{{ route('home') }}" class="hover:text-white transition-colors duration-200">Home</a>
                        <i class="fas fa-chevron-right text-xs"></i>
                        <a href="{{ route('blog.index') }}" class="hover:text-white transition-colors duration-200">Blog</a>
                        <i class="fas fa-chevron-right text-xs"></i>
                        <a href="{{ route('blog.category', $post['category_slug']) }}" class="hover:text-white transition-colors duration-200">{{ $post['category'] }}</a>
                    </div>
                </nav>

                <!-- Category -->
                <div class="mb-6">
                    <span class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-full text-sm font-medium">
                        {{ $post['category'] }}
                    </span>
                </div>

                <!-- Title -->
                <h1 class="text-4xl lg:text-6xl font-bold mb-8 leading-tight">
                    {{ $post['title'] }}
                </h1>

                <!-- Meta Info -->
                <div class="flex flex-wrap items-center gap-6 text-blue-100">
                    <div class="flex items-center space-x-3">
                        <img src="{{ $post['author_avatar'] }}" alt="{{ $post['author'] }}" class="w-12 h-12 rounded-full border-2 border-white/20">
                        <div>
                            <p class="font-semibold text-white">{{ $post['author'] }}</p>
                            <p class="text-sm">Author</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-calendar"></i>
                        <span>{{ date('F j, Y', strtotime($post['published_at'])) }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-clock"></i>
                        <span>{{ $post['read_time'] }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-eye"></i>
                        <span>{{ number_format($post['views']) }} views</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-comment"></i>
                        <span>{{ $post['comments_count'] }} comments</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Article Content -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-3">
                    <article class="bg-white rounded-2xl shadow-lg p-8 lg:p-12 animate-fade-in">
                        <!-- Social Share -->
                        <div class="flex items-center justify-between mb-8 pb-8 border-b border-gray-200">
                            <div class="flex items-center space-x-4">
                                <span class="text-gray-600 font-medium">Share this article:</span>
                                <div class="flex space-x-3">
                                    <a href="#" class="w-10 h-10 bg-blue-600 hover:bg-blue-700 text-white rounded-lg flex items-center justify-center transition-colors duration-200">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a href="#" class="w-10 h-10 bg-sky-500 hover:bg-sky-600 text-white rounded-lg flex items-center justify-center transition-colors duration-200">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                    <a href="#" class="w-10 h-10 bg-blue-700 hover:bg-blue-800 text-white rounded-lg flex items-center justify-center transition-colors duration-200">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                    <a href="#" class="w-10 h-10 bg-red-600 hover:bg-red-700 text-white rounded-lg flex items-center justify-center transition-colors duration-200">
                                        <i class="fab fa-pinterest-p"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="text-gray-500 text-sm">
                                Last updated: {{ date('M j, Y', strtotime($post['updated_at'])) }}
                            </div>
                        </div>

                        <!-- Article Body -->
                        <div class="prose prose-lg max-w-none">
                            {!! $post['content'] !!}
                        </div>

                        <!-- Tags -->
                        <div class="mt-12 pt-8 border-t border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Tags</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($post['tags'] as $tag)
                                <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-sm font-medium hover:bg-blue-100 transition-colors duration-200 cursor-pointer">
                                    {{ $tag }}
                                </span>
                                @endforeach
                            </div>
                        </div>

                        <!-- Author Bio -->
                        <div class="mt-12 pt-8 border-t border-gray-200">
                            <div class="flex items-start space-x-6">
                                <img src="{{ $post['author_avatar'] }}" alt="{{ $post['author'] }}" class="w-20 h-20 rounded-full">
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $post['author'] }}</h3>
                                    <p class="text-gray-600 mb-4">{{ $post['author_bio'] }}</p>
                                    <a href="{{ route('blog.author', $post['author_slug']) }}" class="inline-flex items-center space-x-2 text-blue-600 hover:text-blue-700 font-medium transition-colors duration-200">
                                        <span>View all posts by {{ $post['author'] }}</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>

                    <!-- Ad Space -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 mt-8">
                        <p class="text-gray-500 text-sm mb-4 text-center">Advertisement</p>
                        <ins class="adsbygoogle block" data-ad-client="ca-pub-XXXXXXXXX" data-ad-slot="XXXXXXXXX" data-ad-format="horizontal" data-full-width-responsive="true"></ins>
                    </div>

                    <!-- Related Posts -->
                    <section class="mt-16">
                        <h2 class="text-3xl font-bold text-gray-900 mb-8">Related Articles</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            @foreach($relatedPosts as $relatedPost)
                            <article class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden hover-lift">
                                <div class="relative">
                                    <img src="{{ $relatedPost['featured_image'] }}" alt="{{ $relatedPost['title'] }}" class="w-full h-48 object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-xl font-bold text-gray-900 mb-3 hover:text-blue-600 transition-colors duration-300 line-clamp-2">
                                        <a href="{{ route('blog.show', $relatedPost['slug']) }}">{{ $relatedPost['title'] }}</a>
                                    </h3>
                                    <p class="text-gray-500 text-sm mb-4">{{ date('M j, Y', strtotime($relatedPost['published_at'])) }}</p>
                                    <a href="{{ route('blog.show', $relatedPost['slug']) }}" class="inline-flex items-center space-x-2 text-blue-600 hover:text-blue-700 font-medium transition-colors duration-200">
                                        <span>Read More</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </article>
                            @endforeach
                        </div>
                    </section>

                    <!-- Comments Section -->
                    <section class="mt-16">
                        <div class="bg-white rounded-2xl shadow-lg p-8">
                            <h2 class="text-3xl font-bold text-gray-900 mb-8">Comments ({{ count($comments) }})</h2>

                            <!-- Comment Form -->
                            <form class="mb-12 p-6 bg-gray-50 rounded-xl">
                                <h3 class="text-xl font-semibold text-gray-900 mb-6">Leave a Comment</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <input type="text" placeholder="Your Name" class="px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <input type="email" placeholder="Your Email" class="px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <textarea rows="4" placeholder="Your Comment" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent mb-6"></textarea>
                                <button type="submit" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-3 rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                                    Post Comment
                                </button>
                            </form>

                            <!-- Comments List -->
                            <div class="space-y-8">
                                @foreach($comments as $comment)
                                <div class="flex space-x-4">
                                    <img src="{{ $comment['author_avatar'] }}" alt="{{ $comment['author'] }}" class="w-12 h-12 rounded-full flex-shrink-0">
                                    <div class="flex-1">
                                        <div class="bg-gray-50 rounded-xl p-6">
                                            <div class="flex items-center justify-between mb-3">
                                                <h4 class="font-semibold text-gray-900">{{ $comment['author'] }}</h4>
                                                <span class="text-gray-500 text-sm">{{ date('M j, Y \a\t g:i A', strtotime($comment['created_at'])) }}</span>
                                            </div>
                                            <p class="text-gray-700">{{ $comment['content'] }}</p>
                                            <button class="mt-3 text-blue-600 hover:text-blue-700 text-sm font-medium transition-colors duration-200">
                                                Reply
                                            </button>
                                        </div>

                                        <!-- Replies -->
                                        @if(count($comment['replies']) > 0)
                                        <div class="ml-8 mt-4 space-y-4">
                                            @foreach($comment['replies'] as $reply)
                                            <div class="flex space-x-4">
                                                <img src="{{ $reply['author_avatar'] }}" alt="{{ $reply['author'] }}" class="w-10 h-10 rounded-full flex-shrink-0">
                                                <div class="flex-1">
                                                    <div class="bg-blue-50 rounded-xl p-4">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <h5 class="font-semibold text-gray-900">{{ $reply['author'] }}</h5>
                                                            <span class="text-gray-500 text-sm">{{ date('M j, Y \a\t g:i A', strtotime($reply['created_at'])) }}</span>
                                                        </div>
                                                        <p class="text-gray-700">{{ $reply['content'] }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Sidebar -->
                <div class="space-y-8">
                    <!-- Table of Contents -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-24">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Table of Contents</h3>
                        <nav class="space-y-2">
                            <a href="#section-1" class="block text-blue-600 hover:text-blue-700 transition-colors duration-200">1. AI-Powered Development Tools</a>
                            <a href="#section-2" class="block text-blue-600 hover:text-blue-700 transition-colors duration-200">2. WebAssembly (WASM) Adoption</a>
                            <a href="#section-3" class="block text-blue-600 hover:text-blue-700 transition-colors duration-200">3. Progressive Web Apps (PWAs)</a>
                            <a href="#section-4" class="block text-blue-600 hover:text-blue-700 transition-colors duration-200">4. Serverless Architecture</a>
                            <a href="#section-5" class="block text-blue-600 hover:text-blue-700 transition-colors duration-200">5. Edge Computing</a>
                        </nav>
                    </div>

                    <!-- Ad Space -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <p class="text-gray-500 text-sm mb-4 text-center">Advertisement</p>
                        <ins class="adsbygoogle block" data-ad-client="ca-pub-XXXXXXXXX" data-ad-slot="XXXXXXXXX" data-ad-format="rectangle" data-full-width-responsive="true"></ins>
                    </div>

                    <!-- Newsletter -->
                    <div class="bg-gradient-to-br from-blue-600 to-purple-700 rounded-2xl p-6 text-white">
                        <h3 class="text-xl font-bold mb-3">Stay Updated</h3>
                        <p class="text-blue-100 mb-4 text-sm">Get the latest articles delivered to your inbox.</p>
                        <form class="space-y-3">
                            <input type="email" placeholder="Your email" class="w-full px-4 py-2 rounded-lg bg-white/10 border border-white/20 text-white placeholder-blue-200 focus:ring-2 focus:ring-blue-400 focus:border-transparent backdrop-blur-sm text-sm">
                            <button type="submit" class="w-full bg-white text-blue-600 px-4 py-2 rounded-lg font-semibold hover:bg-blue-50 transition-colors duration-200 text-sm">
                                Subscribe
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
// Initialize ads
(adsbygoogle = window.adsbygoogle || []).push({});

// Smooth scrolling for table of contents
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Track article reading progress
let readingProgress = 0;
window.addEventListener('scroll', () => {
    const article = document.querySelector('article');
    if (article) {
        const articleHeight = article.offsetHeight;
        const windowHeight = window.innerHeight;
        const scrollTop = window.scrollY;
        const progress = Math.min(100, Math.max(0, ((scrollTop - article.offsetTop + windowHeight) / articleHeight) * 100));
        
        if (progress > readingProgress) {
            readingProgress = Math.floor(progress / 25) * 25; // Track in 25% increments
            if (readingProgress > 0) {
                gtag('event', 'scroll', {
                    event_category: 'Article Reading',
                    event_label: '{{ $post['title'] }}',
                    value: readingProgress
                });
            }
        }
    }
});

// Track social shares
document.querySelectorAll('a[href*="facebook"], a[href*="twitter"], a[href*="linkedin"], a[href*="pinterest"]').forEach(link => {
    link.addEventListener('click', function() {
        const platform = this.href.includes('facebook') ? 'Facebook' : 
                         this.href.includes('twitter') ? 'Twitter' :
                         this.href.includes('linkedin') ? 'LinkedIn' : 'Pinterest';
        
        gtag('event', 'share', {
            method: platform,
            content_type: 'article',
            content_id: '{{ $post['slug'] }}'
        });
    });
});
</script>

<style>
.prose h2 {
    @apply text-2xl font-bold text-gray-900 mt-8 mb-4;
}

.prose h3 {
    @apply text-xl font-semibold text-gray-900 mt-6 mb-3;
}

.prose p {
    @apply text-gray-700 leading-relaxed mb-6;
}

.prose ul, .prose ol {
    @apply mb-6 pl-6;
}

.prose li {
    @apply mb-2 text-gray-700;
}

.prose a {
    @apply text-blue-600 hover:text-blue-700 underline;
}

.prose blockquote {
    @apply border-l-4 border-blue-500 pl-6 italic text-gray-600 my-6;
}

.prose code {
    @apply bg-gray-100 px-2 py-1 rounded text-sm font-mono;
}

.prose pre {
    @apply bg-gray-900 text-white p-6 rounded-lg overflow-x-auto my-6;
}
</style>
@endsection