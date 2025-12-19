@extends('admin.layouts.app')
@section('content')
@php
    $title="Santri/Tagihan/Form";
@endphp    

  <div class="row">
   

    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.santri.tagihan.update',[$id, $tagihan->id]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-lg-6">
                        
                        <div class="mb-3">
                            <label class="form-label">Nama Tagihan</label>
                            <input type="text" name="nama_tagihan" class="form-control" value="{{ old('nama_tagihan',$tagihan->nama_bayar) }}">
                            @error('nama_tagihan') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                       
                         <div class="mb-3">
                            <label class="form-label">Deadline</label>
                            <input type="date" name="deadline" class="form-control" value="{{ old('deadline',$tagihan->deadline) }}">
                            @error('deadline') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        
                       
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Nominal</label>
                            <input type="number" name="nominal" class="form-control" value="{{ old('nominal',$tagihan->nominal) }}">
                            @error('nominal') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                       
                    
                        

                    </div>
                </div>



                <button class="btn btn-primary">Simpan</button>
               

            </form>
        </div>
    </div>

  </div>
  
 
@endsection
 @section('styles')
<link rel="stylesheet"
      href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
@endsection

@section('scripts')
    {{-- jQuery DataTables --}}
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

    {{-- Bootstrap 5 DataTables --}}
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#guruTable').DataTable();
        });
    </script>
@endsection