<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormatoDiecinueveFormRequest;
use App\Models\formatodicinueve;
use App\Models\formatotres;
use Illuminate\Http\Request;
use stdClass;

class FormatoDiecinueveController extends Controller
{
    public function data(){

        $data_db=formatodicinueve::get();
        $data_res=array();
        foreach ($data_db as $key => $value) {

            $fila=new stdClass(); //creamos el objeto para enviar la data
            $fila->fec_hor=$value->fec_hor;
            $fila->codigo_mensaje=$value->codigo_mensaje;
            $fila->num_secuencial_renteseg=$value->num_secuencial_renteseg;
            $fila->num_servicio=$value->num_servicio;
            $fila->imei=$value->imei;
            $fila->fec_hor_blo_des=$value->fec_hor_blo_des;
            $fila->motivo_blo_des_equi=$value->motivo_blo_des_equi;
            $fila->fec_hor_suspension=$value->fec_hor_suspension;
            $fila->motsupension_reactservicio=$value->motsupension_reactservicio;
            $fila->respuesta_renteseg=json_decode($value->respuesta_renteseg);
            //agregamos el objeo al array
            array_push($data_res, $fila);
        }
        return $data_res;

    }

    public function store(FormatoDiecinueveFormRequest $request){

        $formdiecnu=formatodicinueve::create($request->all());
       if($formdiecnu){
            $response=json_decode($this->enviar_formato19($formdiecnu));
            $cod="Correcto";
            if(array_key_exists('codigoRechazo', $response)){

                $cod=$response->codigoRechazo;
            }
            $update_form=formatodicinueve::findOrfail($formdiecnu->id);
            $update_form->respuesta_renteseg=json_encode($response);
            $update_form->update();

            return $update_form?json_encode([
                "codigo" => 1,
                "mensaje" => "success",
            ]):json_encode([
                "codigo" => 0,
                "mensaje" => "error",
            ]);
       }

    }

    function enviar_formato19($formato){
        return     json_encode([
            "fechaMensaje"=>"20221027101251",
            "codigoMensaje"=>"102",
            "idProceso"=>"8784884848",
            "codigoRechazo"=>"RENRC000006"
       /*      "codigoRechazo"=>"VALLN000050" */
        ]);



/*         $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => 'http://10.1.129.101:9000/api/v1/imei/effectivedate',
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
