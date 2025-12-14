@extends('admin.layouts.app')
@section('content')
@php
    $title="Santri/Tagihan";
@endphp    

  <div class="row">
    <div class="col-12 mb-4 d-flex justify-content-between align-items-center">
        
  
        <a href="{{ route('admin.santri.tagihan.create',$id) }}" class="btn btn-primary">
            + Tambah Tagihan
        </a>
    </div>

      @php
        $sudahBayar = $tagihan->filter(fn($t) => $t->status_bayar == 'Sudah Bayar' || $t->status_bayar == 'Lunas');
        $belumBayar = $tagihan->filter(fn($t) => $t->status_bayar == 'Belum Bayar' || $t->status_bayar == 'Belum Lunas');
   
    $totalSudahBayar = $sudahBayar->sum('total_bayar');
    $totalBelumBayar = $belumBayar->sum('nominal_tagihan');
@endphp
  @if(session('success'))
          <div class="alert alert-success">
              {{ session('success') }}
          </div>
      @endif

<div class="card mb-4">
   
    <div class="card-body">
        <h5 class="mt-4 text-danger">TAGIHAN</h5>
            <table class="table table-bordered table-sm">
                <thead class="table-danger">
                    <tr>
                        <th>No</th>
                        <th>Tagihan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Nominal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($belumBayar as $i => $t)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $t->nama_bayar }}</td>
                        <td>{{ \Carbon\Carbon::parse($t->deadline)->format('d-m-Y') }}</td>

                        <td>
                            {{ $t->status_bayar }}
                        </td>
                        <td>Rp {{ number_format($t->nominal_tagihan,0,',','.') }}</td>
                        <td class="text-center">
                         <a href="{{ route('admin.santri.tagihan.edit', [$id, $t->id_bayar]) }}"
                        >
                            Edit
                        </a>
                        |
                        <form action="{{ route('admin.santri.tagihan.destroy', [$id, $t->id_bayar]) }}"
                            method="POST" class="d-inline"
                            onsubmit="return confirm('Yakin hapus tagihan ini?')">
                            @csrf
                            @method('DELETE')
                            <button style="background-color: transparent;border:none;color:rgb(73, 73, 73)">Hapus</button>
                        </form>

                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Semua tagihan sudah dibayar</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-danger">
                    <tr>
                        <th colspan="4" class="text-end">TOTAL</th>
                        <th>Rp {{ number_format($totalBelumBayar,0,',','.') }}</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
    </div>
</div>

    <div class="card">
      
     

        <div class="card-body p-3">
          <div class="row">
              <div class="col-12">
              <h5 class="mt-4 text-success">RIWAYAT TAGIHAN</h5>
                    <table class="table table-bordered table-sm">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Tagihan</th>
                                <th>Tanggal</th>                                
                                <th>Melalui</th>                                
                                <th>Status</th>
                                <th>Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sudahBayar as $i => $t)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ \Carbon\Carbon::parse($t->deadline)->format('d-m-Y') }}</td>
                                <td>{{ $t->nama_bayar }}</td>
                                <td>{{ $t->melalui }}</td>
                                <td>
                                    {{ $t->status_bayar }}
                                </td>
                                <td>Rp {{ number_format($t->nominal_tagihan,0,',','.') }}</td>
                               
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada tagihan terbayar</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="table-success">
                            <tr>
                                <th colspan="5" class="text-end">TOTAL</th>
                                <th>Rp {{ number_format($totalSudahBayar,0,',','.') }}</th>
                                
                            </tr>
                        </tfoot>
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