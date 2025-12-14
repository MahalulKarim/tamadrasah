@extends('admin.layouts.app')
@section('content')
@php
    $title="Absensi";
@endphp    

  <div class="row">
    <div class="col-12 mb-4">
      <div class="card">
    <div class="card-body">
        <div class="row">

            <div class="col-lg-6">
                <div class="row mb-2">
                    <div class="col-4 fw-bold">Nama</div>
                    <div class="col-8">: {{ $absen->nama }}</div>
                    <div class="col-4 fw-bold"></div>
                     <div class="col-8">{{ strtoupper($absen->status) }}</div>
                </div>
                
                        <div class="row mb-2">
                            <div class="col-4 fw-bold">Tanggal dan Jam</div>
                            <div class="col-8">
                                : {{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d F Y H:i') }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12 fw-bold">Keterangan</div>
                            <div class="col-12 border rounded" style="min-height: 100px">{{ $absen->keterangan ?? '-' }}</div>
                        </div>
    
            </div>
            <div class="col-lg-6">
                
                        {{-- KHUSUS IJIN --}}
    
                        @if($absen->status == 'izin')
                            <h5>Surat Izin</h5>
                        <div class="mb-3">
                               
                                <img src="{{ asset('us/absen/'.$absen->dok) }}"
                                     class="img-fluid rounded border"
                                     style="max-width:300px">
                            </div>
                        @endif
    
            </div>
        </div>


       


        <a href="{{ route('admin.absensi.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>
</div>
    </div>
    </div>
 
 
@endsection
  