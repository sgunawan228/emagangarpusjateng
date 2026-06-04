<!DOCTYPE html>
<html>
<head>
    <title>Laporan Absensi Mahasiswa</title>
    <style>
        @page { size: A4 landscape; margin: 15mm; }
        body { font-family: Arial, sans-serif; font-size: 10px; margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; vertical-align: top; }
        th { background-color: #f2f2f2; font-weight: bold; font-size: 9px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0 0 10px 0; font-size: 16px; }
        .header p { margin: 0; font-size: 10px; }
        .status-hadir { color: green; }
        .status-terlambat { color: orange; }
        .status-izin { color: blue; }
        .status-sakit { color: purple; }
        .status-alpha { color: red; }
        td:nth-child(1) { width: 5%; text-align: center; }
        td:nth-child(2) { width: 20%; }
        td:nth-child(3) { width: 12%; text-align: center; }
        td:nth-child(4) { width: 10%; text-align: center; }
        td:nth-child(5) { width: 10%; text-align: center; }
        td:nth-child(6) { width: 10%; text-align: center; }
        td:nth-child(7) { width: 15%; }
        td:nth-child(8) { width: 18%; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Absensi Mahasiswa</h2>
        <p>Tanggal Cetak: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Mahasiswa</th>
                <th>Tanggal</th>
                <th>Waktu Masuk</th>
                <th>Waktu Keluar</th>
                <th>Status</th>
                <th>Lokasi</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($absensis as $index => $absensi)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $absensi->mahasiswa->name ?? '-' }}</td>
                <td>{{ $absensi->tanggal->format('d/m/Y') }}</td>
                <td>{{ $absensi->waktu_masuk ? $absensi->waktu_masuk->format('H:i') : '-' }}</td>
                <td>{{ $absensi->waktu_keluar ? $absensi->waktu_keluar->format('H:i') : '-' }}</td>
                <td class="status-{{ $absensi->status }}">{{ ucfirst($absensi->status) }}</td>
                <td>{{ $absensi->lokasi ?? '-' }}</td>
                <td>{{ $absensi->keterangan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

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