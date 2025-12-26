@extends('layouts.app')

@section('content')
<div class="row gx-4">
    <div class="col-lg-3 mb-4">
            <div class="card shadow-sm border-0 sticky-top" style="top:1rem">
            <div class="card-body text-center">
                <div class="avatar mb-3">
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:72px;height:72px;font-size:28px;">
                        {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                    </div>
                </div>
                    <h5 class="fw-bold mb-1">{{ auth()->user()->name }}</h5>
                    <p class="text-muted small mb-2">{{ auth()->user()->email }}</p>
                <div class="mb-2">
                    <span class="badge bg-{{ auth()->user()->role === 'admin' ? 'dark' : 'primary' }} text-white">{{ ucfirst(auth()->user()->role) }}</span>
                </div>

                <div class="list-group text-start">
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action active">Overview</a>
                        <a href="{{ route('admin.doctors.index') }}" class="list-group-item list-group-item-action">Kelola Dokter</a>
                        <a href="{{ route('admin.appointments.index') }}" class="list-group-item list-group-item-action">Janji Temu</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action active">Ringkasan</a>
                        <a href="{{ route('doctors.list') }}" class="list-group-item list-group-item-action">Cari Dokter</a>
                        <a href="{{ route('appointments.my') }}" class="list-group-item list-group-item-action">Riwayat Janji Temu</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-9">
        @yield('dashboard_content')
    </div>
</div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush
