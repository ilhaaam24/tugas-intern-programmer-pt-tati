@extends('layouts.app')

@section('title', 'Detail Log Harian')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('logs.index') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium border border-zinc-200 bg-white hover:bg-zinc-100 h-9 w-9 text-zinc-600">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Detail Log Harian</h1>
    </div>

    <div class="grid gap-6 md:grid-cols-3">
        <!-- Main Content -->
        <div class="md:col-span-2 space-y-6">
            <div class="rounded-xl border border-zinc-200 bg-white text-zinc-950 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-zinc-100 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-full bg-zinc-100 flex items-center justify-center">
                            <i class="bi bi-calendar-event text-zinc-500"></i>
                        </div>
                        <div>
                            <p class="text-sm text-zinc-500">Tanggal Aktivitas</p>
                            <h3 class="font-semibold text-zinc-900">{{ $log->tanggal->translatedFormat('l, d F Y') }}</h3>
                        </div>
                    </div>
                    <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2
                        {{ $log->status === 'approved' ? 'border-transparent bg-green-500 text-white shadow' : '' }}
                        {{ $log->status === 'rejected' ? 'border-transparent bg-red-500 text-white shadow' : '' }}
                        {{ $log->status === 'pending' ? 'border-transparent bg-yellow-500 text-white shadow' : '' }}
                    ">
                        {{ $log->getStatusLabel() }}
                    </div>
                </div>
                <div class="p-6">
                    <h4 class="text-sm font-semibold text-zinc-500 mb-2 uppercase tracking-wider">Uraian Aktivitas</h4>
                    <div class="prose prose-sm max-w-none text-zinc-800 whitespace-pre-wrap leading-relaxed bg-zinc-50/50 p-4 rounded-lg border border-zinc-100">
                        {{ $log->catatan }}
                    </div>
                </div>
            </div>

            <!-- Rejection Info -->
            @if($log->isRejected())
            <div class="rounded-xl border border-red-200 bg-red-50 text-zinc-950 shadow-sm">
                <div class="p-6">
                    <div class="flex items-center gap-2 text-red-800 font-semibold mb-2">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <h3>Catatan Penolakan</h3>
                    </div>
                    <p class="text-sm text-red-700">{{ $log->catatan_penolakan }}</p>
                    <div class="mt-4 pt-4 border-t border-red-100 text-xs text-red-600">
                        Diverifikasi oleh: <strong>{{ $log->verifier->name ?? 'System' }}</strong> pada {{ $log->verified_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
            @endif

            <!-- Approval Info -->
            @if($log->isApproved())
            <div class="rounded-xl border border-green-200 bg-green-50 text-zinc-950 shadow-sm">
                <div class="p-6 flex items-center gap-4">
                    <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                        <i class="bi bi-check-lg text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-green-900">Log Disetujui</h3>
                        <p class="text-sm text-green-700">
                            Oleh <strong>{{ $log->verifier->name ?? 'System' }}</strong> pada {{ $log->verified_at->format('d M Y H:i') }}
                        </p>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar / Actions -->
        <div class="space-y-4">
            @if($log->isPending())
            <div class="rounded-xl border border-zinc-200 bg-white text-zinc-950 shadow-sm">
                <div class="p-6">
                    <h3 class="font-semibold text-sm mb-4">Aksi</h3>
                    <div class="space-y-2">
                        <a href="{{ route('logs.edit', $log) }}" class="w-full inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 bg-zinc-900 text-white hover:bg-zinc-900/90 h-9 px-4 py-2">
                            <i class="bi bi-pencil-square mr-2"></i> Edit Log
                        </a>
                        <form action="{{ route('logs.destroy', $log) }}" method="POST" onsubmit="return confirm('Apakah anda yakin ingin menghapus log ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 border border-zinc-200 bg-white hover:bg-red-50 hover:text-red-600 hover:border-red-200 h-9 px-4 py-2">
                                <i class="bi bi-trash mr-2"></i> Hapus Log
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <div class="rounded-xl border border-zinc-200 bg-white text-zinc-950 shadow-sm">
                <div class="p-6">
                    <h3 class="font-semibold text-sm mb-4">Timeline</h3>
                    <div class="relative pl-4 border-l-2 border-zinc-500 space-y-6">
                        <div class="relative">
                            <div class="absolute -left-[21px] bg-white border border-zinc-200 h-3 w-3 rounded-full"></div>
                            <p class="text-xs text-zinc-500 mb-0.5">{{ $log->created_at->format('H:i') }}</p>
                            <p class="text-sm font-medium text-zinc-900">Log Dibuat</p>
                            <p class="text-xs text-zinc-500">{{ $log->created_at->format('d M Y') }}</p>
                        </div>
                        @if($log->verified_at)
                        <div class="relative">
                            <div class="absolute -left-[21px] {{ $log->isApproved() ? 'bg-green-500 border-green-500' : 'bg-red-500 border-red-500' }} h-3 w-3 rounded-full"></div>
                            <p class="text-xs text-zinc-500 mb-0.5">{{ $log->verified_at->format('H:i') }}</p>
                            <p class="text-sm font-medium text-zinc-900">
                                {{ $log->isApproved() ? 'Disetujui' : 'Ditolak' }}
                            </p>
                            <p class="text-xs text-zinc-500">{{ $log->verified_at->format('d M Y') }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
