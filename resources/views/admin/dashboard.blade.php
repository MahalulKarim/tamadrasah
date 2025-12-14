@extends('admin.layouts.app')
@section('content')
@php
    $title="Dashboard";
@endphp    

  <div class="row">
    <div class="col-lg-4 col-md-6 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Pemasukan</p>
                <h5 class="font-weight-bolder mb-0">
                  Rp {{ number_format($totalPemasukan,0,',','.') }}
                </h5>
              </div>
            </div>
             <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                
              </div>
            </div>
           
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Pengeluaran</p>
                <h5 class="font-weight-bolder mb-0">
                  Rp {{ number_format($totalKeluar,0,',','.') }}
                </h5>
              </div>
            </div>
             <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                
              </div>
            </div>
           
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Pengumuman</p>
                <h5 class="font-weight-bolder mb-0">
                  {{ $totalPengumuman}} Active
                </h5>
              </div>
            </div>
             <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                
              </div>
            </div>
           
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Ust/Ustz</p>
                <h5 class="font-weight-bolder mb-0">
                  {{ $totalGuru}} Orang
                </h5>
              </div>
            </div>
             <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                
              </div>
            </div>
           
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Santri</p>
                <h5 class="font-weight-bolder mb-0">
                  {{ $totalSantri }} Orang
                </h5>
              </div>
            </div>
             <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                
              </div>
            </div>
           
          </div>
        </div>
      </div>
    </div>
 
 
@endsection
  