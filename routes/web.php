<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// 临时调试路由：访问 http://8.152.222.173/admin/debug-url 调式模式
Route::get('/debug-url', function () {
    return [
        'config_app_url' => config('app.url'),
        'generated_home' => url('/'),
        'generated_admin_login' => admin_url('auth/login'), // Owl-Admin 的生成方式
        'asset_url' => asset('vendor/test.js'),
        'request_root' => request()->root(),
        'request_full' => request()->fullUrl(),
    ];
});
