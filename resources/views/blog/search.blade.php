@extends('layouts.app')

@section('title', 'Search Results - TechBlog Pro')

@section('content')
<div class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    <!-- Search Header -->
    <section class="bg-gradient-to-r from-blue-900 via-indigo-900 to-purple-900 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-5xl font-bold mb-6">Search Results</h1>
                @if($query)
                    <p class="text-xl text-blue-100 mb-8">
                        {{ count($posts) }} results found for "<span class="font-semibold">{{ $query }}</span>"
                    </p>
                @endif
                
                <form action="{{ route('blog.search') }}" method="GET" class="max-w-2xl mx-auto">
                    <div class="relative">
                        <input type="text" name="q" value="{{ $query }}" placeholder="Search articles, tutorials, and guides..." class="w-full px-6 py-4 pl-14 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-blue-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-sm text-lg">
                        <i class="fas fa-search absolute left-5 top-5 text-blue-300"></i>
                        <button type="submit" class="absolute right-2 top-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2 rounded-xl font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-200">
                            Search
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Search Results -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(count($posts) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($posts as $post)
                    <article class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden hover-lift">
                        <img src="{{ $post['featured_image'] }}" alt="{{ $post['title'] }}" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <div class="flex items-center space-x-4 mb-4">
                                <span class="text-gray-500 text-sm">{{ $post['author'] }}</span>
                                <span class="text-gray-500 text-sm">{{ date('M j, Y', strtotime($post['published_at'])) }}</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3 hover:text-blue-600 transition-colors duration-300">
                                <a href="{{ route('blog.show', $post['slug']) }}">{{ $post['title'] }}</a>
                            </h3>
                            <p class="text-gray-600 mb-4">{{ $post['excerpt'] }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-500 text-sm">{{ $post['read_time'] }}</span>
                                <a href="{{ route('blog.show', $post['slug']) }}" class="inline-flex items-center space-x-2 text-blue-600 hover:text-blue-700 font-medium">
                                    <span>Read More</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>
            @else
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-search text-3xl text-gray-400"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">No results found</h2>
                    <p class="text-gray-600 mb-8">Try searching with different keywords or browse our categories.</p>
                    <a href="{{ route('blog.index') }}" class="inline-flex items-center space-x-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-xl font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-200">
                        <span>Browse All Articles</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection