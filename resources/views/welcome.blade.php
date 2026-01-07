@extends('layouts.app')

@section('content')

{{-- HERO SECTION --}}
<section class="py-5 hero-section rounded-4 mb-5 text-white">
    <div class="container py-5">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <h1 class="fw-bold mb-3 display-5">
                    Tetap Sehat Bersama <span class="text-info">Sehatin</span>
                </h1>

                <p class="lead mb-4">
                    Konsultasi dengan dokter berpengalaman kapan saja dan di mana saja. Mudah, cepat, dan terpercaya.
                </p>

                <a href="{{ route('doctors.list') }}" class="btn btn-cta btn-lg px-4">
                    Cari Dokter Sekarang
                </a>
            </div>

            <div class="col-lg-6 text-center">
                <img src="https://cdn-icons-png.flaticon.com/512/2966/2966327.png"
                     class="img-fluid hero-img" style="max-height: 300px;">
            </div>

        </div>
    </div>
</section>


{{-- FITUR UTAMA --}}
<section class="container mb-5">
    <h3 class="fw-bold mb-4 text-center">Kenapa Memilih Sehatin?</h3>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card feature-card shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <img src="https://cdn-icons-png.flaticon.com/512/2966/2966481.png"
                         class="mb-3" style="height:60px;">
                    <h5 class="fw-bold">Booking Mudah</h5>
                    <p class="text-muted">Pesan janji temu dengan cepat hanya dalam beberapa klik.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <img src="https://cdn-icons-png.flaticon.com/512/2966/2966327.png"
                         class="mb-3" style="height:60px;">
                    <h5 class="fw-bold">Dokter Profesional</h5>
                    <p class="text-muted">Dokter spesialis terbaik di bidangnya masing-masing.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <img src="https://cdn-icons-png.flaticon.com/512/906/906334.png"
                         class="mb-3" style="height:60px;">
                    <h5 class="fw-bold">Pembayaran Aman</h5>
                    <p class="text-muted">Proses pembayaran mudah, aman, dan terpercaya.</p>
                </div>
            </div>
        </div>

    </div>
</section>


{{-- DOKTER POPULER --}}
<section class="container mb-5">
    <h3 class="fw-bold mb-4 text-center">Dokter Populer</h3>

    <div class="row g-4">

        @foreach(\App\Models\Doctor::take(3)->get() as $doc)
        <div class="col-md-4">
            <div class="card shadow-sm doctor-card h-100">
                <div class="card-body text-center">

                    <img src="{{ asset('storage/'.$doc->photo_path) }}"
                         class="rounded-circle mb-3"
                         style="height:100px;width:100px;object-fit:cover;">

                    <h5 class="fw-bold">{{ $doc->name }}</h5>
                    <p class="text-muted">{{ $doc->specialization }}</p>

                          <a href="{{ route('appointments.create', $doc->id) }}"
                              class="btn btn-outline-primary btn-sm mt-2">
                              Buat Janji →
                          </a>

                </div>
            </div>
        </div>
        @endforeach

    </div>
</section>


{{-- CTA SECTION --}}
<section class="text-center py-5 mb-5 cta-section rounded-4">
    <h2 class="fw-bold text-white mb-3">Mulai Konsultasi Bersama Dokter Terbaik</h2>
    <p class="text-white mb-4">Sehatin selalu siap membantu kesehatan Anda kapan saja.</p>

    <a href="{{ route('register') }}" class="btn btn-cta btn-lg">
        Daftar Sekarang
    </a>
</section>

@endsection
