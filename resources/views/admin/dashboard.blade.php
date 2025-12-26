@extends('layouts.dashboard')

@section('dashboard_content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="fw-bold mb-1">Dashboard Admin</h2>
        <p class="text-muted mb-0">Ringkasan kinerja sistem dan manajemen janji temu.</p>
    </div>
    <div>
        <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary">Tambah Dokter</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted mb-1">Total Dokter</h6>
                <h3 class="fw-bold">{{ \App\Models\Doctor::count() }}</h3>
                <a href="{{ route('admin.doctors.index') }}" class="small">Kelola dokter →</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted mb-1">Total Janji Temu</h6>
                <h3 class="fw-bold">{{ \App\Models\Appointment::count() }}</h3>
                <a href="{{ route('admin.appointments.index') }}" class="small">Lihat semua →</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted mb-1">Janji Pending</h6>
                <h3 class="fw-bold">{{ \App\Models\Appointment::where('status','pending')->count() }}</h3>
            </div>
        </div>
    </div>
</div>

@php
    $recent = \App\Models\Appointment::with(['user','doctor'])
        ->orderByDesc('created_at')
        ->take(6)
        ->get();
@endphp

<div class="card shadow-sm border-0">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Janji Temu Terbaru</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Pasien</th>
                        <th>Dokter</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse($recent as $item)
                        <tr>
                            <td>{{ $item->user->name }}</td>
                            <td>{{ $item->doctor->name }}</td>
                            <td>{{ $item->schedule_date }}</td>
                            <td>{{ $item->schedule_time }}</td>
                            <td>
                                <span class="badge bg-{{ $item->status == 'pending' ? 'warning' : 'success' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Tidak ada janji terbaru.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
    @php
        $statusCounts = \App\Models\Appointment::select('status', \DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total','status')
            ->toArray();

        // ensure common statuses present
        $allStatuses = ['pending','confirmed','completed','cancelled'];
        $counts = [];
        foreach($allStatuses as $s){
            $counts[] = isset($statusCounts[$s]) ? (int)$statusCounts[$s] : 0;
        }
    @endphp

    <div class="card mt-4">
        <div class="card-body">
            <h6 class="mb-3">Grafik Janji per Status</h6>
            <canvas id="appointmentsStatusChart" height="120"></canvas>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('appointmentsStatusChart').getContext('2d');
        const labels = {!! json_encode($allStatuses) !!}.map(s => s.charAt(0).toUpperCase() + s.slice(1));
        const data = {!! json_encode($counts) !!};
        const colors = ['#ffc107','#0d6efd','#198754','#dc3545'];

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    hoverOffset: 6,
                    borderWidth: 1
                }]
            },
            options: {
                plugins: {
                    legend: { position: 'bottom' }
                },
                maintainAspectRatio: false
            }
        });
    </script>
@endpush
