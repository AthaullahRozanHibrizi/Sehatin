@extends('layouts.app')

@section('content')
<h2 class="mb-3">Pembayaran Janji Temu</h2>

<div class="card">
    <div class="card-body">

        <p>Dokter: <strong>{{ $appointment->doctor->name }}</strong></p>
        <p>Biaya: <strong>Rp {{ number_format($appointment->total_amount) }}</strong></p>

        <button id="pay-button" class="btn btn-primary btn-lg mt-3">Bayar Sekarang</button>

    </div>
</div>
@endsection

@section('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}">
</script>

<script type="text/javascript">
    document.getElementById('pay-button').onclick = function () {
        snap.pay('{{ $snapToken }}', {

            onSuccess: function(result){
                window.location.href = "{{ route('appointments.pay.success', $appointment->id) }}";
            },

            onPending: function(result){
                alert("Menunggu pembayaran...");
            },

            onError: function(result){
                alert("Pembayaran gagal!");
            },

        });
    };
</script>
@endsection
