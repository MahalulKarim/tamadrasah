<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Slip Gaji</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 6px;
        }
        .border td {
            border: 1px solid #000;
        }
    </style>
</head>
<body>

<div class="header">
    <h3>SLIP GAJI</h3>
    <p>{{ \Carbon\Carbon::create($tahun, $bulan)->translatedFormat('F Y') }}</p>
</div>

<table>
    <tr>
        <td width="30%">Nama</td>
        <td>: {{ $gaji->nama }}</td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>: {{ $gaji->jabatan }}</td>
    </tr>
</table>

<br>

<table class="border">
    <tr>
        <td>Jumlah Masuk</td>
        <td align="right">{{ $jumlahMasuk }} Hari</td>
    </tr>
    <tr>
        <td>Gaji per Hari</td>
        <td align="right">Rp {{ number_format($gaji->nominal_gaji,0,',','.') }}</td>
    </tr>
    <tr>
        <td><strong>Total Gaji</strong></td>
        <td align="right"><strong>Rp {{ number_format($totalGaji,0,',','.') }}</strong></td>
    </tr>
</table>

<br><br>
<table width="100%">
    <tr>
        <td width="60%"></td>
        <td align="center">
            {{ now()->translatedFormat('d F Y') }}<br>
            Bendahara<br><br><br>
            ___________________
        </td>
    </tr>
</table>

</body>
</html>
