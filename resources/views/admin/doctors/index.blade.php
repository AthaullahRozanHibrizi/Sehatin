@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-3">Kelola Dokter</h2>

<a href="{{ route('admin.doctors.create') }}" class="btn btn-primary mb-3">+ Tambah Dokter</a>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Spesialis</th>
                        <th>Pengalaman</th>
                        <th>Harga / Sesi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse($doctors as $d)
                        <tr>
                            <td>
                                @if($d->photo_path)
                                    <img src="{{ asset('storage/'.$d->photo_path) }}"
                                         style="height:50px;width:50px;object-fit:cover;border-radius:50%;">
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>{{ $d->name }}</td>
                            <td>{{ $d->specialization }}</td>
                            <td>{{ $d->experience_years }} th</td>
                            <td>Rp {{ number_format($d->price_per_session,0,',','.') }}</td>

                            <td class="text-center">

                                <a href="{{ route('admin.doctors.edit', $d->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.doctors.destroy', $d->id) }}"
                                      method="POST" class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin hapus dokter ini?')">
                                        Hapus
                                    </button>
                                </form>

                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">
                                Belum ada data dokter.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
