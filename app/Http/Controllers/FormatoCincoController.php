<?php

namespace App\Http\Controllers;

use App\Http\Requests\AutoReport;
use App\Http\Requests\AutoReportUser;
use App\Models\EntelApi;
use Illuminate\Http\Request;

class FormatoCincoController extends Controller
{
    public function crear(AutoReport $request)  {


        dd($request->all());
        $token=EntelApi::getToken();
        $consultaimei=EntelApi::getLecturaImei($request->imei,$token);

        if($consultaimei->status=='Whitelist'){

        }else{

        }
        return response()->json([
            "fechaMensaje" => "20221027101251",
            "codigoMensaje" => "102",
            "idProceso" => "8784884848"
        ],200);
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
