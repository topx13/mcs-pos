<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;

class ActivityLog extends BaseController
{
    public function index()
    {
        $model = new ActivityLogModel();

        $keyword  = trim((string) $this->request->getGet('q'));
        $username = trim((string) $this->request->getGet('username'));
        $activity = trim((string) $this->request->getGet('activity'));
        $dateFrom = trim((string) $this->request->getGet('date_from'));
        $dateTo   = trim((string) $this->request->getGet('date_to'));

        // Statistik ringkas hari ini, tidak terpengaruh filter tabel.
        $todayStart = date('Y-m-d') . ' 00:00:00';
        $todayEnd   = date('Y-m-d') . ' 23:59:59';

        $totalToday = (new ActivityLogModel())
            ->where('created_at >=', $todayStart)
            ->where('created_at <=', $todayEnd)
            ->countAllResults();

        $activeUsersToday = (new ActivityLogModel())
            ->select('COUNT(DISTINCT username) AS total', false)
            ->where('created_at >=', $todayStart)
            ->where('created_at <=', $todayEnd)
            ->get()
            ->getRowArray()['total'] ?? 0;

        $serviceActivitiesToday = (new ActivityLogModel())
            ->like('activity', 'servis.')
            ->where('created_at >=', $todayStart)
            ->where('created_at <=', $todayEnd)
            ->countAllResults();

        // Filter tabel.
        if ($keyword !== '') {
            $model->groupStart()
                ->like('username', $keyword)
                ->orLike('activity', $keyword)
                ->orLike('description', $keyword)
                ->orLike('ip_address', $keyword)
                ->groupEnd();
        }

        if ($username !== '') {
            $model->where('username', $username);
        }

        if ($activity !== '') {
            $model->where('activity', $activity);
        }

        if ($dateFrom !== '') {
            $model->where('created_at >=', $dateFrom . ' 00:00:00');
        }

        if ($dateTo !== '') {
            $model->where('created_at <=', $dateTo . ' 23:59:59');
        }

        $logs = $model->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->paginate(20);

        $usernames = (new ActivityLogModel())
            ->select('username')
            ->distinct()
            ->orderBy('username', 'ASC')
            ->findAll();

        $activities = (new ActivityLogModel())
            ->select('activity')
            ->distinct()
            ->orderBy('activity', 'ASC')
            ->findAll();

        return view('activity_log/index', [
            'title'                => 'Riwayat Aktivitas',
            'logs'                 => $logs,
            'pager'                => $model->pager,
            'keyword'              => $keyword,
            'username'             => $username,
            'activity'             => $activity,
            'dateFrom'             => $dateFrom,
            'dateTo'               => $dateTo,
            'usernames'            => $usernames,
            'activities'           => $activities,
            'totalToday'           => (int) $totalToday,
            'activeUsersToday'     => (int) $activeUsersToday,
            'serviceActivitiesToday' => (int) $serviceActivitiesToday,
        ]);
    }
}
