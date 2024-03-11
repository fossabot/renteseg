<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use PhpParser\Node\Stmt\Return_;

class RentesegApi extends Model
{
    use HasFactory;

    public static function getToken()
    {


        $response=Http::asForm()
        ->withOptions([
            'verify' => false
        ])
        ->post('https://'.env('APIRENTESEGTOKEN').'/auth/realms/renteseg/protocol/openid-connect/token',[
            'client_id' => 'renteseg-rest-dolphin',
            'client_secret' => 'HxqHGxLyNzOdtK3QiQUXk1ju4YBUlEL5',
            'grant_type' => 'client_credentials',

        ]);

        $token = $response->body();
        $json_decode = ($response->ok()) ? json_decode($token)->access_token : null;
        $httpcode = $response->status();

        return ['token' => $json_decode, 'httpcode' => $httpcode, "status" => $response->ok()];
    }

    public static function getSecuencia($token)
    {

        $response=Http::withOptions([
            'verify' => false
        ])
        ->acceptJson()
        ->withToken($token)
        ->get('https://'.env('APIRENTESEG').'/api/v1/sequence');

        $token = $response->body();
        $httpcode = $response->status();

        return ['response' => $response->body(), 'httpcode' => $httpcode,"status" => $response->ok()];
    }
    public static function getSecuenciados($token)
    {

        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://'.env('APIRENTESEG').'/api/v1/sequence',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',
          CURLOPT_HTTPHEADER => array(
            'Authorization: Bearer '.$token,
            'Content-Type: application/json'
          ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        echo $response;
    }

    public static function getEffectiveDate($token, $formato)
    {
        $data_res_form_diec=array(
            "fechaMensaje"=>$formato->fec_hor,
            "codigoMensaje"=>$formato->codigo_mensaje,
            "idProceso"=>$formato->num_secuencial_renteseg,
            "numServicio"=>$formato->num_servicio,
            "imei"=> $formato->imei,
            "fechaHoraBloqDesbloq"=>$formato->fec_hor_blo_des,
            "motivoBloqDesbloq"=>$formato->motsupension_reactservicio,
            "fechaHoraSuspReact"=>$formato->fec_hor_suspension,
            "motivoSuspReact" =>$formato->motsupension_reactservicio

        );



        $response=Http::withOptions([
            'verify' => false
        ])
        ->acceptJson()
        ->withToken($token)
        ->post('https://'.env('APIRENTESEG').'/api/v1/imei/effectivedate',$data_res_form_diec);

        $token = $response->body();
        $httpcode = $response->status();
        return ['response' => json_decode($token), 'httpcode' => $httpcode];
    }

    public static function getUnblock($token, $formato)
    {
        $data_res_form_tres=array(

            "fechaMensaje"=>$formato->fec_hor_men,
            "codigoMensaje"=>$formato->codigo_mensaje,
            "idProceso"=>$formato->num_secuencial_renteseg,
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
        );




        $response=Http::withOptions([
            'verify' => false
        ])
        ->acceptJson()
        ->withToken($token)
        ->post('https://'.env('APIRENTESEG').'/api/v1/imei/block/unblock',$data_res_form_tres);

        $token = $response->body();
        $httpcode = $response->status();
        return ['response' =>json_decode($token), 'httpcode' => $httpcode];
    }

    public static function getLine($token, $pameters=[])
    {


            $response=Http::withOptions([
                'verify' => false
            ])
            ->acceptJson()
            ->withToken($token)
            ->post('https://'.env('APIRENTESEG').'/api/v1/registration/line',$pameters);

            $token = $response->body();
            $httpcode = $response->status();
        return ['response' => $token, 'httpcode' => $httpcode];
    }

    public static function sendSmsApi($mobile, $content)
    {


        $response=Http::withOptions([
            'verify' => false
        ])
        ->get('http://10.1.129.205/APP_DOLPHIN_CLIENTE/sendSms.php?to='.$mobile.'&text='.$content);

        $token = $response->body();
        $httpcode = $response->status();

        return $token;
    }

    /***
     * Deshabilitar servicio por IMEI
     * Return => $result['msg'] : String;
                 $result['code'] : 1|0;
     */
    public static function disableEstatusService($imsi)
    {
/*         $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://10.1.129.96/api/desactivarEstadoServicio',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode(['vp_imsi'=> $imsi]),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            )
        ));

        $response = curl_exec($curl);
        curl_close($curl);
 */

        $res=Http::withOptions([
            'verify' => false
        ])
        ->acceptJson()
        ->post('http://10.1.129.96/api/desactivarEstadoServicio',['vp_imsi'=> $imsi]);

        $response = $res->body();
        $httpcode = $res->status();
        return ($response) ? $response : 0;
    }

    /***
     * Deshabilitar servicio por IMEI
     * Return => $result['msg'] : String;
                 $result['code'] : 1|0;
     */
    public static function enableEstatusService($imsi)
    {
   /*      $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://10.1.129.96/api/activarEstadoServicio',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode(['vp_imsi'=> $imsi]),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            )
        ));

        $response = curl_exec($curl);
        curl_close($curl); */
        $res=Http::withOptions([
            'verify' => false
        ])
        ->acceptJson()
        ->post('http://10.1.129.96/api/activarEstadoServicio',['vp_imsi'=> $imsi]);

        $response = $res->body();
        $httpcode = $res->status();
        return ($response) ? $response : 0;
    }

    /***
     * Deshabilitar servicio por IMEI
     */
    public static function generateFtpOperator($imei, $action)
    {
 /*        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://10.1.129.96/api/generar/sftp/'.$imei.'/'.$action,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            // CURLOPT_POSTFIELDS => json_encode(['vp_imsi'=> $imei]),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            )
        ));

        $response = curl_exec($curl);
        curl_close($curl); */

        $res=Http::withOptions([
            'verify' => false
        ])
        ->get('http://10.1.129.96/api/generar/sftp/'.$imei.'/'.$action);

        $response = $res->body();
        $httpcode = $res->status();
        return ($response) ? $response : 0;
    }
}
