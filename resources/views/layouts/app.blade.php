<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ENCGO Stock - Gestion de Stock')</title>
    @vite(['resources/css/app.css'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans">
    <nav class="bg-indigo-700 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo1.jpg') }}" width="40" height="0" style="border-radius:10px; border:solid 2px #9C1637;">
                <!-- <i ><img src="https://share.google/images/zJ2xJSmeVHWTrvf3q" height="60"></i> -->
                <h1 class="text-2xl font-bold">ENCGO Stock</h1>
            </div>
            
            <div class="flex items-center gap-6">
                <span class="text-sm">
                    {{ auth()->user()->nom ?? 'Utilisateur' }} 
                    <span class="bg-indigo-800 px-3 py-1 rounded-full text-xs">
                        {{ ucfirst(auth()->user()->rôle) }}
                    </span>
                </span>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                            class="flex items-center gap-2 bg-red-600 hover:bg-red-700 px-5 py-2 rounded-lg text-sm transition">
                        <i class="fas fa-sign-out-alt"></i>
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-8">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>