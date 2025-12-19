@extends('guru.layouts.app')
@section('content')
@php
    $title="Dashboard";
@endphp    

  <div class="row">
    <div class="col-lg-4 col-md-6 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
              <div class="col-lg-12 mb-4 d-flex justify-content-between">
                <h5>Pengumuman</h5>
                <div class="">
                  <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="22px" height="22px" viewBox="0 0 18 18"><path d="M15.75 12C15.061 12 14.5 11.439 14.5 10.75V6.5C14.5 3.467 12.033 1 9 1C5.967 1 3.5 3.467 3.5 6.5V10.75C3.5 11.439 2.939 12 2.25 12C1.836 12 1.5 12.336 1.5 12.75C1.5 13.164 1.836 13.5 2.25 13.5H15.75C16.164 13.5 16.5 13.164 16.5 12.75C16.5 12.336 16.164 12 15.75 12Z" fill="rgba(0, 0, 0, 1)"></path> <path d="M7.80099 15C7.64999 15 7.50799 15.068 7.41299 15.185C7.31799 15.302 7.28099 15.456 7.31199 15.603C7.48499 16.425 8.17999 17 9.00099 17C9.82199 17 10.517 16.425 10.69 15.603C10.721 15.456 10.684 15.302 10.589 15.185C10.494 15.068 10.352 15 10.201 15H7.80099Z" fill="rgba(0, 0, 0, 1)" data-color="color-2"></path></svg>

                </div>
              </div>
             @foreach ($pengumuman as $p)
                <div class="col-lg-12 border mb-2 rounded p-2">
                    <a href="{{ route('guru.pengumuman.show', $p->id) }}" class="text-decoration-none text-dark">
                        <h6>{{ $p->judul }}</h6>
                    </a>
                    <p class="text-muted">
                        {{ \Illuminate\Support\Str::limit(strip_tags($p->isi), 50, '...') }}
                    </p>
                </div>                  
            @endforeach

           
           
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-4">
      <div class="card mb-3">
    <div class="card-body">

      <div class="row">
        @if(!$absenHariIni)
        <div class="col-lg-12 d-flex justify-content-center">
          <h6 class="text-danger text-center">HARI INI BELUM PRESENSI !</h6>
          
        </div>
        <div class="col-lg-12 d-flex justify-content-center">
         <a class="btn btn-success text-center" href="{{ route('guru.absensi.index') }}">Absensi</a>
        </div>
        <div class="col-lg-12 d-flex justify-content-center">
         <h5 id="clock" class="fw-bold"></h5>
        </div>
         @elseif($absenHariIni->status=='masuk')
            <h6 class="text-success text-center">HARI INI SUDAH PRESENSI MASUK</h6>
            <div class="col-lg-12 d-flex justify-content-center">
             <a class="btn btn-success text-center" href="{{ route('guru.absensi.index') }}">Absensi</a>
            </div>
            <div class="col-lg-12 d-flex justify-content-center">
          <h5 id="clock" class="fw-bold"></h5>
          </div>
         @elseif($absenHariIni->status=='pulang')
            <h6 class="text-info text-center">HARI INI SUDAH PRESENSI PULANG</h6>
            <div class="col-lg-12 d-flex justify-content-center">
             <a class="btn btn-success text-center" href="{{ route('guru.absensi.index') }}">Absensi</a>
            </div>
            <div class="col-lg-12 d-flex justify-content-center">
         <h5 id="clock" class="fw-bold"></h5>
        </div>
         @elseif($absenHariIni->status=='izin')
            <h6 class="text-warning text-center">HARI INI IZIN</h6>
            <div class="col-lg-12 d-flex justify-content-center">
             <a class="btn btn-success text-center" href="{{ route('guru.absensi.index') }}">Absensi</a>
            </div>
            <div class="col-lg-12 d-flex justify-content-center">
         <h5 id="clock" class="fw-bold"></h5>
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
  