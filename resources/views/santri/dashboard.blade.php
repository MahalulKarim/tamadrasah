@extends('santri.layouts.app')
@section('content')
@php
    $title="Dashboard";
@endphp    

  <div class="row">
    <div class="col-lg-4 col-md-6 mb-4">
      <div class="card mb-3">
         
          <div class="card-body">
            <div class="row">
              <div class="col-lg-12 mb-4 d-flex justify-content-between">
                <h5>Pengumuman</h5>
                <div class="">
                  <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="22px" height="22px" viewBox="0 0 18 18"><path d="M15.75 12C15.061 12 14.5 11.439 14.5 10.75V6.5C14.5 3.467 12.033 1 9 1C5.967 1 3.5 3.467 3.5 6.5V10.75C3.5 11.439 2.939 12 2.25 12C1.836 12 1.5 12.336 1.5 12.75C1.5 13.164 1.836 13.5 2.25 13.5H15.75C16.164 13.5 16.5 13.164 16.5 12.75C16.5 12.336 16.164 12 15.75 12Z" fill="rgba(0, 0, 0, 1)"></path> <path d="M7.80099 15C7.64999 15 7.50799 15.068 7.41299 15.185C7.31799 15.302 7.28099 15.456 7.31199 15.603C7.48499 16.425 8.17999 17 9.00099 17C9.82199 17 10.517 16.425 10.69 15.603C10.721 15.456 10.684 15.302 10.589 15.185C10.494 15.068 10.352 15 10.201 15H7.80099Z" fill="rgba(0, 0, 0, 1)" data-color="color-2"></path></svg>

                </div>
              </div>
            </div>
              @forelse ($pengumuman as $p)
                  <div class="border rounded mb-2 p-3">
                      <a href="{{ route('santri.pengumuman.show', $p->id) }}">
                          <strong>{{ $p->judul }}</strong>
                      </a>
                      <p class="mb-0 text-muted">
                          {{ \Illuminate\Support\Str::limit($p->isi, 80) }}
                      </p>
                  </div>
              @empty
                  <p class="text-muted">Belum ada pengumuman</p>
              @endforelse
          </div>
      </div>

    </div>
    <div class="col-lg-4 col-md-6 mb-4">
   <div class="card">
   
    <div class="card-body">
        <div class="row">
          <div class="col-lg-12">
            <h5>Pembayaran</h5>
          </div>
          @if($tagihan->count() > 0)
            @foreach($tagihan as $i => $t)
              <div class="col-lg-12 rounded p-3 mb-1 border">
                <h6>
                  {{ $t->nama_bayar }}
                </h6>
                <a href="{{ route('santri.pembayaran.index', $t->id) }}">
                  Lihat >>
                </a>
              </div>
              @endforeach
              {{-- <table class="table table-bordered">
                  <thead>
                      <tr>
                          <th>No</th>
                          <th>Nama Tagihan</th>
                          <th>Tanggal</th>
                          <th>Nominal</th>
                          <th>Aksi</th>
                      </tr>
                  </thead>
                  <tbody>
                      @foreach($tagihan as $i => $t)
                          <tr>
                              <td>{{ $i+1 }}</td>
                              <td>{{ $t->nama_bayar }}</td>
                              <td>{{ \Carbon\Carbon::parse($t->deadline)->format('d-m-Y') }}</td>
                              <td>Rp {{ number_format($t->nominal,0,',','.') }}</td>
                              <td>
                                  <a href="{{ route('santri.pembayaran.create', $t->id) }}"
                                     class="btn btn-sm btn-primary">
                                      Bayar
                                  </a>
                              </td>
                          </tr>
                      @endforeach
                  </tbody>
              </table> --}}
          @else
              <div class="alert alert-success text-center">
                  ✅ Semua tagihan telah terbayar
              </div>
          @endif

        </div>
    </div>
</div>


    </div>

 <script>
function updateClock() {
    const now = new Date();
    const time = now.toLocaleTimeString('id-ID')+' WIB';
    document.getElementById('clock').innerHTML = time;
}
setInterval(updateClock, 1000);
updateClock();
</script>
 
@endsection
  