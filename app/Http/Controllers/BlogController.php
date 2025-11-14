<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $posts = [
            [
                'id' => 1,
                'title' => 'The Future of Web Development: Trends to Watch in 2024',
                'slug' => 'future-web-development-trends-2024',
                'excerpt' => 'Discover the latest trends shaping the future of web development, from AI integration to advanced frameworks.',
                'content' => 'Full article content here...',
                'featured_image' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800&h=400&fit=crop',
                'author' => 'Sarah Johnson',
                'author_slug' => 'sarah-johnson',
                'author_avatar' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=100&h=100&fit=crop&crop=face',
                'category' => 'Technology',
                'category_slug' => 'technology',
                'published_at' => '2024-01-15',
                'read_time' => '8 min read',
                'views' => 2450,
                'comments_count' => 23
            ],
            [
                'id' => 2,
                'title' => 'Building Scalable Applications with Modern Architecture',
                'slug' => 'building-scalable-applications-modern-architecture',
                'excerpt' => 'Learn how to design and build applications that can scale efficiently using modern architectural patterns.',
                'content' => 'Full article content here...',
                'featured_image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&h=400&fit=crop',
                'author' => 'Mike Chen',
                'author_slug' => 'mike-chen',
                'author_avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop&crop=face',
                'category' => 'Development',
                'category_slug' => 'development',
                'published_at' => '2024-01-12',
                'read_time' => '12 min read',
                'views' => 1890,
                'comments_count' => 15
            ]
        ];

        $categories = [
            ['name' => 'Technology', 'slug' => 'technology', 'count' => 45],
            ['name' => 'Development', 'slug' => 'development', 'count' => 38],
            ['name' => 'Marketing', 'slug' => 'marketing', 'count' => 29],
            ['name' => 'Design', 'slug' => 'design', 'count' => 24],
            ['name' => 'Business', 'slug' => 'business', 'count' => 31]
        ];

        return view('blog.index', compact('posts', 'categories'));
    }

    public function show($slug)
    {
        $post = [
            'id' => 1,
            'title' => 'The Future of Web Development: Trends to Watch in 2024',
            'slug' => 'future-web-development-trends-2024',
            'content' => '<p>Web development is constantly evolving, and 2024 promises to bring exciting new trends and technologies that will reshape how we build and interact with websites and applications.</p>

<h2>1. AI-Powered Development Tools</h2>
<p>Artificial Intelligence is revolutionizing the development process. From code generation to automated testing, AI tools are becoming indispensable for modern developers. GitHub Copilot, ChatGPT, and other AI assistants are helping developers write code faster and more efficiently.</p>

<h2>2. WebAssembly (WASM) Adoption</h2>
<p>WebAssembly continues to gain traction, allowing developers to run high-performance applications in the browser. This technology enables languages like Rust, C++, and Go to run in web browsers with near-native performance.</p>

<h2>3. Progressive Web Apps (PWAs)</h2>
<p>PWAs are becoming more sophisticated, offering app-like experiences directly in the browser. With improved offline capabilities and better integration with device features, PWAs are bridging the gap between web and native applications.</p>

<h2>4. Serverless Architecture</h2>
<p>Serverless computing is simplifying deployment and scaling. Functions-as-a-Service (FaaS) platforms like AWS Lambda, Vercel Functions, and Netlify Functions are making it easier to build scalable applications without managing infrastructure.</p>

<h2>5. Edge Computing</h2>
<p>Edge computing is bringing computation closer to users, reducing latency and improving performance. CDNs are evolving into edge computing platforms, enabling dynamic content generation at the edge.</p>

<h2>Conclusion</h2>
<p>The future of web development is bright, with new technologies and methodologies constantly emerging. Staying updated with these trends will help developers create better, faster, and more efficient web applications.</p>',
            'featured_image' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=1200&h=600&fit=crop',
            'author' => 'Sarah Johnson',
            'author_slug' => 'sarah-johnson',
            'author_avatar' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=100&h=100&fit=crop&crop=face',
            'author_bio' => 'Sarah is a senior full-stack developer with over 8 years of experience in web development. She specializes in modern JavaScript frameworks and cloud architecture.',
            'category' => 'Technology',
            'category_slug' => 'technology',
            'published_at' => '2024-01-15',
            'updated_at' => '2024-01-15',
            'read_time' => '8 min read',
            'views' => 2450,
            'comments_count' => 23,
            'tags' => ['Web Development', 'Technology', 'Trends', 'AI', 'WebAssembly']
        ];

        $relatedPosts = [
            [
                'id' => 2,
                'title' => 'Building Scalable Applications with Modern Architecture',
                'slug' => 'building-scalable-applications-modern-architecture',
                'featured_image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=400&h=250&fit=crop',
                'published_at' => '2024-01-12'
            ],
            [
                'id' => 3,
                'title' => 'Understanding JavaScript Closures: A Complete Guide',
                'slug' => 'understanding-javascript-closures-complete-guide',
                'featured_image' => 'https://images.unsplash.com/photo-1579468118864-1b9ea3c0db4a?w=400&h=250&fit=crop',
                'published_at' => '2024-01-08'
            ]
        ];

        $comments = [
            [
                'id' => 1,
                'author' => 'John Doe',
                'author_avatar' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=50&h=50&fit=crop&crop=face',
                'content' => 'Great article! Really insightful perspective on the future of web development.',
                'created_at' => '2024-01-16 10:30:00',
                'replies' => [
                    [
                        'id' => 2,
                        'author' => 'Sarah Johnson',
                        'author_avatar' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=50&h=50&fit=crop&crop=face',
                        'content' => 'Thank you, John! I\'m glad you found it helpful.',
                        'created_at' => '2024-01-16 11:15:00'
                    ]
                ]
            ],
            [
                'id' => 3,
                'author' => 'Emily Chen',
                'author_avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=50&h=50&fit=crop&crop=face',
                'content' => 'The section on WebAssembly is particularly interesting. Do you have any recommendations for getting started?',
                'created_at' => '2024-01-16 14:20:00',
                'replies' => []
            ]
        ];

        return view('blog.show', compact('post', 'relatedPosts', 'comments'));
    }

    public function category($slug)
    {
        $category = ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Latest technology trends and insights'];
        
        $posts = [
            [
                'id' => 1,
                'title' => 'The Future of Web Development: Trends to Watch in 2024',
                'slug' => 'future-web-development-trends-2024',
                'excerpt' => 'Discover the latest trends shaping the future of web development.',
                'featured_image' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800&h=400&fit=crop',
                'author' => 'Sarah Johnson',
                'published_at' => '2024-01-15',
                'read_time' => '8 min read'
            ]
        ];

        return view('blog.category', compact('category', 'posts'));
    }

    public function author($slug)
    {
        $author = [
            'name' => 'Sarah Johnson',
            'slug' => 'sarah-johnson',
            'avatar' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=150&h=150&fit=crop&crop=face',
            'bio' => 'Sarah is a senior full-stack developer with over 8 years of experience in web development.',
            'posts_count' => 24,
            'social' => [
                'twitter' => 'https://twitter.com/sarahjohnson',
                'linkedin' => 'https://linkedin.com/in/sarahjohnson',
                'github' => 'https://github.com/sarahjohnson'
            ]
        ];

        $posts = [
            [
                'id' => 1,
                'title' => 'The Future of Web Development: Trends to Watch in 2024',
                'slug' => 'future-web-development-trends-2024',
                'excerpt' => 'Discover the latest trends shaping the future of web development.',
                'featured_image' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800&h=400&fit=crop',
                'published_at' => '2024-01-15',
                'read_time' => '8 min read'
            ]
        ];

        return view('blog.author', compact('author', 'posts'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $posts = [];

        if ($query) {
            $posts = [
                [
                    'id' => 1,
                    'title' => 'The Future of Web Development: Trends to Watch in 2024',
                    'slug' => 'future-web-development-trends-2024',
                    'excerpt' => 'Discover the latest trends shaping the future of web development.',
                    'featured_image' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800&h=400&fit=crop',
                    'author' => 'Sarah Johnson',
                    'published_at' => '2024-01-15',
                    'read_time' => '8 min read'
                ]
            ];
        }

        return view('blog.search', compact('posts', 'query'));
    }
}