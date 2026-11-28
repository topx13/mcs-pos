<?php

namespace App\Controllers;

use App\Models\NotificationModel;
use CodeIgniter\HTTP\ResponseInterface;

class Notifications extends BaseController
{
    /**
     * Mengambil notifikasi terbaru milik pengguna yang sedang login.
     * GET /notifications/latest
     */
    public function latest(): ResponseInterface
    {
        $userId = (int) auth()->id();

        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Sesi login tidak valid.',
            ]);
        }

        $model = new NotificationModel();

        $items = $model
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll(10);

        $unreadCount = $model
            ->where('user_id', $userId)
            ->where('is_read', 0)
            ->countAllResults();

        return $this->response->setJSON([
            'success' => true,
            'unread_count' => $unreadCount,
            'notifications' => $items,
        ]);
    }

    /**
     * Mengambil jumlah notifikasi belum dibaca.
     * GET /notifications/unread-count
     */
    public function unreadCount(): ResponseInterface
    {
        $userId = (int) auth()->id();

        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'count' => 0,
            ]);
        }

        $count = (new NotificationModel())
            ->where('user_id', $userId)
            ->where('is_read', 0)
            ->countAllResults();

        return $this->response->setJSON([
            'success' => true,
            'count' => $count,
        ]);
    }

    /**
     * Menandai satu notifikasi sebagai dibaca.
     * POST /notifications/{id}/read
     */
    public function markRead(int $id): ResponseInterface
    {
        $userId = (int) auth()->id();

        if ($userId <= 0 || $id <= 0) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Permintaan tidak valid.',
            ]);
        }

        $model = new NotificationModel();

        // Kepemilikan selalu dibatasi berdasarkan user yang sedang login.
        $notification = $model
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$notification) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Notifikasi tidak ditemukan.',
            ]);
        }

        if ((int) $notification['is_read'] === 0) {
            $model->update($id, [
                'is_read' => 1,
                'read_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Notifikasi ditandai sudah dibaca.',
        ]);
    }

    /**
     * Menandai seluruh notifikasi milik pengguna sebagai dibaca.
     * POST /notifications/read-all
     */
    public function markAllRead(): ResponseInterface
    {
        $userId = (int) auth()->id();

        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Sesi login tidak valid.',
            ]);
        }

        (new NotificationModel())
            ->where('user_id', $userId)
            ->where('is_read', 0)
            ->set([
                'is_read' => 1,
                'read_at' => date('Y-m-d H:i:s'),
            ])
            ->update();

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Semua notifikasi sudah ditandai dibaca.',
        ]);
    }
}
