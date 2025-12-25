@extends('layouts.app')

@section('title', 'Tambah Log Harian')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('logs.index') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium border border-zinc-200 bg-white hover:bg-zinc-100 h-9 w-9 text-zinc-600">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Tambah Log Harian</h1>
    </div>

    <div class="grid gap-6 md:grid-cols-3">
        <!-- Form Area -->
        <div class="md:col-span-2">
            <div class="rounded-xl border border-zinc-200 bg-white text-zinc-950 shadow-sm">
                <form action="{{ route('logs.store') }}" method="POST">
                    @csrf
                    <div class="p-6 space-y-4">
                        <div class="space-y-2">
                            <label class="text-sm font-medium leading-none text-zinc-900">Tanggal Aktivitas</label>
                            <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" 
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
                                placeholder="Jelaskan aktivitas yang anda lakukan hari ini...">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <p class="text-xs text-red-500 font-medium">{{ $message }}</p>
                            @enderror
                            <p class="text-[0.8rem] text-zinc-500">Minimal 10 karakter. Jelaskan dengan rinci.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center p-6 pt-0">
                        <button type="submit" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 bg-zinc-900 text-white hover:bg-zinc-900/90 h-10 px-4 py-2 w-full sm:w-auto">
                            <i class="bi bi-save mr-2"></i> Simpan Log
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar / Tips -->
        <div class="space-y-4">
            <div class="rounded-xl border border-blue-200 bg-blue-50/50 pb-4 text-zinc-950 shadow-sm">
                <div class="p-6 pb-2">
                    <h3 class="font-semibold leading-none tracking-tight text-blue-900 mb-2">Panduan Pengisian</h3>
                    <p class="text-sm text-blue-800">Tips agar log aktivitas anda mudah disetujui:</p>
                </div>
                <div class="px-6">
                    <ul class="text-sm space-y-2 text-blue-900/80 list-disc pl-4">
                        <li>Gunakan bahasa yang baku dan jelas.</li>
                        <li>Sertakan output atau hasil dari aktivitas tersebut.</li>
                        <li>Jangan menggabungkan terlalu banyak aktivitas beda topik dalam satu log.</li>
                        <li>Pastikan tanggal sesuai dengan pelaksanaan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
