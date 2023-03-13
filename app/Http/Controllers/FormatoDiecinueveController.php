<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormatoDiecinueveFormRequest;
use App\Models\formatodicinueve;
use App\Models\formatotres;
use App\Models\RentesegApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

    public static function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'codigo_mensaje'=>'required',
            'num_servicio'=>'nullable|digits:9|numeric',
            'imei'=>'required|digits:15|numeric',
            'fec_hor_blo_des'=>'required|digits:14|string',
            'motivo_blo_des_equi'=>'nullable|string|min:3|max:3',
            'fec_hor_suspension'=>'nullable|digits:14|string',
            'motsupension_reactservicio'=>'nullable|string|min:3|max:3'
        ]);

        $token=RentesegApi::getToken();//obtenemos token de renteseg
        if($request->motsupension_reactservicio=="BAC" || $request->motsupension_reactservicio=="BPO" || $request->motsupension_reactservicio=="DMJ" ){
            $sequenciaR = json_decode(RentesegApi::getSecuencia($token["token"])["response"]); //llamamos a la api para obtener la fecha del proceso y el id de proceso
            $request->merge(['fec_hor' => $sequenciaR->fechaMensaje]);
            $request->merge(['num_secuencial_renteseg' => $sequenciaR->idProceso]);

        }else{
            $request->merge(['fec_hor' => $request->fec_hor]);
            $request->merge(['num_secuencial_renteseg' => $request->num_secuencial_renteseg]);
        }

        //validaciones
        if ($validator->fails())
        {
            $request->merge(['subsana' => "S"]); // agregamos al post las varibles faltantes para hacer el guardado
            /* usamos el metro create para hacer el insert en la tabla  */
            $formdiecnu = formatodicinueve::create($request->all());

            return $formdiecnu?json_encode(["codigo" => 1,"mensaje" => "Error en las validaciones",]):json_encode(["codigo" => 0,"mensaje" =>"Error",]);
        }else{



        $request->merge(['subsana' => "N"]); // agregamos al post las varibles faltantes para hacer el guardado
        /* usamos el metodo create para hacer el insert en la tabla */
            DB::beginTransaction();
            $formdiecnu=formatodicinueve::create($request->all());
            if($formdiecnu){
                $response=RentesegApi::getEffectiveDate($token["token"],$formdiecnu);
                $cod="Correcto";
                if(property_exists($response['response'],'codigoRechazo') ){
                    $cod=$response['response']->codigoRechazo;

                }
                if(property_exists($response['response'],'error')){
                    $cod="Error en el servidor de Renteseg";
                    DB::rollBack();
                    return  json_encode(["error" => 1,"mensaje" => $cod,]);
                }
                $update_form=formatodicinueve::findOrfail($formdiecnu->id);
                $update_form->respuesta_renteseg=json_encode($response['response']);
                $update_form->update();
                DB::commit();
                return $update_form?json_encode(["codigo" => 1,"mensaje" => $cod]):json_encode(["codigo" => 0,"mensaje" => $cod,]);
            }
        }
    }
}
