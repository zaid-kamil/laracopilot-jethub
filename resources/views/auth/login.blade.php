@extends('layouts.app')

@section('title', 'Login - TechBlog Pro')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center animate-fade-in">
            <div class="w-20 h-20 bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-xl">
                <i class="fas fa-user text-white text-3xl"></i>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-2">Welcome Back</h2>
            <p class="text-gray-600">Sign in to your account to continue</p>
        </div>

        <!-- Demo Credentials -->
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 animate-fade-in" style="animation-delay: 0.2s">
            <h3 class="font-semibold text-blue-900 mb-3 flex items-center">
                <i class="fas fa-info-circle mr-2"></i>
                Demo Credentials
            </h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-blue-700">User:</span>
                    <span class="font-mono text-blue-800">user@blog.com / user123</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-blue-700">Author:</span>
                    <span class="font-mono text-blue-800">author@blog.com / author123</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-blue-700">Editor:</span>
                    <span class="font-mono text-blue-800">editor@blog.com / editor123</span>
                </div>
            </div>
        </div>

        <form class="space-y-6 animate-fade-in" style="animation-delay: 0.4s" action="/login" method="POST">
            @csrf
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <div class="relative">
                        <input id="email" name="email" type="email" required class="w-full px-4 py-3 pl-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="Enter your email">
                        <i class="fas fa-envelope absolute left-4 top-4 text-gray-400"></i>
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required class="w-full px-4 py-3 pl-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="Enter your password">
                        <i class="fas fa-lock absolute left-4 top-4 text-gray-400"></i>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="remember" class="ml-2 block text-sm text-gray-700">Remember me</label>
                </div>
                <a href="#" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Forgot password?</a>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-4 rounded-xl font-semibold hover:from-blue-700 hover:to-purple-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-lg hover:shadow-xl">
                Sign In
            </button>

            <div class="text-center">
                <span class="text-gray-600">Don't have an account? </span>
                <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-medium">Sign up now</a>
            </div>
        </form>
    </div>
</div>

<script>
// Auto-fill demo credentials
function fillCredentials(email, password) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
}

// Add click handlers to demo credentials
document.addEventListener('DOMContentLoaded', function() {
    const credentials = document.querySelectorAll('.font-mono');
    credentials.forEach(cred => {
        cred.style.cursor = 'pointer';
        cred.addEventListener('click', function() {
            const parts = this.textContent.split(' / ');
            if (parts.length === 2) {
                fillCredentials(parts[0], parts[1]);
            }
        });
    });
});
</script>
@endsection