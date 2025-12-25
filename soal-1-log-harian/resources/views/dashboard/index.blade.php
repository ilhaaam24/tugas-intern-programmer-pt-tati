@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Dashboard</h1>
            <p class="text-sm text-zinc-500">Selamat datang kembali, {{ $user->name }}</p>
        </div>
        
        <div class="flex gap-3">
            @if(auth()->user()->role != 'kepala_dinas')
                <a href="{{ route('logs.create') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-zinc-900 text-white hover:bg-zinc-900/90 h-10 px-4 py-2">
                    <i class="bi bi-plus-lg mr-2"></i>
                    Log Baru
                </a>
            @endif
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <!-- Total Logs -->
        <div class="rounded-xl border border-zinc-200 bg-white text-zinc-950 shadow-sm">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                @if(auth()->user()->role == 'kepala_dinas')
                <h3 class="tracking-tight text-sm font-medium text-zinc-500">Total Log Bawahan</h3>
                @else
                <h3 class="tracking-tight text-sm font-medium text-zinc-500">Total Log Saya</h3>
                @endif
                <i class="bi bi-journal-text text-zinc-400"></i>
            </div>
            <div class="p-6 pt-0">
                @if(auth()->user()->role == 'kepala_dinas')
                <div class="text-2xl font-bold">{{ $totalLogsBawahan }}</div>
                @else
                <div class="text-2xl font-bold">{{ $myTotalLogs }}</div>
                @endif
                <p class="text-xs text-zinc-500">Semua aktivitas tercatat</p>
            </div>
        </div>

        <!-- Pending -->
        <div class="rounded-xl border border-zinc-200 bg-white text-zinc-950 shadow-sm">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                @if(auth()->user()->role == 'kepala_dinas')
                <h3 class="tracking-tight text-sm font-medium text-zinc-500">Menunggu Verifikasi</h3>
                @else
                <h3 class="tracking-tight text-sm font-medium text-zinc-500">Menunggu Verifikasi</h3>
                @endif
                <i class="bi bi-hourglass-split text-yellow-500"></i>
            </div>
            <div class="p-6 pt-0">
                @if(auth()->user()->role == 'kepala_dinas')
                <div class="text-2xl font-bold">{{ $pendingFromBawahan }}</div>
                @else
                <div class="text-2xl font-bold">{{ $myPendingLogs }}</div>
                @endif
                <p class="text-xs text-zinc-500">Membutuhkan persetujuan</p>
            </div>
        </div>

        <!-- Approved -->
         @if(auth()->user()->role != 'kepala_dinas')    
        <div class="rounded-xl border border-zinc-200 bg-white text-zinc-950 shadow-sm">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium text-zinc-500">Disetujui</h3>
                <i class="bi bi-check-circle text-green-500"></i>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold">{{ $myApprovedLogs }}</div>
                <p class="text-xs text-zinc-500">Telah diverifikasi atasan</p>
            </div>
        </div>
        
        <!-- Rejected -->
        <div class="rounded-xl border border-zinc-200 bg-white text-zinc-950 shadow-sm">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium text-zinc-500">Ditolak</h3>
                <i class="bi bi-x-circle text-red-500"></i>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold">{{ $myRejectedLogs }}</div>
                <p class="text-xs text-zinc-500">Perlu revisi/perhatian</p>
            </div>
        </div>
        @endif
    </div>

    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-7">
        
        <!-- Recent Logs -->
        @if(auth()->user()->role != 'kepala_dinas')
        <div class="col-span-4 rounded-xl border border-zinc-200 bg-white text-zinc-950 shadow-sm">
            <div class="flex flex-col space-y-1.5 p-6 md:flex-row md:items-center md:justify-between md:space-y-0">
                <div class="space-y-1">
                    <h3 class="font-semibold leading-none tracking-tight">Log Aktivitas Terbaru</h3>
                    <p class="text-sm text-zinc-500">Riwayat log harian anda.</p>
                </div>
                <a href="{{ route('logs.index') }}" class="text-sm font-medium text-zinc-900 hover:text-zinc-700 hover:underline">
                    Lihat Semua
                </a>
            </div>
            <div class="p-0">
                <div class="relative w-full overflow-auto">
                    @if($recentLogs->count() > 0)
                    <table class="w-full caption-bottom text-sm text-left">
                        <thead class="[&_tr]:border-b">
                            <tr class="border-b transition-colors hover:bg-zinc-50/50 data-[state=selected]:bg-zinc-50">
                                <th class="h-12 px-4 align-middle font-medium text-zinc-500">Tanggal</th>
                                <th class="h-12 px-4 align-middle font-medium text-zinc-500">Aktivitas</th>
                                <th class="h-12 px-4 align-middle font-medium text-zinc-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="[&_tr:last-child]:border-0">
                            @foreach($recentLogs as $log)
                            <tr class="border-b transition-colors hover:bg-zinc-50/50">
                                <td class="p-4 align-middle font-medium">{{ $log->tanggal->format('d M') }}</td>
                                <td class="p-4 align-middle">
                                    <div class="truncate max-w-[200px]">{{ $log->catatan }}</div>
                                </td>
                                <td class="p-4 align-middle">
                                    <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2
                                        {{ $log->status === 'approved' ? 'border-transparent bg-green-500 text-white hover:bg-green-500/80' : '' }}
                                        {{ $log->status === 'rejected' ? 'border-transparent bg-red-500 text-white hover:bg-red-500/80' : '' }}
                                        {{ $log->status === 'pending' ? 'border-transparent bg-yellow-500 text-white hover:bg-yellow-500/80' : '' }}
                                    ">
                                        {{ $log->getStatusLabel() }}
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <div class="p-8 text-center text-zinc-500">Belum ada data log aktivitas.</div>
                    @endif
                </div>
            </div>
        </div>
        @else
        <div class="col-span-4 rounded-xl border border-zinc-200 bg-white p-6 text-zinc-950 shadow-sm flex flex-col justify-center items-center text-center space-y-4">
             <div class="h-20 w-20 bg-zinc-100 rounded-full flex items-center justify-center">
                <i class="bi bi-shield-lock text-4xl text-zinc-400"></i>
             </div>
             <div>
                <h3 class="font-semibold text-lg">Panel Kepala Dinas</h3>
                <p class="text-sm text-zinc-500 max-w-xs mx-auto">Anda memiliki akses penuh untuk memantau dan memverifikasi kinerja Kepala Bidang.</p>
             </div>
        </div>
        @endif

        <!-- Supervisor Quick Actions / Pending Subordinates -->
        <div class="col-span-3 space-y-4">
            <!-- Profile Card -->
            <div class="rounded-xl border border-zinc-200 bg-white text-zinc-950 shadow-sm">
                <div class="p-6">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="h-12 w-12 rounded-full bg-zinc-900 flex items-center justify-center text-white font-bold text-lg">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="font-semibold">{{ $user->name }}</h3>
                            <p class="text-sm text-zinc-500">{{ $user->jabatan }}</p>
                        </div>
                    </div>
                    <div class="text-xs text-zinc-400 uppercase font-bold tracking-wider mb-2">Role System</div>
                    <div class="inline-flex items-center rounded-md border border-zinc-200 bg-zinc-50 px-2.5 py-0.5 text-xs font-semibold text-zinc-900">
                        {{ $user->getRoleLabel() }}
                    </div>
                    
                    @if($user->atasan)
                    <div class="mt-4 pt-4 border-t border-zinc-100">
                        <div class="text-xs text-zinc-400 uppercase font-bold tracking-wider mb-1">Atasan Langsung</div>
                        <p class="text-sm font-medium">{{ $user->atasan->name }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Pending Logs Card (For Supervisor) -->
            @if($user->hasBawahan() && $pendingFromBawahan > 0)
            <div class="rounded-xl border border-yellow-200 bg-yellow-50/50 text-zinc-950 shadow-sm">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-semibold text-yellow-900">Perlu Verifikasi</h3>
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-yellow-500 text-xs font-bold text-white">
                            {{ $pendingFromBawahan }}
                        </span>
                    </div>
                    <p class="text-sm text-yellow-700 mb-4">Ada log aktivitas bawahan yang menunggu persetujuan anda.</p>
                    <a href="{{ route('verification.index') }}" class="w-full inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 bg-yellow-500 text-white hover:bg-yellow-600 h-9 px-4 py-2">
                        Tinjau Sekarang
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
