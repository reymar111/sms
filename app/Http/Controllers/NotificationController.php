<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class NotificationController extends Controller
{
    public function index()
    {
        return Inertia::render('Notifications/Index');
    }

    public function markAllRead(Request $request)
    {
        $request->user()->notifications()->update(['read_at' => now()]);

        return back();
    }

    public function markRead($id)
    {
        auth()->user()->notifications()->find($id)?->markAsRead();

        return back();
    }

    public function unreadCount()
    {
        return response()->json([
            'count' => auth()->user()->unreadNotifications()->count(),
        ]);
    }
}
