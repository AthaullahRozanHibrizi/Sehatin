@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h4 class="fw-bold">Pembayaran Janji Temu</h4>
                <p class="text-muted mb-2">Dokter: <strong>{{ $appointment->doctor->name }}</strong></p>
                <p class="h3 fw-bold">Rp {{ number_format($appointment->total_amount) }}</p>

                <p class="small text-muted">Pilih metode pembayaran di bawah. Sistem Midtrans akan menampilkan opsi lebih lengkap saat Anda menekan tombol bayar.</p>

                <div class="mt-3">
                    @include('components.payment-methods')
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button id="pay-button" class="btn btn-primary btn-lg">Bayar Sekarang</button>
                    <a href="{{ route('appointments.my') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="fw-bold">Ringkasan Pesanan</h6>
                <div class="d-flex justify-content-between my-2">
                    <div>Biaya Konsultasi</div>
                    <div>Rp {{ number_format($appointment->total_amount) }}</div>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold">
                    <div>Total</div>
                    <div>Rp {{ number_format($appointment->total_amount) }}</div>
                </div>

                <div class="mt-3 small text-muted">Transaksi aman. Data kartu tidak tersimpan di server kami.</div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>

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
