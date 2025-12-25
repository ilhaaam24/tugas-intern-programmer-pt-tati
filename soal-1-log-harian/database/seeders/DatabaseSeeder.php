<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DailyLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Pegawai 1: Kepala Dinas (no supervisor)
        $kepalaDinas = User::create([
            'name' => 'Ahmad Suryadi',
            'email' => 'ahmad@example.com',
            'password' => Hash::make('password'),
            'role' => 'kepala_dinas',
            'jabatan' => 'Kepala Dinas',
            'atasan_id' => null,
        ]);

        // Create Pegawai 2: Kepala Bidang 1 (reports to Kepala Dinas)
        $kepalaBidang1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password'),
            'role' => 'kepala_bidang',
            'jabatan' => 'Kepala Bidang Perencanaan',
            'atasan_id' => $kepalaDinas->id,
        ]);

        // Create Pegawai 3: Kepala Bidang 2 (reports to Kepala Dinas)
        $kepalaBidang2 = User::create([
            'name' => 'Citra Wulandari',
            'email' => 'citra@example.com',
            'password' => Hash::make('password'),
            'role' => 'kepala_bidang',
            'jabatan' => 'Kepala Bidang Keuangan',
            'atasan_id' => $kepalaDinas->id,
        ]);

        // Create Pegawai 4: Staff (reports to Kepala Bidang 1)
        $staff1 = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'jabatan' => 'Staff Perencanaan',
            'atasan_id' => $kepalaBidang1->id,
        ]);

        // Create Pegawai 5: Staff (reports to Kepala Bidang 2)
        $staff2 = User::create([
            'name' => 'Eko Prasetyo',
            'email' => 'eko@example.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'jabatan' => 'Staff Keuangan',
            'atasan_id' => $kepalaBidang2->id,
        ]);

        // Create sample daily logs for demonstration
        $today = now();
        
        // Sample logs for Staff 1 (Dewi)
        DailyLog::create([
            'user_id' => $staff1->id,
            'tanggal' => $today->copy()->subDays(2),
            'catatan' => 'Menyusun dokumen perencanaan anggaran tahun 2025. Koordinasi dengan bidang terkait untuk pengumpulan data.',
            'status' => 'approved',
            'verified_by' => $kepalaBidang1->id,
            'verified_at' => $today->copy()->subDays(1),
        ]);

        DailyLog::create([
            'user_id' => $staff1->id,
            'tanggal' => $today->copy()->subDay(),
            'catatan' => 'Review proposal kegiatan dari unit kerja. Melakukan input data ke sistem informasi perencanaan.',
            'status' => 'pending',
        ]);

        DailyLog::create([
            'user_id' => $staff1->id,
            'tanggal' => $today,
            'catatan' => 'Rapat koordinasi dengan tim perencanaan. Finalisasi dokumen RKA.',
            'status' => 'pending',
        ]);

        // Sample logs for Staff 2 (Eko)
        DailyLog::create([
            'user_id' => $staff2->id,
            'tanggal' => $today->copy()->subDays(2),
            'catatan' => 'Rekonsiliasi data keuangan bulanan. Verifikasi dokumen SPJ kegiatan.',
            'status' => 'rejected',
            'catatan_penolakan' => 'Mohon dilengkapi dengan lampiran bukti transfer.',
            'verified_by' => $kepalaBidang2->id,
            'verified_at' => $today->copy()->subDay(),
        ]);

        DailyLog::create([
            'user_id' => $staff2->id,
            'tanggal' => $today->copy()->subDay(),
            'catatan' => 'Menyusun laporan realisasi anggaran. Koordinasi dengan bendahara pengeluaran.',
            'status' => 'approved',
            'verified_by' => $kepalaBidang2->id,
            'verified_at' => $today,
        ]);

        DailyLog::create([
            'user_id' => $staff2->id,
            'tanggal' => $today,
            'catatan' => 'Pembuatan SPM untuk pembayaran honor pegawai. Input data ke SIPD.',
            'status' => 'pending',
        ]);

        // Sample logs for Kepala Bidang 1 (Budi)
        DailyLog::create([
            'user_id' => $kepalaBidang1->id,
            'tanggal' => $today->copy()->subDay(),
            'catatan' => 'Rapat pimpinan membahas target kinerja tahun depan. Review dokumen perencanaan dari staff.',
            'status' => 'pending',
        ]);

        DailyLog::create([
            'user_id' => $kepalaBidang1->id,
            'tanggal' => $today,
            'catatan' => 'Koordinasi dengan OPD terkait sinkronisasi program. Verifikasi log harian bawahan.',
            'status' => 'pending',
        ]);

        // Sample log for Kepala Bidang 2 (Citra)
        DailyLog::create([
            'user_id' => $kepalaBidang2->id,
            'tanggal' => $today,
            'catatan' => 'Monitoring realisasi anggaran triwulan. Rapat dengan tim keuangan.',
            'status' => 'pending',
        ]);
    }
}
