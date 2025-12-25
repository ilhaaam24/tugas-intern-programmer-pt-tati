<?php

function predikat_kinerja(string $hasil_kerja, string $perilaku): string
{
    $matrix = [
        'dibawah ekspektasi' => [
            'dibawah ekspektasi' => 'Sangat Kurang',
            'sesuai ekspektasi'  => 'Butuh Perbaikan',
            'diatas ekspektasi' => 'Butuh Perbaikan',
        ],
        'sesuai ekspektasi' => [
            'dibawah ekspektasi' => 'Kurang / misconduct',
            'sesuai ekspektasi'  => 'Baik',
            'diatas ekspektasi' => 'Baik',
        ],
        'diatas ekspektasi' => [
            'dibawah ekspektasi' => 'Kurang / misconduct',
            'sesuai ekspektasi'  => 'Baik',
            'diatas ekspektasi' => 'Sangat Baik',
        ],
    ];

    $hasil_kerja = strtolower($hasil_kerja);
    $perilaku = strtolower($perilaku);

    return $matrix[$hasil_kerja][$perilaku] ?? 'Tidak Valid';
}


echo predikat_kinerja('diatas ekspektasi', 'diatas ekspektasi'); // Sangat Baik

echo "\n";

echo predikat_kinerja('sesuai ', 'dibawah '); // error


