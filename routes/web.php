<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use App\Http\Controllers\test_api;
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

Route::get('/', function()
{
    phpinfo();
});

Route::get('/login', function () {

    return json_encode([
        "respuesta" => "No autorizado",

    ]);
})->name('login');

Route::post('/login2', function () {

    return json_encode([
        "respuesta" => "No autorizado",

    ]);
})->name('login2');

Route::get('/v2/imei/authorization/report/user', function()
{
    return json_encode(['status', 'message' => 'hola mundo']);
});
