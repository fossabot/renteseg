<?php

use App\Http\Controllers\EntelApiController;
use App\Http\Controllers\FormatoDiecinueveController;
use App\Http\Controllers\FormatoTresContoller;
use App\Http\Controllers\TestBloqueoController;
use App\Http\Controllers\Formato17;
use App\Http\Controllers\RentesegApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\test_api;
use App\Models\RentesegApi;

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
})->middleware('cliente');

Route::get('/auth/realms/renteseg/protocol/openid-connect/token', function()
{
    return json_encode([
        "fechaMensaje" => "20221027101251",
        "codigoMensaje" => "102",
        "idProceso" => "8784884848"
    ]);
})->middleware('cliente');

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

})->middleware('cliente');

Route::post('/imei/authorization/report', function()
{
    return json_encode([
        "fechaMensaje" => "20221027101251",
        "codigoMensaje" => "102",
        "idProceso" => "8784884848"
    ]);
})->middleware('cliente');

Route::post('/daily/validation', function(){
    return json_encode([
        "fechaMensaje" => "20221027101251",
        "codigoMensaje" => "102",
        "idProceso" => "8784884848",
        "respuesta" => "01"
    ]);
})->middleware('cliente');

Route::prefix('/formato3')->group(function(){
    Route::post('/data',[FormatoTresContoller::class,'data']);
    Route::post('/create',[FormatoTresContoller::class,'store']);
    Route::post('/create/errorvalidate',[FormatoTresContoller::class,'error_validate']);
});
Route::prefix('/formato19')->group(function(){
    Route::post('/data',[FormatoDiecinueveController::class,'data']);
    Route::post('/create',[FormatoDiecinueveController::class,'store']);
});


Route::post('/v1/imei/block/unblock',[TestBloqueoController::class,'block_unblock']);
Route::post('/v1/imei/effectivedate',[TestBloqueoController::class,'effectivedate']);

Route::post('/formato_17', [Formato17::class, 'formato17']);
Route::post('/imei/block/unblock',[TestBloqueoController::class,'block_unblock']);
Route::post('/imei/effectivedate',[TestBloqueoController::class,'effectivedate']);

Route::post('/rentesegGetToken', [RentesegApiController::class, 'getToken']);
Route::get('/rentesegGetSequence', [RentesegApiController::class, 'rentesegSecuencia']);
Route::post('/rentesegGetEffectiveDate', [RentesegApiController::class, 'rentesegEffectiveDate']);
Route::post('/rentesegGetUnblock', [RentesegApiController::class, 'rentesegUnblock']);
Route::post('/rentesegGetLine', [RentesegApiController::class, 'rentesegLine']);

Route::post('test_controller',[test_api::class,'test']);

/* bloqueo  renteseg */

route::post('/renteseg/block/unblock',[RentesegApiController::class,'block_unblock']);

/* bloqueo  renteseg */
///////////////Api ENTERL////////////

Route::get('/entel/creartoken',EntelApiController::class,'CrearToken');
Route::get('/entel/refreshtoken',EntelApiController::class,'RefreshToken');
///////////////Api ENTERL////////////





