<?php

namespace App\Http\Controllers;
use Illuminate\Http\Response;
use Illuminate\Http\Request;

class TestBloqueoController extends Controller
{
    public function block_unblock(Request $request){


         return new Response([
            "fechaMensaje"=>"20221027101251",
            "codigoMensaje"=>"103",
            "idProceso"=>"545488841484",
            "imei"=>"498815265402728",
            "accionImei"=> "B",
            "accionServicio"=> "SSP",
       /*      "codigoRechazo"=>"VALLN000050" */
        ], 422);

        $rest= response()->route('/api/v1/formato3/test');


    }



    public function effectivedate(Request $request){

        return new Response([
            "fechaMensaje"=>"20221027101251",
            "codigoMensaje"=>"102",
            "idProceso"=>"8784884848",
            "codigoRechazo"=>"RENRC000006"
        ], 422);
    }
}
