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
         
            <form action="{{ route('admin.pembayarans.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id_santri" value="{{ request('id_santri') }}">
                <input type="hidden" name="total" id="totalInput" value="0">

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Pilih</th>
                            <th>Tagihan</th>
                            <th>Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tagihan as $t)
                            <tr>
                                <td>
                                    <input 
                                        type="checkbox"
                                        name="id_bayar[]"
                                        value="{{ $t->id }}"
                                        class="check-tagihan"
                                        data-nominal="{{ $t->nominal }}"
                                    >
                                </td>
                                <td>{{ $t->nama_bayar }}</td>
                                <td>
                                    Rp {{ number_format($t->nominal,0,',','.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-success">
                                    Semua tagihan sudah dibayar
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="d-flex justify-content-between align-items-center">
                    <h5>
                        TOTAL: 
                        <span class="text-danger" id="totalText">
                            Rp 0
                        </span>
                    </h5>

                    <button class="btn btn-primary" id="btnBayar" disabled>
                        Simpan Pembayaran
                    </button>
                </div>
            </form>





        </div>
      </div>
    </div>
 
 <script>
document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('.check-tagihan');
    const totalText  = document.getElementById('totalText');
    const totalInput = document.getElementById('totalInput');
    const btnBayar   = document.getElementById('btnBayar');

    function hitungTotal() {
        let total = 0;

        checkboxes.forEach(cb => {
            if (cb.checked) {
                total += parseInt(cb.dataset.nominal);
            }
        });

        totalText.innerText = 'Rp ' + total.toLocaleString('id-ID');
        totalInput.value = total;

        btnBayar.disabled = total === 0;
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', hitungTotal);
    });
});
</script>

@endsection
  