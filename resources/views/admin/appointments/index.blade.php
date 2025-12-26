@extends('layouts.app')

@section('content')

<h2 class="fw-bold mb-4">Kelola Janji Temu</h2>

<table class="table table-hover shadow-sm">
    <thead class="table-primary">
        <tr>
            <th>User</th>
            <th>Dokter</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Status</th>
            <th>Pembayaran</th>
            <th>Update Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($appointments as $a)
        <tr>
            <td>{{ $a->user->name }}</td>
            <td>{{ $a->doctor->name }}</td>
            <td>{{ $a->schedule_date }}</td>
            <td>{{ $a->schedule_time }}</td>
            <td><span class="badge bg-info">{{ ucfirst($a->status) }}</span></td>
            <td><span class="badge bg-success">{{ ucfirst($a->payment_status) }}</span></td>
            <td>
                <form method="POST" action="{{ route('admin.appointments.updateStatus', $a->id) }}">
                    @csrf
                    <select name="status" class="form-select d-inline w-auto">
                        <option value="pending"   {{ $a->status=='pending'?'selected':'' }}>Pending</option>
                        <option value="paid"      {{ $a->status=='paid'?'selected':'' }}>Paid</option>
                        <option value="completed" {{ $a->status=='completed'?'selected':'' }}>Completed</option>
                        <option value="cancelled" {{ $a->status=='cancelled'?'selected':'' }}>Cancelled</option>
                    </select>
                    <button class="btn btn-primary btn-sm">Simpan</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
