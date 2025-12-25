@extends('layouts.app')

@section('title', 'Edit Log Harian')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('logs.index') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium border border-zinc-200 bg-white hover:bg-zinc-100 h-9 w-9 text-zinc-600">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Edit Log Harian</h1>
    </div>

    <div class="grid gap-6 md:grid-cols-3">
        <!-- Form Area -->
        <div class="md:col-span-2">
            <div class="rounded-xl border border-zinc-200 bg-white text-zinc-950 shadow-sm">
                <form action="{{ route('logs.update', $log) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="p-6 space-y-4">
                        <!-- Status Banner -->
                        <div class="rounded-md bg-yellow-50 p-3 border border-yellow-200 flex items-center gap-2 text-sm text-yellow-800 mb-4">
                            <i class="bi bi-info-circle-fill"></i>
                            <span>Anda sedang mengedit log yang berstatus <strong>Pending</strong>.</span>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-medium leading-none text-zinc-900">Tanggal Aktivitas</label>
                            <input type="date" name="tanggal" value="{{ old('tanggal', $log->tanggal->format('Y-m-d')) }}" 
                                class="flex h-10 w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-zinc-500 focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50
                                @error('tanggal') border-red-500 focus:ring-red-500 @enderror">
                            @error('tanggal')
                                <p class="text-xs text-red-500 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-medium leading-none text-zinc-900">Uraian Aktivitas</label>
                            <textarea name="catatan" rows="6" 
                                class="flex w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm ring-offset-background placeholder:text-zinc-500 focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 @error('catatan') border-red-500 focus:ring-red-500 @enderror"
                                placeholder="Jelaskan aktivitas yang anda lakukan hari ini...">{{ old('catatan', $log->catatan) }}</textarea>
                            @error('catatan')
                                <p class="text-xs text-red-500 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="flex items-center p-6 pt-0 gap-3">
                        <button type="submit" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 bg-zinc-900 text-white hover:bg-zinc-900/90 h-10 px-4 py-2">
                            <i class="bi bi-save mr-2"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('logs.index') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 border border-zinc-200 bg-white hover:bg-zinc-100 text-zinc-900 h-10 px-4 py-2">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Meta Info Sidebar -->
        <div class="space-y-4">
             <div class="rounded-xl border border-zinc-200 bg-white text-zinc-950 shadow-sm">
                <div class="p-6">
                    <h3 class="font-semibold text-sm mb-4">Informasi Log</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="text-zinc-500 block text-xs">Dibuat pada</span>
                            <span class="font-medium">{{ $log->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div>
                            <span class="text-zinc-500 block text-xs">Terakhir diupdate</span>
                            <span class="font-medium">{{ $log->updated_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div>
                            <span class="text-zinc-500 block text-xs">Status saat ini</span>
                            <span class="inline-flex items-center rounded-full border border-yellow-200 bg-yellow-50 px-2 py-0.5 text-xs font-semibold text-yellow-700 mt-1">
                                Pending
                            </span>
                        </div>
                    </div>
                </div>
             </div>
        </div>
    </div>
</div>
@endsection
