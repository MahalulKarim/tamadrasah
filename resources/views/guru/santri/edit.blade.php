@extends('admin.layouts.app')
@section('content')
@php
    $title="Santri";
@endphp    

  <div class="row">
    <div class="col-12 mb-4">
      <div class="card">
        <div class="card-header">
            <h4>Edit Santri</h4>
        </div>

        <div class="card-body p-3">

        <form action="{{ route('admin.santri.update', $santri->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-lg-6">
                     {{-- Nama --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input 
                            type="text" 
                            name="nama" 
                            class="form-control" 
                            value="{{ old('nama', $santri->nama) }}"
                        >
                        @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">NIS</label>
                        <input type="number" name="nis" class="form-control" value="{{ old('nis',$santri->nis) }}">
                        @error('nis') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                     {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label">Email </label>
                        <input 
                            type="email" 
                            name="email" 
                            class="form-control" 
                            value="{{ old('email', $santri->user->email) }}"
                        >
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
        
                    {{-- Password --}}
                    <div class="mb-3">
                        <label class="form-label">Password Baru (optional)</label>
                        <input 
                            type="password" 
                            name="password" 
                            class="form-control"
                        >
                        <small class="text-muted">Kosongkan jika tidak diganti</small>
                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                   
                </div>
                <div class="col-lg-6">
                 
        
                    {{-- Alamat --}}
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control">{{ old('alamat', $santri->alamat) }}</textarea>
                        @error('alamat') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
        
                    {{-- Jenis Kelamin --}}
                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control">
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin', $santri->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $santri->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                   
                </div>
            </div>



            <button class="btn btn-primary">Update</button>
            <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">Kembali</a>

        </form>


        </div>
    </div>
    </div>
 
 
@endsection
  