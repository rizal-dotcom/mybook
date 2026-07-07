<?php

namespace App\Modules\Dashboard\Services;

class DashboardService
{
    public function statistics(): array
    {
        return [
            'sales'       => 0,
            'purchase'    => 0,
            'inventory'   => 0,
            'cash'        => 0,
            'receivable'  => 0,
            'payable'     => 0,
        ];
    }
}