<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormatotresRequeste;
use App\Models\RentesegApi;
use App\Models\testrenteseg;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Psy\Util\Json;

class test_api extends Controller
{
    public function blockunblok( Request $request){
        $token=Json::encode(RentesegApi::getToken());
        dd($token);
        $a=testrenteseg::unblockbloc($token,$request);

    }
}
