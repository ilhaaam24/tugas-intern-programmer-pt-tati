@extends('layouts.app')

@section('title', 'Verifikasi Log Bawahan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Verifikasi Log</h1>
            <p class="text-sm text-zinc-500">Tinjau dan setujui aktivitas harian bawahan anda.</p>
        </div>
        
        @if($pendingCount > 0)
        <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-sm font-medium text-yellow-800">
            <i class="bi bi-clock-history mr-2"></i>
            {{ $pendingCount }} Log Menunggu
        </span>
        @else
        <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-800">
            <i class="bi bi-check-all mr-2"></i>
            Semua log telah diverifikasi
        </span>
        @endif
    </div>

    <!-- Filter Bar -->
    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm">
        <form action="{{ route('verification.index') }}" method="GET" class="grid gap-4 md:grid-cols-5 items-end">
            <div class="md:col-span-1 space-y-2">
                <label class="text-sm font-medium leading-none">Pegawai</label>
                <select name="user_id" class="flex h-10 w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm ring-offset-background placeholder:text-zinc-500 focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2">
                    <option value="">Semua Bawahan</option>
                    @foreach($bawahan as $b)
                        <option value="{{ $b->id }}" {{ request('user_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-1 space-y-2">
                <label class="text-sm font-medium leading-none">Status</label>
                <select name="status" class="flex h-10 w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm ring-offset-background placeholder:text-zinc-500 focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2">
                    <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                    <option value="approved" {{ $status == 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ $status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    <option value="all" {{ $status == 'all' ? 'selected' : '' }}>Semua Status</option>
                </select>
            </div>
            <div class="md:col-span-1 space-y-2">
                <label class="text-sm font-medium leading-none">Tanggal</label>
                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" class="flex h-10 w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 bg-zinc-900 text-white hover:bg-zinc-900/90 h-10 px-4 py-2">
                    <i class="bi bi-search mr-2"></i> Filter
                </button>
                <a href="{{ route('verification.index') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 border border-zinc-200 bg-white hover:bg-zinc-100 h-10 px-4 py-2 text-zinc-900">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Verification List -->
    <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden">
        <div class="relative w-full overflow-auto">
            @if($logs->count() > 0)
            <table class="w-full caption-bottom text-sm text-left">
                <thead class="[&_tr]:border-b bg-zinc-50/50">
                    <tr class="border-b transition-colors data-[state=selected]:bg-zinc-50">
                        <th class="h-12 px-4 align-middle font-medium text-zinc-500">Pegawai</th>
                        <th class="h-12 px-4 align-middle font-medium text-zinc-500 md:w-[150px]">Tanggal</th>
                        <th class="h-12 px-4 align-middle font-medium text-zinc-500">Aktivitas</th>
                        <th class="h-12 px-4 align-middle font-medium text-zinc-500 w-[120px]">Status</th>
                        <th class="h-12 px-4 align-middle font-medium text-zinc-500 w-[100px] text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="[&_tr:last-child]:border-0">
                    @foreach($logs as $log)
                    <tr class="border-b transition-colors hover:bg-zinc-50/50">
                        <td class="p-4 align-middle">
                            <div class="flex items-center gap-3">
                                <div class="h-8 w-8 rounded-full bg-zinc-100 flex items-center justify-center text-xs font-bold text-zinc-600 border border-zinc-200">
                                    {{ substr($log->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-medium text-zinc-900">{{ $log->user->name }}</div>
                                    <div class="text-xs text-zinc-500">{{ $log->user->jabatan }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="p-4 align-middle whitespace-nowrap">
                            {{ $log->tanggal->format('d M Y') }}
                        </td>
                        <td class="p-4 align-middle">
                            <div class="truncate max-w-[300px] text-zinc-700">{{ $log->catatan }}</div>
                        </td>
                        <td class="p-4 align-middle">
                            <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2
                                {{ $log->status === 'approved' ? 'border-transparent bg-green-500 text-white shadow' : '' }}
                                {{ $log->status === 'rejected' ? 'border-transparent bg-red-500 text-white shadow' : '' }}
                                {{ $log->status === 'pending' ? 'border-transparent bg-yellow-500 text-white shadow' : '' }}
                            ">
                                {{ $log->getStatusLabel() }}
                            </div>
                        </td>
                        <td class="p-4 align-middle text-right">
                            <a href="{{ route('verification.show', $log) }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 border border-zinc-200 bg-white hover:bg-zinc-100 h-8 px-3 py-1 text-zinc-900">
                                Review
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="flex flex-col items-center justify-center py-12 text-center text-zinc-500">
                <div class="rounded-full bg-zinc-100 p-4 mb-3">
                    <i class="bi bi-clipboard-check text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-zinc-900">Tidak ada log</h3>
                <p class="max-w-sm text-sm">Semua log bawahan telah diverifikasi atau tidak ada data yang sesuai filter.</p>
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
