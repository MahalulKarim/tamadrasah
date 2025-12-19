@extends('santri.layouts.app')
@section('content')
@php
    $title="Pembayaran";
@endphp   

<div class="row">
    <div class="col-12 mb-4 ">
        <div class="card mb-4">
            <div class="card-body">
                <h5>Detail Tagihan</h5>
<table class="table">
    <thead>
        <tr>
            <th>Tagihan</th>
            <th class="text-end">Nominal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tagihan as $t)
        <tr>
            <td>{{ $t->nama_bayar }}</td>
            <td class="text-end">Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr class="fw-bold">
            <td>TOTAL</td>
            <td class="text-end">Rp {{ number_format($total, 0, ',', '.') }}</td>
        </tr>
    </tfoot>
</table>
<form id="form-selesai" action="{{ route('santri.pembayaran.selesai') }}" method="POST" style="display: none;">
    @csrf
    @foreach($tagihan as $t)
        {{-- Mengirim ID tagihan sebagai array --}}
        <input type="hidden" name="tagihan_ids[]" value="{{ $t->id }}">
    @endforeach
    
    {{-- Input yang akan diisi otomatis oleh JS --}}
    <input type="hidden" name="kode_bayar" id="form-kode-bayar">
    <input type="hidden" name="status" id="form-status">
    
    <button type="submit" id="btn-submit-form">Submit</button>
</form>

<button id="pay-button" class="btn btn-success w-100">
    Bayar Sekarang (Rp {{ number_format($total, 0, ',', '.') }})
</button>

        </div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
document.getElementById('pay-button').onclick = function () {
    snap.pay('{{ $snapToken }}', {
        onSuccess: function (result) {
           
            document.getElementById('form-kode-bayar').value = result.order_id;
            
            // 2. Isi input status dengan transaction_status dari Midtrans
            document.getElementById('form-status').value = result.transaction_status;
            
            // 3. Submit form secara otomatis
            document.getElementById('form-selesai').submit();
        },
        onPending: function (result) {
            alert('Menunggu pembayaran Anda.');
        },
        onError: function (result) {
            alert('Terjadi kesalahan pada pembayaran.');
        }
    });
};
</script>
@endsection
