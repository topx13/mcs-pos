<?php

namespace App\Libraries;

use App\Models\ActivityLogModel;
use Throwable;

class ActivityLogger
{
    /**
     * Catat aktivitas pengguna yang sedang login.
     * Contoh: service('activityLogger')->log('servis.dibuat', 'Membuat MCS-SRV-0010');
     */
    public function log(string $activity, ?string $description = null): bool
    {
        try {
            $user = service('auth')->user();
            $request = service('request');

            $userId = null;
            $username = 'Guest';

            if ($user !== null) {
                $userId = isset($user->id) ? (int) $user->id : null;
                $username = isset($user->username) ? (string) $user->username : 'User';
            }

            $agent = $request->getUserAgent();

            return (new ActivityLogModel())->insert([
                'user_id'     => $userId,
                'username'    => $username,
                'activity'    => $activity,
                'description' => $description,
                'ip_address'  => $request->getIPAddress(),
                'user_agent'  => $agent ? $agent->getAgentString() : null,
                'created_at'  => date('Y-m-d H:i:s'),
            ]) !== false;
        } catch (Throwable $e) {
            // Logging tidak boleh menggagalkan proses utama aplikasi.
            log_message('error', 'ActivityLogger gagal: {message}', [
                'message' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
