@extends('layouts.admin')

@section('title', 'Create Post - TechBlog Pro')
@section('page-title', 'Create New Post')
@section('page-description', 'Write and publish a new blog article')

@section('content')
<form class="space-y-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Title -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="mb-6">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Post Title</label>
                    <input type="text" id="title" name="title" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg" placeholder="Enter your post title...">
                </div>
                
                <div class="mb-6">
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">URL Slug</label>
                    <div class="flex">
                        <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                            /blog/
                        </span>
                        <input type="text" id="slug" name="slug" class="flex-1 px-4 py-3 border border-gray-300 rounded-r-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="post-url-slug">
                    </div>
                </div>

                <div>
                    <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-2">Excerpt</label>
                    <textarea id="excerpt" name="excerpt" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Brief description of your post..."></textarea>
                </div>
            </div>

            <!-- Content Editor -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <label for="content" class="block text-sm font-medium text-gray-700 mb-4">Content</label>
                
                <!-- Editor Toolbar -->
                <div class="border border-gray-300 rounded-t-xl p-3 bg-gray-50 flex flex-wrap items-center gap-2">
                    <button type="button" class="p-2 rounded hover:bg-gray-200 transition-colors duration-200" title="Bold">
                        <i class="fas fa-bold"></i>
                    </button>
                    <button type="button" class="p-2 rounded hover:bg-gray-200 transition-colors duration-200" title="Italic">
                        <i class="fas fa-italic"></i>
                    </button>
                    <button type="button" class="p-2 rounded hover:bg-gray-200 transition-colors duration-200" title="Underline">
                        <i class="fas fa-underline"></i>
                    </button>
                    <div class="border-l border-gray-300 h-6 mx-2"></div>
                    <button type="button" class="p-2 rounded hover:bg-gray-200 transition-colors duration-200" title="Heading">
                        <i class="fas fa-heading"></i>
                    </button>
                    <button type="button" class="p-2 rounded hover:bg-gray-200 transition-colors duration-200" title="List">
                        <i class="fas fa-list-ul"></i>
                    </button>
                    <button type="button" class="p-2 rounded hover:bg-gray-200 transition-colors duration-200" title="Link">
                        <i class="fas fa-link"></i>
                    </button>
                    <button type="button" class="p-2 rounded hover:bg-gray-200 transition-colors duration-200" title="Image">
                        <i class="fas fa-image"></i>
                    </button>
                    <div class="border-l border-gray-300 h-6 mx-2"></div>
                    <button type="button" class="p-2 rounded hover:bg-gray-200 transition-colors duration-200" title="Code">
                        <i class="fas fa-code"></i>
                    </button>
                    <button type="button" class="p-2 rounded hover:bg-gray-200 transition-colors duration-200" title="Quote">
                        <i class="fas fa-quote-right"></i>
                    </button>
                </div>
                
                <textarea id="content" name="content" rows="20" class="w-full px-4 py-4 border border-gray-300 border-t-0 rounded-b-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none" placeholder="Start writing your post content..."></textarea>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Publish -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Publish</h3>
                
                <div class="space-y-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="status" name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                            <option value="scheduled">Scheduled</option>
                        </select>
                    </div>

                    <div>
                        <label for="publish_date" class="block text-sm font-medium text-gray-700 mb-2">Publish Date</label>
                        <input type="datetime-local" id="publish_date" name="publish_date" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div class="pt-4 border-t border-gray-200 space-y-3">
                        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Publish Post
                        </button>
                        <button type="button" class="w-full bg-gray-100 text-gray-700 py-3 rounded-lg font-medium hover:bg-gray-200 transition-colors duration-200">
                            Save Draft
                        </button>
                        <button type="button" class="w-full text-blue-600 hover:text-blue-700 py-2 font-medium transition-colors duration-200">
                            Preview
                        </button>
                    </div>
                </div>
            </div>

            <!-- Categories -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Category</h3>
                <div class="space-y-2">
                    @foreach($categories as $category)
                    <label class="flex items-center">
                        <input type="radio" name="category" value="{{ $category['id'] }}" class="text-blue-600 focus:ring-blue-500 border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">{{ $category['name'] }}</span>
                    </label>
                    @endforeach
                </div>
                <button type="button" class="mt-3 text-blue-600 hover:text-blue-700 text-sm font-medium">
                    + Add New Category
                </button>
            </div>

            <!-- Tags -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Tags</h3>
                <input type="text" id="tags" name="tags" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter tags separated by commas">
                <p class="text-xs text-gray-500 mt-2">Separate tags with commas</p>
            </div>

            <!-- Featured Image -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Featured Image</h3>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition-colors duration-200 cursor-pointer">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-image text-gray-400 text-xl"></i>
                    </div>
                    <p class="text-sm text-gray-600 mb-2">Click to upload or drag and drop</p>
                    <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB</p>
                </div>
            </div>

            <!-- SEO -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">SEO Settings</h3>
                <div class="space-y-4">
                    <div>
                        <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-2">Meta Title</label>
                        <input type="text" id="meta_title" name="meta_title" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="SEO title">
                    </div>
                    <div>
                        <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-2">Meta Description</label>
                        <textarea id="meta_description" name="meta_description" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="SEO description"></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
// Auto-generate slug from title
document.getElementById('title').addEventListener('input', function() {
    const title = this.value;
    const slug = title.toLowerCase()
        .replace(/[^a-z0-9 -]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim('-');
    document.getElementById('slug').value = slug;
});

// Character count for meta description
const metaDesc = document.getElementById('meta_description');
metaDesc.addEventListener('input', function() {
    const count = this.value.length;
    const maxCount = 160;
    
    // Create or update character count display
    let counter = this.parentNode.querySelector('.char-count');
    if (!counter) {
        counter = document.createElement('div');
        counter.className = 'char-count text-xs text-gray-500 mt-1';
        this.parentNode.appendChild(counter);
    }
    
    counter.textContent = `${count}/${maxCount} characters`;
    counter.className = `char-count text-xs mt-1 ${count > maxCount ? 'text-red-500' : 'text-gray-500'}`;
});

// Simple editor functionality
document.querySelectorAll('[title]').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const title = this.getAttribute('title');
        const textarea = document.getElementById('content');
        
        // Simple text formatting (in a real app, you'd use a proper editor)
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selectedText = textarea.value.substring(start, end);
        
        let replacement = selectedText;
        
        switch(title) {
            case 'Bold':
                replacement = `**${selectedText}**`;
                break;
            case 'Italic':
                replacement = `*${selectedText}*`;
                break;
            case 'Heading':
                replacement = `## ${selectedText}`;
                break;
        }
        
        textarea.value = textarea.value.substring(0, start) + replacement + textarea.value.substring(end);
        textarea.focus();
    });
});
</script>
@endsection