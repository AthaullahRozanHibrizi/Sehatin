@extends('layouts.app')

@section('content')
<div class="container">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Tentang Sehatin</h1>
        <p class="text-muted">Solusi lengkap layanan kesehatan digital.</p>
    </div>

    <div class="card shadow-sm border-0 p-4 mb-4">
        <h3 class="fw-bold mb-3">Visi Kami</h3>
        <p>Kami ingin memudahkan masyarakat dalam mendapatkan akses kesehatan dengan cepat, aman, dan terpercaya melalui teknologi.</p>
    </div>

    <div class="card shadow-sm border-0 p-4 mb-4">
        <h3 class="fw-bold mb-3">Misi Kami</h3>
        <ul>
            <li>Menyediakan platform booking dokter yang mudah digunakan</li>
            <li>Mengintegrasikan pembayaran modern</li>
            <li>Memberikan pengalaman pelayanan kesehatan yang efisien</li>
            <li>Mendukung dokter dan tenaga medis dengan sistem yang andal</li>
        </ul>
    </div>

    <div class="card shadow-sm border-0 p-4">
        <h3 class="fw-bold mb-3">Tim Kami</h3>
        <p>Sehatin dikembangkan oleh tim mahasiswa Informatika yang peduli terhadap inovasi di dunia kesehatan.</p>
    </div>

</div>
```blade
@extends('layouts.app')

@section('content')

<section class="text-center mb-5">
    <h1 class="fw-bold">Tentang Sehatin</h1>
    <p class="text-muted">Solusi lengkap layanan kesehatan digital.</p>
</section>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 p-4 h-100">
            <h3 class="fw-bold mb-3">Visi Kami</h3>
            <p>Kami ingin memudahkan masyarakat dalam mendapatkan akses kesehatan dengan cepat, aman, dan terpercaya melalui teknologi.</p>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0 p-4 h-100">
            <h3 class="fw-bold mb-3">Misi Kami</h3>
            <ul class="mb-0">
                <li>Menyediakan platform booking dokter yang mudah digunakan</li>
                <li>Mengintegrasikan pembayaran modern</li>
                <li>Memberikan pengalaman pelayanan kesehatan yang efisien</li>
                <li>Mendukung dokter dan tenaga medis dengan sistem yang andal</li>
            </ul>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 p-4">
    <h3 class="fw-bold mb-3">Tim Kami</h3>
    <p>Sehatin dikembangkan oleh tim mahasiswa Informatika yang peduli terhadap inovasi di dunia kesehatan.</p>
    <div class="mt-3">
        <x-button href="{{ route('contact') }}">Hubungi Tim Kami</x-button>
    </div>
</div>

@endsection

```
