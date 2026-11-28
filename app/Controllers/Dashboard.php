<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $activityLogger = new \App\Libraries\ActivityLogger();

        $activityLogger->log(
            'dashboard.dibuka',
            'Membuka halaman Dashboard'
        );        
        $data = [
            'title' => 'Dashboard MCS POS',
        ];

        return view('dashboard/index', $data);
    }
}
