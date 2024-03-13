<?php

namespace App\Http\Controllers;

use App\Models\formatotres;
use App\Models\RentesegApi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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
        echo Json::encode(RentesegApi::getSecuencia($token['token']));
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

        $token=RentesegApi::getToken();//obtenemos token de renteseg
        $sequenciaR=json_decode(RentesegApi::getSecuencia($token["token"])["response"]);//llamamos a la api para obtener la fecha del proceso y el id de proceso
        $request->merge(['fec_hor_men' => $sequenciaR->fechaMensaje]);
        $request->merge(['num_secuencial_renteseg' => $sequenciaR->idProceso]);
        /* usamos el metro create para hacer el insert en la tabla */
        DB::beginTransaction();
        $formatotres=formatotres::create($request->all());
        $response=RentesegApi::getUnblock($token["token"],$formatotres);
        DB::rollBack();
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

    public function createformato511($date='20230922')
    {
        $datos = DB::table("renteseg.imei_duplicado_clonado_fase3_renteseg")->select('*')->orderBy("num_fila", 'ASC')->get();
        $descripcionFila = "";

        foreach ($datos as $key => $rowFormatOnce)
        {
            $fila = $rowFormatOnce->num_fila;
            $imei = $rowFormatOnce->imei;
            $modalidad = $rowFormatOnce->modalidad;
            $num_servicio = $rowFormatOnce->num_ser_movil;
            $imsi = $rowFormatOnce->imsi;
            $cod_subsanacion = $rowFormatOnce->cod_subsanacion;
            $subsana = $rowFormatOnce->subsana;
            $imei_luhn = $rowFormatOnce->imei_luhn;

            $descripcionFila .= "$fila|$imei_luhn|$modalidad|$num_servicio|$imsi|$cod_subsanacion";
            if ($key < count($datos) - 1)
                $descripcionFila .= "\n";
        }

        // if (!empty($descripcionFila))
        $fileName = '5-11/26_IMEI_CLONADOS_'.$date.'.TXT';
        Storage::disk('public')->put($fileName, $descripcionFila);
        echo 'createformato511';
    }

    public function createformato7a($date='20230922')
    {
        $datos = DB::table("renteseg.formato7a_fase3_renteseg")->select('*')->orderBy("num_fila", 'ASC')->get();
        $descripcionFila = "";

        foreach ($datos as $key => $rowFormatOnce)
        {
            $fila = $rowFormatOnce->num_fila;
            $fecha_hora_retiro = $rowFormatOnce->fecha_hora_retiro;
            $pais_origen_retirado = $rowFormatOnce->pais_origen_retirado;
            $consecionario = $rowFormatOnce->consecionario;
            $codigo_subsanacion = $rowFormatOnce->codigo_subsanacion;
            $subsana = $rowFormatOnce->subsana;
            $imei_luhn = $rowFormatOnce->imei_luhn;

            $descripcionFila .= "$fila|$imei_luhn|$fecha_hora_retiro|$pais_origen_retirado|$consecionario|$codigo_subsanacion";
            if ($key < count($datos) - 1)
                $descripcionFila .= "\n";
        }

        // if (!empty($descripcionFila))
        $fileName = 'F7A/26_RETIRADOS_SPI_'.$date.'.TXT';
        Storage::disk('public')->put($fileName, $descripcionFila);
        echo '26_RETIRADOS_SPI_';
    }

    public function createformat8($date='202309')
    {
        $datos = DB::table("renteseg.formato8_fase3_renteseg")->select('*')->orderBy("num_fila", 'ASC')->get();
        $descripcionFila = "";

        foreach ($datos as $key => $rowFormatOnce)
        {
            $fila = $rowFormatOnce->num_fila;
            // $imei = $rowFormatOnce->imei;
            $motivo_reporte = $rowFormatOnce->motivo_reporte;
            $codigo_subsanacion = $rowFormatOnce->codigo_subsanacion;
            $subsana = $rowFormatOnce->subsana;
            $imei_luhn = $rowFormatOnce->imei_luhn;

            $descripcionFila .= "$fila|$imei_luhn|$motivo_reporte|$codigo_subsanacion";
            if ($key < count($datos) - 1)
                $descripcionFila .= "\n";
        }

        // if (!empty($descripcionFila))
        $fileName = 'F8/26_INOPEN_'.$date.'.TXT';
        Storage::disk('public')->put($fileName, $descripcionFila);
        echo '26_INOPEN_';
    }

    public function createformat12($date='20230922')
    {
        $datos = DB::table("renteseg.formato12_fase3_renteseg")->select('*')->orderBy("num_fila", 'ASC')->get();
        $descripcionFila = "";

        foreach ($datos as $key => $rowFormatOnce)
        {
            $fila = $rowFormatOnce->num_fila;
            // $imei = $rowFormatOnce->imei;
            $imei_luhn = $rowFormatOnce->imei_luhn;
            $uso_equipo = $rowFormatOnce->uso_equipo;
            $codigo_subsanacion = $rowFormatOnce->codigo_subsanacion;
            $subsana = $rowFormatOnce->subsana;

            $descripcionFila .= "$fila|$imei_luhn|$uso_equipo|$codigo_subsanacion";
            if ($key < count($datos) - 1)
                $descripcionFila .= "\n";
        }

        // if (!empty($descripcionFila)){}
        $fileName = 'F12/26_EQSERV_'.$date.'_SUB.TXT';
        Storage::disk('public')->put($fileName, $descripcionFila);

        echo '26_EQSERV_';
    }

    public function createformatListaExcepciones($date='20230922')
    {
        $datos = DB::table("renteseg.lista_exepciones_fase3_renteseg")->select('*')->where('fecha_declara','=',$date)
                ->orderBy("num_fila", 'ASC')->get();
        $descripcionFila = "";

        foreach ($datos as $key => $rowFormatOnce)
        {
            $fila = $rowFormatOnce->num_fila;
            // $imei = $rowFormatOnce->imei;
            $imei_luhn = $rowFormatOnce->imei_luhn;
            $operacion = $rowFormatOnce->operacion;
            $numero_servicio = $rowFormatOnce->numero_servicio;
            $imsi = $rowFormatOnce->imsi;
            $codigo_subsanacion = $rowFormatOnce->codigo_subsanacion;
            $subsana = $rowFormatOnce->subsana;

            $descripcionFila .= "$fila|$operacion|$imei_luhn|$numero_servicio|$imsi|$codigo_subsanacion";
            if ($key < count($datos) - 1)
                $descripcionFila .= "\n";
        }

        // if (!empty($descripcionFila)){}
        $fileName = 'EXEPCION/26_EXCEPCIONES_'.$date.'.TXT';
        Storage::disk('public')->put($fileName, $descripcionFila);

        echo '26_EXCEPCIONES_';
    }

    public function createformat20($date='20230922')
    {
        $datos = DB::table("renteseg.formato20_fase3_renteseg")->select('*')->where('fecha_declara','=',$date)
                ->orderBy("num_fila", 'ASC')->get();
        $descripcionFila = "";

        foreach ($datos as $key => $rowFormatOnce)
        {
            $fila = $rowFormatOnce->num_fila;
            $tipo = $rowFormatOnce->tipo;
            $accion = $rowFormatOnce->accion;
            $fecha_hora_bloqueo_desbloqueo = $rowFormatOnce->fecha_hora_bloqueo_desbloqueo;
            $codigo_subsanacion = $rowFormatOnce->codigo_subsanacion;
            $subsana = $rowFormatOnce->subsana;
            $imei_luhn = $rowFormatOnce->imei_luhn;

            $descripcionFila .= "$fila|$imei_luhn|$tipo|$accion|$fecha_hora_bloqueo_desbloqueo|$codigo_subsanacion";
            if ($key < count($datos) - 1)
                $descripcionFila .= "\n";
        }

        // if (!empty($descripcionFila)){}
        $fileName = 'F20/26_BDGSMAYOTROSPAISES_'.$date.'.TXT';
        Storage::disk('public')->put($fileName, $descripcionFila);

        echo '26_BDGSMAYOTROSPAISES_';
    }

}
