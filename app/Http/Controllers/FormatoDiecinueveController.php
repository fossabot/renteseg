<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormatoDiecinueveFormRequest;
use App\Models\formatodicinueve;
use App\Models\formatotres;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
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

    public static function store(Request $request){
        $validator = Validator::make($request->all(),[
            'fec_hor'=>'required|digits:14|string',
            'codigo_mensaje'=>'required',
            'num_secuencial_renteseg'=>'required',
            'num_servicio'=>'nullable|digits:9|numeric',
            'imei'=>'required|digits:15|numeric',
            'fec_hor_blo_des'=>'required|digits:14|string',
            'motivo_blo_des_equi'=>'nullable|string|min:3|max:3',
            'fec_hor_suspension'=>'nullable|digits:14|string',
            'motsupension_reactservicio'=>'nullable|string|min:3|max:3',
        ]);

        if ($validator->fails())
        {
            $errors = json_decode($validator->errors());
            return json_encode(["error" => $errors,]);
        }
        
        $formdiecnu=formatodicinueve::create($request->all());
       if($formdiecnu){
            $response=formatodicinueve::enviar_formato19($formdiecnu);
            $cod="Correcto";
            if(property_exists($response,'codigoRechazo')){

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


}
