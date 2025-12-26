@extends('layouts.app')

@section('content')
<h2 class="mb-3">Tambah Dokter</h2>

<form method="POST" action="{{ route('admin.doctors.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Nama Dokter</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Spesialis</label>
        <input type="text" name="specialization" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Pengalaman (tahun)</label>
        <input type="number" name="experience_years" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Biografi</label>
        <textarea name="bio" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Harga Sesi</label>
        <input type="number" name="price_per_session" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Foto Dokter</label>
        <input type="file" name="photo" class="form-control">
    </div>

    <button class="btn btn-primary">Simpan</button>
</form>
@endsection
