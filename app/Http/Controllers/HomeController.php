<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredPosts = [
            [
                'id' => 1,
                'title' => 'The Future of Web Development: Trends to Watch in 2024',
                'slug' => 'future-web-development-trends-2024',
                'excerpt' => 'Discover the latest trends shaping the future of web development, from AI integration to advanced frameworks.',
                'featured_image' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800&h=400&fit=crop',
                'author' => 'Sarah Johnson',
                'author_slug' => 'sarah-johnson',
                'category' => 'Technology',
                'category_slug' => 'technology',
                'published_at' => '2024-01-15',
                'read_time' => '8 min read',
                'views' => 2450
            ],
            [
                'id' => 2,
                'title' => 'Building Scalable Applications with Modern Architecture',
                'slug' => 'building-scalable-applications-modern-architecture',
                'excerpt' => 'Learn how to design and build applications that can scale efficiently using modern architectural patterns.',
                'featured_image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&h=400&fit=crop',
                'author' => 'Mike Chen',
                'author_slug' => 'mike-chen',
                'category' => 'Development',
                'category_slug' => 'development',
                'published_at' => '2024-01-12',
                'read_time' => '12 min read',
                'views' => 1890
            ],
            [
                'id' => 3,
                'title' => 'The Ultimate Guide to SEO in 2024',
                'slug' => 'ultimate-guide-seo-2024',
                'excerpt' => 'Master the latest SEO strategies and techniques to boost your website\'s visibility and organic traffic.',
                'featured_image' => 'https://images.unsplash.com/photo-1432888622747-4eb9a8efeb07?w=800&h=400&fit=crop',
                'author' => 'Emma Davis',
                'author_slug' => 'emma-davis',
                'category' => 'Marketing',
                'category_slug' => 'marketing',
                'published_at' => '2024-01-10',
                'read_time' => '15 min read',
                'views' => 3120
            ]
        ];

        $recentPosts = [
            [
                'id' => 4,
                'title' => 'Understanding JavaScript Closures: A Complete Guide',
                'slug' => 'understanding-javascript-closures-complete-guide',
                'excerpt' => 'Deep dive into JavaScript closures and learn how to use them effectively in your applications.',
                'featured_image' => 'https://images.unsplash.com/photo-1579468118864-1b9ea3cdb4a?w=400&h=250&fit=crop',
                'author' => 'Alex Rodriguez',
                'author_slug' => 'alex-rodriguez',
                'category' => 'JavaScript',
                'category_slug' => 'javascript',
                'published_at' => '2024-01-08',
                'read_time' => '10 min read',
                'views' => 1560
            ],
            [
                'id' => 5,
                'title' => 'CSS Grid vs Flexbox: When to Use Which',
                'slug' => 'css-grid-vs-flexbox-when-to-use',
                'excerpt' => 'Compare CSS Grid and Flexbox layouts and learn when to use each for optimal results.',
                'featured_image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=250&fit=crop',
                'author' => 'Lisa Wong',
                'author_slug' => 'lisa-wong',
                'category' => 'CSS',
                'category_slug' => 'css',
                'published_at' => '2024-01-05',
                'read_time' => '7 min read',
                'views' => 2100
            ]
        ];

        $categories = [
            ['name' => 'Technology', 'slug' => 'technology', 'count' => 45, 'color' => 'bg-blue-500'],
            ['name' => 'Development', 'slug' => 'development', 'count' => 38, 'color' => 'bg-green-500'],
            ['name' => 'Marketing', 'slug' => 'marketing', 'count' => 29, 'color' => 'bg-purple-500'],
            ['name' => 'Design', 'slug' => 'design', 'count' => 24, 'color' => 'bg-pink-500'],
            ['name' => 'Business', 'slug' => 'business', 'count' => 31, 'color' => 'bg-orange-500']
        ];

        return view('welcome', compact('featuredPosts', 'recentPosts', 'categories'));
    }
}