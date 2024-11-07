<?php

namespace App\Http\Controllers;

use App\Http\Requests\AutoReport;
use App\Http\Requests\AutoReportUser;
use App\Jobs\FormatoDiecinueveJob;
use App\Models\EntelApi;
use Illuminate\Http\Request;

class FormatoCincoController extends Controller
{
    public function crear(AutoReport $request)  {


        // dd("asdas");
        // $token=EntelApi::getToken();
        // $consultaimei=EntelApi::getLecturaImei($request->imei,$token);
        $response=[
            "fechaMensaje" => $request->fechaMensaje,
            "codigoMensaje" => $request->codigoMensaje,
            "idProceso" =>  $request->idProceso
        ];
        $status=200;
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

        if($request->reproceso){

            FormatoDiecinueveJob::dispatch($request->all())->onQueue('reprocesorenteseg');
        }else{
            FormatoDiecinueveJob::dispatch($request->all());
        }


        // $consultaimei=EntelApi::consulta_entel($request->imei);
        // if ($request->accion=="D"){//si la accion es desbloqueo validamos que este en lista blanca sino retornamos error controlado
        //     //dd($consultaimei["response"]->LIM_MIR_vEIR->status);
        //     if($consultaimei["response"]->LIM_MIR_vEIR->status!="WhiteList"){
        //         $response["codigoRechazo"]="RENRC000000";
        //     }
        // }
        // if($request->accion=="B"){//si la accion es bloqueo validamos que este en lista blanca sino retornamos error controlado
        //     //dd($consultaimei["response"]->LIM_MIR_vEIR->status);
        //     if($consultaimei["response"]->LIM_MIR_vEIR->status=="WhiteList"){
        //         $response["codigoRechazo"]="RENRC000000";
        //     }
        // }
        return response()->json($response,$status);
    }





    public function reportuser(AutoReportUser $request){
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
    }
}
