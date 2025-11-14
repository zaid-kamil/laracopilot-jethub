<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - TechBlog Pro</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .animate-fade-in { animation: fadeIn 0.6s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center animate-fade-in">
            <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-2xl">
                <i class="fas fa-shield-alt text-white text-3xl"></i>
            </div>
            <h2 class="text-4xl font-bold text-white mb-2">Admin Access</h2>
            <p class="text-blue-200">Sign in to your admin dashboard</p>
        </div>

        <!-- Demo Credentials -->
        <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-6 animate-fade-in" style="animation-delay: 0.2s">
            <h3 class="font-semibold text-white mb-4 flex items-center">
                <i class="fas fa-key mr-2 text-blue-300"></i>
                Admin Credentials
            </h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between items-center p-2 rounded-lg hover:bg-white/10 transition-colors duration-200 cursor-pointer" onclick="fillCredentials('admin@blog.com', 'admin123')">
                    <span class="text-blue-200">Super Admin:</span>
                    <span class="font-mono text-white">admin@blog.com / admin123</span>
                </div>
                <div class="flex justify-between items-center p-2 rounded-lg hover:bg-white/10 transition-colors duration-200 cursor-pointer" onclick="fillCredentials('editor@blog.com', 'editor123')">
                    <span class="text-blue-200">Chief Editor:</span>
                    <span class="font-mono text-white">editor@blog.com / editor123</span>
                </div>
                <div class="flex justify-between items-center p-2 rounded-lg hover:bg-white/10 transition-colors duration-200 cursor-pointer" onclick="fillCredentials('manager@blog.com', 'manager123')">
                    <span class="text-blue-200">Content Manager:</span>
                    <span class="font-mono text-white">manager@blog.com / manager123</span>
                </div>
            </div>
            <p class="text-blue-300 text-xs mt-3">
                <i class="fas fa-info-circle mr-1"></i>
                Click on any credential to auto-fill the form
            </p>
        </div>

        <form class="space-y-6 animate-fade-in" style="animation-delay: 0.4s" action="/admin/login" method="POST">
            @csrf
            @if($errors->any())
                <div class="bg-red-500/20 border border-red-500/50 text-red-200 px-4 py-3 rounded-xl backdrop-blur-sm">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-blue-200 mb-2">Admin Email</label>
                    <div class="relative">
                        <input id="email" name="email" type="email" required class="w-full px-4 py-3 pl-12 bg-white/10 border border-white/20 rounded-xl text-white placeholder-blue-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-sm transition-all duration-200" placeholder="Enter admin email">
                        <i class="fas fa-envelope absolute left-4 top-4 text-blue-300"></i>
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-blue-200 mb-2">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required class="w-full px-4 py-3 pl-12 bg-white/10 border border-white/20 rounded-xl text-white placeholder-blue-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-sm transition-all duration-200" placeholder="Enter password">
                        <i class="fas fa-lock absolute left-4 top-4 text-blue-300"></i>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-4 rounded-xl font-semibold hover:from-blue-700 hover:to-purple-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-slate-900 transition-all duration-200 shadow-2xl hover:shadow-blue-500/25">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Access Admin Panel
            </button>

            <div class="text-center">
                <a href="{{ route('home') }}" class="text-blue-300 hover:text-white font-medium transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Website
                </a>
            </div>
        </form>

        <div class="text-center text-blue-300 text-sm animate-fade-in" style="animation-delay: 0.6s">
            <p>
                <i class="fas fa-shield-alt mr-1"></i>
                Secure admin authentication
            </p>
        </div>
    </div>

    <script>
        function fillCredentials(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
            
            // Add visual feedback
            const inputs = [document.getElementById('email'), document.getElementById('password')];
            inputs.forEach(input => {
                input.style.backgroundColor = 'rgba(59, 130, 246, 0.1)';
                setTimeout(() => {
                    input.style.backgroundColor = 'rgba(255, 255, 255, 0.1)';
                }, 200);
            });
        }

        // Add floating animation to the icon
        setInterval(() => {
            const icon = document.querySelector('.fa-shield-alt');
            icon.style.transform = 'translateY(-2px)';
            setTimeout(() => {
                icon.style.transform = 'translateY(0)';
            }, 1000);
        }, 2000);
    </script>
</body>
</html>