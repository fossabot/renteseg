<?php

namespace App\Models;

use GuzzleHttp\Client;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
class EntelApi extends Model
{
    use HasFactory;

    public static  function consulta_entel($imei)
    {
        $imeisinlunh=substr($imei,0,-1);

        $response=Http::withOptions([
            'verify' => false
        ])
        ->acceptJson()
        ->get('http://10.1.129.200/getapientel.php?imei='.$imeisinlunh);

        $token = $response->body();
        $httpcode = $response->status();
        return ['response' => json_decode($token), 'httpcode' => $httpcode];
    }


    public static function getToken()
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://imeiblacklist.entel.net.pe/api/token/',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => 'username=usdolphin&password=T3mp0r4l.2022',
          CURLOPT_HTTPHEADER => array(
            'Content-Type: application/x-www-form-urlencoded'
          ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        echo $response;
    }

    public static function getRefreshToken($token)
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://imeiblacklist.entel.net.pe/api/token/refresh',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => "refresh=$token->refresh",
            CURLOPT_HTTPHEADER => array(
            'Content-Type: application/x-www-form-urlencoded'
            ),
        ));

        $token2 = curl_exec($curl);
        curl_close($curl);
        return $token2;
    }
    public static function getLecturaImei($imei, $token)
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://imeiblacklist.entel.net.pe/api/tarea/caso_uso_lectura_imei/ejecutar',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>'{"imei": "'.$imei.'", "action": "read"}',
            CURLOPT_HTTPHEADER => array(
            "Authorization: Bearer $token->access",
            'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return $response;
    }
    public static function postLectura($token, $imei, $newstatus)
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://imeiblacklist.entel.net.pe/api/tarea/caso_uso_escritura_imei/ejecutar',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>'{"imei": "'.$imei.'", "action": "write", "newstatus": "'.$newstatus.'"}',
            CURLOPT_HTTPHEADER => array(
            "Authorization: Bearer $token->access",
            'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return $response;
    }
}
// <?php

// function getToken()
// {
//   $curl = curl_init();
//   curl_setopt_array($curl, array(
//     CURLOPT_URL => 'https://imeiblacklist.entel.net.pe/api/token/',
//     CURLOPT_RETURNTRANSFER => true,
//     CURLOPT_ENCODING => '',
//     CURLOPT_MAXREDIRS => 10,
//     CURLOPT_TIMEOUT => 0,
//     CURLOPT_FOLLOWLOCATION => true,
//     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//     CURLOPT_CUSTOMREQUEST => 'POST',
//     CURLOPT_POSTFIELDS => 'username=usdolphin&password=T3mp0r4l.2022',
//     CURLOPT_HTTPHEADER => array(
//       'Content-Type: application/x-www-form-urlencoded'
//     ),
//     CURLOPT_SSL_VERIFYPEER => false, // No verificar el certificado SSL
//   ));

//   $token2 = curl_exec($curl);
//   curl_close($curl);
//   return $token2;
// }

// function getRefreshToken($token)
// {
//   $curl = curl_init();
//   curl_setopt_array($curl, array(
//     CURLOPT_URL => 'https://imeiblacklist.entel.net.pe/api/token/refresh',
//     CURLOPT_RETURNTRANSFER => true,
//     CURLOPT_ENCODING => '',
//     CURLOPT_MAXREDIRS => 10,
//     CURLOPT_TIMEOUT => 0,
//     CURLOPT_FOLLOWLOCATION => true,
//     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//     CURLOPT_CUSTOMREQUEST => 'POST',
//     CURLOPT_POSTFIELDS => "refresh=$token->refresh",
//     CURLOPT_HTTPHEADER => array(
//       'Content-Type: application/x-www-form-urlencoded'
//     ),
//   ));

//   $token2 = curl_exec($curl);
//   curl_close($curl);
//   return $token2;
// }

// function getLecturaImei($imei, $token)
// {
//   $curl = curl_init();
//   curl_setopt_array($curl, array(
//     CURLOPT_URL => 'https://imeiblacklist.entel.net.pe/api/tarea/caso_uso_lectura_imei/ejecutar',
//     CURLOPT_RETURNTRANSFER => true,
//     CURLOPT_ENCODING => '',
//     CURLOPT_MAXREDIRS => 10,
//     CURLOPT_TIMEOUT => 0,
//     CURLOPT_FOLLOWLOCATION => true,
//     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//     CURLOPT_CUSTOMREQUEST => 'POST',
//     CURLOPT_POSTFIELDS =>'{"imei": "'.$imei.'", "action": "read"}',
//     CURLOPT_HTTPHEADER => array(
//       "Authorization: Bearer $token->access",
//       'Content-Type: application/json'
//     ),
//   ));

//   $response = curl_exec($curl);

//   curl_close($curl);
//   return $response;
// }

// function postLectura($token, $imei, $newstatus)
// {
//   $curl = curl_init();
//   curl_setopt_array($curl, array(
//     CURLOPT_URL => 'https://imeiblacklist.entel.net.pe/api/tarea/caso_uso_escritura_imei/ejecutar',
//     CURLOPT_RETURNTRANSFER => true,
//     CURLOPT_ENCODING => '',
//     CURLOPT_MAXREDIRS => 10,
//     CURLOPT_TIMEOUT => 0,
//     CURLOPT_FOLLOWLOCATION => true,
//     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//     CURLOPT_CUSTOMREQUEST => 'POST',
//     CURLOPT_POSTFIELDS =>'{"imei": "'.$imei.'", "action": "write", "newstatus": "'.$newstatus.'"}',
//     CURLOPT_HTTPHEADER => array(
//       "Authorization: Bearer $token->access",
//       'Content-Type: application/json'
//     ),
//   ));

//   $response = curl_exec($curl);

//   curl_close($curl);
//   return $response;
// }

//  $token = getToken();
// //  echo $token;
//  var_dump($token);

// // echo getLecturaImei("35106636115630", $token);

// //  echo getLecturaImei("86244005618544", $token);
// // echo postLectura($token, "86244005618544", "whiteList");
// // echo postLectura($token, "35106636115630", "blacklist");
// // echo postLectura($token, "86244005618544", "blacklist");
// die;
