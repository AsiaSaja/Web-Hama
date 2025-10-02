<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MqttController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mqtt', [MqttController::class, 'index']);

Route::get('/admin', function () {
    return view('admin.dashboard');
});

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

Route::get('/admin/profile', function () {
    return view('admin.profile');
});

Route::get('/admin/tables', function () {
    return view('admin.tables');
});