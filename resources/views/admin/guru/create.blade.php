@extends('admin.layouts.app')
@section('content')
@php
    $title="Ust/Ustz";
@endphp    

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Tambah Ust/Ustz</h4>
        </div>
        <div class="card-body p-3">
         
        <form action="{{ route('admin.guru.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-lg-6">

                    
        
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama') }}">
                        @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No Rek</label>
                        <input type="number" name="norek" class="form-control" value="{{ old('norek') }}">
                        @error('norek') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
        
                    <div class="mb-3">
                        <label class="form-label">Password Login</label>
                        <input type="password" name="password" class="form-control">
                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>
                <div class="col-lg-6">
                     <div class="mb-3">
                        <label class="form-label">Jabatan</label>
                        <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan') }}">
                        @error('jabatan') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
        
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control">{{ old('alamat') }}</textarea>
                        @error('alamat') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
        
                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control">
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin')=='L'?'selected':'' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin')=='P'?'selected':'' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                     <div class="mb-3">
                        <label class="form-label">Nominal Gaji Per Masuk</label>
                        <input type="number" name="nominal_gaji" class="form-control" value="{{ old('nominal_gaji') }}">
                        @error('nominal_gaji') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                </div>
            </div>



            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">Kembali</a>

        </form>
        </div>
      </div>
    </div>
 
 
@endsection
  