@extends('admin.layouts.app')
@section('content')
@php
    $title="Santri";
@endphp    

  <div class="row">
    <div class="col-12 mb-4 d-flex justify-content-between align-items-center">
        
  
        <a href="{{ route('admin.santri.create') }}" class="btn btn-primary">
            + Tambah Santri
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
        <div class="card-body p-3">
          <div class="row">
              <div class="col-12">
                <table id="guruTable" class="table display table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Induk</th>
                            <th>Nama</th>
                            <th>JK</th>
                            <th>Alamat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $s)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $s->nis }}</td>
                            <td>{{ $s->nama }}</td>
                            <td>{{ $s->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>{{ $s->alamat }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.santri.edit', $s->id) }}" class="">Edit</a> | 
                                <form action="{{ route('admin.santri.destroy', $s->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin hapus?')" style="background-color: transparent;border:none;color:rgb(73, 73, 73)">Hapus</button>
                                </form>
                                |
                                <a href="{{ route('admin.santri.tagihan', $s->id) }}" class="">Tagihan</a>
                            </td>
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
            $('#guruTable').DataTable();
        });
    </script>
@endsection