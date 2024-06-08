<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use phpseclib\Crypt\RSA;

class CrearHashController extends Controller
{
    public function crear(){
        // Crear una instancia de RSA
        $rsa = new RSA();
        /* dd($rsa); */
        // Generar una clave privada RSA de 2048 bits
        $rsa->setHash('sha256');
        $privateKey = $rsa->createKey(2048);
       /*  $privkey=
        dd($privateKey); */
        // Ruta donde guardar la clave privada
        $privateKeyPath = storage_path('app/public/produccion/dolphin_key_prod.key');
        $publicKeyPath = storage_path('app/public/produccion/dolphin_key_pub_prod.pub');
        $archivo_genear=storage_path('app/public/produccion/26_VINSERVIMEI_20230908.TXT');
        // Guardar la clave privada en un archivo PEM
        file_put_contents($privateKeyPath, $privateKey['privatekey']);
        file_put_contents($publicKeyPath, $privateKey['publickey']);
        file_put_contents($archivo_genear, "");
        dd($privateKey);
        return "Clave privada generada y guardada en 'dolphin_key.pem'.";
    }
    public function hash_sig($fecha){
     /* $a=Storage::get('public/26_VINSERVIMEI_20230912.TXT');
        $b=Storage::disk('public')->get('dolphin_key.key');
        $c=Storage::disk('public')->get('dolphin_key_pub.pub'); */

        $txt=Storage::disk('public')->allFiles($fecha);

         // Cargar la clave privada desde un archivo PEM privada
         $privateKey = openssl_pkey_get_private(Storage::disk('public')->get('produccion/firmados/dolphin_private.key'));

        foreach ($txt as $key => $value) {
            if (strpos($value, '.TXT') !== false) {
                $separ=explode('/',$value);
                $cantida=count($separ)-1;
                $sep=explode('.',$separ[$cantida]);
                $dataToSign=Storage::disk('public')->get($value);
               /*  dd($sep[0]); */
                /*  dd($privateKey); */
                 // Firmar los datos utilizando la clave privada
                 //(datos a firmar,valor donde se guadara la llamada de exito,clave en formato pen,algoritmo de firma)
                 openssl_sign($dataToSign, $signature, $privateKey, OPENSSL_ALGO_SHA256);
                 // Base64 codificar la firma para almacenarla o transmitirla
                 /*  $base64Signature = base64_encode($signature); */
                 /* dd($signature); */

                 // Guardar la firma en un archivo o transmitirla según tus necesidades
                 Storage::disk('public')->put($fecha."/".$sep[0].'.sign', $signature);
                 /* file_put_contents(storage_path('app/public/101/pruebasrenteseg/'.$sep[0].'.sign'), $signature); */

                 // Liberar los recursos
                 openssl_free_key($privateKey);

                 echo "Firma generada y guardada en '".$sep[0].".sign'.";
            }

        }



    }
    public function hash_sig_des($fecha,$sign,$original){
        // Ruta al archivo .
        //dd(Storage::disk('public')->allFiles());
        $archivoSign = Storage::disk('public')->get($fecha."/".$sign);

        // Ruta al archivo original
        $archivoOriginal = Storage::disk('public')->get($fecha."/".$original);

        // Contenido del archivo original
        $contenidoOriginal = Storage::disk('public')->get($fecha."/".$original);

        // Clave pública del remitente (en formato PEM)
        $clavePublica = Storage::disk('public')->get('produccion/firmados/dolphin_pub.cer');
        /* dd($archivoSign); */
        // Verificar la firma
        $verificado = openssl_verify($contenidoOriginal, $archivoSign, $clavePublica, OPENSSL_ALGO_SHA256);
        /* dd($verificado); */
        if ($verificado === 1) {
            echo "La firma es válida. El archivo no ha sido alterado y proviene del remitente correcto.";
        } elseif ($verificado === 0) {
            echo "La firma es inválida. El archivo ha sido alterado o la clave pública no es correcta.";
        } else {
            echo "Error al verificar la firma.";
        }
    }

    public function hash_sig_gz($fecha){
        /* $a=Storage::get('public/26_VINSERVIMEI_20230912.TXT');
        $b=Storage::disk('public')->get('dolphin_key.key');
           $c=Storage::disk('public')->get('dolphin_key_pub.pub'); */

        $txt=Storage::disk('public')->allFiles($fecha."/CDR");

            // Cargar la clave privada desde un archivo PEM privada
            $privateKey = openssl_pkey_get_private(Storage::disk('public')->get('produccion/firmados/dolphin_private.key'));

        foreach ($txt as $key => $value) {
            if (strpos($value, '.TXT') !== false) {
                $separ=explode('/',$value);
                $cantida=count($separ)-1;
                $sep=explode('.',$separ[$cantida]);
                $dataToSign=Storage::disk('public')->get($value);
                  /*  dd($sep[0]); */
                   /*  dd($privateKey); */
                    // Firmar los datos utilizando la clave privada
                    //(datos a firmar,valor donde se guadara la llamada de exito,clave en formato pen,algoritmo de firma)
                    openssl_sign($dataToSign, $signature, $privateKey, OPENSSL_ALGO_SHA256);
                    // Base64 codificar la firma para almacenarla o transmitirla
                    /*  $base64Signature = base64_encode($signature); */
                    /* dd($signature); */

                    // Guardar la firma en un archivo o transmitirla según tus necesidades
                    Storage::disk('public')->put($fecha."/CDR/".$sep[0].'.sign', $signature);
                    /* file_put_contents(storage_path('app/public/101/pruebasrenteseg/'.$sep[0].'.sign'), $signature); */

                    // Liberar los recursos
                    openssl_free_key($privateKey);
                    // Comprimir el contenido
                    $compressedContent = gzencode($dataToSign, 9); // Nivel de compresión 9 (máximo)

                    // Nombre del archivo comprimido
                    $compressedFileName = $sep[0].'.TXT.gz';

                    // Guardar el archivo comprimido en el sistema de archivos de Laravel
                    Storage::disk('public')->put($fecha."/CDR/".$compressedFileName, $compressedContent);
                    // Storage::put($compressedFileName, $compressedContent);
                    echo "Firma generada y guardada en '".$sep[0].".sign'.";
            }
        }
    }
}
