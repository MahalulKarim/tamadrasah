@extends('guru.layouts.app')
@section('content')
@php
    $title="Gaji";
@endphp    

  <div class="row">
    
    <div class="card">
        <div class="card-header">
            {{-- <form method="GET" action="{{ route('guru.gaji.index') }}" class="row g-2 mb-3">
        <div class="col-md-3">
            <input type="date" name="tanggal_awal" class="form-control"
                value="{{ request('tanggal_awal') }}">
        </div>

        <div class="col-md-3">
            <input type="date" name="tanggal_akhir" class="form-control"
                value="{{ request('tanggal_akhir') }}">
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('admin.gaji.index') }}" class="btn btn-secondary">
                Reset
            </a>
        </div>
    </form> --}}
          {{-- Pesan sukses --}}
      @if(session('success'))
          <div class="alert alert-success">
              {{ session('success') }}
          </div>
      @endif
        <div class="card-body p-3">
          <div class="row">
              <div class="col-12">
              <table id="tabel-gaji" class="table table-bordered table-striped">
                <thead>
        <tr>
            <th>No</th>
            <th>Nama Guru</th>
            <th>Jabatan</th>
            <th>Tanggal</th>
            <th>Nominal</th>
            <th>Jumlah Masuk</th>
            <th>Total Gaji</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($dataGaji as $i => $gaji)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $gaji->guru_nama }}</td>
                <td>{{ $gaji->jabatan }}</td>
                <td>{{ \Carbon\Carbon::parse($gaji->tanggal)->format('d-m-Y') }}</td>
                <td>Rp {{ number_format($gaji->nominal,0,',','.') }}</td>
                <td>{{ $gaji->jumlah_masuk }}</td>
                <td>Rp {{ number_format($gaji->total_gaji,0,',','.') }}</td>
                <td>Diterima</td>
            </tr>
        @endforeach
    </tbody>
            </table>


             </div>
           
          </div>
        </div>
      </div>
    </div>
 
 
@endsection
 @section('styles')
<link rel="stylesheet"
      href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
@endsection

@section('scripts')
    {{-- jQuery DataTables --}}
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

    {{-- Bootstrap 5 DataTables --}}
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#tabel-gaji').DataTable();
        });
    </script>
@endsection