<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormatotresRequeste;
use App\Models\formatocuatro;
use App\Models\formatotres;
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
    $formatotres=formatotres::create($request->all());
   /*  return $formato?1:0; */

    if($formatotres){
        $response=json_decode($this->enviar_formato3($formatotres));
        $accimei='';
        $accservi='';
        $imeid='';
        $cod_err='';
        $cod="correcto";
      /*   dd($response); */
        if(array_key_exists('imei', $response)){
           $imeid=$response->imei;
        }
        if(array_key_exists('accionImei', $response)){
            $accimei=$response->accionImei;
         }
         if(array_key_exists('“accionServicio”', $response)){
            $accservi=$response->“accionServicio”;
         }
         if(array_key_exists('codigoRechazo', $response)){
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
    return     json_encode([
        "fechaMensaje"=>"20221027101251",
        "codigoMensaje"=>"103",
        "idProceso"=>"545488841484",
        "imei"=>"498815265402728",
        "accionImei"=> "B",
        "accionServicio"=> "SSP",

        //junior

   /*      "codigoRechazo"=>"VALLN000050" */
    ]);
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
    CURLOPT_POSTFIELDS =>json_encode($formato),
        CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json'
                ),
                ));

        $response = curl_exec($curl);

        curl_close($curl);
        return json_decode($response); */
}




}

