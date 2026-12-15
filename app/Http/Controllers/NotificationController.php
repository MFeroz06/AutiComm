<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\ParentGuardian;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    private function getParentId(): int
    {
        if (Auth::check()) {
            $parent = ParentGuardian::where('user_id', Auth::id())->first();
            if ($parent) {
                return (int) $parent->user_id;
            }
        }

        return (int) (ParentGuardian::value('user_id') ?? 1);
    }

    // GET /notifications -> Unified Notification Inbox
    public function index()
    {
        $parentID = $this->getParentId();

        $notifications = Notification::with(['emergencyAlert', 'screening'])
            ->where('parent_id', $parentID)
            ->orderByDesc('created_datetime')
            ->get();

        $unreadCount = $notifications->where('is_read', false)->count();

        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    // POST /notifications/{notificationID}/read -> Mark single notification read
    public function markAsRead(int $notificationID)
    {
        $notification = Notification::findOrFail($notificationID);
        $notification->update(['is_read' => true]);

        return back()->with('success', 'Notification marked as read.');
    }

    // POST /notifications/read-all -> Mark all notifications read
    public function markAllAsRead()
    {
        $parentID = $this->getParentId();
        Notification::where('parent_id', $parentID)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }
}