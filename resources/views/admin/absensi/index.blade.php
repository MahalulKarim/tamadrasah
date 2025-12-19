@extends('admin.layouts.app')
@section('content')
@php
    $title="Absensi";
@endphp    

  <div class="row">
    <div class="col-12 mb-4 d-flex justify-content-between align-items-center">
        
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
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($absensi as $i => $a)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $a->nama }}</td>
                            <td>{{ \Carbon\Carbon::parse($a->tanggal)->format('d-m-Y') }}</td>

                            <td>
                                {{ $a->status == 'masuk'
                                    ? \Carbon\Carbon::parse($a->tanggal)->format('H:i')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $a->status == 'pulang'
                                    ? \Carbon\Carbon::parse($a->tanggal)->format('H:i')
                                    : '-' }}
                            </td>
                            <td>{{ $a->lokasi }}</td>
                            <td>
                                <span class="badge bg-{{ $a->status == 'izin' ? 'warning' : 'success' }}">
                                    {{ strtoupper($a->status) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.absensi.show', $a->id) }}" class="">
                                    Detail
                                </a>
|
                                <form action="{{ route('admin.absensi.destroy', $a->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin hapus data?')">
                                    @csrf
                                    @method('DELETE')
                                    <button style="background-color: transparent;border:none;color:rgb(73, 73, 73)">Hapus</button>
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