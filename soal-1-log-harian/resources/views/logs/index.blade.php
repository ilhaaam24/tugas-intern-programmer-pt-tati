@extends('layouts.app')

@section('title', 'Log Harian Saya')

@section('content')
<div class="space-y-6">
    <!-- Header & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Log Harian Saya</h1>
            <p class="text-sm text-zinc-500">Kelola dan pantau aktivitas harian anda.</p>
        </div>
        <div class="flex gap-2">
            <button type="button" onclick="document.getElementById('filter-section').classList.toggle('hidden')" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 border border-zinc-200 bg-white hover:bg-zinc-100 h-10 px-4 py-2 text-zinc-900">
                <i class="bi bi-funnel mr-2"></i> Filter
            </button>
            <button form="pdf-form" type="submit" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 border border-red-200 bg-red-50 hover:bg-red-100 text-red-900 h-10 px-4 py-2">
                <i class="bi bi-file-pdf mr-2"></i> PDF
            </button>
            <a href="{{ route('logs.create') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 bg-zinc-900 text-white hover:bg-zinc-900/90 h-10 px-4 py-2">
                <i class="bi bi-plus-lg mr-2"></i> Tambah
            </a>
        </div>
    </div>

    <!-- Filter Section (Toggleable) -->
    <div id="filter-section" class="hidden rounded-xl border border-zinc-200 bg-white p-6 shadow-sm">
        <form action="{{ route('logs.index') }}" method="GET" class="grid gap-4 md:grid-cols-4 items-end">
            <div class="space-y-2">
                <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Status</label>
                <select name="status" class="flex h-10 w-full items-center justify-between rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm ring-offset-background placeholder:text-zinc-500 focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium leading-none">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" class="flex h-10 w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-zinc-500 focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium leading-none">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="flex h-10 w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-zinc-500 focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 bg-zinc-900 text-white hover:bg-zinc-900/90 h-10 px-4 py-2">
                    Terapkan
                </button>
                <a href="{{ route('logs.index') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 border border-zinc-200 bg-white hover:bg-zinc-100 h-10 px-4 py-2">
                    Reset
                </a>
            </div>
        </form>
    </div>
    
    <!-- Hidden form for PDF export to re-use filters -->
    <form id="pdf-form" action="{{ route('logs.export-pdf') }}" method="GET" class="hidden">
        <input type="hidden" name="status" value="{{ request('status') }}">
        <input type="hidden" name="tanggal_dari" value="{{ request('tanggal_dari') }}">
        <input type="hidden" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}">
    </form>

    <!-- Data Table -->
    <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden">
        <div class="relative w-full overflow-auto">
            @if($logs->count() > 0)
            <table class="w-full caption-bottom text-sm text-left">
                <thead class="[&_tr]:border-b bg-zinc-50/50">
                    <tr class="border-b transition-colors data-[state=selected]:bg-zinc-50">
                        <th class="h-12 px-4 align-middle font-medium text-zinc-500 w-[150px]">Tanggal</th>
                        <th class="h-12 px-4 align-middle font-medium text-zinc-500">Catatan Aktivitas</th>
                        <th class="h-12 px-4 align-middle font-medium text-zinc-500 w-[120px]">Status</th>
                        <th class="h-12 px-4 align-middle font-medium text-zinc-500 w-[100px] text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="[&_tr:last-child]:border-0">
                    @foreach($logs as $log)
                    <tr class="border-b transition-colors hover:bg-zinc-50/50">
                        <td class="p-4 align-middle font-medium whitespace-nowrap">
                            {{ $log->tanggal->format('d M Y') }}
                            <div class="text-xs text-zinc-400 font-normal">{{ $log->tanggal->translatedFormat('l') }}</div>
                        </td>
                        <td class="p-4 align-middle">
                            <p class="line-clamp-2 text-zinc-700">{{ $log->catatan }}</p>
                            @if($log->isRejected())
                                <p class="mt-1 text-xs text-red-600 flex items-center gap-1">
                                    <i class="bi bi-exclamation-circle"></i>
                                    {{ Str::limit($log->catatan_penolakan, 50) }}
                                </p>
                            @endif
                        </td>
                        <td class="p-4 align-middle">
                            <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2
                                {{ $log->status === 'approved' ? 'border-transparent bg-green-500 text-white shadow hover:bg-green-500/80' : '' }}
                                {{ $log->status === 'rejected' ? 'border-transparent bg-red-500 text-white shadow hover:bg-red-500/80' : '' }}
                                {{ $log->status === 'pending' ? 'border-transparent bg-yellow-500 text-white shadow hover:bg-yellow-500/80' : '' }}
                            ">
                                {{ $log->getStatusLabel() }}
                            </div>
                        </td>
                        <td class="p-4 align-middle text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('logs.show', $log) }}" class="p-2 text-zinc-500 hover:text-zinc-900 transition-colors" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($log->isPending())
                                <a href="{{ route('logs.edit', $log) }}" class="p-2 text-zinc-500 hover:text-zinc-900 transition-colors" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('logs.destroy', $log) }}" method="POST" class="inline" onsubmit="return confirm('Hapus log ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-zinc-500 hover:text-red-600 transition-colors" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="flex flex-col items-center justify-center py-12 text-center text-zinc-500">
                <div class="rounded-full bg-zinc-100 p-4 mb-3">
                    <i class="bi bi-journal-x text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-zinc-900">Belum ada log</h3>
                <p class="mb-4 max-w-sm text-sm">Anda belum membuat log harian atau tidak ada data yang sesuai dengan filter.</p>
                <a href="{{ route('logs.create') }}" class="text-sm font-medium text-zinc-900 hover:underline">
                    Buat Log Baru
                </a>
            </div>
            @endif
        </div>
        
        <!-- Pagination -->
        @if($logs->hasPages())
        <div class="border-t border-zinc-200 p-4">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
