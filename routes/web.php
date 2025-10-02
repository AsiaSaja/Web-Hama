<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MqttController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mqtt', [MqttController::class, 'index']);

Route::get('/admin', function () {
    return view('admin.dashboard');
});

Route::get('/admin/dashboard',[DashboardController::class, 'index']);

Route::get('/admin/profile', function () {
    return view('admin.profile');
});

Route::get('/admin/tables', function () {
    return view('admin.tables');
});