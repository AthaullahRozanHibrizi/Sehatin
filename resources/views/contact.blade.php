@extends('layouts.app')

@section('content')
<div class="container">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Hubungi Kami</h1>
        <p class="text-muted">Ada pertanyaan? Silakan kirim pesan kepada kami.</p>
    </div>

    <div class="row">
        <div class="col-md-6">

            <div class="card shadow-sm border-0 p-4">
                <h4 class="fw-bold mb-3">Informasi Kontak</h4>
                <p><i class="bi bi-envelope"></i> support@sehatin.com</p>
                <p><i class="bi bi-whatsapp"></i> 0812-3456-7890</p>
                <p><i class="bi bi-geo-alt"></i> Universitas Muhammadiyah Malang</p>
            </div>

        </div>

        <div class="col-md-6">

            <div class="card shadow-sm border-0 p-4">
                <h4 class="fw-bold mb-3">Kirim Pesan</h4>

                <form>
                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" class="form-control" placeholder="Nama Anda">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control" placeholder="Email Anda">
                    </div>

                    <div class="mb-3">
                        <label>Pesan</label>
                        <textarea class="form-control" rows="4" placeholder="Tuliskan pesan Anda"></textarea>
                    </div>

                    <button class="btn btn-primary w-100">Kirim</button>
                </form>

            </div>

        </div>
    </div>

</div>
@endsection
