<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    private function getParentId(): int
    {
        if (Auth::check() && class_exists(\App\Models\ParentGuardian::class)) {
            $parent = \App\Models\ParentGuardian::where('userID', Auth::id())->first();
            if ($parent) {
                return $parent->parentID;
            }
        }
        return 1;
    }

    // GET /notifications -> Unified Notification Inbox
    public function index()
    {
        $parentID = $this->getParentId();

        $notifications = Notification::with(['emergencyAlert', 'screening'])
            ->where('parentID', $parentID)
            ->orderByDesc('createdDateTime')
            ->get();

        $unreadCount = $notifications->where('isRead', false)->count();

        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    // POST /notifications/{notificationID}/read -> Mark single notification read
    public function markAsRead(int $notificationID)
    {
        $notification = Notification::findOrFail($notificationID);
        $notification->update(['isRead' => true]);

        return back()->with('success', 'Notification marked as read.');
    }

    // POST /notifications/read-all -> Mark all notifications read
    public function markAllAsRead()
    {
        $parentID = $this->getParentId();
        Notification::where('parentID', $parentID)
            ->where('isRead', false)
            ->update(['isRead' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }
}