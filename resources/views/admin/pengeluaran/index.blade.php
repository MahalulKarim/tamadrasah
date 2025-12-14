@extends('admin.layouts.app')
@section('content')
@php
    $title="Pengeluaran";
@endphp    

  <div class="row">
    
    <div class="card">
    
      <form method="GET" action="{{ route('admin.pengeluaran.index') }}" class="row g-2 mb-3">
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
            <a href="{{ route('admin.pengeluaran.index') }}" class="btn btn-secondary">
                Reset
            </a>
        </div>
    </form>

        <div class="card-body p-3">
          <div class="row">
            <div class="col-12">
            <table id="tabel-p" class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Bayar</th>
                        <th>Penerima</th>
                        <th>Nominal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $i => $d)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($d->tanggal)->format('d-m-Y') }}</td>
                            <td>{{ $d->nama_bayar }}</td>
                            <td>{{ $d->penerima }}</td>
                            <td>Rp {{ number_format($d->nominal,0,',','.') }}</td>
                            
                              <td class="text-center">
                                @if ($d->tipe === 'gaji')
                                    {{-- Gaji: hanya lihat --}}
                                    <a href="{{ route('admin.gaji.show', $d->id) }}"
                                    >
                                        Lihat
                                    </a>
                                @else
                                    {{-- Pengeluaran: edit & hapus --}}
                                    <a href="{{ route('admin.pengeluaran.edit', $d->id) }}"
                                    >
                                        Edit
                                    </a>
                                    |
                                    <form action="{{ route('admin.pengeluaran.destroy', $d->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin hapus pengeluaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button style="background-color: transparent;border:none;color:rgb(73, 73, 73)">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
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
            $('#tabel-p').DataTable();
        });
    </script>
@endsection