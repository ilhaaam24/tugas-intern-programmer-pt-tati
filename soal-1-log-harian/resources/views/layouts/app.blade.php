<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-zinc-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - E-Log Harian</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Custom scrollbar for better aesthetics */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #e4e4e7; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #a1a1aa; }
    </style>
</head>
<body class="h-full font-sans text-zinc-900 antialiased">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex flex-col md:flex-row">
        
        <!-- Mobile Header -->
        <div class="md:hidden flex items-center justify-between bg-white border-b border-zinc-200 p-4 sticky top-0 z-20">
            <div class="flex items-center gap-2 font-bold text-lg tracking-tight">
                <span>E-Log Harian</span>
            </div>
            <button @click="sidebarOpen = !sidebarOpen" class="text-zinc-500 hover:text-zinc-900">
                <i class="bi bi-list text-2xl"></i>
            </button>
        </div>

        <!-- Sidebar -->
        <aside 
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-zinc-200 transform transition-transform duration-300 ease-in-out md:relative md:translate-x-0 flex flex-col"
        >
            <!-- Logo area -->
            <div class="h-16 flex items-center px-6 border-b border-zinc-200 hidden md:flex">
                <div class="flex items-center gap-2 font-bold text-xl tracking-tight text-zinc-900">
                   
                    <span>E-Log Harian</span>
                </div>
            </div>

            <!-- User Info -->
            <div class="p-4 border-b border-zinc-200 bg-zinc-50/50">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 min-w-[2.5rem] rounded-full bg-zinc-200 flex items-center justify-center text-zinc-600 font-semibold border border-zinc-300">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-semibold text-zinc-900 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-zinc-500 truncate">{{ auth()->user()->getRoleLabel() }}</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors
                   {{ request()->routeIs('dashboard') 
                      ? 'bg-zinc-100 text-zinc-900' 
                      : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-900' }}">
                    <i class="bi bi-speedometer2 text-lg"></i>
                    Dashboard
                </a>

                @if(auth()->user()->role != 'kepala_dinas')
                <a href="{{ route('logs.index') }}" 
                   class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors
                   {{ request()->routeIs('logs.*') 
                      ? 'bg-zinc-100 text-zinc-900' 
                      : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-900' }}">
                    <i class="bi bi-journal-bookmark-fill text-lg"></i>
                    Log Harian Saya
                </a>
                @endif

                @if(auth()->user()->hasBawahan())
                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-semibold text-zinc-400 uppercase tracking-wider">Supervisor Area</p>
                </div>
                
                <a href="{{ route('verification.index') }}" 
                   class="group flex items-center justify-between px-3 py-2 text-sm font-medium rounded-md transition-colors
                   {{ request()->routeIs('verification.*') 
                      ? 'bg-zinc-100 text-zinc-900' 
                      : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-900' }}">
                    <div class="flex items-center gap-3">
                        <i class="bi bi-clipboard-check-fill text-lg"></i>
                        Verifikasi Log
                    </div>
                    
                    @php
                       // Use strict hierarchy: only direct subordinates
                        $pendingCount = \App\Models\DailyLog::whereIn('user_id', auth()->user()->bawahan()->pluck('id'))
                            ->where('status', 'pending')
                            ->count();
                    @endphp
                    @if($pendingCount > 0)
                        <span class="bg-zinc-900 text-white text-xs font-bold px-2 py-0.5 rounded-full group-hover:bg-zinc-700 transition-colors">
                            {{ $pendingCount }}
                        </span>
                    @endif
                </a>
                @endif
            </nav>

            <!-- Footer / Logout -->
            <div class="border-t border-zinc-200 p-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 text-sm font-medium text-red-600 rounded-md hover:bg-red-50 transition-colors">
                        <i class="bi bi-box-arrow-right text-lg"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Overlay for mobile sidebar -->
        <div 
            x-show="sidebarOpen" 
            @click="sidebarOpen = false"
            class="fixed inset-0 bg-zinc-900/50 z-20 md:hidden backdrop-blur-sm"
            style="display: none;"
        ></div>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto bg-zinc-50 h-[calc(100vh-64px)] md:h-screen">
            <!-- Top Header (Desktop) - Optional breadcrumb or title area -->
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
                @if(session('success'))
                <div class="mb-6 rounded-md bg-green-50 border border-green-200 p-4 flex items-center gap-3 text-green-700">
                    <i class="bi bi-check-circle-fill text-xl"></i>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-6 rounded-md bg-red-50 border border-red-200 p-4 flex items-center gap-3 text-red-700">
                    <i class="bi bi-x-circle-fill text-xl"></i>
                    <p class="text-sm font-medium">{{ session('error') }}</p>
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
