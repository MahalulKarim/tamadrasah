@extends('admin.layouts.app')
@section('content')
@php
    $title="Gaji";
@endphp    

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Tambah Gaji</h4>
        </div>
        <div class="card-body p-3">
         
        <form action="{{ route('admin.gaji.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Bulan</label>
                        <select name="bulan" id="bulan" class="form-control" required>
                            <option value="">-- Pilih Bulan --</option>
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}">{{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}</option>
                            @endfor
                        </select>

                    </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Tahun</label>
                    <select name="tahun" id="tahun" class="form-control" required>
                        @for ($y = date('Y'); $y >= date('Y') - 5; $y--)
                            <option value="{{ $y }}">{{ $y }}</option>
                        @endfor
                    </select>

                </div>
            </div>
            <div class="col-md-6">

                {{-- PILIH GURU --}}
                <div class="mb-3">
                    <label class="form-label">Nama Ustadz/Ustadzah</label>
                    <select name="id_ust_ustz" id="guru_id" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        @foreach ($guru as $g)
                            <option value="{{ $g->id }}">{{ $g->nama }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- JABATAN --}}
                <div class="mb-3">
                    <label class="form-label">Jabatan</label>
                    <input type="text" id="jabatan" class="form-control" readonly>
                </div>

                {{-- JUMLAH MASUK --}}
                <div class="mb-3">
                    <label class="form-label">Jumlah Masuk</label>
                    <div class="input-group">
                        <input type="text" id="jumlah_masuk" class="form-control" readonly>
                        <span class="input-group-text">Hari</span>
                    </div>
                </div>
                  {{-- BUKTI --}}
                <div class="mb-3">
                    <label class="form-label">Bukti Bayar</label>
                    <input type="file" name="bukti_bayar" class="form-control">
                </div>
                

            </div>

            <div class="col-md-6">

                {{-- NOMINAL PER HARI --}}
                <div class="mb-3">
                    <label class="form-label">Gaji / Hari</label>
                    <input type="text" id="nominal_gaji" class="form-control" readonly>
                </div>

                {{-- TOTAL GAJI --}}
                <div class="mb-3">
                    <label class="form-label">Total Gaji</label>
                    <input type="text" id="total_gaji" class="form-control" readonly>
                </div>

                {{-- TANGGAL GAJIAN --}}
                <div class="mb-3">
                    <label class="form-label">Tanggal Gajian</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>

               <div class="mb-3">
                        <label class="form-label">Melalui</label>
                        <select name="melalui" class="form-control">
                            <option value="">-- Pilih --</option>
                            <option value="Transfer" {{ old('melalui')=='Transfer'?'selected':'' }}>Transfer</option>
                            <option value="Cash" {{ old('melalui')=='Cash'?'selected':'' }}>Cash</option>
                        </select>
                        @error('melalui') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

            </div>
            </div>



            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.gaji.index') }}" class="btn btn-secondary">Kembali</a>

        </form>
        </div>
      </div>
    </div>
 
<script>
function loadGaji() {
    let guruId = document.getElementById('guru_id').value;
    let bulan  = document.getElementById('bulan').value;
    let tahun  = document.getElementById('tahun').value;

    // 🔍 DEBUG INPUT
    console.log('DEBUG INPUT →', {
        guru_id: guruId,
        bulan: bulan,
        tahun: tahun
    });

    if (!guruId || !bulan || !tahun) {
        console.warn('Data belum lengkap');
        return;
    }

    let url = `/admin/gaji/get-guru/${guruId}?bulan=${bulan}&tahun=${tahun}`;
    console.log('REQUEST URL →', url);

    fetch(url)
        .then(res => res.json())
        .then(data => {
            // 🔍 DEBUG RESPONSE
            console.log('RESPONSE SERVER →', data);

            document.getElementById('jabatan').value = data.jabatan ?? '-';
            document.getElementById('jumlah_masuk').value = data.jumlah_masuk ?? 0;
            document.getElementById('nominal_gaji').value = data.nominal_gaji ?? 0;
            document.getElementById('total_gaji').value = data.total_gaji ?? 0;
        })
        .catch(err => {
            console.error('ERROR FETCH →', err);
        });
}

// event listener
document.getElementById('guru_id').addEventListener('change', loadGaji);
document.getElementById('bulan').addEventListener('change', loadGaji);
document.getElementById('tahun').addEventListener('change', loadGaji);
</script>


@endsection
  