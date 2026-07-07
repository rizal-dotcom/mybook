<?php

namespace App\Core\Http;

use App\Http\Controllers\Controller;

abstract class BaseController extends Controller
{
    protected function success(string $message = 'Success', $data = null)
    {
        return [
            'success' => true,
            'message' => $message,
            'data' => $data,
        ];
    }

    protected function error(string $message = 'Error')
    {
        return [
            'success' => false,
            'message' => $message,
        ];
    }
}