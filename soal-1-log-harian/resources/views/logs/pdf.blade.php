<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Log Harian Pegawai</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 14px;
        }
        .meta-info {
            margin-bottom: 20px;
        }
        .meta-info table {
            width: 100%;
        }
        .meta-info td {
            padding: 2px 0;
        }
        .content table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .content th, .content td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        .content th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .status-pending { color: #d97706; font-weight: bold; }
        .status-approved { color: #059669; font-weight: bold; }
        .status-rejected { color: #dc2626; font-weight: bold; }
        
        .footer {
            margin-top: 50px;
            width: 100%;
        }
        .width-30 { width: 30%; }
        .width-40 { width: 40%; }
        .text-center { text-align: center; }
        .signature-box {
            height: 80px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Log Aktivitas Harian Pegawai</h1>
        <p>Pemerintah Daerah X</p>
    </div>

    <div class="meta-info">
        <table>
            <tr>
                <td width="15%"><strong>Nama</strong></td>
                <td>: {{ $user->name }}</td>
                <td width="15%"><strong>Periode</strong></td>
                <td>: {{ request('tanggal_dari') ? \Carbon\Carbon::parse(request('tanggal_dari'))->format('d/m/Y') : '-' }} s/d {{ request('tanggal_sampai') ? \Carbon\Carbon::parse(request('tanggal_sampai'))->format('d/m/Y') : '-' }}</td>
            </tr>
            <tr>
                <td><strong>NIP/ID</strong></td>
                <td>: {{ $user->id }}</td>
                <td><strong>Dicetak</strong></td>
                <td>: {{ now()->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td><strong>Jabatan</strong></td>
                <td>: {{ $user->jabatan }}</td>
                <td></td>
                <td></td>
            </tr>
        </table>
    </div>

    <div class="content">
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Tanggal</th>
                    <th width="60%">Uraian Aktivitas</th>
                    <th width="20%">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $index => $log)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $log->tanggal->format('d/m/Y') }}<br><small>{{ $log->tanggal->translatedFormat('l') }}</small></td>
                    <td>
                        {{ $log->catatan }}
                        @if($log->isRejected())
                            <br><br>
                            <em style="color: #dc2626;">Catatan Penolakan: {{ $log->catatan_penolakan }}</em>
                        @endif
                    </td>
                    <td>
                        @if($log->isPending())
                            <span class="status-pending">Pending</span>
                        @elseif($log->isApproved())
                            <span class="status-approved">Disetujui</span>
                            <br><small>Oleh: {{ $log->verifier->name ?? '-' }}</small>
                        @elseif($log->isRejected())
                            <span class="status-rejected">Ditolak</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada data log aktivitas pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="footer">
        <table width="100%">
            <tr>
                <td class="width-30"></td>
                <td class="width-40"></td>
                <td class="width-30 text-center">
                    <p>Diketahui oleh,<br>{{ $user->atasan->jabatan ?? 'Atasan Langsung' }}</p>
                    <div class="signature-box"></div>
                    <p><strong>{{ $user->atasan->name ?? '(..........................)' }}</strong></p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
