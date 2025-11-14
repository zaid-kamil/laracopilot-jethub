@extends('layouts.admin')

@section('title', 'Admin Dashboard - TechBlog Pro')
@section('page-title', 'Dashboard')
@section('page-description', 'Overview of your blog performance and activity')

@section('content')
<div class="space-y-8">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift animate-fade-in">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-file-alt text-white text-xl"></i>
                </div>
                <div class="text-right">
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['total_posts'] }}</p>
                    <p class="text-sm text-gray-600">Total Posts</p>
                </div>
            </div>
            <div class="flex items-center text-sm">
                <span class="text-green-600 font-medium">{{ $stats['published_posts'] }} published</span>
                <span class="text-gray-400 mx-2">•</span>
                <span class="text-yellow-600 font-medium">{{ $stats['draft_posts'] }} drafts</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift animate-fade-in" style="animation-delay: 0.1s">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
                <div class="text-right">
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_users']) }}</p>
                    <p class="text-sm text-gray-600">Total Users</p>
                </div>
            </div>
            <div class="flex items-center text-sm">
                <span class="text-green-600 font-medium">+{{ $stats['new_users_today'] }} today</span>
                <span class="text-gray-400 mx-2">•</span>
                <span class="text-blue-600 font-medium">Active</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift animate-fade-in" style="animation-delay: 0.2s">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-eye text-white text-xl"></i>
                </div>
                <div class="text-right">
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_views']) }}</p>
                    <p class="text-sm text-gray-600">Total Views</p>
                </div>
            </div>
            <div class="flex items-center text-sm">
                <span class="text-green-600 font-medium">+{{ number_format($stats['views_today']) }} today</span>
                <span class="text-gray-400 mx-2">•</span>
                <span class="text-blue-600 font-medium">Trending</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift animate-fade-in" style="animation-delay: 0.3s">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-white text-xl"></i>
                </div>
                <div class="text-right">
                    <p class="text-3xl font-bold text-gray-900">${{ number_format($stats['ad_revenue'], 2) }}</p>
                    <p class="text-sm text-gray-600">Ad Revenue</p>
                </div>
            </div>
            <div class="flex items-center text-sm">
                <span class="text-green-600 font-medium">+${{ number_format($stats['revenue_today'], 2) }} today</span>
                <span class="text-gray-400 mx-2">•</span>
                <span class="text-blue-600 font-medium">Growing</span>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Traffic Chart -->
        <div class="bg-white rounded-2xl shadow-lg p-8 animate-fade-in" style="animation-delay: 0.4s">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900">Website Traffic</h3>
                <select class="text-sm border border-gray-200 rounded-lg px-3 py-1">
                    <option>Last 7 days</option>
                    <option>Last 30 days</option>
                    <option>Last 3 months</option>
                </select>
            </div>
            <canvas id="trafficChart" width="400" height="200"></canvas>
        </div>

        <!-- Revenue Chart -->
        <div class="bg-white rounded-2xl shadow-lg p-8 animate-fade-in" style="animation-delay: 0.5s">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900">Ad Revenue</h3>
                <select class="text-sm border border-gray-200 rounded-lg px-3 py-1">
                    <option>This month</option>
                    <option>Last month</option>
                    <option>This year</option>
                </select>
            </div>
            <canvas id="revenueChart" width="400" height="200"></canvas>
        </div>
    </div>

    <!-- Content Management -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Posts -->
        <div class="bg-white rounded-2xl shadow-lg p-8 animate-fade-in" style="animation-delay: 0.6s">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900">Recent Posts</h3>
                <a href="{{ route('admin.posts') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">View All</a>
            </div>
            <div class="space-y-4">
                @foreach($recentPosts as $post)
                <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-200">
                    <div class="w-2 h-2 rounded-full {{ $post['status'] === 'published' ? 'bg-green-500' : 'bg-yellow-500' }}"></div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-gray-900 line-clamp-1">{{ $post['title'] }}</h4>
                        <div class="flex items-center space-x-4 text-sm text-gray-600 mt-1">
                            <span>{{ $post['author'] }}</span>
                            <span>{{ number_format($post['views']) }} views</span>
                            <span>{{ $post['date'] }}</span>
                        </div>
                    </div>
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $post['status'] === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($post['status']) }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Comments -->
        <div class="bg-white rounded-2xl shadow-lg p-8 animate-fade-in" style="animation-delay: 0.7s">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900">Recent Comments</h3>
                <a href="{{ route('admin.comments') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">View All</a>
            </div>
            <div class="space-y-4">
                @foreach($recentComments as $comment)
                <div class="flex items-start space-x-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-200">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-sm font-medium flex-shrink-0">
                        {{ substr($comment['author'], 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center space-x-2 mb-1">
                            <h4 class="font-semibold text-gray-900 text-sm">{{ $comment['author'] }}</h4>
                            <span class="text-gray-400 text-xs">on</span>
                            <span class="text-blue-600 text-xs font-medium line-clamp-1">{{ $comment['post'] }}</span>
                        </div>
                        <p class="text-gray-600 text-sm line-clamp-2">{{ $comment['content'] }}</p>
                        <p class="text-gray-400 text-xs mt-1">{{ $comment['date'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl shadow-lg p-8 animate-fade-in" style="animation-delay: 0.8s">
        <h3 class="text-xl font-bold text-gray-900 mb-6">Quick Actions</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.posts.create') }}" class="group p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl hover:from-blue-100 hover:to-blue-200 transition-all duration-300 text-center">
                <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center mb-3 mx-auto group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-plus text-white text-xl"></i>
                </div>
                <h4 class="font-semibold text-gray-900">New Post</h4>
                <p class="text-gray-600 text-sm">Create article</p>
            </a>

            <a href="{{ route('admin.users') }}" class="group p-6 bg-gradient-to-br from-green-50 to-green-100 rounded-xl hover:from-green-100 hover:to-green-200 transition-all duration-300 text-center">
                <div class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center mb-3 mx-auto group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-user-plus text-white text-xl"></i>
                </div>
                <h4 class="font-semibold text-gray-900">Add User</h4>
                <p class="text-gray-600 text-sm">Manage users</p>
            </a>

            <a href="{{ route('admin.analytics') }}" class="group p-6 bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl hover:from-purple-100 hover:to-purple-200 transition-all duration-300 text-center">
                <div class="w-12 h-12 bg-purple-600 rounded-xl flex items-center justify-center mb-3 mx-auto group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-chart-bar text-white text-xl"></i>
                </div>
                <h4 class="font-semibold text-gray-900">Analytics</h4>
                <p class="text-gray-600 text-sm">View reports</p>
            </a>

            <a href="{{ route('admin.settings') }}" class="group p-6 bg-gradient-to-br from-orange-50 to-orange-100 rounded-xl hover:from-orange-100 hover:to-orange-200 transition-all duration-300 text-center">
                <div class="w-12 h-12 bg-orange-600 rounded-xl flex items-center justify-center mb-3 mx-auto group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-cog text-white text-xl"></i>
                </div>
                <h4 class="font-semibold text-gray-900">Settings</h4>
                <p class="text-gray-600 text-sm">Configure</p>
            </a>
        </div>
    </div>
</div>

<script>
// Traffic Chart
const trafficCtx = document.getElementById('trafficChart').getContext('2d');
new Chart(trafficCtx, {
    type: 'line',
    data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [{
            label: 'Page Views',
            data: [1200, 1900, 3000, 2500, 2200, 3000, 2800],
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});

// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'bar',
    data: {
        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
        datasets: [{
            label: 'Revenue',
            data: [680, 920, 1150, 1340],
            backgroundColor: 'rgba(147, 51, 234, 0.8)',
            borderColor: 'rgb(147, 51, 234)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});

// Auto-refresh stats every 30 seconds
setInterval(() => {
    // In a real app, you would fetch updated stats here
    console.log('Refreshing dashboard stats...');
}, 30000);
</script>
@endsection