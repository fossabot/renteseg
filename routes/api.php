<?php

use App\Http\Controllers\EntelApiController;
use App\Http\Controllers\FormatoDiecinueveController;
use App\Http\Controllers\FormatoTresContoller;
use App\Http\Controllers\TestBloqueoController;
use App\Http\Controllers\FormatoDiecisieteController;
use App\Http\Controllers\FormatoDiezController;
use App\Http\Controllers\FormatoDoceController;
use App\Http\Controllers\FormatoOchoController;
use App\Http\Controllers\FormatoOnceController;
use App\Http\Controllers\FormatoUnoController;
use App\Http\Controllers\RentesegApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\test_api;
use App\Models\RentesegApi;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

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

// APIS A SER CONSULTADAS POR RENTESEG //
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
    return response()->json([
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
    return response()->json([
        "fechaMensaje" => "20221027101251",
        "codigoMensaje" => "102",
        "idProceso" => "8784884848"
    ],200);
})->middleware('cliente');

#Formato 17
Route::post('/daily/validation', [FormatoDiecisieteController::class, 'create'])->middleware('cliente');

// FIN APIS A SER CONSULTADAS POR RENTESEG //

Route::prefix('/formato3')->group(function(){
    Route::post('/data',[FormatoTresContoller::class,'data']);
    Route::post('/create',[FormatoTresContoller::class,'store']);
    Route::post('/create/errorvalidate',[FormatoTresContoller::class,'error_validate']);
});
Route::prefix('/formato19')->group(function(){
    Route::post('/data',[FormatoDiecinueveController::class,'data']);
    Route::post('/create',[FormatoDiecinueveController::class,'store']);
});

Route::post('/imei/block/unblock',[TestBloqueoController::class,'block_unblock']);
Route::post('/imei/effectivedate',[TestBloqueoController::class,'effectivedate']);

Route::post('/rentesegGetToken', [RentesegApiController::class, 'getToken']);
Route::get('/rentesegGetSequence', [RentesegApiController::class, 'rentesegSecuencia']);
Route::post('/rentesegGetEffectiveDate', [test_api::class, 'getEffectiveDate']);
Route::post('/rentesegGetBlockUnblock', [test_api::class, 'blockunblok']);
Route::post('/rentesegGetLine', [test_api::class, 'getLine']);

Route::post('test_controller',[test_api::class,'test']);

Route::get('/formatoF1',[FormatoUnoController::class, 'index']);
Route::get('/formatoF11',[FormatoOnceController::class, 'index']);

/* bloqueo  renteseg */
route::post('/renteseg/block/unblock',[RentesegApiController::class,'block_unblock']);
/* bloqueo  renteseg */

#Formato 8
route::get('/formatoF8',[FormatoOchoController::class,'store']);

#Formato 12
route::get('/formatoF12',[FormatoDoceController::class,'store']);


Route::get('/mensajetxt/{telefono}/{mensaje}', function($tele,$conte){

    $mensaje=RentesegApi::generateFtpOperator($tele,$conte);
});



Route::get('/rentesegGetSequencetest', [RentesegApiController::class, 'rentesegSecuenciatest']);
Route::get('/pruebaF10', function()
{
    $formatoDiez = new FormatoDiezController();
    $request = new Request();

    $date = Carbon::parse(date('Ymd'));
    $dateYesterday = $date->format('Ymd');
    $datemonth = $date->format('Ym');
    $fechaMenosUnMes = $date->subMonth();
    $fechab=$fechaMenosUnMes->format('Ym');

    if (!Storage::disk('public')->exists($dateYesterday)) {
        Storage::disk('public')->makeDirectory($dateYesterday);
    }

    $request->merge(['fecha'=>$dateYesterday]);
    $request->merge(['fechad'=>$datemonth]);
    $request->merge(['fechab'=>$fechab]);

    $formatoDiez->generarData($request);
});
