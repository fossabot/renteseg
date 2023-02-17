<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormatotresRequeste;
use App\Models\formatocuatro;
use App\Models\formatotres;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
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
public function store(FormatotresRequeste $request){


    /* usamos el metro create para hacer el insert en la tabla  */
    $request->merge(['subsana' => "N"]);
  /*   dd($request->all()); */
    $formatotres=formatotres::create($request->all());
   /*  return $formato?1:0; */

    if($formatotres){
        $response=$this->enviar_formato3($formatotres);
        $accimei='';
        $accservi='';
        $imeid='';
        $cod_err='';
        $cod="correcto";
      /*   dd($response); */
        if(property_exists($response,'imei')){
           $imeid=$response->imei;
        }
        if(property_exists($response,'accionImei')){
            $accimei=$response->accionImei;
         }
         if(property_exists($response,'accionServicio')){
            $accservi=$response->accionServicio;
         }
         if(property_exists($response,'codigoRechazo')){
            $cod_err=$response->codigoRechazo;
            $cod=$response->codigoRechazo;
         }

        $formatocuatro=formatocuatro::create([
            'fec_hor_men'=>$response->fechaMensaje,
            'codigo_mensaje'=>$response->codigoMensaje,
            'num_secuencial_renteseg'=>$response->idProceso,
            'imei'=>$imeid,
            'acc_rea_imei'=>$accimei,
            'acc_rea_ser'=>$accservi,
            'codigo_error'=>$cod_err,
        ]);
        return $formatocuatro?json_encode([
            "codigo" => 1,
            "mensaje" => "success",
        ]):json_encode([
            "codigo" => 0,
            "mensaje" => "error",
        ]);
    }

}

function enviar_formato3($formato){

    $test=new stdClass(); //creamos el objeto para enviar la data
    $test->fechaMensaje="20221027101251";
    $test->codigoMensaje="103";
    $test->idProceso="545488841484";
    $test->imei="498815265402728";
    $test->accionImei="B";
    $test->accionServicio="SSP";

    return  $test;

    /*  $data_res_form_tres=array(

        "fechaMensaje"=>$formato->fec_hor_men,
        "codigoMensaje"=>"$formato->codigo_mensaje",
        "idProceso"=>"$formato->num_secuencial_renteseg",
        "numServicio"=>$formato->num_servicio,
        "imsi"=>$formato->imsi,
        "imei"=>$formato->imei,
        "medioReporte"=>$formato->medio_reporte,
        "numServicioReporte"=>$formato->num_servicio_reporta,
        "fuenteReporte"=>$formato->fuente_reporte,
        "motivoReporte"=>$formato->motivo_reporte,
        "codigoReporte"=>$formato->codigo_reporte ,
        "fechaReporte"=>$formato->fec_hor_rep,
        "nombreUsuario"=>$formato->nombres_usuario,
        "apellidoPaternoUsuario"=>$formato->apepaterno_usuario,
        "apellidoMaternoUsuario"=>$formato->apematerno_usuario,
        "tipoDocumento"=>$formato->tipo_doc_legal,
        "numeroDocumento "=>$formato->numdocumento,
    ); */
    /*     $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://127.0.0.1:8000/api/imei/block/unblock',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS =>json_encode($data_res_form_tres),
        CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json'
                ),
                ));

        $response = curl_exec($curl);

        curl_close($curl);
        return json_decode($response); */
}


function error_validate(Request $request){
    //agregamos un valor al request
    $request->merge(['subsana' => "S"]);
    /*   dd($request->all()); */
    /* usamos el metro create para hacer el insert en la tabla  */
       $formatotres=formatotres::create($request->all());

       return $formatotres?json_encode([
        "codigo" => 1,
        "mensaje" => "success_error",
        ]):
        json_encode([
            "codigo" => 0,
            "mensaje" => "error_error",
        ]);
}



}

