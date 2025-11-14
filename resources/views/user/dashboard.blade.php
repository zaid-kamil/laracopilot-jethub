@extends('layouts.app')

@section('title', 'Dashboard - TechBlog Pro')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-900 via-indigo-900 to-purple-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center text-2xl font-bold">
                    {{ substr($user['name'], 0, 1) }}
                </div>
                <div>
                    <h1 class="text-3xl font-bold">Welcome back, {{ $user['name'] }}!</h1>
                    <p class="text-blue-200">{{ ucfirst($user['role']) }} Dashboard</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-file-alt text-white text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold text-gray-900">{{ $stats['posts_published'] }}</span>
                </div>
                <h3 class="font-semibold text-gray-900">Posts Published</h3>
                <p class="text-gray-600 text-sm">Total articles written</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-eye text-white text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_views']) }}</span>
                </div>
                <h3 class="font-semibold text-gray-900">Total Views</h3>
                <p class="text-gray-600 text-sm">Article views received</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-comment text-white text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold text-gray-900">{{ $stats['total_comments'] }}</span>
                </div>
                <h3 class="font-semibold text-gray-900">Comments</h3>
                <p class="text-gray-600 text-sm">Reader engagement</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-users text-white text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold text-gray-900">{{ $stats['followers'] }}</span>
                </div>
                <h3 class="font-semibold text-gray-900">Followers</h3>
                <p class="text-gray-600 text-sm">People following you</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Posts -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Recent Posts</h2>
                    <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">View All</a>
                </div>
                
                <div class="space-y-4">
                    @foreach($recentPosts as $post)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-200">
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 mb-1">{{ $post['title'] }}</h3>
                            <div class="flex items-center space-x-4 text-sm text-gray-600">
                                <span class="flex items-center space-x-1">
                                    <i class="fas fa-circle text-xs {{ $post['status'] === 'published' ? 'text-green-500' : 'text-yellow-500' }}"></i>
                                    <span>{{ ucfirst($post['status']) }}</span>
                                </span>
                                <span>{{ $post['views'] }} views</span>
                                <span>{{ $post['comments'] }} comments</span>
                            </div>
                        </div>
                        <div class="text-right">
                            @if($post['published_at'])
                                <p class="text-sm text-gray-600">{{ date('M j, Y', strtotime($post['published_at'])) }}</p>
                            @else
                                <p class="text-sm text-gray-500">Draft</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Quick Actions</h2>
                
                <div class="grid grid-cols-2 gap-4">
                    <a href="#" class="group p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl hover:from-blue-100 hover:to-blue-200 transition-all duration-300">
                        <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-plus text-white text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900">New Post</h3>
                        <p class="text-gray-600 text-sm">Create article</p>
                    </a>

                    <a href="{{ route('user.profile') }}" class="group p-6 bg-gradient-to-br from-green-50 to-green-100 rounded-xl hover:from-green-100 hover:to-green-200 transition-all duration-300">
                        <div class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-user text-white text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900">Profile</h3>
                        <p class="text-gray-600 text-sm">Edit details</p>
                    </a>

                    <a href="#" class="group p-6 bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl hover:from-purple-100 hover:to-purple-200 transition-all duration-300">
                        <div class="w-12 h-12 bg-purple-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-chart-bar text-white text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900">Analytics</h3>
                        <p class="text-gray-600 text-sm">View stats</p>
                    </a>

                    <a href="#" class="group p-6 bg-gradient-to-br from-orange-50 to-orange-100 rounded-xl hover:from-orange-100 hover:to-orange-200 transition-all duration-300">
                        <div class="w-12 h-12 bg-orange-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-cog text-white text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900">Settings</h3>
                        <p class="text-gray-600 text-sm">Preferences</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection