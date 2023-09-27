<?php

namespace App\Http\Controllers;

use App\Models\RentesegApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Psy\Util\Json;

class RentesegApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function getToken()
    {
        echo Json::encode(RentesegApi::getToken());
    }

    public function rentesegSecuencia()
    {
        $token = RentesegApi::getToken();
        echo Json::encode(RentesegApi::getSecuencia($token['token']));
    }
    public function rentesegSecuenciatest()
    {
        $token = RentesegApi::getToken();
        echo Json::encode(RentesegApi::getSecuenciados($token['token']));
    }

    public function rentesegEffectiveDate(Request $request)
    {
        // '[
        //     "fechaMensaje" => "20221027101251",
        //     "codigoMensaje" => "102",
        //     "idProceso" => "8784884848",
        //     "numServicio" => "985623698",
        //     "imei" => 498815265402728,
        //     "fechaHoraBloqDesbloq" => "20221027101251",
        //     "motivoBloqDesbloq" => "BSP"
        // ]'

        //Junior

        $token = RentesegApi::getToken([]);
        $validator = Validator::make($request->all(), [
            'fechaMensaje' => 'required',
            'codigoMensaje' => 'required',
            'idProceso' => 'required',
            'numServicio' => 'required',
            'imei' => 'required',
            'fechaHoraBloqDesbloq' => 'required',
            'motivoBloqDesbloq' => 'required',
        ]);

        if ($validator->fails())
            return json_encode($validator->errors());

        echo Json::encode(RentesegApi::getEffectiveDate($token['token'], $request->all()));
    }

    public function rentesegUnblock(Request $request)
    {
        $token = RentesegApi::getToken([]);
        // [
        //     "fechaMensaje" => "20221027101251",
        //     "codigoMensaje" => "101",
        //     "idProceso" => "545488841484",
        //     "numServicio" => "985623698",
        //     "imsi" => "498815265402728",
        //     "imei" => "498815265402728",
        //     "medioReporte" => "1",
        //     "fuenteReporte" => "2",
        //     "motivoReporte" => "P",
        //     "fechaReporte" => "20221027101251",
        //     "nombreUsuario" => "Carlos",
        //     "apellidoPaternoUsuario" => "Borja",
        //     "apellidoMaternoUsuario" => "Grado",
        //     "tipoDocumento" => "1",
        //     "numeroDocumento" => "534652504"
        // ];
        $validator = Validator::make($request->all(), [
            'fechaMensaje' => 'required',
            'codigoMensaje' => 'required',
            'idProceso' => 'required',
            'numServicio' => 'required',
            'imsi' => 'required',
            'imei' => 'required',
            'medioReporte' => 'required',
            'fuenteReporte' => 'required',
            'motivoReporte' => 'required',
            'fechaReporte' => 'required',
            'nombreUsuario' => 'required',
            'apellidoPaternoUsuario' => 'required',
            'apellidoMaternoUsuario' => 'required',
            'tipoDocumento' => 'required',
            'numeroDocumento' => 'required'
        ]);

        if ($validator->fails())
            return json_encode($validator->errors());

        echo Json::encode(RentesegApi::getEffectiveDate($token['token'], $request->all()));
    }

    public function rentesegLine(Request $request)
    {
        $token = RentesegApi::getToken([]);

        // [
        //     "fechaMensaje" => "20221027101251",
        //     "codigoMensaje" =>  "201",
        //     "idProceso" =>  "001545484",
        //     "numServicio" =>  "985623698",
        //     "imei" =>  "498815265402728",
        //     "imsi" =>  "498815265402728"
        // ]

        $validator = Validator::make($request->all(), [
            "fechaMensaje" => "required",
            "codigoMensaje" => "required",
            "idProceso" => "required",
            "numServicio" => "required",
            "imei" => "required",
            "imsi" => "required"
        ]);

        if ($validator->fails())
            return json_encode($validator->errors());

        echo Json::encode(RentesegApi::getLine($token['token'], $request->all()));
    }


    public function block_unblock(Request $request){
        $token=RentesegApi::getToken($a=1);//obtenemos token de renteseg

        $response=RentesegApi::getUnblock($token["token"],$request->all());

        return $response;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
