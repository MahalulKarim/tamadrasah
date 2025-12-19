@extends('santri.layouts.app')
@section('content')
@php
    $title="Pembayaran";
@endphp    

  <div class="row">
    <div class="col-12 mb-4 ">
      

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
                        
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Semua tagihan sudah dibayar</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-danger">
                    <tr>
                        <th colspan="4" class="text-end">TOTAL</th>
                        <th>Rp {{ number_format($totalBelumBayar,0,',','.') }}</th>
                     
                    </tr>
                </tfoot>
            </table>
<form action="{{ route('santri.pembayaran.midtrans') }}" method="POST">
    @csrf

    @foreach ($belumBayar as $t)
        <input type="hidden" name="id_bayar[]" value="{{ $t->id_bayar }}">
    @endforeach
    @if ($belumBayar->isEmpty())
        
    @else
    <button class="btn btn-primary">
        BAYAR SEMUA TAGIHAN
    </button>
        
    @endif
</form>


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
                                <td>{{ $t->nama_bayar }}</td>
                                <td>{{ \Carbon\Carbon::parse($t->tgl_bayar)->format('d-m-Y') }}</td>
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
