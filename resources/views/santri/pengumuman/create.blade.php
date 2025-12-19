@extends('admin.layouts.app')
@section('content')
@php
    $title="Pengumuman";
@endphp    

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Tambah Pengumuman</h4>
        </div>
        <div class="card-body p-3">
         
            <form action="{{ route('admin.pengumuman.store') }}" method="POST">
                @csrf

                {{-- Judul --}}
                <div class="mb-3">
                    <label class="form-label">Judul Pengumuman</label>
                    <input 
                        type="text" 
                        name="judul" 
                        class="form-control @error('judul') is-invalid @enderror"
                        value="{{ old('judul') }}"
                        placeholder="Masukkan judul"
                        required
                    >
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Isi --}}
                <div class="mb-3">
                    <label class="form-label">Isi Pengumuman</label>
                    <textarea 
                        name="isi" 
                        class="form-control @error('isi') is-invalid @enderror" 
                        rows="5"
                        placeholder="Tulis isi pengumuman..."
                        required
                    >{{ old('isi') }}</textarea>

                    @error('isi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary">Batal</a>

            </form>
        </div>
      </div>
    </div>
 
 
@endsection
  