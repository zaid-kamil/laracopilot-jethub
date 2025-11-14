<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $admins = [
            ['email' => 'admin@blog.com', 'password' => 'admin123', 'name' => 'Admin User', 'role' => 'admin'],
            ['email' => 'editor@blog.com', 'password' => 'editor123', 'name' => 'Chief Editor', 'role' => 'editor'],
            ['email' => 'manager@blog.com', 'password' => 'manager123', 'name' => 'Content Manager', 'role' => 'manager']
        ];

        $email = $request->input('email');
        $password = $request->input('password');

        foreach ($admins as $admin) {
            if ($admin['email'] === $email && $admin['password'] === $password) {
                session([
                    'admin_logged_in' => true,
                    'admin_user' => $admin
                ]);
                return redirect()->route('admin.dashboard');
            }
        }

        return back()->withErrors(['email' => 'Invalid admin credentials']);
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $stats = [
            'total_posts' => 156,
            'published_posts' => 142,
            'draft_posts' => 14,
            'total_users' => 1248,
            'new_users_today' => 23,
            'total_comments' => 892,
            'pending_comments' => 15,
            'total_views' => 45620,
            'views_today' => 1250,
            'ad_revenue' => 2840.50,
            'revenue_today' => 125.30
        ];

        $recentPosts = [
            ['id' => 1, 'title' => 'The Future of Web Development', 'author' => 'Sarah Johnson', 'status' => 'published', 'views' => 2450, 'date' => '2024-01-15'],
            ['id' => 2, 'title' => 'Building Scalable Applications', 'author' => 'Mike Chen', 'status' => 'published', 'views' => 1890, 'date' => '2024-01-12'],
            ['id' => 3, 'title' => 'SEO Guide 2024', 'author' => 'Emma Davis', 'status' => 'draft', 'views' => 0, 'date' => '2024-01-10']
        ];

        $recentComments = [
            ['id' => 1, 'author' => 'John Doe', 'post' => 'Future of Web Development', 'content' => 'Great article! Really insightful...', 'date' => '2024-01-16'],
            ['id' => 2, 'author' => 'Emily Chen', 'post' => 'Building Scalable Apps', 'content' => 'The section on architecture is...', 'date' => '2024-01-16'],
            ['id' => 3, 'author' => 'David Smith', 'post' => 'SEO Guide', 'content' => 'Looking forward to reading more...', 'date' => '2024-01-15']
        ];

        return view('admin.dashboard', compact('stats', 'recentPosts', 'recentComments'));
    }

    public function posts()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $posts = [
            ['id' => 1, 'title' => 'The Future of Web Development: Trends to Watch in 2024', 'author' => 'Sarah Johnson', 'category' => 'Technology', 'status' => 'published', 'views' => 2450, 'comments' => 23, 'date' => '2024-01-15'],
            ['id' => 2, 'title' => 'Building Scalable Applications with Modern Architecture', 'author' => 'Mike Chen', 'category' => 'Development', 'status' => 'published', 'views' => 1890, 'comments' => 15, 'date' => '2024-01-12'],
            ['id' => 3, 'title' => 'The Ultimate Guide to SEO in 2024', 'author' => 'Emma Davis', 'category' => 'Marketing', 'status' => 'draft', 'views' => 0, 'comments' => 0, 'date' => '2024-01-10'],
            ['id' => 4, 'title' => 'Understanding JavaScript Closures', 'author' => 'Alex Rodriguez', 'category' => 'JavaScript', 'status' => 'published', 'views' => 1560, 'comments' => 12, 'date' => '2024-01-08'],
            ['id' => 5, 'title' => 'CSS Grid vs Flexbox: When to Use Which', 'author' => 'Lisa Wong', 'category' => 'CSS', 'status' => 'published', 'views' => 2100, 'comments' => 18, 'date' => '2024-01-05']
        ];

        return view('admin.posts', compact('posts'));
    }

    public function createPost()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $categories = [
            ['id' => 1, 'name' => 'Technology'],
            ['id' => 2, 'name' => 'Development'],
            ['id' => 3, 'name' => 'Marketing'],
            ['id' => 4, 'name' => 'Design'],
            ['id' => 5, 'name' => 'Business']
        ];

        return view('admin.posts.create', compact('categories'));
    }

    public function editPost($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $post = [
            'id' => $id,
            'title' => 'The Future of Web Development: Trends to Watch in 2024',
            'slug' => 'future-web-development-trends-2024',
            'content' => 'Web development is constantly evolving...',
            'excerpt' => 'Discover the latest trends shaping the future of web development.',
            'category_id' => 1,
            'status' => 'published',
            'featured_image' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800&h=400&fit=crop',
            'tags' => 'web development, trends, technology',
            'meta_description' => 'Learn about the latest web development trends for 2024'
        ];

        $categories = [
            ['id' => 1, 'name' => 'Technology'],
            ['id' => 2, 'name' => 'Development'],
            ['id' => 3, 'name' => 'Marketing'],
            ['id' => 4, 'name' => 'Design'],
            ['id' => 5, 'name' => 'Business']
        ];

        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function categories()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $categories = [
            ['id' => 1, 'name' => 'Technology', 'slug' => 'technology', 'description' => 'Latest technology trends and insights', 'posts_count' => 45, 'created_at' => '2024-01-01'],
            ['id' => 2, 'name' => 'Development', 'slug' => 'development', 'description' => 'Programming and development tutorials', 'posts_count' => 38, 'created_at' => '2024-01-01'],
            ['id' => 3, 'name' => 'Marketing', 'slug' => 'marketing', 'description' => 'Digital marketing strategies and tips', 'posts_count' => 29, 'created_at' => '2024-01-01'],
            ['id' => 4, 'name' => 'Design', 'slug' => 'design', 'description' => 'UI/UX design principles and trends', 'posts_count' => 24, 'created_at' => '2024-01-01'],
            ['id' => 5, 'name' => 'Business', 'slug' => 'business', 'description' => 'Business insights and entrepreneurship', 'posts_count' => 31, 'created_at' => '2024-01-01']
        ];

        return view('admin.categories', compact('categories'));
    }

    public function users()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $users = [
            ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com', 'role' => 'user', 'posts' => 0, 'comments' => 5, 'joined' => '2024-01-10', 'status' => 'active'],
            ['id' => 2, 'name' => 'Sarah Johnson', 'email' => 'sarah@example.com', 'role' => 'author', 'posts' => 24, 'comments' => 89, 'joined' => '2023-12-15', 'status' => 'active'],
            ['id' => 3, 'name' => 'Mike Chen', 'email' => 'mike@example.com', 'role' => 'author', 'posts' => 18, 'comments' => 67, 'joined' => '2023-12-20', 'status' => 'active'],
            ['id' => 4, 'name' => 'Emma Davis', 'email' => 'emma@example.com', 'role' => 'editor', 'posts' => 32, 'comments' => 124, 'joined' => '2023-11-30', 'status' => 'active'],
            ['id' => 5, 'name' => 'Alex Rodriguez', 'email' => 'alex@example.com', 'role' => 'user', 'posts' => 2, 'comments' => 15, 'joined' => '2024-01-05', 'status' => 'inactive']
        ];

        return view('admin.users', compact('users'));
    }

    public function comments()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $comments = [
            ['id' => 1, 'author' => 'John Doe', 'email' => 'john@example.com', 'post' => 'The Future of Web Development', 'content' => 'Great article! Really insightful perspective on the future of web development. I especially liked the section about AI tools.', 'status' => 'approved', 'date' => '2024-01-16 10:30:00'],
            ['id' => 2, 'author' => 'Emily Chen', 'email' => 'emily@example.com', 'post' => 'Building Scalable Applications', 'content' => 'The section on WebAssembly is particularly interesting. Do you have any recommendations for getting started with WASM?', 'status' => 'pending', 'date' => '2024-01-16 14:20:00'],
            ['id' => 3, 'author' => 'David Smith', 'email' => 'david@example.com', 'post' => 'JavaScript Closures Guide', 'content' => 'This helped me understand closures much better. The examples are very clear and practical.', 'status' => 'approved', 'date' => '2024-01-15 09:15:00'],
            ['id' => 4, 'author' => 'Lisa Wong', 'email' => 'lisa@example.com', 'post' => 'CSS Grid vs Flexbox', 'content' => 'Perfect timing! I was just trying to decide between Grid and Flexbox for my current project.', 'status' => 'approved', 'date' => '2024-01-14 16:45:00'],
            ['id' => 5, 'author' => 'Anonymous User', 'email' => 'spam@fake.com', 'post' => 'SEO Guide 2024', 'content' => 'Check out my amazing product that will make you rich overnight! Click here now!', 'status' => 'spam', 'date' => '2024-01-13 08:30:00']
        ];

        return view('admin.comments', compact('comments'));
    }

    public function ads()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $ads = [
            ['id' => 1, 'name' => 'Header Banner', 'type' => 'banner', 'size' => '728x90', 'position' => 'header', 'status' => 'active', 'clicks' => 1250, 'impressions' => 45000, 'revenue' => 450.00, 'ctr' => '2.78%'],
            ['id' => 2, 'name' => 'Sidebar Square', 'type' => 'display', 'size' => '300x250', 'position' => 'sidebar', 'status' => 'active', 'clicks' => 890, 'impressions' => 38000, 'revenue' => 320.50, 'ctr' => '2.34%'],
            ['id' => 3, 'name' => 'In-Article Native', 'type' => 'native', 'size' => '300x600', 'position' => 'content', 'status' => 'active', 'clicks' => 2100, 'impressions' => 52000, 'revenue' => 680.75, 'ctr' => '4.04%'],
            ['id' => 4, 'name' => 'Footer Banner', 'type' => 'banner', 'size' => '728x90', 'position' => 'footer', 'status' => 'paused', 'clicks' => 340, 'impressions' => 18000, 'revenue' => 125.20, 'ctr' => '1.89%'],
            ['id' => 5, 'name' => 'Mobile Banner', 'type' => 'mobile', 'size' => '320x50', 'position' => 'mobile-header', 'status' => 'active', 'clicks' => 1680, 'impressions' => 72000, 'revenue' => 560.30, 'ctr' => '2.33%']
        ];

        $adStats = [
            'total_revenue' => 2136.75,
            'total_clicks' => 6260,
            'total_impressions' => 225000,
            'average_ctr' => '2.78%',
            'revenue_today' => 125.30,
            'clicks_today' => 340,
            'impressions_today' => 12500
        ];

        return view('admin.ads', compact('ads', 'adStats'));
    }

    public function analytics()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $analytics = [
            'overview' => [
                'total_pageviews' => 125420,
                'unique_visitors' => 45680,
                'bounce_rate' => '42.5%',
                'avg_session_duration' => '3m 24s',
                'pages_per_session' => 2.8,
                'new_visitors' => '68.2%'
            ],
            'traffic_sources' => [
                ['source' => 'Organic Search', 'visitors' => 18500, 'percentage' => 40.5],
                ['source' => 'Direct', 'visitors' => 12300, 'percentage' => 26.9],
                ['source' => 'Social Media', 'visitors' => 8900, 'percentage' => 19.5],
                ['source' => 'Referral', 'visitors' => 4200, 'percentage' => 9.2],
                ['source' => 'Email', 'visitors' => 1780, 'percentage' => 3.9]
            ],
            'top_pages' => [
                ['page' => '/blog/future-web-development-trends-2024', 'views' => 8500, 'unique_views' => 6200],
                ['page' => '/blog/building-scalable-applications', 'views' => 6800, 'unique_views' => 5100],
                ['page' => '/', 'views' => 5400, 'unique_views' => 4200],
                ['page' => '/blog/ultimate-guide-seo-2024', 'views' => 4900, 'unique_views' => 3800],
                ['page' => '/blog/javascript-closures-guide', 'views' => 3700, 'unique_views' => 2900]
            ],
            'devices' => [
                ['device' => 'Desktop', 'visitors' => 25400, 'percentage' => 55.6],
                ['device' => 'Mobile', 'visitors' => 16800, 'percentage' => 36.8],
                ['device' => 'Tablet', 'visitors' => 3480, 'percentage' => 7.6]
            ],
            'browsers' => [
                ['browser' => 'Chrome', 'visitors' => 28900, 'percentage' => 63.3],
                ['browser' => 'Safari', 'visitors' => 8200, 'percentage' => 18.0],
                ['browser' => 'Firefox', 'visitors' => 4100, 'percentage' => 9.0],
                ['browser' => 'Edge', 'visitors' => 3200, 'percentage' => 7.0],
                ['browser' => 'Other', 'visitors' => 1280, 'percentage' => 2.7]
            ]
        ];

        return view('admin.analytics', compact('analytics'));
    }

    public function settings()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $settings = [
            'general' => [
                'site_title' => 'TechBlog Pro',
                'site_description' => 'Professional technology blog with insights and tutorials',
                'site_url' => 'https://techblogpro.com',
                'admin_email' => 'admin@techblogpro.com',
                'timezone' => 'UTC',
                'date_format' => 'Y-m-d',
                'posts_per_page' => 10
            ],
            'seo' => [
                'meta_title' => 'TechBlog Pro - Technology Insights & Tutorials',
                'meta_description' => 'Stay updated with the latest technology trends, development tutorials, and digital marketing insights.',
                'meta_keywords' => 'technology, web development, programming, tutorials, tech news',
                'google_analytics_id' => 'GA-XXXXXXXXX',
                'google_search_console' => 'verified',
                'sitemap_enabled' => true
            ],
            'social' => [
                'facebook_url' => 'https://facebook.com/techblogpro',
                'twitter_url' => 'https://twitter.com/techblogpro',
                'linkedin_url' => 'https://linkedin.com/company/techblogpro',
                'instagram_url' => 'https://instagram.com/techblogpro',
                'youtube_url' => 'https://youtube.com/techblogpro'
            ],
            'email' => [
                'smtp_host' => 'smtp.gmail.com',
                'smtp_port' => 587,
                'smtp_username' => 'noreply@techblogpro.com',
                'smtp_encryption' => 'tls',
                'from_name' => 'TechBlog Pro',
                'from_email' => 'noreply@techblogpro.com'
            ]
        ];

        return view('admin.settings', compact('settings'));
    }

    public function media()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $media = [
            ['id' => 1, 'name' => 'web-development-trends.jpg', 'type' => 'image', 'size' => '1.2 MB', 'dimensions' => '1200x600', 'uploaded' => '2024-01-15', 'url' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=1200&h=600&fit=crop'],
            ['id' => 2, 'name' => 'scalable-architecture.jpg', 'type' => 'image', 'size' => '980 KB', 'dimensions' => '1200x600', 'uploaded' => '2024-01-12', 'url' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=1200&h=600&fit=crop'],
            ['id' => 3, 'name' => 'seo-guide-2024.jpg', 'type' => 'image', 'size' => '1.1 MB', 'dimensions' => '1200x600', 'uploaded' => '2024-01-10', 'url' => 'https://images.unsplash.com/photo-1432888622747-4eb9a8efeb07?w=1200&h=600&fit=crop'],
            ['id' => 4, 'name' => 'javascript-tutorial.pdf', 'type' => 'document', 'size' => '2.5 MB', 'dimensions' => null, 'uploaded' => '2024-01-08', 'url' => '#'],
            ['id' => 5, 'name' => 'css-grid-flexbox.jpg', 'type' => 'image', 'size' => '850 KB', 'dimensions' => '1200x600', 'uploaded' => '2024-01-05', 'url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=1200&h=600&fit=crop']
        ];

        return view('admin.media', compact('media'));
    }

    public function plugins()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $plugins = [
            ['id' => 1, 'name' => 'SEO Optimizer', 'description' => 'Advanced SEO optimization tools for better search rankings', 'version' => '2.1.4', 'author' => 'SEO Tools Inc.', 'status' => 'active', 'auto_update' => true],
            ['id' => 2, 'name' => 'Social Share Pro', 'description' => 'Beautiful social sharing buttons with analytics', 'version' => '1.8.2', 'author' => 'Social Media Co.', 'status' => 'active', 'auto_update' => true],
            ['id' => 3, 'name' => 'Comment Moderation', 'description' => 'Advanced comment filtering and spam protection', 'version' => '3.0.1', 'author' => 'Security Plus', 'status' => 'active', 'auto_update' => false],
            ['id' => 4, 'name' => 'Newsletter Signup', 'description' => 'Email newsletter subscription forms and management', 'version' => '1.5.7', 'author' => 'Email Marketing Ltd.', 'status' => 'inactive', 'auto_update' => true],
            ['id' => 5, 'name' => 'Performance Monitor', 'description' => 'Site performance monitoring and optimization tips', 'version' => '2.3.0', 'author' => 'Speed Tools', 'status' => 'active', 'auto_update' => true]
        ];

        return view('admin.plugins', compact('plugins'));
    }

    public function themes()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $themes = [
            ['id' => 1, 'name' => 'TechBlog Modern', 'description' => 'Clean and modern blog theme with dark mode support', 'version' => '1.2.0', 'author' => 'Theme Studio', 'status' => 'active', 'screenshot' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=400&h=300&fit=crop'],
            ['id' => 2, 'name' => 'Minimal Writer', 'description' => 'Minimalist theme focused on readability and typography', 'version' => '2.1.5', 'author' => 'Design Co.', 'status' => 'inactive', 'screenshot' => 'https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?w=400&h=300&fit=crop'],
            ['id' => 3, 'name' => 'Magazine Pro', 'description' => 'Magazine-style layout with multiple content sections', 'version' => '1.8.3', 'author' => 'Media Themes', 'status' => 'inactive', 'screenshot' => 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=400&h=300&fit=crop'],
            ['id' => 4, 'name' => 'Corporate Blog', 'description' => 'Professional theme suitable for business blogs', 'version' => '3.0.2', 'author' => 'Business Themes', 'status' => 'inactive', 'screenshot' => 'https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?w=400&h=300&fit=crop']
        ];

        return view('admin.themes', compact('themes'));
    }
}