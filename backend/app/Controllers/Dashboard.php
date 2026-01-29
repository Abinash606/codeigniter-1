<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        return view('dashboard/index', [
            'totalUsers'     => 1240,
            'todayResponses' => 856,
            'activeClients'  => 12,
            'surveys' => [
                [
                    'title' => 'Global Software Usage',
                    'code' => 'SUR-2026-01',
                    'company' => 'TechGlobal Inc.',
                    'responses' => 750,
                    'target' => 1000,
                    'status' => 'active'
                ]
            ]
        ]);
    }
}
