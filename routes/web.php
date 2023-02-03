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

Route::get('/3', function () {
    return view('welcome');
});

Route::get('/2', function () {
    echo "asdasd";
});

Route::get('/v2/imei/authorization/report/user', function()
{
    return json_encode(['status', 'message' => 'hola mundo']);
});