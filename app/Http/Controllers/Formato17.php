<?php

namespace App\Http\Controllers;

use App\Models\FormatosRenteseg;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class Formato17 extends Controller
{
    public function formato17(Request $request)
    {
        FormatosRenteseg::create([
            'fec_hor_men' => '20220801130524',
            "codigo_mensaje" => "301",
            "num_secuencial_renteseg" => "756536757",
            "num_servicio" => "",
            "imei" => "498815265402728",
            "imsi" => "202010903545789",
            "accion_realizar" => intval("01")
        ]);

       return  json_encode([
            "fechaMensaje" => "20220801130524",
            "codigoMensaje" => "301",
            "idProceso" => "756536757",
            "imei" => "498815265402728",
            "imsi" => "202010903545789",
            "accion" => "01"
       ]);
    }
}
