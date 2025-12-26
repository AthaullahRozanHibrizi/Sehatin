<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    // LIST DOKTER (ADMIN)
    public function index()
    {
        $doctors = Doctor::all();
        return view('admin.doctors.index', compact('doctors'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('admin.doctors.create');
    }

    // SIMPAN DATA BARU
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'specialization' => 'required',
            'experience_years' => 'required|integer',
            'bio' => 'nullable',
            'price_per_session' => 'required|integer',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('doctors', 'public');
        }

        Doctor::create([
            'name' => $request->name,
            'specialization' => $request->specialization,
            'experience_years' => $request->experience_years,
            'bio' => $request->bio,
            'price_per_session' => $request->price_per_session,
            'photo_path' => $photoPath,
        ]);

        return redirect()->route('admin.doctors.index')
                         ->with('success', 'Dokter berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit(Doctor $doctor)
    {
        return view('admin.doctors.edit', compact('doctor'));
    }

    // UPDATE DOKTER
    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name' => 'required',
            'specialization' => 'required',
            'experience_years' => 'required|integer',
            'bio' => 'nullable',
            'price_per_session' => 'required|integer',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo')) {

            // Hapus file lama jika ada
            if ($doctor->photo_path) {
                Storage::disk('public')->delete($doctor->photo_path);
            }

            $doctor->photo_path = $request->file('photo')->store('doctors', 'public');
        }

        $doctor->update([
            'name' => $request->name,
            'specialization' => $request->specialization,
            'experience_years' => $request->experience_years,
            'bio' => $request->bio,
            'price_per_session' => $request->price_per_session,
            'photo_path' => $doctor->photo_path,
        ]);

        return redirect()->route('admin.doctors.index')
                         ->with('success', 'Dokter berhasil diperbarui');
    }

    // HAPUS DOKTER
    public function destroy(Doctor $doctor)
    {
        if ($doctor->photo_path) {
            Storage::disk('public')->delete($doctor->photo_path);
        }

        $doctor->delete();

        return redirect()->route('admin.doctors.index')
                         ->with('success', 'Dokter berhasil dihapus');
    }
}
