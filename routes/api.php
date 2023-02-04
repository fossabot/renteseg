<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/auth/realms/renteseg/protocol/openid-connect/token', function()
{
    return json_encode([
        "fechaMensaje" => "20221027101251",
        "codigoMensaje" => "102",
        "idProceso" => "8784884848"
    ]);
});

Route::post('/imei/authorization/report/user', function()
{
    return json_encode([
            'fechaMensaje' => '20221027101251',
            'codigoMensaje' => '101',
            "idProceso" => "545488841484",
            "numServicio" => "985623698",
            "imsi" => "498815265402728",
            "imei" => "498815265402728",
            "medioReporte" => "1",
            "fuenteReporte" => "2",
            "motivoReporte" => "P",
            "fechaReporte" => "20221027101251",
            "nombreUsuario" => "Carlos",
            "apellidoPaternoUsuario" => "Borja",
            "apellidoMaternoUsuario" => "Grado",
            "tipoDocumento" => "1",
            "numeroDocumento" => "534652504"
        ]);
});

Route::post('/imei/authorization/report', function()
{
    return json_encode([
        "fechaMensaje" => "20221027101251",
        "codigoMensaje" => "102",
        "idProceso" => "8784884848"
    ]);
});

Route::post('/daily/validation', function(){
    return json_encode([
        "fechaMensaje" => "20221027101251",
        "codigoMensaje" => "102",
        "idProceso" => "8784884848",
        "respuesta" => "01"
    ]);
});