<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications()->paginate(15);
        return view('notifications.index', compact('notifications'));
    }

    public function getUnreadJson()
    {
        // On récupère les 5 dernières (lues ou non) pour ne pas avoir un menu vide
        // mais on renvoie le vrai compte des NON LUES pour le badge
        $notifications = auth()->user()->notifications()->latest()->take(5)->get();
        
        $data = $notifications->map(function ($notif) {
            return [
                'id' => $notif->id,
                'message' => $notif->data['message'] ?? '',
                'url' => $notif->data['url'] ?? '#',
                'time' => $notif->created_at->diffForHumans(),
                'is_read' => $notif->read_at !== null,
            ];
        });

        return response()->json([
            'count' => auth()->user()->unreadNotifications->count(),
            'notifications' => $data
        ]);
    }

    public function markAllAsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Notification supprimée.');
    }
}
