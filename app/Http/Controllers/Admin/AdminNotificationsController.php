<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class AdminNotificationsController extends Controller
{
    protected $data = [];
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->data['title'] = 'Notifications';

        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $this->data['notifications'] = $this->notificationService->getNotifications();
        return view('admin.db_notifications', $this->data);
    }

    public function markAsRead(Request $request)
    {
        $success = $this->notificationService->markAsRead($request->notification_id);
        return response()->json(['success' => $success]);
    }

    public function markAllAsRead()
    {
        $this->notificationService->markAllAsRead();
        return response()->json(['success' => true]);
    }

    public function deleteAll()
    {
        $this->notificationService->deleteAllNotifications();
        return response()->json(['success' => true]);
    }
}
