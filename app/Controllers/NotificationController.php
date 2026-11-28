<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\NotificationModel;

class NotificationController extends BaseController
{
    /**
     * Mengambil notifikasi terbaru milik pengguna login.
     */
    public function latest()
    {
        $user = auth()->user();

        if (!$user) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON(['success' => false, 'message' => 'Belum login.']);
        }

        $model = new NotificationModel();

        $notifications = $model
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->find();

        return $this->response->setJSON([
            'success' => true,
            'data' => $notifications,
        ]);
    }

    /**
     * Menghitung notifikasi yang belum dibaca.
     */
    public function unreadCount()
    {
        $user = auth()->user();

        if (!$user) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON(['success' => false, 'count' => 0]);
        }

        $count = (new NotificationModel())
            ->where('user_id', $user->id)
            ->where('is_read', 0)
            ->countAllResults();

        return $this->response->setJSON([
            'success' => true,
            'count' => $count,
        ]);
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function markRead($id)
    {
        $user = auth()->user();

        if (!$user) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON(['success' => false, 'message' => 'Belum login.']);
        }

        $db = \Config\Database::connect();

        $updated = $db->table('notifications')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->update([
                'is_read' => 1,
                'read_at' => date('Y-m-d H:i:s'),
            ]);

        return $this->response->setJSON([
            'success' => (bool) $updated,
            'message' => $updated
                ? 'Notifikasi ditandai sudah dibaca.'
                : 'Notifikasi tidak ditemukan atau gagal diperbarui.',
        ]);
    }

    /**
     * Menandai seluruh notifikasi pengguna sebagai sudah dibaca.
     */
    public function markAllRead()
    {
        $user = auth()->user();

        if (!$user) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON(['success' => false, 'message' => 'Belum login.']);
        }

        $db = \Config\Database::connect();

        $updated = $db->table('notifications')
            ->where('user_id', $user->id)
            ->where('is_read', 0)
            ->update([
                'is_read' => 1,
                'read_at' => date('Y-m-d H:i:s'),
            ]);

        return $this->response->setJSON([
            'success' => (bool) $updated,
            'message' => 'Notifikasi berhasil diperbarui.',
        ]);
    }
}
