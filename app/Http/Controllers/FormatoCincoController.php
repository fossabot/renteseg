<?php

namespace App\Http\Controllers;

use App\Models\EntelApi;
use Illuminate\Http\Request;

class FormatoCincoController extends Controller
{
    public function crear(Request $request)  {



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
}
