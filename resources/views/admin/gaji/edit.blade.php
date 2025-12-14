@extends('admin.layouts.app')
@section('content')
@php
    $title="Gaji";
@endphp    

  <div class="row">
    <div class="col-12 mb-4">
      <div class="card">
        <div class="card-header">
            <h4>Edit Gaji</h4>
        </div>

        <div class="card-body p-3">

            <form action="{{ route('admin.gaji.update', $gaji->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-lg-6 mb-3">
                        <label>Bulan</label>
                        <input type="text" class="form-control" value="{{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}" readonly>
                    </div>
                    <div class="col-lg-6 mb-3">
                        <label>Tahun</label>
                        <input type="text" class="form-control" value="{{ $tahun }}" readonly>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label>Nama Ust/Ustz</label>
                            <input type="text" class="form-control" value="{{ $gaji->nama }}" readonly>
                        </div>
    
                        <div class="mb-3">
                            <label>Jabatan</label>
                            <input type="text" class="form-control" value="{{ $gaji->jabatan }}" readonly>
                        </div>
                    </div>
                    <div class="col-lg-6">
                         <div class="col-md-4">
                            <label>Jumlah Masuk</label>
                            <input type="text" class="form-control" value="{{ $jumlahMasuk }} Hari" readonly>
                        </div>
                        <div class="mb-3">
                            <label>Nominal per Hari</label>
                            <input type="text" class="form-control" value="Rp {{ number_format($gaji->nominal_gaji,0,',','.') }}" readonly>
                        </div>
                    </div>

                
                   
                   
                

               
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label>Total Gaji</label>
                        <input type="text" class="form-control" value="Rp {{ number_format($totalGaji,0,',','.') }}" readonly>
                    </div>

                </div>
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label>Tanggal Gajian</label>
                        <input type="date" name="tanggal" class="form-control"
                            value="{{ \Carbon\Carbon::parse($gaji->tanggal)->format('Y-m-d') }}" required>
                    </div>

                </div>
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label>Bukti Bayar (opsional)</label>
                        <input type="file" name="bukti_bayar" class="form-control">
                        @if ($gaji->bukti_bayar)
                            <small>
                                <a href="{{ asset('admin/pembayaran/'.$gaji->bukti_bayar) }}" target="_blank">
                                    Lihat bukti lama
                                </a>
                            </small>
                        @endif
                    </div>
                    
                </div>
                <div class="col-lg-6">

                    {{-- Melalui --}}
                    <div class="mb-3">
                        <label class="form-label">Melalui</label>
                        <select name="melalui" class="form-control">
                            <option value="">-- Pilih --</option>
                            <option value="Transfer" {{ old('melalui', $gaji->melalui) == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                            <option value="Cash" {{ old('melalui', $gaji->melalui) == 'Cash' ? 'selected' : '' }}>Cash</option>
                        </select>
                        @error('melalui') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>
</div>
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('admin.gaji.index') }}" class="btn btn-secondary">Kembali</a>
            </form>


        </div>
    </div>
    </div>
 
 
@endsection
  