@extends('layouts.app')

@section('content')
<h2 class="mb-3">Edit Dokter</h2>

<form method="POST" action="{{ route('admin.doctors.update', $doctor->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Dokter</label>
        <input type="text" name="name" value="{{ $doctor->name }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Spesialis</label>
        <input type="text" name="specialization" value="{{ $doctor->specialization }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Pengalaman (tahun)</label>
        <input type="number" name="experience_years" class="form-control" value="{{ $doctor->experience_years }}" required>
    </div>

    <div class="mb-3">
        <label>Biografi</label>
        <textarea name="bio" class="form-control">{{ $doctor->bio }}</textarea>
    </div>

    <div class="mb-3">
        <label>Harga Sesi</label>
        <input type="number" name="price_per_session" value="{{ $doctor->price_per_session }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Foto Baru (opsional)</label>
        <input type="file" name="photo" class="form-control">
        @if($doctor->photo_path)
            <img src="{{ asset('storage/'.$doctor->photo_path) }}" width="60" class="mt-2">
        @endif
    </div>

    <button class="btn btn-primary">Update</button>
</form>
@endsection
