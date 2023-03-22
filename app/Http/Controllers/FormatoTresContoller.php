<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormatotresRequeste;
use App\Models\formatocuatro;
use App\Models\formatotres;
use App\Models\RentesegApi;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Validator;
use PharIo\Manifest\RequiresElement;
use stdClass;

class FormatoTresContoller extends Controller
{

public function data(){

    $data_db=formatotres::get();
    $data_res=array();
    foreach ($data_db as $key => $value) {

        $fila=new stdClass(); //creamos el objeto para enviar la data
        $fila->fechaMensaje=$value->fec_hor_men;
        $fila->codigoMensaje=$value->codigo_mensaje;
        $fila->idProceso=$value->num_secuencial_renteseg;
        $fila->numServicio=$value->num_servicio;
        $fila->imsi=$value->imsi;
        $fila->imei=$value->imei;
        $fila->medioReporte=$value->medio_reporte;
        $fila->numServicioReporte=$value->num_servicio_reporta;
        $fila->fuenteReporte=$value->fuente_reporte;
        $fila->motivoReporte=$value->motivo_reporte;
        $fila->codigoReporte=$value->codigo_reporte;
        $fila->fechaReporte=$value->fec_hor_rep;
        $fila->nombreUsuario=$value->nombres_usuario;
        $fila->apellidoPaternoUsuario=$value->apepaterno_usuario;
        $fila->apellidoMaternoUsuario=$value->apematerno_usuario;
        $fila->tipoDocumento=$value->tipo_doc_legal;
        $fila->numeroDocumento=$value->numdocumento;
        //agregamos el objeo al array
        array_push($data_res, $fila);
    }
    return $data_res;

}

public static function store(Request $request){
<<<<<<< HEAD

    $validator = Validator::make($request->all(),[
        /* 'fec_hor_men'=>'required|digits:14|string', */
        'codigo_mensaje'=>'required|digits:3',
        /*   'num_secuencial_renteseg'=>'required', */
        'num_servicio' => 'required|digits:9|numeric',
        'imsi' => 'required|digits:15|numeric',
        'imei' => 'required|digits:15|numeric',
        'medio_reporte' => 'required|digits:1|numeric|min:1|max:4',
        'num_servicio_reporta' => 'required_if:medio_reporte,1|nullable|digits:9|numeric',
        'fuente_reporte' => 'required|digits:1|numeric|min:1|max:4',
        'motivo_reporte' => 'required|string|max:1',
        'codigo_reporte' => 'required_if:motivo_reporte,"S","P","F"|nullable|alpha_num|size:20',
        'fec_hor_rep' => 'required|digits:14|string',
        'nombres_usuario' => 'required|string|max:60',
        'apepaterno_usuario' => 'required|string|max:40',
        'apematerno_usuario' => 'required|string|max:40',
        'tipo_doc_legal' => 'required|digits:1|numeric|min:1|max:5',
        'numdocumento' => 'required|numeric|digits_between:1,20',
    ]);

    if ($validator->fails())
    {
            $request->merge(['subsana' => "S"]);
            $formatotres=formatotres::create($request->all());
=======
    Log::debug('empezando validacion del formato 3');
        $validator = Validator::make($request->all(),[
            /* 'fec_hor_men'=>'required|digits:14|string', */
            'codigo_mensaje'=>'required|digits:3',
            /*   'num_secuencial_renteseg'=>'required', */
            'num_servicio' => 'required|digits:9|numeric',
            'imsi' => 'required|digits:15|numeric',
            'imei' => 'required|digits:15|numeric',
            'medio_reporte' => 'required|digits:1|numeric|min:1|max:4',
            'num_servicio_reporta' => 'required_if:medio_reporte,1|nullable|digits:9|numeric',
            'fuente_reporte' => 'required|digits:1|numeric|min:1|max:4',
            'motivo_reporte' => 'required|string|max:1',
            'codigo_reporte' => 'required_if:motivo_reporte,"S","P","F"|nullable|alpha_num|size:20',
            'fec_hor_rep' => 'required|digits:14|string',
            'nombres_usuario' => 'required|string|max:60',
            'apepaterno_usuario' => 'required|string|max:40',
            'apematerno_usuario' => 'required|string|max:40',
            'tipo_doc_legal' => 'required|digits:1|numeric|min:1|max:5',
            'numdocumento' => 'required|numeric|digits_between:1,20',
        ]);

        if ($validator->fails())
        {
            Log::debug('fallo en la validacion del formulario 3 se guarda con subsana S ');
                $request->merge(['subsana' => "S"]);
                $formatotres=formatotres::create($request->all());
>>>>>>> 0a2446c2a85907c2b70492925b72598c11f3342b

            return $formatotres?false:false;
            /* $errors = json_decode($validator->errors());
            return json_encode(["error" => $errors]); */
    }

<<<<<<< HEAD


    /* $rpt=json_decode('{"response":"{\"idProceso\":\"26202302180000000210\",\"fechaMensaje\":\"20230218101455\"}","httpcode":200}');
    $sequenciaR=json_decode($rpt->response); */
=======
        /* $rpt=json_decode('{"response":"{\"idProceso\":\"26202302180000000210\",\"fechaMensaje\":\"20230218101455\"}","httpcode":200}');
        $sequenciaR=json_decode($rpt->response); */
        /* dd($sequenciaR); */
    Log::debug('Paso validacion del formato 3 procedemos con las transacciones');
>>>>>>> 0a2446c2a85907c2b70492925b72598c11f3342b

    DB::beginTransaction();
    $token=RentesegApi::getToken();//obtenemos token de renteseg
    $sequenciaR=json_decode(RentesegApi::getSecuencia($token["token"])["response"]);//llamamos a la api para obtener la fecha del proceso y el id de proceso
    $request->merge(['fec_hor_men' => $sequenciaR->fechaMensaje]);
    $request->merge(['num_secuencial_renteseg' => $sequenciaR->idProceso]);
    $request->merge(['subsana' => "N"]); // agregamos al post las varibles faltantes para hacer el guardado
    /* usamos el metro create para hacer el insert en la tabla */
    $formatotres=formatotres::create($request->all());

    if($formatotres){
        // $response=RentesegApi::getUnblock($token["token"],$formatotres);//hacemos el envio a renteseg
        $response=['response' =>json_decode("{\"codigoMensaje\":\"103\",\"fechaMensaje\":\"$sequenciaR->fechaMensaje\",\"imei\":\"$formatotres->imei\",\"accionImei\":\"B\",\"accionServicio\":\"SSP\",\"idProceso\":\"545488841484\"}"), 'httpcode' => 200];
        if($response['httpcode'] ==500){
        DB::rollBack();
            return  json_encode([
                "error" => 1,
                "mensaje" => "NO esta funcionando la api de renteseg",
            ]);
        }


        
        $accimei='';
        $accservi='';
        $imeid='';
        $cod_err='';
        $cod="correcto";

        if(property_exists($response['response'],'imei')){
           $imeid=$response['response']->imei;
        }
        if(property_exists($response['response'],'accionImei')){
            $accimei=$response['response']->accionImei;
         }
         if(property_exists($response['response'],'accionServicio')){
            $accservi=$response['response']->accionServicio;
         }
         if(property_exists($response['response'],'codigoRechazo')){
            $cod_err=$response['response']->codigoRechazo;
            $cod=$response['response']->codigoRechazo;
         }

        $formatocuatro=formatocuatro::create([
            'fec_hor_men'=>$response['response']->fechaMensaje,
            'codigo_mensaje'=>$response['response']->codigoMensaje,
            'num_secuencial_renteseg'=>$response['response']->idProceso,
            'imei'=>$imeid,
            'acc_rea_imei'=>$accimei,
            'acc_rea_ser'=>$accservi,
            'codigo_error'=>$cod_err,
        ]);
        DB::commit();
        return $formatocuatro?json_encode([
            "codigo" => 1,
            "mensaje" => "success",
        ]):json_encode([
            "codigo" => 0,
            "mensaje" => "error",
        ]);
    }

}



function error_validate(Request $request){
    //agregamos un valor al request
    $request->merge(['subsana' => "S"]);
    /*   dd($request->all()); */
    /* usamos el metro create para hacer el insert en la tabla  */
       $formatotres=formatotres::create($request->all());

       return $formatotres?false:false;
}



}

