<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session; // Untuk menyimpan booking_id sementara

class PaymentSimulationController extends Controller
{
    public function show(Request $request, string $methodCode)
    {
        $paymentMethod = PaymentMethod::where('code', $methodCode)->where('is_active', true)->firstOrFail();
        $bookingId = $request->query('booking_id');
        $booking = Booking::with(['lapangan.owner', 'user'])->findOrFail($bookingId);

        // Store booking_id and payment_type in session to retrieve after simulation
        Session::put('simulated_booking_id', $booking->id);
        Session::put('simulated_payment_type', $request->query('payment_type', 'dp')); // Default ke 'dp'
        Session::put('simulated_payment_method_id', $paymentMethod->id);

        return view('payment.simulate', compact('paymentMethod', 'booking'));
    }
}
