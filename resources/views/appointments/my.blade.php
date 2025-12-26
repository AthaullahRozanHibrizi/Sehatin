@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-3">Janji Temu Saya</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Dokter</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Keluhan</th>
                <th>Status</th>
                <th>Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $a)
                <tr>
                    <td>{{ $a->doctor->name ?? '-' }}</td>
                    <td>{{ $a->schedule_date }}</td>
                    <td>{{ $a->schedule_time }}</td>
                    <td>{{ $a->complaint ?: '-' }}</td>
                    <td><span class="badge bg-info text-dark">{{ ucfirst($a->status) }}</span></td>
                    <td><span class="badge bg-{{ $a->payment_status == 'paid' ? 'success' : 'secondary' }}">
                        {{ ucfirst($a->payment_status) }}
                    </span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada janji temu.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
