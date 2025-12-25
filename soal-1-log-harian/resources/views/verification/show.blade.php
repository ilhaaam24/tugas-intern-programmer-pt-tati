@extends('layouts.app')

@section('title', 'Review Log')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('verification.index') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium border border-zinc-200 bg-white hover:bg-zinc-100 h-9 w-9 text-zinc-600">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Review Log Harian</h1>
    </div>

    <div class="grid gap-6 md:grid-cols-3">
        <!-- Log Content -->
        <div class="md:col-span-2 space-y-6">
            <!-- Employee Info -->
            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="h-12 w-12 rounded-full bg-zinc-900 flex items-center justify-center text-white font-bold text-lg">
                        {{ substr($log->user->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="font-semibold text-zinc-900">{{ $log->user->name }}</h3>
                        <p class="text-sm text-zinc-500">{{ $log->user->jabatan }}</p>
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

            <!-- Log Details -->
            <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden">
                <div class="p-6 border-b border-zinc-100">
                    <div class="flex items-center gap-2 text-zinc-500 mb-1">
                        <i class="bi bi-calendar3"></i>
                        <span class="text-xs font-semibold uppercase tracking-wider">Tanggal Aktivitas</span>
                    </div>
                    <p class="text-lg font-medium text-zinc-900">{{ $log->tanggal->translatedFormat('l, d F Y') }}</p>
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-2 text-zinc-500 mb-2">
                        <i class="bi bi-text-left"></i>
                        <span class="text-xs font-semibold uppercase tracking-wider">Uraian</span>
                    </div>
                    <div class="prose prose-sm max-w-none text-zinc-800 whitespace-pre-wrap leading-relaxed bg-zinc-50 p-4 rounded-lg border border-zinc-100">
                        {{ $log->catatan }}
                    </div>
                </div>
            </div>

             <!-- Previous Rejection Info -->
            @if($log->isRejected())
            <div class="rounded-xl border border-red-200 bg-red-50 text-zinc-950 shadow-sm">
                <div class="p-6">
                    <h3 class="font-semibold text-red-900 mb-2">Alasan Penolakan Sebelumnya</h3>
                    <p class="text-sm text-red-800">{{ $log->catatan_penolakan }}</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Action Panel -->
        <div class="space-y-4">
            @if($log->isPending())
            <div class="rounded-xl border border-blue-200 bg-blue-50/50 text-zinc-950 shadow-sm">
                <div class="p-6">
                    <h3 class="font-semibold text-blue-900 mb-2">Aksi Verifikasi</h3>
                    <p class="text-sm text-blue-800 mb-6">Silakan tinjau log aktivitas ini. Pastikan sesuai dengan tupoksi pegawai.</p>
                    
                    <div class="space-y-3">
                        <form action="{{ route('verification.approve', $log) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 bg-green-600 text-white hover:bg-green-700 h-10 px-4 py-2 shadow-sm" onclick="return confirm('Setujui log ini?');">
                                <i class="bi bi-check-lg mr-2"></i> Setujui
                            </button>
                        </form>
                        
                        <button type="button" 
                                onclick="document.getElementById('reject-form').classList.toggle('hidden')"
                                class="w-full inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 border border-red-200 bg-white text-red-600 hover:bg-red-50 h-10 px-4 py-2">
                            <i class="bi bi-x-lg mr-2"></i> Tolak
                        </button>
                    </div>
                </div>
            </div>

            <!-- Hidden Reject Form -->
            <div id="reject-form" class="hidden rounded-xl border border-red-200 bg-white text-zinc-950 shadow-sm">
                <form action="{{ route('verification.reject', $log) }}" method="POST" class="p-6">
                    @csrf
                    <h3 class="font-semibold text-red-900 mb-4">Form Penolakan</h3>
                    <div class="space-y-4">
                        <div class="space-y-2">
                            <label class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Alasan Penolakan</label>
                            <textarea name="catatan_penolakan" rows="3" required placeholder="Jelaskan alasan..." class="flex w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm ring-offset-background placeholder:text-zinc-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"></textarea>
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 inline-flex items-center justify-center rounded-md text-sm font-medium bg-red-600 text-white hover:bg-red-700 h-9 px-3">
                                Kirim Penolakan
                            </button>
                            <button type="button" onclick="document.getElementById('reject-form').classList.add('hidden')" class="inline-flex items-center justify-center rounded-md text-sm font-medium border border-zinc-200 hover:bg-zinc-100 h-9 px-3">
                                Batal
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            @elseif($log->isApproved())
            <div class="rounded-xl border border-green-200 bg-green-50 p-6 text-center">
                <div class="mx-auto h-12 w-12 rounded-full bg-green-100 flex items-center justify-center text-green-600 mb-3">
                    <i class="bi bi-check-lg text-xl"></i>
                </div>
                <h3 class="font-semibold text-green-900">Telah Disetujui</h3>
                <p class="text-sm text-green-700 mt-1">Log ini sudah diverifikasi.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
