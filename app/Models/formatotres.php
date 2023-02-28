<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use stdClass;

class formatotres extends Model
{
    use HasFactory;
   /*  protected $table='omv.abonado_bloqueo'; */
    protected $table='renteseg.formato3_fase3_renteseg';
    protected $primaryKey='id';
    //quitamos las tablas por defecto create_at y update_at que usa laravel para poder usar el motodo create en el controller sin problemas
    public $timestamps=false;

    protected $guarded =['id'];
    //campos de la base tabla
    protected $fillable=[
            'id',
            'fec_hor_men',
            'codigo_mensaje',
            'num_secuencial_renteseg',
            'num_servicio',
            'imsi',
            'imei',
            'medio_reporte',
            'num_servicio_reporta',
            'fuente_reporte',
            'motivo_reporte',
            'codigo_reporte',
            'fec_hor_rep',
            'nombres_usuario',
            'apepaterno_usuario',
            'apematerno_usuario',
            'tipo_doc_legal',
            'numdocumento',
            'subsana'
    ];
 /*    protected $connection='mysql2'; */






 public static  function enviar_formato3($formato)
 {
    $test=new stdClass(); //creamos el objeto para enviar la data
    $test->fechaMensaje="20221027101251";
    $test->codigoMensaje="103";
    $test->idProceso="545488841484";
    $test->imei="498815265402728";
    $test->accionImei="B";
    $test->accionServicio="SSP";

    return  $test;

    /*  $data_res_form_tres=array(

        "fechaMensaje"=>$formato->fec_hor_men,
        "codigoMensaje"=>"$formato->codigo_mensaje",
        "idProceso"=>"$formato->num_secuencial_renteseg",
        "numServicio"=>$formato->num_servicio,
        "imsi"=>$formato->imsi,
        "imei"=>$formato->imei,
        "medioReporte"=>$formato->medio_reporte,
        "numServicioReporte"=>$formato->num_servicio_reporta,
        "fuenteReporte"=>$formato->fuente_reporte,
        "motivoReporte"=>$formato->motivo_reporte,
        "codigoReporte"=>$formato->codigo_reporte ,
        "fechaReporte"=>$formato->fec_hor_rep,
        "nombreUsuario"=>$formato->nombres_usuario,
        "apellidoPaternoUsuario"=>$formato->apepaterno_usuario,
        "apellidoMaternoUsuario"=>$formato->apematerno_usuario,
        "tipoDocumento"=>$formato->tipo_doc_legal,
        "numeroDocumento "=>$formato->numdocumento,
    ); */
    /*     $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => 'http://127.0.0.1:8000/api/imei/block/unblock',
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


