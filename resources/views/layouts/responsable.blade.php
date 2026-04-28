<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - ENCGO Stock</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .nav-scroll::-webkit-scrollbar { height: 3px; }
        .nav-scroll::-webkit-scrollbar-track { background: rgba(255,255,255,0.1); }
        .nav-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.4); border-radius: 10px; }
        .nav-link { white-space: nowrap; }
    </style>
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-100 min-h-screen">

    <!-- TOP NAVBAR -->
    <header class="bg-red-600 shadow-lg sticky top-0 z-50">

        <!-- Row 1: Logo + Right actions -->
        <div class="flex items-center justify-between px-4 py-2 border-b border-red-500">

            <!-- Logo -->
            <a href="{{ route('responsable.dashboard') }}" class="flex items-center gap-2 flex-shrink-0">
                <img src="{{ asset('images/logo1.jpg') }}" width="32" style="border-radius:10px; border:3px solid #4f46e5;">
                <div class="leading-tight">
                    <div class="text-sm font-black text-indigo-600 uppercase tracking-wide">ENCGO Stock</div>
                    <div class="text-xs text-indigo-600 uppercase">{{ ucfirst(Auth::user()->role ?? 'responsable') }}</div>
                </div>
            </a>

            <!-- Right: Bell + Profile + Name + Logout -->
            <div class="flex items-center gap-3 pl-4">

                <!-- Notifications Bell -->
                <div x-data="{ 
                    open: false, 
                    count: 0, 
                    notifs: [],
                    async fetchNotifs() {
                        const res = await fetch('/api/notifications/unread');
                        const data = await res.json();
                        this.count = data.count;
                        this.notifs = data.notifications;
                    },
                    async markRead() {
                        if (this.count > 0) {
                            await fetch('/api/notifications/mark-read', {
                                method: 'POST',
                                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                            });
                            this.count = 0;
                        }
                    }
                }" x-init="fetchNotifs(); setInterval(() => fetchNotifs(), 30000)" class="relative flex-shrink-0">
                    
                    <button @click="open = !open; if(open) markRead()" class="relative p-1.5 rounded-full hover:bg-red-500 transition focus:outline-none">
                        <i class="fas fa-bell text-white text-lg"></i>
                        <template x-if="count > 0">
                            <span class="absolute -top-1 -right-1 h-4 w-4 flex items-center justify-center rounded-full bg-blue-500 text-[9px] font-bold text-white border border-red-600" x-text="count">
                            </span>
                        </template>
                    </button>

                    <!-- Dropdown -->
                    <div x-show="open" @click.away="open = false" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl py-2 z-[100] border border-gray-200">
                        
                        <div class="px-4 py-2 border-b border-gray-100 flex justify-between items-center">
                            <span class="text-xs font-bold text-gray-700 uppercase tracking-wider">Notifications</span>
                            <span x-show="count > 0" class="text-[10px] bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full font-bold" x-text="count + ' nouvelles'"></span>
                        </div>

                        <div class="max-h-64 overflow-y-auto">
                            <template x-if="notifs.length === 0">
                                <div class="px-4 py-6 text-center text-gray-400">
                                    <i class="fas fa-bell-slash mb-2 block text-lg"></i>
                                    <p class="text-xs">Aucune nouvelle notification</p>
                                </div>
                            </template>
                            
                            <template x-for="notif in notifs" :key="notif.id">
                                <div x-data="{ showDelete: false }" @dblclick="showDelete = !showDelete" class="relative group">
                                    <a href="{{ route('notifications.index') }}" 
                                       :class="notif.is_read ? 'bg-white' : 'bg-blue-50/50'"
                                       class="block px-4 py-3 hover:bg-gray-100 border-b border-gray-50 transition">
                                        <p class="text-sm font-medium" :class="notif.is_read ? 'text-gray-600' : 'text-gray-900 font-bold'" x-text="notif.message"></p>
                                        <p class="text-[10px] text-gray-400 mt-1" x-text="notif.time"></p>
                                    </a>

                                    <!-- Delete Button (Visible on dblclick) -->
                                    <button x-show="showDelete" 
                                            @click.stop="if(confirm('Supprimer cette notification ?')) { 
                                                fetch('/notifications/' + notif.id, { 
                                                    method: 'DELETE', 
                                                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } 
                                                }).then(() => { 
                                                    notifs = notifs.filter(n => n.id !== notif.id);
                                                    if(count > 0 && !notif.is_read) count--;
                                                })
                                            }" 
                                            class="absolute right-2 top-1/2 -translate-y-1/2 bg-rose-600 text-white p-1.5 rounded-md shadow-lg hover:bg-rose-700 transition z-10">
                                        <i class="fas fa-trash-alt text-[10px]"></i>
                                    </button>
                                </div>
                            </template>
                        </div>

                        <a href="{{ route('notifications.index') }}" class="block px-4 py-2 text-center text-xs font-bold text-indigo-600 hover:text-indigo-800 hover:bg-gray-50 transition mt-1 uppercase tracking-tighter">
                            Voir toutes les notifications
                        </a>
                    </div>
                </div>

                <!-- Profile -->
                <a href="{{ route('profile.edit') }}" class="flex-shrink-0 flex items-center gap-1 text-white hover:text-indigo-200 text-sm font-medium whitespace-nowrap transition">
                    <i class="fas fa-id-card"></i>
                    <span>Mon Profil</span>
                </a>

                <!-- Username -->
                <span class="flex-shrink-0 flex items-center gap-1 text-indigo-600 text-sm whitespace-nowrap">
                    <i class="fas fa-user-circle"></i>
                    <span>{{ Auth::user()->nom ?? 'Responsable' }}</span>
                </span>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}" class="flex-shrink-0">
                    @csrf
                    <button type="submit" class="bg-white text-red-600 hover:bg-indigo-600 hover:text-white rounded-lg px-3 py-1 text-sm font-semibold transition flex items-center gap-1 whitespace-nowrap">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Row 2: Navigation links (horizontal scrollable) -->
        <nav class=" flex items-center overflow-x-auto nav-scroll px-8 py-1 gap-1">
            <a href="{{ route('responsable.dashboard') }}"
               class="nav-link flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold transition
                      {{ request()->routeIs('responsable.dashboard') ? 'bg-white text-red-600' : 'text-white hover:bg-red-500' }}">
                <i class="fas fa-chart-pie"></i> Tableau de bord
            </a>

            <a href="{{ route('categories.index') }}"
               class="nav-link flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold transition
                      {{ request()->routeIs('categories.*') ? 'bg-white text-red-600' : 'text-white hover:bg-red-500' }}">
                <i class="fas fa-tags"></i> Catégories
            </a>

            <a href="{{ route('articles.index') }}"
               class="nav-link flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold transition
                      {{ request()->routeIs('articles.*') ? 'bg-white text-red-600' : 'text-white hover:bg-red-500' }}">
                <i class="fas fa-boxes"></i> Articles
            </a>

            <a href="{{ route('services.index') }}"
               class="nav-link flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold transition
                      {{ request()->routeIs('services.*') ? 'bg-white text-red-600' : 'text-white hover:bg-red-500' }}">
                <i class="fas fa-building"></i> Services
            </a>

            <a href="{{ route('demandes.index') }}"
               class="nav-link flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold transition relative
                      {{ request()->routeIs('demandes.*') ? 'bg-white text-red-600' : 'text-white hover:bg-red-500' }}">
                <i class="fas fa-clipboard-check"></i> Demandes
                @php $pending = \App\Models\Demande::where('statut', 'en_attente')->count(); @endphp
                @if($pending > 0)
                <span class="bg-indigo-600 px-2 py-0.5 text-white text-xs font-bold  rounded-full">{{ $pending }}</span>
                @endif
            </a>

            @if(Auth::user()->role === 'admin')
            <a href="{{ route('utilisateurs.index') }}"
               class="nav-link flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold transition
                      {{ request()->routeIs('utilisateurs.*') ? 'bg-white text-red-600' : 'text-white hover:bg-red-500' }}">
                <i class="fas fa-users-cog"></i> Utilisateurs
            </a>
            <a href="{{ route('register') }}"
               class="nav-link flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold transition
                      {{ request()->routeIs('register') ? 'bg-white text-red-600' : 'text-white hover:bg-red-500' }}">
                <i class="fas fa-user-plus"></i> Nouveau Compte
            </a>
            <a href="{{ route('admin.password.requests') }}"
               class="nav-link flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold transition relative
                      {{ request()->routeIs('admin.password.requests') ? 'bg-white text-red-600' : 'text-white hover:bg-red-500' }}">
                <i class="fas fa-key"></i> MDP Oubliés
                @php $pwPending = \App\Models\PasswordResetRequest::where('status', 'en_attente')->count(); @endphp
                @if($pwPending > 0)
                <span class="bg-indigo-600 px-2 py-0.5 text-white text-xs font-bold rounded-full">{{ $pwPending }}</span>
                @endif
            </a>
            @endif
        </nav>
    </header>

    <!-- Alerts -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-4">
        @if(session('success'))
        <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 p-3 mb-4 shadow-sm rounded-r-lg flex items-start gap-2">
            <i class="fas fa-check-circle mt-0.5 text-emerald-500 flex-shrink-0"></i>
            <p class="text-sm">{{ session('success') }}</p>
        </div>
        @endif
        @if(session('error'))
        <div class="bg-rose-100 border-l-4 border-rose-500 text-rose-800 p-3 mb-4 shadow-sm rounded-r-lg flex items-start gap-2">
            <i class="fas fa-exclamation-circle mt-0.5 text-rose-500 flex-shrink-0"></i>
            <p class="text-sm">{!! session('error') !!}</p>
        </div>
        @endif
        @if($errors->any())
        <div class="bg-rose-100 border-l-4 border-rose-500 text-rose-800 p-3 mb-4 shadow-sm rounded-r-lg">
            <ul class="list-disc pl-4 text-sm space-y-1">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
        @endif
    </div>

    <!-- Page Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 pb-8">
        <div class="bg-white shadow rounded-xl p-4 sm:p-6">
            @stack('styles')
            @yield('content')
        </div>
    </main>

</body>
</html>
