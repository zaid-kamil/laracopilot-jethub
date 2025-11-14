@extends('layouts.app')

@section('title', $author['name'] . ' - Author - TechBlog Pro')
@section('description', 'Articles by ' . $author['name'])

@section('content')
<div class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    <!-- Author Header -->
    <section class="bg-gradient-to-r from-blue-900 via-indigo-900 to-purple-900 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center animate-fade-in">
                <img src="{{ $author['avatar'] }}" alt="{{ $author['name'] }}" class="w-32 h-32 rounded-full mx-auto mb-6 border-4 border-white/20">
                <h1 class="text-5xl font-bold mb-4">{{ $author['name'] }}</h1>
                <p class="text-xl text-blue-100 max-w-2xl mx-auto mb-6">{{ $author['bio'] }}</p>
                <p class="text-blue-200 mb-8">{{ $author['posts_count'] }} Articles Published</p>
                
                <div class="flex justify-center space-x-4">
                    @foreach($author['social'] as $platform => $url)
                    <a href="{{ $url }}" class="w-12 h-12 bg-white/10 hover:bg-white/20 rounded-lg flex items-center justify-center transition-colors duration-200">
                        <i class="fab fa-{{ $platform }}"></i>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Author's Posts -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-12 text-center">Articles by {{ $author['name'] }}</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($posts as $post)
                <article class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden hover-lift">
                    <img src="{{ $post['featured_image'] }}" alt="{{ $post['title'] }}" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <div class="text-gray-500 text-sm mb-3">{{ date('M j, Y', strtotime($post['published_at'])) }} • {{ $post['read_time'] }}</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 hover:text-blue-600 transition-colors duration-300">
                            <a href="{{ route('blog.show', $post['slug']) }}">{{ $post['title'] }}</a>
                        </h3>
                        <p class="text-gray-600 mb-4">{{ $post['excerpt'] }}</p>
                        <a href="{{ route('blog.show', $post['slug']) }}" class="inline-flex items-center space-x-2 text-blue-600 hover:text-blue-700 font-medium">
                            <span>Read More</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection