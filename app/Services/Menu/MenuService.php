<?php

namespace App\Services\Menu;

class MenuService
{
    public function all(): array
    {
        return config('menu');
    }
}