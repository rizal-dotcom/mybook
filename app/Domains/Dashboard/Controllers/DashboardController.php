<?php

namespace App\Domains\Dashboard\Controllers;

use App\Core\Http\BaseController;
use App\Domains\Dashboard\Services\DashboardService;

class DashboardController extends BaseController
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    public function index()
    {
        $statistics = $this->dashboardService->statistics();

        return view('dashboard.index', compact('statistics'));
    }
}