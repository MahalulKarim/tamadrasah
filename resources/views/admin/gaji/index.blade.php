@extends('admin.layouts.app')
@section('content')
@php
    $title="Gaji";
@endphp    

  <div class="row">
    <div class="col-12 mb-4 d-flex justify-content-between align-items-center">
        
  
        <a href="{{ route('admin.gaji.create') }}" class="btn btn-primary">
            + Tambah Gaji
        </a>
    </div>
    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.gaji.index') }}" class="row g-2 mb-3">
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
    </form>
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
                        <th>Nama</th>
                        <th>Total</th>
                        <th>Tanggal Gajian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $i => $d)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $d->nama }}</td>
                        <td>
                            
                                Rp {{ number_format($d->total_gaji,0,',','.') }}
                            
                        </td>
                       
                        <td>{{ \Carbon\Carbon::parse($d->tanggal)->format('d-m-Y') }}</td>
                       
                        
                        <td>
                            <a href="{{ route('admin.gaji.show', $d->id) }}">
                                Detail
                            </a>
                            |
                            <a href="{{ route('admin.gaji.edit', $d->id) }}">Edit</a>
                            |
                            <form action="{{ route('admin.gaji.destroy', $d->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Yakin hapus data gaji ini?')">
                                @csrf
                                @method('DELETE')
                                <button style="background-color: transparent;border:none;color:rgb(73, 73, 73)">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">
                            Belum ada data gaji
                        </td>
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
            $('#tabel-gaji').DataTable();
        });
    </script>
@endsection