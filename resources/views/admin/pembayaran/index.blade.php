@extends('admin.layouts.app')
@section('content')
@php
    $title="Pembayaran";
@endphp    

  <div class="row">
    <div class="col-12 mb-4 d-flex justify-content-between align-items-center">
        
  
        <a href="{{ route('admin.pembayarans.create') }}" class="btn btn-primary">
            + Tambah Pembayaran
        </a>
    </div>
    <div class="card">
        <div class="card-header">
          {{-- Pesan sukses --}}
      @if(session('success'))
          <div class="alert alert-success">
              {{ session('success') }}
          </div>
      @endif
      <form method="GET" action="{{ route('admin.pembayarans.index') }}" class="row g-2 mb-3">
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
            <a href="{{ route('admin.pembayarans.index') }}" class="btn btn-secondary">
                Reset
            </a>
        </div>
    </form>

        <div class="card-body p-3">
          <div class="row">
            <div class="col-12">
              <table id="tabel-pembayaran" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Santri</th>
                        <th>Bayar</th>
                        <th>Tanggal</th>
                        <th>Via</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembayaran as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->kode_bayar }}</td>
                        <td>{{ $p->nama_santri }}</td>
                        <td>{{ $p->nama_bayar }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tgl_bayar)->format('d-m-Y') }}</td>
                        <td>{{ $p->melalui }}</td>
                        <td>
                            <a href="{{ route('admin.pembayarans.show', $p->id) }}">Lihat</a>
                        </td>
                       
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data pembayaran</td>
                    </tr>
                    @endforelse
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
            $('#tabel-pembayaran').DataTable();
        });
    </script>
@endsection