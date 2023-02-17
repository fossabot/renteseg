<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormatotresRequeste;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;

class test_api extends Controller
{
    public function test( Request $request){

        $a=FormatoTresContoller::store($request);

        dd($a);
    }
}
