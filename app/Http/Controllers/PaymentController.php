<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;

class PaymentController extends Controller
{
    public function callback(Request $request)
    {
        $notif = $request->all();

        $orderId = $notif['order_id'];
        $status  = $notif['transaction_status'];

        // Ambil ID appointment dari order_id
        // Format: ORDER-timestamp-appointmentID
        $parts = explode('-', $orderId);
        $appointmentId = end($parts);

        $appointment = Appointment::find($appointmentId);

        if (!$appointment) {
            return response()->json(['error' => 'Appointment not found'], 404);
        }

        if ($status == 'settlement') {
            $appointment->update([
                'payment_status' => 'paid',
                'status'         => 'paid',
            ]);
        }

        return response()->json(['success' => true]);
    }
}
