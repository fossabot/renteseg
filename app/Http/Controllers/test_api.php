<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;

class test_api extends Controller
{
    public function test(){
        return view('welcome');
        $cliente=new Client();
        $headers=[
            'Content-Type' => 'application/json'
          ];
        $body=array(
            "fec_hor_men"=>"2022-09-27 00=>00=>00",
            "codigo_mensaje"=>"asdas",
            "num_secuencial_renteseg"=>"asd",
            "num_servicio" => "926367777",
            "imsi" => "716191000014526",
            "imei" => "3518131908439101",
            "medio_reporte" => 1,
            "num_servicio_reporta" => "977743233",
            "fuente_reporte" => 2,
            "motivo_reporte" => "P",
            "codigo_reporte" => null,
            "fec_hor_rep" => "2022-09-27 00=>00=>00",
            "nombres_usuario" => "Junior",
            "apepaterno_usuario" => "Vega",
            "apematerno_usuario" => "Reyes",
            "tipo_doc_legal" => 1,
            "numdocumento" => "888888",
        );
        $response=$cliente->request('POST','http://127.0.0.1:8000/api/formato3/create',$headers,$body);

        dd($response->getBody()->getContents());
    }
}
