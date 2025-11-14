@extends('layouts.app')

@section('title', $category['name'] . ' - TechBlog Pro')
@section('description', $category['description'])

@section('content')
<div class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    <!-- Category Header -->
    <section class="bg-gradient-to-r from-blue-900 via-indigo-900 to-purple-900 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center animate-fade-in">
                <!-- Breadcrumb -->
                <nav class="mb-8">
                    <div class="flex items-center justify-center space-x-2 text-blue-200">
                        <a href="{{ route('home') }}" class="hover:text-white transition-colors duration-200">Home</a>
                        <i class="fas fa-chevron-right text-xs"></i>
                        <a href="{{ route('blog.index') }}" class="hover:text-white transition-colors duration-200">Blog</a>
                        <i class="fas fa-chevron-right text-xs"></i>
                        <span class="text-white">{{ $category['name'] }}</span>
                    </div>
                </nav>

                <h1 class="text-5xl lg:text-6xl font-bold mb-6">
                    {{ $category['name'] }} <span class="bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">Articles</span>
                </h1>
                <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                    {{ $category['description'] }}
                </p>
            </div>
        </div>
    </section>

    <!-- Articles -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($posts as $index => $post)
                <article class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden hover-lift animate-fade-in" style="animation-delay: {{ $index * 0.1 }}s">
                    <div class="relative overflow-hidden">
                        <img src="{{ $post['featured_image'] }}" alt="{{ $post['title'] }}" class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    
                    <div class="p-6">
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
                        
                        <h3 class="text-xl font-bold text-gray-900 mb-3 hover:text-blue-600 transition-colors duration-300 line-clamp-2">
                            <a href="{{ route('blog.show', $post['slug']) }}">{{ $post['title'] }}</a>
                        </h3>
                        
                        <p class="text-gray-600 mb-4 line-clamp-3">
                            {{ $post['excerpt'] }}
                        </p>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500 text-sm">{{ $post['read_time'] }}</span>
                            <a href="{{ route('blog.show', $post['slug']) }}" class="inline-flex items-center space-x-2 text-blue-600 hover:text-blue-700 font-medium transition-colors duration-200">
                                <span>Read More</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex justify-center space-x-2 pt-16">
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
    </section>
</div>
@endsection