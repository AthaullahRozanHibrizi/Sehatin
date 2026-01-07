{{-- CTA ke Riwayat --}}
@extends('layouts.dashboard')

@section('dashboard_content')
<div class="mb-3">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">Halo, {{ auth()->user()->name }} 👋</h2>
            <p class="text-muted mb-0">Ringkasan aktivitas dan riwayat janji temu Anda.</p>
        </div>
        <div>
            <x-button href="{{ route('doctors.list') }}">Cari Dokter</x-button>
        </div>
    </div>
    <hr>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted mb-1">Janji Aktif</h6>
                <h3 class="fw-bold">{{ \App\Models\Appointment::where('user_id', auth()->id())->where('status', 'pending')->count() }}</h3>
                <p class="small text-muted mb-0">Menunggu konfirmasi atau jadwal.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted mb-1">Total Janji</h6>
                <h3 class="fw-bold">{{ \App\Models\Appointment::where('user_id', auth()->id())->count() }}</h3>
                <p class="small text-muted mb-0">Sejak bergabung dengan Sehatin.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted mb-1">Aksi Cepat</h6>
                <x-button href="{{ route('doctors.list') }}" class="w-100">Cari Dokter</x-button>
            </div>
        </div>
    </div>
</div>

@php
    $latestAppointments = \App\Models\Appointment::with('doctor')
        ->where('user_id', auth()->id())
        ->orderByDesc('schedule_date')
        ->orderByDesc('schedule_time')
        ->take(6)->get();
@endphp

<div class="card shadow-sm border-0">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Riwayat Janji Temu Terakhir</h5>

        @if($latestAppointments->isEmpty())
            <p class="text-muted">Belum ada janji temu. Mulai dengan mencari dokter yang sesuai.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Dokter</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestAppointments as $a)
                            <tr>
                                <td>{{ $a->doctor->name ?? '-' }}</td>
                                <td>{{ $a->schedule_date }}</td>
                                <td>{{ $a->schedule_time }}</td>
                                <td><span class="badge bg-primary text-white">{{ ucfirst($a->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-button href="{{ route('appointments.my') }}" class="btn-sm mt-2">Lihat semua janji temu</x-button>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<style>
    .hero-gradient {
        background: linear-gradient(135deg, #0d6efd 0%, #6f42c1 100%);
        color: white;
        border-radius: 12px;
    }
    .method-card {
        background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0));
    }
</style>
@endpush
