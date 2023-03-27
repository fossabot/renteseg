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


/*         $response=Http::dd()
        ->withHeaders([
            'Content-Type' => 'application/x-www-form-urlencoded',
        ])
        ->withOptions([
            'client_id' => 'renteseg-rest-dolphin',
            'client_secret' => 'CSia7DJUQfMsCDgVnB3WzMPRuvaKkdgX',
            'grant_type' => 'client_credentials',
        ])
        ->post('https://172.16.10.55:30701/auth/realms/renteseg/protocol/openid-connect/token');

        return $response; */
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://172.16.10.55:30701/auth/realms/renteseg/protocol/openid-connect/token',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => "grant_type=client_credentials&client_id=renteseg-rest-dolphin&client_secret=CSia7DJUQfMsCDgVnB3WzMPRuvaKkdgX",
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/x-www-form-urlencoded'
            )
        ));

        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, FALSE);

        $token = curl_exec($curl);
        $json_decode = ($token) ? json_decode($token)->access_token : null;
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);
        return ['token' => $json_decode, 'httpcode' => $httpcode, "status" => !$token ? false : true];
    }

    public static function getSecuencia($token)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://172.16.10.55:30901/api/v1/sequence',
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

        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, FALSE);

        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);
        return ['response' => $response, 'httpcode' => $httpcode];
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
        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://172.16.10.55:30901/api/v1/imei/effectivedate',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($data_res_form_diec),
        CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer '.$token,
                'Content-Type: application/json'
            ),
        ));

        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, FALSE);

        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        return ['response' => json_decode($response), 'httpcode' => $httpcode];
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
        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://172.16.10.55:30901/api/v1/imei/block/unblock',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($data_res_form_tres),
        CURLOPT_HTTPHEADER => array(
            'Authorization: Bearer '.$token,
            'Content-Type: application/json'
        ),
        ));

        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, FALSE);

        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        return ['response' =>json_decode($response), 'httpcode' => $httpcode];
    }

    public static function getLine($token, $pameters=[])
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://172.16.10.55:30901/api/v1/registration/line',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($pameters),
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer '.$token,
                'Content-Type: application/json'
            ),
        ));

        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, FALSE);

        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);
        return ['response' => $response, 'httpcode' => $httpcode];
    }

    public static function sendSmsApi($mobile, $content)
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://10.1.129.205/APP_DOLPHIN_CLIENTE/sendSms.php?to='.$mobile.'&text='.$content,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        return $response;
    }

    /***
     * Deshabilitar servicio por IMEI
     * Return => $result['msg'] : String;
                 $result['code'] : 1|0;
     */
    public static function disableEstatusService($imsi)
    {
        $curl = curl_init();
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
        return ($response) ? $response : 0;
    }

    /***
     * Deshabilitar servicio por IMEI
     * Return => $result['msg'] : String;
                 $result['code'] : 1|0;
     */
    public static function enableEstatusService($imsi)
    {
        $curl = curl_init();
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
        curl_close($curl);
        return ($response) ? $response : 0;
    }

    /***
     * Deshabilitar servicio por IMEI
     */
    public static function generateFtpOperator($imei, $action)
    {
        $curl = curl_init();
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
        curl_close($curl);
        return ($response) ? $response : 0;
    }
}
