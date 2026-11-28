<?php

namespace App\Libraries;

use App\Models\NotificationModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use Throwable;

class NotificationService
{
    /**
     * Kirim satu notifikasi kepada satu pengguna.
     *
     * @param int         $userId        ID pengguna penerima.
     * @param string      $title         Judul notifikasi.
     * @param string      $message       Isi notifikasi.
     * @param string      $type          info, success, warning, atau danger.
     * @param string|null $referenceType Contoh: servis, pembayaran, stok.
     * @param int|null    $referenceId   ID data yang terkait.
     * @param string|null $url           URL relatif tujuan notifikasi.
     */
    public function sendToUser(
        int $userId,
        string $title,
        string $message,
        string $type = 'info',
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $url = null
    ): bool {
        if ($userId <= 0 || trim($title) === '' || trim($message) === '') {
            return false;
        }

        try {
            return (new NotificationModel())->insert([
                'user_id'        => $userId,
                'title'          => trim($title),
                'message'        => trim($message),
                'type'           => $this->normalizeType($type),
                'reference_type' => $referenceType,
                'reference_id'   => $referenceId,
                'url'            => $this->normalizeUrl($url),
                'is_read'        => 0,
                'created_at'     => date('Y-m-d H:i:s'),
                'read_at'        => null,
            ]) !== false;
        } catch (Throwable $e) {
            log_message('error', 'Gagal mengirim notifikasi: {message}', [
                'message' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Kirim notifikasi yang sama kepada beberapa pengguna.
     * ID duplikat dan ID tidak valid akan diabaikan.
     *
     * @param array<int> $userIds
     */
    public function sendToUsers(
        array $userIds,
        string $title,
        string $message,
        string $type = 'info',
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $url = null
    ): int {
        $userIds = array_values(array_unique(array_filter(
            array_map('intval', $userIds),
            static fn (int $id): bool => $id > 0
        )));

        if ($userIds === [] || trim($title) === '' || trim($message) === '') {
            return 0;
        }

        $now = date('Y-m-d H:i:s');
        $rows = [];

        foreach ($userIds as $userId) {
            $rows[] = [
                'user_id'        => $userId,
                'title'          => trim($title),
                'message'        => trim($message),
                'type'           => $this->normalizeType($type),
                'reference_type' => $referenceType,
                'reference_id'   => $referenceId,
                'url'            => $this->normalizeUrl($url),
                'is_read'        => 0,
                'created_at'     => $now,
                'read_at'        => null,
            ];
        }

        try {
            $model = new NotificationModel();
            return $model->insertBatch($rows) ?: 0;
        } catch (Throwable $e) {
            log_message('error', 'Gagal mengirim notifikasi massal: {message}', [
                'message' => $e->getMessage(),
            ]);
            return 0;
        }
    }

    private function normalizeType(string $type): string
    {
        $allowed = ['info', 'success', 'warning', 'danger'];
        return in_array($type, $allowed, true) ? $type : 'info';
    }

    /**
     * Hanya izinkan URL relatif aplikasi agar data notifikasi
     * tidak dapat mengarahkan pengguna ke domain eksternal.
     */
    private function normalizeUrl(?string $url): ?string
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        $url = trim($url);

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return $url;
        }

        // Terima path relatif seperti servis/detail/12.
        if (
            ! str_contains($url, '://')
            && ! str_starts_with($url, '//')
            && ! str_contains($url, '\\')
        ) {
            return ltrim($url, '/');
        }

        return null;
    }
}
