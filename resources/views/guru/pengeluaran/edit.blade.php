@extends('admin.layouts.app')
@section('content')
@php
    $title="Pengeluaran";
@endphp    

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Edit Pengeluaran</h4>
        </div>
        <div class="card-body p-3">
         
            <form action="{{ route('admin.pengeluaran.update',$pengeluaran->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
              <div class="row">
                <div class="col-lg-6">       
                    <div class="mb-3">
                        <label class="form-label">Nama Pengeluaran</label>
                        <input type="text" name="nama_pengeluaran" class="form-control" value="{{ old('nama_pengeluaran',$pengeluaran->nama_pengeluaran) }}">
                        @error('nama_pengeluaran') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penerima</label>
                        <input type="text" name="penerima" class="form-control" value="{{ old('penerima',$pengeluaran->penerima) }}">
                        @error('penerima') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bukti Bayar</label>
                         @if ($pengeluaran->bukti_bayar)
                            <div class="mb-2">
                                <a href="{{ asset('admin/pembayaran/'.$pengeluaran->bukti_bayar) }}"
                                target="_blank">
                                    Lihat Bukti Saat Ini
                                </a>
                            </div>
                        @endif
                        <input type="file" name="bukti_bayar" class="form-control" value="{{ old('bukti_bayar') }}">
                        @error('bukti_bayar') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>   
                </div>
                <div class="col-lg-6">
                     <div class="mb-3">
                        <label class="form-label">Nominal</label>
                        <input type="number" name="nominal" class="form-control" value="{{ old('nominal',$pengeluaran->nominal) }}">
                        @error('nominal') <small class="text-danger">{{ $message }}</small> @enderror
                    </div> 
                     
                     <div class="mb-3">
                        <label class="form-label">Tgl Bayar</label>
                        <input type="date" name="tgl_bayar" class="form-control" value="{{ old('tgl_bayar',$pengeluaran->tanggal) }}">
                        @error('tgl_bayar') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
        
                  
                </div>
            </div>
                {{-- Tombol --}}
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a href="{{ route('admin.pengeluaran.index') }}" class="btn btn-secondary">Batal</a>

            </form>
        </div>
      </div>
    </div>
 
 
@endsection
  