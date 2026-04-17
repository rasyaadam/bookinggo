<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PembayaranController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Rute callback Midtrans (Webhook)
// Rute ini harus bisa diakses secara publik oleh server Midtrans.
Route::post('/payment/callback', [\App\Http\Controllers\MidtransController::class, 'notification'])->name('midtrans.callback');

// Tambahkan rute GET agar jika diakses via browser tidak muncul error 405 Method Not Allowed
Route::get('/payment/callback', function() {
    return response()->json([
        'message' => 'Endpoint ini hanya menerima metode POST dari Midtrans (Webhook).',
        'status' => 'active'
    ]);
});
