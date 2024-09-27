<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use App\Http\Controllers\CrearHashController;
use App\Http\Controllers\FormatoOnceController;
use App\Http\Controllers\ImeiDuplicadosController;
use App\Http\Controllers\SftpRentesegController;
use App\Http\Controllers\test_api;
use App\Jobs\FormatoDiecinueveJob;
use App\Models\FormatoOnce;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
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


/*     $request=['title' => 'test'];
    Http::withBody(
       $request
    )->post('https://jsonplaceholder.typicode.com/posts/');
 */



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

// Route::get('/v2/imei/authorization/report/user', function()
// {
//     return json_encode(['status', 'message' => 'hola mundo']);
// });


//esta ruta no se debe descomentar por que crearia nuevas claves publicas y privdas y se perderia la validacion de renteseg
Route::get('/crear/key',[CrearHashController::class,'crear']);

Route::get('/crear/hash/{fecha}',[CrearHashController::class,'hash_sig']);

Route::get('/desencriptar/{fecha}/{sign}/{original}',[CrearHashController::class,'hash_sig_des']);

Route::get('/hashcompres/{fecha}',[CrearHashController::class,'hash_sig_gz']);


Route::get('/sftp/renteseg',[SftpRentesegController::class,'index']);
Route::get('/sub/vin',[FormatoOnceController::class,'crearsub']);
route::get('imei/duplicado',[ImeiDuplicadosController::class,'obtenersospechosos']);
route::get('imei/valida',[ImeiDuplicadosController::class,'validar_sospechosos_fecha']);
route::get('imei/creararc',[ImeiDuplicadosController::class,'crear_duplicados']);



route::get('queue',function(Request $request){
    // dd($request->all());
    $mtb=$request->accion=="D"?'DIR':'BSP';
    if($request->accionServicio=="RSP"){
        $mts='RTV';
    }else if($request->accionServicio=="SSP"){
        $mts='SSP';
    }else{
        $mts='';
    }
    //valiudar si solo es suspencion o reactivacion / bloq o des
    $request->merge(['numServicio' => '','motivo_blo_des_equi'=>$mtb,'motsupension_reactservicio'=>$mts]);
    FormatoDiecinueveJob::dispatch($request->all());

    return $request;
});
