<?php

namespace App\Http\Controllers;

use App\Models\FormatoDiecisiete;
use App\Models\RentesegApi;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;

class FormatoDiecisieteController extends Controller
{
    public function create(Request $request)
    {
        // dd($request['idProceso']);
        $validator = Validator::make($request->all(), [
            'fechaMensaje' => 'required',
            'codigoMensaje' => 'required',
            'idProceso' => 'required|digits:20',
            "numServicio" => 'required|digits:9|integer',
            'imei' => 'required|digits:15|integer',
            'imsi' => 'required|digits:15|integer',
            'accion' => 'required'
        ],[
            "fechaMensaje.required" => "RENRC000036",
            "codigoMensaje.required" => "RENRC000040",
            "idProceso.required" => "RENRC000044",
            "idProceso.digits" => "RENRC000045",
            "numServicio.required" => "RENRC000024",
            "numServicio.digits" => "RENRC000025",
            "numServicio.integer" => "RENRC000027",
            "imei.required" => "RENRC000006",
            "imei.digits" => "RENRC000007",
            "imei.integer" => "RENRC000009",
            "imsi.required" => "RENRC000031",
            "imsi.digits" => "RENRC000032",
            "imsi.integer" => "RENRC000034",
            // "imei.imeiLuhn" => [
            //     "imeiLuhn", function ($attibute, $value, $fail)
            //     {
            //         if ($this->convertImeiLuhn($value) == $value)
            //             $fail('RENRC000010');
            //     }
            // ]
        ]);

        if ($validator->fails())
        {
            $errors = json_decode($validator->errors());
            $onlyKeys = Arr::flatten($errors); // Retorna todos los values de un array

            // Guardar en DB JSON de error
            return response([
                "fechaMensaje" => date('Ymdhis'),
                "codigoMensaje" => $request['codigoMensaje'],
                "idProceso" => $request['idProceso'],
                "codigoRechazo" => $onlyKeys[0]
            ]);
        }

        $idFormato17 = FormatoDiecisiete::create([
            "fec_hor_men" => date('Ymdhis'),
            "codigo_mensaje" => $request['codigoMensaje'],
            "num_secuencial_renteseg" => $request['idProceso'],
            "num_servicio" => $request['numServicio'],
            "imei" => $request['imei'],
            "imsi" => $request['imsi'],
            "accion_realizar" => intval($request['accion'])
        ]);

        # Bloqueo
        if (in_array(intval($request['accion']), [1, 2, 3, 4, 5, 6, 7]))
        {
            $listMotivoBlock = ["","BSP","BII","BIS","BIN","BCD","BLB","BEX"];
            $requestM = [
                "fec_hor" => $request['fechaMensaje'],
                "codigo_mensaje" => "102",
                "num_secuencial_renteseg" => $request['idProceso'],
                "num_servicio" => $request['numServicio'],
                "fec_hor_blo_des" => date('Ymdhis'),
                "imei" => $request['imei'],
                "motsupension_reactservicio" => $listMotivoBlock[intval($request['accion'])]
            ];

            $request3 = new Request($requestM);
            $obj = FormatoDiecinueveController::store($request3);
            # accion para bloquear
            return response(['message' => 'bloquear', 'sds' => $obj]);
        }

        if (in_array(intval($request['accion']), [8, 9, 10, 11]))
        {
            $texto8 = "Hola cliente DOLPHIN, el IMEI del equipo terminal móvil es detectado inválido y será bloqueado en un plazo máximo de dos días hábiles, de recibido el SMS.";
            $texto9 = "Hola cliente DOLPHIN, el IMEI del equipo terminal móvil es detectado duplicado o clonado y será bloqueado en un plazo máximo de dos días hábiles de recibido este SMS.";
            $texto10 = "Hola cliente DOLPHIN, el IMEI del equipo terminal móvil no ha sido encontrado en lista blanca ni en la lista negra, debiendo tramitar su registro en un plazo máximo de dos días hábiles de recibido este SMS, caso contrario será bloqueado.";
            $texto11 = "El equipo terminal móvil excede cantidad permitida adquirida en extranjero, y será bloqueado en un plazo máximo de dos días hábiles, de recibido este SMS.";

            $texto_sms_update = $texto8;
            $textDecode = str_replace(' ','%20', utf8_decode(($texto8)));

            if (intval($request['accion'] == 9)){
                $textDecode = str_replace(' ','%20', utf8_decode(trim($texto9)));
                $texto_sms_update = $texto9;
            }

            if (intval($request['accion'] == 10)){
                $textDecode = str_replace(' ','%20', utf8_decode(trim($texto10)));
                $texto_sms_update = $texto10;
            }

            if (intval($request['accion'] == 11)){
                $textDecode = str_replace(' ','%20', utf8_decode(trim($texto11)));
                $texto_sms_update = $texto11;
            }

            $responseSms = RentesegApi::sendSmsApi($request['numServicio'], $textDecode);

            if ($idFormato17)
            {
                $updateForm = FormatoDiecisiete::findOrfail($idFormato17->id);
                $updateForm->envio_sms = 1;
                $updateForm->text_sms = $texto_sms_update;
                $updateForm->fecha_envio_sms = date('Y-m-d h:i:s');
                $updateForm->update();
            }
            return response(['message' => 'SMS', "sendSms" => $responseSms, "id" => $idFormato17->id]);
        }

        if (in_array(intval($request['accion']), [12]))
        {
            $requestM = [
                "fec_hor" => $request['fechaMensaje'],
                "codigo_mensaje" => "102",
                "num_secuencial_renteseg" => $request['idProceso'],
                "num_servicio" => $request['numServicio'],
                "fec_hor_blo_des" => date('Ymdhis'),
                "imei" => $request['imei'],
                "motsupension_reactservicio" => "DMJ"
            ];

            $request3 = new Request($requestM);
            $obj = FormatoDiecinueveController::store($request3);
            return response(['message' => 'desbloquear']);
        }

        return response([
            "fechaMensaje" => date('Ymdhis'),
            "codigoMensaje" => $request['codigoMensaje'],
            "idProceso" => $request['idProceso'],
        ]);
    }

    public function convertImeiLuhn($number)
    {
        $sum = 0;
        foreach (str_split($number) as $clave => $num)
        {
            $clave = $clave+1;
            $num_nuevo = 0;
            if (($clave % 2) == 0) {
                $num_nuevo = $num*2;
            }else {
                $num_nuevo = $num;
            }
            $sum += array_sum( str_split($num_nuevo) );
        }

        return "$number".($sum * 9) % 10;
    }
}
