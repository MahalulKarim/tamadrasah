@extends('admin.layouts.app')
@section('content')
@php
    $title="Laporan";
@endphp    

  <div class="row">
    
    <div class="card">
        <div class="card-header">
    <div class="row">
       <form method="GET" action="{{ route('admin.laporan.index') }}" class="row g-2 mb-3">

    <div class="col-md-3">
        <input type="date"
               name="dari"
               class="form-control"
               value="{{ request('dari') }}">
    </div>

    <div class="col-md-3">
        <input type="date"
               name="sampai"
               class="form-control"
               value="{{ request('sampai') }}">
    </div>

    <div class="col-md-3">
        <select name="jenis"
                class="form-control"
                onchange="this.form.submit()">
            <option value="">Semua</option>
            <option value="Masuk" {{ request('jenis')=='Masuk'?'selected':'' }}>
                Masuk
            </option>
            <option value="Keluar" {{ request('jenis')=='Keluar'?'selected':'' }}>
                Keluar
            </option>
        </select>
    </div>

    <div class="col-md-3">
        <button class="btn btn-primary w-100">
            Filter
        </button>
    </div>

</form>

    </div>
    <div class="row">
        <div class="d-flex justify-content-end gap-2 mb-3">
            <a href="{{ route('admin.laporan.pdf', request()->query()) }}"
            class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
            </a>

            <a href="{{ route('admin.laporan.excel', request()->query()) }}"
            class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>
        </div>

    </div>

        <div class="card-body p-3">
          <div class="row">
            <div class="col-12">
            <table id="tabel-p" class="table table-bordered">
               <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Nama Transaksi</th>
                        <th>Penerima</th>
                        <th class="text-end">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporan as $i => $l)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($l->tanggal)->format('d-m-Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $l->jenis == 'Masuk' ? 'success' : 'danger' }}">
                                {{ $l->jenis }}
                            </span>
                        </td>
                        <td>{{ $l->nama_transaksi }}</td>
                        <td>{{ $l->penerima }}</td>
                        <td class="text-end">Rp {{ number_format($l->nominal,0,',','.') }}</td>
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