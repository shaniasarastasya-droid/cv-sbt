<?php

namespace App\Controllers;

use App\Models\NotificationModel;

class Notifications extends BaseController
{
    public function index()
    {
        $notifModel = new NotificationModel();
        $userId = session()->get('user_id');
        $userType = session()->get('user_type');

        $notifications = $notifModel->findByRecipient($userId);
        $unreadCount = $notifModel->countUnread($userId);

        $data = [
            'title'         => 'Notifikasi',
            'pageTitle'     => 'Notifikasi',
            'activeMenu'    => 'notifications',
            'notifications' => $notifications,
            'unreadCount'   => $unreadCount,
        ];

        if ($userType === 'admin') {
            return view('admin/notifications', $data);
        }

        return view('notifications/index', $data);
    }

    public function markRead(int $id)
    {
        $notifModel = new NotificationModel();
        $notif = $notifModel->find($id);

        if (!$notif || $notif->recipient_id !== session()->get('user_id')) {
            return redirect()->back()->with('error', 'Notifikasi tidak ditemukan.');
        }

        $notifModel->markAsRead($id);

        if ($notif->link) {
            return redirect()->to($notif->link);
        }

        return redirect()->to('/notifications');
    }

    public function markAllRead()
    {
        $notifModel = new NotificationModel();
        $notifModel->markAllAsRead(session()->get('user_id'));

        return redirect()->to('/notifications')->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function unreadCount()
    {
        $notifModel = new NotificationModel();
        $count = $notifModel->countUnread(session()->get('user_id'));

        return $this->response->setJSON(['count' => $count]);
    }
}
