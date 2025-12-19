@extends('admin.layouts.app')
@section('content')
@php
    $title="pembayaran";
@endphp    

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Tambah pembayaran</h4>
        </div>
        <div class="card-body p-3">
         
          <form method="POST" action="{{ route('admin.santri.pembayaran.getTagihan') }}">
                @csrf
                <div class="mb-3">
                    <label>Santri</label>
                    <select name="id_santri" class="form-control" required onchange="this.form.submit()">
                        <option value="">-- Pilih Santri --</option>
                        @foreach ($santri as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
      </div>
    </div>
 
 
@endsection
  