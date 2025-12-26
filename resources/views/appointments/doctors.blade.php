@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-3">Pilih Dokter</h2>
<p class="text-muted mb-4">Temukan dokter sesuai kebutuhanmu, lalu buat janji temu dengan mudah.</p>

<div class="row g-4">
    @forelse($doctors as $doctor)
        <div class="col-md-4">
            <div class="card shadow-sm doctor-card h-100">
                @if($doctor->photo_path)
                    <img src="{{ asset('storage/'.$doctor->photo_path) }}" class="card-img-top" style="height:220px;object-fit:cover;">
                @else
                    <img src="https://via.placeholder.com/400x220?text=Dokter" class="card-img-top">
                @endif

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold">{{ $doctor->name }}</h5>
                    <p class="text-muted mb-1">{{ $doctor->specialization }}</p>
                    <p class="small mb-2">{{ $doctor->experience_years }} tahun pengalaman</p>
                    <p class="fw-semibold text-primary mb-3">
                        Rp {{ number_format($doctor->price_per_session, 0, ',', '.') }} / sesi
                    </p>

                    <a href="{{ route('appointments.create', $doctor->id) }}"
                       class="btn btn-primary mt-auto">
                        Booking Janji Temu
                    </a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada data dokter.</p>
    @endforelse
</div>
@endsection
