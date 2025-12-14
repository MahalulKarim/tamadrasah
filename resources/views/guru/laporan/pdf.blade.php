<h3 style="text-align:center">LAPORAN KEUANGAN</h3>

@if(request('dari'))
<p style="text-align:center">
    Periode:
    {{ request('dari') }} s/d {{ request('sampai') }}
</p>
@endif

<table width="100%" border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr style="background:#eee">
            <th>No</th>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Transaksi</th>
            <th>Penerima/Santri</th>
            <th align="right">Nominal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($laporan as $i => $l)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ \Carbon\Carbon::parse($l->tanggal)->format('d-m-Y') }}</td>
            <td>{{ $l->jenis }}</td>
            <td>{{ $l->nama_transaksi }}</td>
            <td>{{ $l->penerima }}</td>
            <td align="right">Rp {{ number_format($l->nominal,0,',','.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>

<strong>Total Masuk:</strong> Rp {{ number_format($totalMasuk,0,',','.') }}<br>
<strong>Total Keluar:</strong> Rp {{ number_format($totalKeluar,0,',','.') }}<br>
<strong>Saldo:</strong> Rp {{ number_format($totalMasuk - $totalKeluar,0,',','.') }}
