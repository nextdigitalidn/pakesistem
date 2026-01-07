<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Pake Sistem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .error-illustration {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen px-4 py-12 sm:px-6 lg:px-8">
    <div class="max-w-lg w-full space-y-8 text-center bg-white p-10 rounded-2xl shadow-xl">
        <div class="flex justify-center">
             @yield('illustration')
        </div>
        
        <div>
            <h2 class="mt-2 text-4xl font-extrabold text-gray-900 tracking-tight">
                @yield('code')
            </h2>
            <p class="mt-2 text-xl font-medium text-gray-900">
                @yield('message')
            </p>
            <p class="mt-4 text-gray-500">
                @yield('description')
            </p>
        </div>

        <div class="mt-8 flex justify-center gap-4">
            <a href="{{ url('/') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200 transform hover:scale-105">
                <i class="fas fa-home mr-2"></i> Kembali ke Beranda
            </a>
            @yield('actions')
        </div>
        
        <div class="mt-8 pt-6 border-t border-gray-100">
            <p class="text-xs text-gray-400">
                &copy; {{ date('Y') }} Pake Sistem. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>

