<!DOCTYPE html>
<html lang="id" class="h-full bg-zinc-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - E-Log Harian</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="h-full flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-zinc-50">
    <div class="w-full max-w-md space-y-8">
        
        <!-- Card -->
        <div class="bg-white py-8 px-4 shadow rounded-lg sm:px-10 border border-zinc-200">
            <!-- Header -->
            <div class="text-center mb-8">
               
                <h2 class="mt-6 text-2xl font-bold tracking-tight text-zinc-900">Sign in</h2>
                <p class="mt-2 text-sm text-zinc-600">Sistem Laporan Log Harian Pegawai</p>
            </div>
            <form class="space-y-6" action="{{ route('login') }}" method="POST">
                @csrf
                
                @if (session('error'))
                <div class="rounded-md bg-red-50 p-4 border border-red-100">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <!-- Heroicon x-circle -->
                            <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">{{ session('error') }}</h3>
                        </div>
                    </div>
                </div>
                @endif

                <div>
                    <label for="email" class="block text-sm font-medium text-zinc-700">Email address</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required 
                            class="block w-full rounded-md border-0 py-1.5 text-zinc-900 shadow-sm ring-1 ring-inset ring-zinc-300 placeholder:text-zinc-400 focus:ring-2 focus:ring-inset focus:ring-zinc-900 sm:text-sm sm:leading-6 px-3"
                            value="{{ old('email') }}">
                    </div>
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-zinc-700">Password</label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="current-password" required 
                            class="block w-full rounded-md border-0 py-1.5 text-zinc-900 shadow-sm ring-1 ring-inset ring-zinc-300 placeholder:text-zinc-400 focus:ring-2 focus:ring-inset focus:ring-zinc-900 sm:text-sm sm:leading-6 px-3">
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <button type="submit" class="flex w-full justify-center rounded-md bg-zinc-900 px-3 py-1.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-zinc-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-900 transition-colors">
                        Sign in
                    </button>
                </div>
            </form>

            <div class="mt-8 border-t border-zinc-200 pt-6">
                <h4 class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-4">Demo Accounts</h4>
                <div class="grid grid-cols-1 gap-2 text-xs">
                    <div class="flex items-center justify-between p-2 bg-zinc-50 rounded border border-zinc-100">
                        <span class="font-medium text-zinc-700">Kepala Dinas</span>
                        <div class="flex gap-2 text-zinc-500">
                            <code>ahmad@example.com</code> / <code>password</code>
                        </div>
                    </div>
                    <div class="flex items-center justify-between p-2 bg-zinc-50 rounded border border-zinc-100">
                        <span class="font-medium text-zinc-700">Kepala Bidang</span>
                        <div class="flex gap-2 text-zinc-500">
                            <code>budi@example.com</code> / <code>password</code>
                        </div>
                    </div>
                     <div class="flex items-center justify-between p-2 bg-zinc-50 rounded border border-zinc-100">
                        <span class="font-medium text-zinc-700">Staff</span>
                        <div class="flex gap-2 text-zinc-500">
                            <code>dewi@example.com</code> / <code>password</code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
