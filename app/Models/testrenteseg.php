<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class testrenteseg extends Model
{
    use HasFactory;


    public static function unblockbloc($token,$request){
        $response=Http::withOptions([
            'verify' => false
        ])
        ->acceptJson()
        ->withToken($token)
        ->post('https://172.16.10.55:30901/api/v1/imei/block/unblock',$request);

        $token = $response->body();
        $httpcode = $response->status();
        return ['response' =>json_decode($token), 'httpcode' => $httpcode];
    }

    public static function getEffectiveDate($token, $request)
    {

        $response=Http::withOptions([
            'verify' => false
        ])
        ->acceptJson()
        ->withToken($token)
        ->post('https://172.16.10.55:30901/api/v1/imei/effectivedate',$request);

        $token = $response->body();
        $httpcode = $response->status();
        return ['response' => json_decode($token), 'httpcode' => $httpcode];
    }

    public static function getLine($token, $pameters)
    {


            $response=Http::withOptions([
                'verify' => false
            ])
            ->acceptJson()
            ->withToken($token)
            ->post('https://172.16.10.55:30901/api/v1/registration/line',$pameters);

            $token = $response->body();
            $httpcode = $response->status();
        return ['response' => json_decode($token), 'httpcode' => $httpcode];
    }
}
