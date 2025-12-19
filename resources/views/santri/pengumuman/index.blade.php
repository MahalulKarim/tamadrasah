@extends('santri.layouts.app')
@section('content')
@php
    $title="Pengumuman";
@endphp    

  <div class="row">
   
    <div class="card">
      
        <div class="card-body p-3">
          <div class="row">
            <div class="col-12">
               <table id="tabel-pengumuman" class="table table-bordered table-striped">
                   <thead>
                       <tr>
                           <th>No</th>
                           <th>Judul</th>
                           <th>Isi</th>
                           <th class="text-center">Aksi</th>
                       </tr>
                   </thead>
   
                   <tbody>
                       @foreach ($data as $item)
                       <tr>
                           <td>{{ $loop->iteration }}</td>
                           <td>{{ $item->judul }}</td>
                           <td>{{ Str::limit($item->isi, 50) }}</td>
                           <td class="text-center">
                               <a href="{{ route('santri.pengumuman.show', $item->id) }}" class="">Lihat</a>
                              
                           </td>
                       </tr>
                       @endforeach
                   </tbody>
   
               </table>

             </div>
           
          </div>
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
            $('#tabel-pengumuman').DataTable();
        });
    </script>
@endsection