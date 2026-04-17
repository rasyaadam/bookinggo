<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;

class PaymentController extends Controller
{
    public function index()
    {
        $pembayarans = Pembayaran::with(['booking.user', 'booking.lapangan'])->latest()->paginate(10);

        return view('admin.pembayaran.index', compact('pembayarans'));
    }
}
