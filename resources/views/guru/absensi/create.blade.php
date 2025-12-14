@extends('guru.layouts.app')
@section('content')
@php
    $title="Absensi";
@endphp    

  <div class="row">
    <div class="col-12">
        <div class="card">
          <div class="card-header">
               @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

          </div>
            <div class="card-body">
                <div class="col-lg-12 border border-danger p-5" style="border">
                    <div class="row">
                        <div class="col-lg-12 d-flex justify-content-center ">
                            
                            <h5 class="text-danger" id="tanggal" style="text-transform: uppercase;"></h5> <br>
                            
                            
                        </div>
                        <div class="col-lg-12 d-flex justify-content-center text-danger">
                            <span id="clock" class="me-3"></span>  WIB    
                        
                        </div>
                            @if(count($absenHariIni) == 0)
                          <div class="col-lg-12 d-flex justify-content-center">
                              <h6 class="text-danger text-center">HARI INI BELUM PRESENSI !</h6>
                          </div>
                      @endif
                    </div>
                </div>
                {{-- Jam realtime --}}
    <div class="mb-3">
        
    </div>

    {{-- Form Absen --}}
    <form action="{{ route('guru.absensi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="hidden" name="lokasi" value="kantor">

        <div class="mb-3 d-flex justify-align-item-between">
            <button type="submit" name="status" value="masuk"
                class="btn btn-success"
                @if($absenHariIni->count() > 0 && $absenHariIni->last()->status != 'masuk') disabled @endif>
                Masuk
            </button>

            <button type="submit" name="status" value="izin"
                class="btn btn-warning"
                @if($absenHariIni->count() > 0 && $absenHariIni->last()->status == 'pulang') disabled @endif>
                Izin
            </button>

            <button type="submit" name="status" value="pulang"
                class="btn btn-primary"
                @if($absenHariIni->count() == 0 || ($absenHariIni->last()->status != 'masuk')) disabled @endif>
                Pulang
            </button>
        </div>

        {{-- Form dokumen & keterangan untuk Izin --}}
        <div class="mb-3" id="form-izin" style="display: none;">
            <label>Upload Surat Izin (opsional)</label>
            <input type="file" name="dokumen" class="form-control mb-2">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control" placeholder="Alasan izin"></textarea>
        </div>
    </form>
            </div>
      </div>
    </div>
 
 <script>
    function updateClock() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('tanggal').innerHTML = now.toLocaleDateString('id-ID', options);
        document.getElementById('clock').innerHTML = now.toLocaleTimeString('id-ID');
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Tampilkan form izin saat tombol Izin ditekan
    const izinButton = document.querySelector('button[value="izin"]');
    const formIzin = document.getElementById('form-izin');

    izinButton.addEventListener('click', function(e) {
        e.preventDefault();
        formIzin.style.display = 'block';
    });
</script>
@endsection
  