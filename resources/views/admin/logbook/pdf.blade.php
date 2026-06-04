<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Logbook</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }

        .header p {
            margin: 5px 0;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #f5f5f5;
            font-weight: bold;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #666;
        }

        .status {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }

        .status-disetujui {
            background-color: #d4edda;
            color: #155724;
        }

        .status-menunggu {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-ditolak {
            background-color: #f8d7da;
            color: #721c24;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>LAPORAN LOGBOOK MAGANG</h1>
        <p>Tanggal Cetak: {{ date('d/m/Y H:i:s') }}</p>
        <p>Total Data: {{ $logbooks->count() }} logbook</p>
        @if($logbooks->count() > 0 && $logbooks->first()->mahasiswa_id && $logbooks->groupBy('mahasiswa_id')->count() == 1)
        @php $mahasiswa = $logbooks->first()->mahasiswa; @endphp
        <div style="margin-top: 15px; padding: 10px; border: 1px solid #ddd; background-color: #f9f9f9;">
            <strong>Data Mahasiswa:</strong><br>
            Nama: {{ $mahasiswa->name }}<br>
            NIM: {{ $mahasiswa->mahasiswaDetail->nim ?? '-' }}<br>
            Jurusan: {{ $mahasiswa->mahasiswaDetail->jurusan ?? '-' }}<br>
            Universitas: {{ $mahasiswa->mahasiswaDetail->universitas ?? '-' }}
        </div>
        @endif
    </div>

    @if($logbooks->count() > 0)
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Nama Mahasiswa</th>
                <th width="12%">Tanggal</th>
                <th width="45%">Aktivitas</th>
                <th width="10%">Status</th>
                <th width="8%">Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logbooks as $index => $logbook)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $logbook->mahasiswa->name }}</td>
                <td>{{ $logbook->tanggal->format('d/m/Y') }}</td>
                <td>{{ $logbook->aktivitas }}</td>
                <td>
                    <span class="status status-{{ $logbook->status_verifikasi }}">
                        {{ ucfirst($logbook->status_verifikasi) }}
                    </span>
                </td>
                <td>{{ $logbook->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="no-data">
        <p>Tidak ada data logbook untuk ditampilkan</p>
    </div>
    @endif

    <div style="margin-top: 40px; text-align: right;">
        <div style="display: inline-block; text-align: center;">
            <p style="margin: 0;">Semarang, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</p>
            <p style="margin: 10px 0 0 0;">Sub Koordinator Umum dan pegawai</p>
            <div style="height: 30px; width: 200px; margin: 10px 0;"></div>
            <p style="margin: 0; padding-top: 5px;">CAHYONO S.KOM</p>
            <p style="margin: 5px 0 0 0; font-size: 9px;">Penata Tingkat I</p>
            <p style="margin: 5px 0 0 0; font-size: 9px;">NIP. 1987634363653723</p>
        </div>
    </div>
</body>

</html>