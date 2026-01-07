@extends('layouts.app')

@section('content')
<div class="container">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Hubungi Kami</h1>
        <p class="text-muted">Ada pertanyaan? Silakan kirim pesan kepada kami.</p>
    </div>

    <div class="row">
        ```blade
        @extends('layouts.app')

        @section('content')

        <section class="text-center mb-5">
            <h1 class="fw-bold">Hubungi Kami</h1>
            <p class="text-muted">Ada pertanyaan? Silakan kirim pesan kepada kami.</p>
        </section>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 p-4 h-100">
                    <h4 class="fw-bold mb-3">Informasi Kontak</h4>
                    <p class="mb-1"><i class="bi bi-envelope me-2"></i> support@sehatin.com</p>
                    <p class="mb-1"><i class="bi bi-whatsapp me-2"></i> 0812-3456-7890</p>
                    <p class="mb-0"><i class="bi bi-geo-alt me-2"></i> Universitas Muhammadiyah Malang</p>
                    <div class="mt-3">
                        <x-button href="mailto:support@sehatin.com" variant="outline">Kirim Email</x-button>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0 p-4 h-100">
                    <h4 class="fw-bold mb-3">Kirim Pesan</h4>

                    <form method="POST" action="{{ route('contact.send') ?? '#' }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control" placeholder="Nama Anda">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Email Anda">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pesan</label>
                            <textarea name="message" class="form-control" rows="4" placeholder="Tuliskan pesan Anda"></textarea>
                        </div>

                        <x-button type="submit" class="w-100">Kirim</x-button>
                    </form>

                </div>
            </div>
        </div>

        @endsection

        ```
