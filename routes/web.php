<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {

    require __DIR__.'/dashboard.php';
    require __DIR__.'/sales.php';
    require __DIR__.'/purchase.php';
    require __DIR__.'/inventory.php';
    require __DIR__.'/accounting.php';
    require __DIR__.'/cashbank.php';
    require __DIR__.'/production.php';
    require __DIR__.'/asset.php';
    require __DIR__.'/project.php';
    require __DIR__.'/crm.php';
    require __DIR__.'/tax.php';
    require __DIR__.'/report.php';
    require __DIR__.'/setting.php';

});

Route::redirect('/', '/dashboard');