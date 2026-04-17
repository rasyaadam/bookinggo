<?php

namespace App\Http\View\Composers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationComposer
{
    /**
     * Bind data to the view.
     *
     * @return void
     */
    public function compose(View $view)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $notifications = $user->unreadNotifications;
            $notification_count = $notifications->count();

            $view->with(compact('notifications', 'notification_count'));
        }
    }
}
