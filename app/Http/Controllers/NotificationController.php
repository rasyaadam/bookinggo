<?php

namespace App\Http\Controllers;

use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display a listing of the user's notifications.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();
        $notifications = $user->notifications()->paginate(10); // Menampilkan notifikasi dengan paginasi

        return view('notifications.index', compact('notifications'));
    }

    public function markAllAsRead()
    {
        if (Auth::check()) {
            Auth::user()->unreadNotifications->markAsRead();
        }

        return back()->with('success', 'Semua notifikasi telah ditandai sebagai telah dibaca.');
    }

    public function destroy(DatabaseNotification $notification)
    {
        // Ensure the user is authorized to delete the notification
        if ($notification->notifiable_id === Auth::id()) {
            $notification->delete();

            return back()->with('success', 'Notifikasi telah dihapus.');
        }

        return back()->with('error', 'Anda tidak diizinkan untuk menghapus notifikasi ini.');
    }
}
