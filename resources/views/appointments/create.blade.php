@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-3">Booking Janji Temu</h2>

<div class="row">
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-bold mb-1">{{ $doctor->name }}</h5>
                <p class="text-muted mb-1">{{ $doctor->specialization }}</p>
                <p class="small mb-2">{{ $doctor->experience_years }} tahun pengalaman</p>
                <p class="fw-semibold text-primary">
                    Rp {{ number_format($doctor->price_per_session, 0, ',', '.') }} / sesi
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('appointments.store', $doctor) }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="schedule_date" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jam</label>
                        <input type="time" name="schedule_time" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keluhan (opsional)</label>
                        <textarea name="complaint" class="form-control" rows="3" placeholder="Contoh: Sakit kepala, pusing sejak 3 hari..."></textarea>
                    </div>

                    <button class="btn btn-primary w-100">Lanjut ke Pembayaran</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
