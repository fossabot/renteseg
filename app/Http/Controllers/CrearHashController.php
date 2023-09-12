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
        $privateKey = $rsa->createKey(2048);
       /*  $privkey=
        dd($privateKey); */
        // Ruta donde guardar la clave privada
        $privateKeyPath = storage_path('app/public/dolphin_key.key');
        $publicKeyPath = storage_path('app/public/dolphin_key_pub.pub');
        $archivo_genear=storage_path('app/public/26_VINSERVIMEI_20230908.TXT');
        // Guardar la clave privada en un archivo PEM
        file_put_contents($privateKeyPath, $privateKey['privatekey']);
        file_put_contents($publicKeyPath, $privateKey['publickey']);
        file_put_contents($archivo_genear, "");
        dd($privateKey);
        return "Clave privada generada y guardada en 'dolphin_key.pem'.";
    }
    public function hash_sig(){
        $a=Storage::get('public/26_VINSERVIMEI_20230912.TXT');
        $b=Storage::disk('public')->get('dolphin_key.key');
        $c=Storage::disk('public')->get('dolphin_key_pub.pub');
       /*  dd($b,$c); */
        // Datos que deseas firmar
        $dataToSign = Storage::get('public/.gitignore');
        // Cargar la clave privada desde un archivo PEM privada
        $privateKey = openssl_pkey_get_private(Storage::disk('public')->get('dolphin_key.key'));

       /*  dd($privateKey); */
        // Firmar los datos utilizando la clave privada
        //(datos a firmar,valor donde se guadara la llamada de exito,clave en formato pen,algoritmo de firma)
        openssl_sign($dataToSign, $signature, $privateKey, OPENSSL_ALGO_SHA256);

        // Base64 codificar la firma para almacenarla o transmitirla
        $base64Signature = base64_encode($signature);

        // Guardar la firma en un archivo o transmitirla según tus necesidades
        file_put_contents(storage_path('app/public/26_VINSERVIMEI_20230912.sign'), $base64Signature);

        // Liberar los recursos
        openssl_free_key($privateKey);

        echo "Firma generada y guardada en '26_VINSERVIMEI_20230912.sign'.";
    }
}
