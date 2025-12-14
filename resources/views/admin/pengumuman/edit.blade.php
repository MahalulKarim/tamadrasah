@extends('admin.layouts.app')
@section('content')
@php
    $title="Pengumuman";
@endphp    

  <div class="row">
    <div class="col-12 mb-4">
      <div class="card">
        <div class="card-header">
            <h4>Edit Pengumuman</h4>
        </div>

        <div class="card-body p-3">

            <form action="{{ route('admin.pengumuman.update', $pengumuman->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Judul --}}
                <div class="mb-3">
                    <label class="form-label">Judul Pengumuman</label>
                    <input type="text" 
                           name="judul" 
                           class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul', $pengumuman->judul) }}"
                           placeholder="Masukkan judul pengumuman">

                    @error('judul')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Isi --}}
                <div class="mb-3">
                    <label class="form-label">Isi Pengumuman</label>
                    <textarea name="isi" 
                              rows="5"
                              class="form-control @error('isi') is-invalid @enderror"
                              placeholder="Masukkan isi pengumuman">{{ old('isi', $pengumuman->isi) }}</textarea>

                    @error('isi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <button type="submit" class="btn btn-primary">
                    Update
                </button>

                <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>
    </div>
 
 
@endsection
  