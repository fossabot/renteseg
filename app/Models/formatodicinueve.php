<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use stdClass;

class formatodicinueve extends Model
{
    use HasFactory;

    protected $table='renteseg.formato19_fase3_renteseg';
    protected $primaryKey='id';
    public $timestamps=false;

    protected $guarded =['id'];

    protected $filiable=[
            'fec_hor',
            'codigo_mensaje',
            'num_secuencial_renteseg',
            'num_servicio',
            'imei',
            'fec_hor_blo_des',
            'motivo_blo_des_equi',
            'fec_hor_suspension',
            'motsupension_reactservicio',
            'respuesta_renteseg'
    ];

   public static function enviar_formato19($formato){

        $test=new stdClass(); //creamos el objeto para enviar la data
        $test->fechaMensaje="20221027101251";
        $test->codigoMensaje="102";
        $test->idProceso="8784884848";
        $test->codigoRechazo="RENRC000006";


        return  $test;

/*
    $data_res_form_tres=array(

        "fechaMensaje"=>$formato->fec_hor,
        "codigoMensaje"=>"$formato->codigo_mensaje",
        "idProceso"=>"$formato->num_secuencial_renteseg",
        "“numServicio”"=>$formato->num_servicio,
        "imei"=>$formato->imei,
        "fechaHoraBloqDesbloq"=>$formato->fec_hor_blo_des,
        "motivoBloqDesbloq"=>$formato->motsupension_reactservicio,

    ); */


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
        CURLOPT_POSTFIELDS =>json_encode($data_res_form_tres),
            CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json'
                    ),
                    ));

            $response = curl_exec($curl);

            curl_close($curl);
            return json_decode($response); */
    }
}



