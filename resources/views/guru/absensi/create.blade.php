
@extends('guru.layouts.app')
@section('content')
@php
    $title="Absensi";
@endphp   
<div class="card">
    <div class="card-body text-center">

        {{-- Pesan --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        {{-- Tanggal & Jam --}}
        <h5 id="tanggal" class="text-danger text-uppercase"></h5>
        <h6><span id="clock"></span> WIB</h6>

        {{-- Status --}}
        @if($absenHariIni->count() == 0)
            <div class="alert alert-warning">HARI INI BELUM PRESENSI</div>
        @else
            <div class="alert alert-info">
                Status Hari Ini :
                <strong>{{ strtoupper($absenHariIni->last()->status) }}</strong>
            </div>
        @endif

        {{-- FORM --}}
        <form action="{{ route('guru.absensi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="lokasi" id="lokasi">
            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">

            <div class="d-flex justify-content-center gap-3 mb-3">

                {{-- MASUK --}}
                <button type="submit" name="status" value="masuk"
                    class="btn btn-success"
                    @if($absenHariIni->count() > 0) disabled @endif>
                    Masuk
                </button>

                {{-- IZIN --}}
                <button type="button" id="btn-izin"
                    class="btn btn-warning"
                    @if($absenHariIni->count() > 0) disabled @endif>
                    Izin
                </button>

                {{-- PULANG --}}
                <button type="submit" name="status" value="pulang"
                    class="btn btn-primary"
                    @if($absenHariIni->count() == 0 || $absenHariIni->last()->status != 'masuk') disabled @endif>
                    Pulang
                </button>

            </div>

            {{-- FORM IZIN --}}
            <div id="form-izin" style="display:none">
                <input type="file" name="dokumen" class="form-control mb-2">
                <textarea name="keterangan" class="form-control mb-2"
                    placeholder="Alasan izin"></textarea>

                <button type="submit" name="status" value="izin" class="btn btn-danger">
                    Kirim Izin
                </button>
            </div>

        </form>
    </div>
</div>

{{-- JAM --}}
<script>
function updateClock() {
    const now = new Date();
    document.getElementById('tanggal').innerHTML =
        now.toLocaleDateString('id-ID',{weekday:'long',day:'numeric',month:'long',year:'numeric'});
    document.getElementById('clock').innerHTML =
        now.toLocaleTimeString('id-ID');
}
setInterval(updateClock,1000); updateClock();
</script>

{{-- IZIN --}}
<script>
document.getElementById('btn-izin')?.addEventListener('click',()=>{
    document.getElementById('form-izin').style.display='block';
});
</script>

{{-- GEOLOCATION --}}
<script>
const kantorLat = -7.3535492;
const kantorLng = 109.9028199;
const radius = 100;

function jarak(lat1,lng1,lat2,lng2){
    const R=6371000;
    const dLat=(lat2-lat1)*Math.PI/180;
    const dLng=(lng2-lng1)*Math.PI/180;
    const a=Math.sin(dLat/2)**2+
        Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*
        Math.sin(dLng/2)**2;
    return R*(2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a)));
}

navigator.geolocation.getCurrentPosition(pos=>{
    const lat=pos.coords.latitude;
    const lng=pos.coords.longitude;
    document.getElementById('latitude').value=lat;
    document.getElementById('longitude').value=lng;

    if(jarak(kantorLat,kantorLng,lat,lng)<=radius){
        document.getElementById('lokasi').value='kantor';
    }else{
        document.getElementById('lokasi').value=lat+','+lng;
    }
});
</script>

@endsection
