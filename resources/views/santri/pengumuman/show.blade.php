@extends('santri.layouts.app')
@section('content')
@php
    $title="Pengumuman";
@endphp    

  <div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5>{{ $pengumuman->judul }}</h5>
            </div>
            <div class="card-body">
                <p>{!! $pengumuman->isi !!}</p>
                <small class="text-muted">
                    {{ \Carbon\Carbon::parse($pengumuman->created_at)->translatedFormat('d F Y') }}
                </small>
            </div>
        </div>
    </div>
 
 
@endsection
  