@extends('admin.layouts.app')
@section('content')
@php
    $title="Ust/Ustz";
@endphp    

  <div class="row">
    <div class="col-12 mb-4 d-flex justify-content-between align-items-center">
        
  
        <a href="{{ route('admin.guru.create') }}" class="btn btn-primary">
            + Tambah Ust/Ustz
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
                <table id="guruTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jabtan</th>
                            <th>No Rek</th>
                            <th>Nominal Gaji</th>
                            <th>Jenis Kelamin</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $g)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $g->nama }}</td>
                            <td>{{ $g->jabatan ?? '-' }}</td>
                            <td>{{ $g->no_rek ?? '-' }}</td>
                           <td>
                              Rp {{ $g->nominal_gaji ? number_format($g->nominal_gaji, 0, ',', '.') : '-' }}
                            </td>
                            <td>{{ $g->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>
                                <a href="{{ route('admin.guru.edit', $g->id) }}" class="">Edit</a> | 
                                <form action="{{ route('admin.guru.destroy', $g->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin hapus?')"  style="background-color: transparent;border:none;color:rgb(73, 73, 73)">Hapus</button>
                                </form>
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