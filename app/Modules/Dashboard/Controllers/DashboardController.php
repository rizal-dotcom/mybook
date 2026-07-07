<?php

namespace App\Modules\Dashboard\Controllers;

use App\Core\Http\BaseController;
use App\Modules\Dashboard\Services\DashboardService;

class DashboardController extends BaseController
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    public function index()
    {
        return view('dashboard.index', [
            'statistics' => $this->dashboardService->statistics(),
        ]);
    }
}