<!DOCTYPE html>
<html>
<head>
    <title>Ringkasan Absensi Mahasiswa</title>
    <style>
        @page { size: A4 landscape; margin: 15mm; }
        body { font-family: Arial, sans-serif; font-size: 10px; margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; vertical-align: top; }
        th { background-color: #f2f2f2; font-weight: bold; font-size: 8px; text-align: center; padding: 4px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0 0 10px 0; font-size: 16px; }
        .header p { margin: 0; font-size: 10px; }
        td:nth-child(1) { width: 4%; text-align: center; }
        td:nth-child(2) { width: 20%; }
        td:nth-child(n+3) { width: 6%; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Ringkasan Absensi Mahasiswa</h2>
        <p>Tanggal Cetak: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Nama Mahasiswa</th>
                @foreach($bulanHeaders as $bulan)
                <th>{{ $bulan }}</th>
                @endforeach
            </tr>
            <tr>
                @foreach($bulanHeaders as $bulan)
                <th style="font-size: 7px;">M | I | A</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($ringkasan as $index => $data)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $data['nama'] }}</td>
                @foreach($bulanHeaders as $bulan)
                <td style="text-align: center; font-size: 9px; padding: 3px;">
                    {{ $data[$bulan]['masuk'] }} | {{ $data[$bulan]['izin'] }} | {{ $data[$bulan]['alpha'] }}
                </td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 40px; text-align: right;">
        <div style="display: inline-block; text-align: center;">
            <p style="margin: 0;">Semarang, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</p>
            <p style="margin: 10px 0 0 0;">Kepala Sub Bagian Umum Dan Kepegawaian</p>
            <div style="height: 50px; width: 200px; margin: 10px 0;"></div>
            <p style="margin: 0; padding-top: 5px;">Jaka Mujihana, S.Pd, M.M</p>
            <p style="margin: 5px 0 0 0; font-size: 9px;">Penata Tingkat I</p>
            <p style="margin: 5px 0 0 0; font-size: 9px;">NIP. 197305192002121002</p>
        </div>
    </div>
</body>
</html>