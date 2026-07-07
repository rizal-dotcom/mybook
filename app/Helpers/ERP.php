<?php

namespace App\Helpers;

class ERP
{
    public static function name(): string
    {
        return config('erp.name');
    }

    public static function version(): string
    {
        return config('erp.version');
    }

    public static function currency(): string
    {
        return config('erp.currency');
    }
}