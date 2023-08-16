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
        $token=RentesegApi::getToken();
        /* dd($request); */
        $a=testrenteseg::unblockbloc($token["token"],$request->all());
        dd($a);
    }

    public function getEffectiveDate( Request $request){
        $token=RentesegApi::getToken();
        /* dd($request); */
        $a=testrenteseg::getEffectiveDate($token["token"],$request->all());
        dd($a);
    }

    public function getLine( Request $request){
        $token=RentesegApi::getToken();
        /* dd($request); */
        $a=testrenteseg::getEffectiveDate($token["token"],$request->all());
        dd($a);
    }

}
