<?php

namespace App\Http\Controllers;

use App\Http\Requests\AutoReport;
use App\Models\FormatoDiecisiete;
use App\Models\RentesegApi;
use App\Models\reprocesorenteseg;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class ReProcesoRentesegController extends Controller
{

    public function data(){
        ini_set('max_execution_time', 32000000);
        // $datos=reprocesorenteseg::all();
        $datos=reprocesorenteseg::limit('10')->get();
        // return $datos;
        // dd($datos);
        foreach ($datos as $key => $value) {
            $token=RentesegApi::getToken();//obtenemos token de renteseg
            $sequenciaR=json_decode(RentesegApi::getSecuencia($token["token"])["response"]);//llamamos a la api para obtener la fecha del proceso y el id de proceso
            $request = new Request($value->content['payload']);
            $request['idProceso']=$sequenciaR->idProceso;
            $request['fechaMensaje']=$sequenciaR->fechaMensaje;
            $request->merge(['reproceso'=>'s']);
            $formre= new AutoReport($request->all());
            // dd($request->all(),$value->content['payload'],$sequenciaR);
            if($value->content['uri']=='/api/v1/daily/validation'){


                //dd($value->content['payload'],$request->all());
                $fdte= new FormatoDiecisieteController();
                $a=$fdte->create($request);
                //dd($a);

            }else{
                $fcnc= new FormatoCincoController();
                $a=$fcnc->crear($formre);
                //dd($a);
            }
        }
        return $request;
    }
}
