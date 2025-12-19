@extends('admin.layouts.app')
@section('content')
@php
    $title="Pembayaran";
@endphp    

  <div class="row">
    <div class="col-12 mb-4">
<div class="card shadow-sm">
   
    <div class="card-body">
        <div class="row mb-2">
            <div class="col-md-4 ">
                <b>No Induk</b>
            </div>
            <div class="col-md-8">{{ $pembayaran->nis ?? '-' }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-4">
                <b>Nama</b>
            </div>
            <div class="col-md-8 fw-semibold">{{ $pembayaran->nama_santri }}</div>
        </div>
        <div class="row mb-2">
            <div class="col-md-4 ">
                <b>Alamat</b>
            </div>
            <div class="col-md-8">{{ $pembayaran->alamat }}</div>
        </div>
        <div class="row mb-2">
            <div class="col-md-4 ">
                <b>Jenis Kelamin</b>
            </div>
            <div class="col-md-8">{{ $pembayaran->jenis_kelamin }}</div>
        </div>
        <div class="row mb-2">
            <div class="col-md-4 ">
                <b>Pembayaran</b>
            </div>
            <div class="col-md-8">{{ $pembayaran->nama_bayar }} {{ \Carbon\Carbon::parse($pembayaran->tgl_bayar)->translatedFormat('d F Y') }}</div>
        </div>
        <div class="row mb-2">
            <div class="col-md-4 ">
                <b>Nominal</b>
            </div>
            <div class="col-md-8 fw-bold text-success">
                Rp {{ number_format($pembayaran->nominal_dibayar,0,',','.') }}
            </div>
        </div>
        <div class="row mb-2">
            <div class="col-md-4 ">
                <b>Melalui</b>
            </div>
             <div class="col-md-8">{{ $pembayaran->melalui }}</div>
        </div>

       
{{-- 
        <div class="row mb-3">
            <div class="col-md-4 ">Bukti Bayar</div>
            <div class="col-md-8">
                @if ($pembayaran->bukti_bayar)
                    <a href="{{ asset('storage/'.$pembayaran->bukti_bayar) }}"
                       target="_blank"
                       class="btn btn-outline-primary btn-sm">
                        Lihat Bukti
                    </a>
                @else
                    <span class="">Tidak ada</span>
                @endif
            </div>
        </div> --}}

        <div class="d-flex gap-2">
            <a href="{{ route('admin.pembayarans.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

            @if ($pembayaran->status == 'belum validasi')
                <form action="{{ route('admin.pembayarans.validasi', $pembayaran->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')
                    <button class="btn btn-success">
                        Validasi Pembayaran
                    </button>
                </form>
            @endif
        </div>

    </div>
</div>

    </div>
</div>
 
 
@endsection
  