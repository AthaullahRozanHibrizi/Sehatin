<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    // =========================
    //  USER: LIST DOKTER
    // =========================
    public function indexDoctors()
    {
        $doctors = Doctor::all();
        return view('appointments.doctors', compact('doctors'));
    }

    // =========================
    //  USER: FORM BOOKING
    // =========================
    public function create(Doctor $doctor)
    {
        return view('appointments.create', compact('doctor'));
    }

    // =========================
    //  USER: SIMPAN BOOKING
    // =========================
    public function store(Request $request, Doctor $doctor)
    {
        $request->validate([
            'schedule_date' => 'required|date|after_or_equal:today',
            'schedule_time' => 'required',
            'complaint'     => 'nullable|string',
        ]);

        $appointment = Appointment::create([
            'user_id'        => Auth::id(),
            'doctor_id'      => $doctor->id,
            'schedule_date'  => $request->schedule_date,
            'schedule_time'  => $request->schedule_time,
            'complaint'      => $request->complaint,
            'total_amount'   => $doctor->price_per_session,
            'status'         => 'pending',
            'payment_status' => 'unpaid',
        ]);

        // untuk saat ini: langsung ke halaman pembayaran simulasi
        return redirect()->route('appointments.pay', $appointment->id);
    }

    // =========================
    //  USER: HALAMAN PEMBAYARAN
    // =========================
    public function pay(Appointment $appointment)
    {
    $this->authorizeAppointment($appointment);

    // Load Midtrans config
    \Midtrans\Config::$serverKey = config('midtrans.server_key');
    \Midtrans\Config::$isProduction = false;
    \Midtrans\Config::$isSanitized = true;
    \Midtrans\Config::$is3ds = true;

    // Parameter transaksi
    $params = [
        'transaction_details' => [
            'order_id' => 'ORDER-' . time() . '-' . $appointment->id,
            'gross_amount' => $appointment->total_amount,
        ],
        'customer_details' => [
            'first_name' => $appointment->user->name,
            'email'      => $appointment->user->email,
        ],
        'item_details' => [
            [
                'id' => $appointment->doctor->id,
                'price' => $appointment->total_amount,
                'quantity' => 1,
                'name' => 'Konsultasi ' . $appointment->doctor->name
            ]
        ]
    ];

    $snapToken = \Midtrans\Snap::getSnapToken($params);

    return view('appointments.pay', compact('appointment', 'snapToken'));
}




    // =========================
    //  USER: SIMULASI BERHASIL BAYAR
    // =========================
    public function simulateSuccess(Appointment $appointment)
    {
        $this->authorizeAppointment($appointment);

        $appointment->update([
            'payment_status' => 'paid',
            'status'         => 'paid',
        ]);

        return redirect()
            ->route('appointments.my')
            ->with('success', 'Pembayaran berhasil (simulasi).');
    }

    // =========================
    //  USER: RIWAYAT APPOINTMENT
    // =========================
    public function myAppointments()
    {
        $appointments = Appointment::with('doctor')
            ->where('user_id', Auth::id())
            ->orderByDesc('schedule_date')
            ->orderByDesc('schedule_time')
            ->get();

        return view('appointments.my', compact('appointments'));
    }

    // =========================
    //  ADMIN: LIHAT SEMUA APPOINTMENT
    // =========================
    public function adminIndex()
    {
        $appointments = Appointment::with(['doctor', 'user'])
            ->orderByDesc('schedule_date')
            ->orderByDesc('schedule_time')
            ->get();

        return view('admin.appointments.index', compact('appointments'));
    }

    public function adminUpdateStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,completed,cancelled',
        ]);

        $appointment->update(['status' => $request->status]);

        return back()->with('success', 'Status janji temu diperbarui.');
    }

    private function authorizeAppointment(Appointment $appointment)
    {
        if ($appointment->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
