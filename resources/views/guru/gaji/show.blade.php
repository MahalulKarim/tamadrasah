@extends('admin.layouts.app')
@section('content')
@php
    $title="Gaji";
@endphp    

  <div class="row">
    <div class="col-12 mb-4">
      <div class="card">
     
        <div class="card shadow-sm">
    <div class="card-body">

        <h5 class="mb-4">Detail Gaji</h5>
<div class="row">
    <div class="col-lg-6">
<div class="row mb-2">
            <div class="col-md-4 text-muted">Nama</div>
            <div class="col-md-8 fw-bold">{{ $gaji->nama }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-4 text-muted">Jabatan</div>
            <div class="col-md-8">{{ $gaji->jabatan }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-4 text-muted">Periode</div>
            <div class="col-md-8">
                {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-md-4 text-muted">Jumlah Masuk</div>
            <div class="col-md-8">{{ $jumlahMasuk }} Hari</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-4 text-muted">Nominal / Hari</div>
            <div class="col-md-8">Rp {{ number_format($gaji->nominal_gaji,0,',','.') }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4 text-muted">Total Gaji</div>
            <div class="col-md-8 fw-bold text-success">
                Rp {{ number_format($totalGaji,0,',','.') }}
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="row mb-3">
             <h6>Bukti Pembayaran</h6>
            @if ($gaji->bukti_bayar)
                <img src="{{ asset('admin/pembayaran/'.$gaji->bukti_bayar) }}"
                     class="img-fluid rounded mt-2"
                     style="max-height:300px">
            @else
                <p class="text-muted">Belum ada bukti pembayaran</p>
            @endif

        </div>
        <div class="row">
            <a href="{{ route('admin.gaji.slip', $gaji->id) }}"
                class="btn btn-primary">
                Unduh Slip (PDF)
            </a>

        </div>
    </div>
</div>
        


       
       

        <div class="mt-4">
          

            <a href="{{ route('admin.gaji.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </div>
</div>

    </div>
    </div>
 
 
@endsection
  