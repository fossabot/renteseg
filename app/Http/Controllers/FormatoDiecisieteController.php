<?php
namespace App\Http\Controllers;

use App\Mail\FormatoEmailRenteseg;
use App\Models\FormatoDiecisiete;
use App\Models\RentesegApi;
use DateInterval;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use stdClass;

class FormatoDiecisieteController extends Controller
{
    public function create(Request $request)
    {
        try {
            // DB::beginTransaction();
            //validamos los  campos enviados por renteseg
            $validator = Validator::make($request->all(), [
                "fechaMensaje" => "required",
                "codigoMensaje" => "required",
                "idProceso" => "required|max:20",
                "numServicio" => "required|digits:9|integer",
                "imei" => "required|digits:15|integer",
                "imsi" => "required|digits:15|integer",
                "accion" => "required"
            ],[
                "fechaMensaje.required" => "RENRC000036",
                "codigoMensaje.required" => "RENRC000040",
                "idProceso.required" => "RENRC000044",
                "idProceso.max" => "RENRC000045",
                "numServicio.required" => "RENRC000024",
                "numServicio.digits" => "RENRC000025",
                "numServicio.integer" => "RENRC000027",
                "imei.required" => "RENRC000006",
                "imei.digits" => "RENRC000007",
                "imei.integer" => "RENRC000009",
                "imsi.required" => "RENRC000031",
                "imsi.digits" => "RENRC000032",
                "imsi.integer" => "RENRC000034"
            ]);

            $idFormato17 = FormatoDiecisiete::create([
                    "fec_hor_men" => $request['fechaMensaje'],
                    "codigo_mensaje" => $request['codigoMensaje'],
                    "num_secuencial_renteseg" => $request['idProceso'],
                    "num_servicio" => $request['numServicio'],
                    "imei" => $request['imei'],
                    "imsi" => $request['imsi'],
                    "accion_realizar" => intval($request['accion']),
                    "subsana" => ($validator->fails()) ? "S" : "N",
                    "json_error" => ($validator->fails()) ? json_encode($validator->errors()) : ""
                ]);
            // DB::commit();

            if ($validator->fails())
            {
                $errors = json_decode($validator->errors());
                $onlyKeys = Arr::flatten($errors); // Retorna todos los values de un array

                $this->sendEmail("FORMATO 17: ERROR AL GENERAR Y PROCESAR EL TELÉFONO: ".$request['numServicio'], "<br><b>Imei: </b>".$request['imei'].
                                "<br><b>Imsi: </b>".$request['imsi']." <br><b>Error: </b>".$onlyKeys[0]." <br><b>Fecha Mensaje: </b>".$request['fechaMensaje']);
                return response([
                    "fechaMensaje" => $request['fechaMensaje'],
                    "codigoMensaje" => $request['codigoMensaje'],
                    "idProceso" => $request['idProceso'],
                    "codigoRechazo" => $onlyKeys[0]
                ]);
            }

            # Bloqueo y desblqoueo
            if (in_array(intval($request['accion']), [1, 2, 3, 4, 5, 6, 7, 12]))
            {
                $buscarCodRenteseg = FormatoDiecisiete::buscarPorMotivoRenteseg($request['accion']);
                $rowBuscarPorMovil = FormatoDiecisiete::buscarPorMovil($request['numServicio']);

                if (!$rowBuscarPorMovil) {
                    $message = 'Se produjo un error al buscar el número del abonado.';
                    $this->editarErrorFormato17($idFormato17->id, $message);
                    throw new Exception($message);
                }

                $action = 'B';
                /* if (intval($request['accion']) == 12) # Desbloqueo
                {
                    $action = "D";
                    $rowBuscarPorMovil->id_motivo = 3;
                    $objAthonet = json_decode(RentesegApi::enableEstatusService($request['imsi']));

                    $this->sendEmail("FORMATO 17: NUEVA PETICIÓN DE DESBLOQUEO A ".$request['numServicio'],
                        "Datos: <br><b>Imei: </b>".$request['imei']." <br><b>Imsi: </b>".$request['imsi']." <br><b>Fecha Mensaje: </b>".$request['fechaMensaje']);
                }else{ # Bloqueos

                    $objAthonet = json_decode(RentesegApi::disableEstatusService($request['imsi']));
                    $this->sendEmail("FORMATO 17: NUEVA PETICIÓN DE BLOQUEO A ".$request['numServicio'],
                        "Datos: <br><b>Imei: </b>".$request['imei']." <br><b>Imsi: </b>".$request['imsi']." <br><b>Fecha Mensaje: </b>".$request['fechaMensaje']);
                } */

                // if (intval($objAthonet->code) == 0)
                //     throw new Exception('Se producto un error al bloquear en ATHONET: '.$objAthonet->code);

                $responseFtpOperator = RentesegApi::generateFtpOperator($request['imei'], $action); #4
                // if (!$responseFtpOperator)
                //     throw new Exception('Se producto un error al enviar el FTP.');
                $objAthonet=1;
                if ($rowBuscarPorMovil and $objAthonet == 1) # Guardar en SIG
                {
                    /* FormatoDiecisiete::updateDesactivarEstadoAbonado($rowBuscarPorMovil->id_abonado, ($action == "B") ? 2 : 1);
                    FormatoDiecisiete::updateEstadoSim($request['imsi'], ($action == "B") ? 2 : 1); */

                    $rowBuscarPorMovil->telefono_reporta = NULL;
                    $rowBuscarPorMovil->codigo_reporte = NULL;
                    $rowBuscarPorMovil->fecha_bloqueo_desbloqueo = date('Y-m-d H:i:s');
                    $rowBuscarPorMovil->fec_reg = date('Y-m-d H:i:s');
                    $rowBuscarPorMovil->usu_reg = 'jvega';
                    $rowBuscarPorMovil->activo = 'S';
                    $rowBuscarPorMovil->numero_abonado = $request['numServicio'];
                    $rowBuscarPorMovil->imei = $request['imei'];
                    $rowBuscarPorMovil->imsi = $request['imsi'];
                    $rowBuscarPorMovil->num_documento_legal = NULL;
                    $rowBuscarPorMovil->obs = isset($buscarCodRenteseg->descripcion) ? $buscarCodRenteseg->descripcion : NULL;;
                    $rowBuscarPorMovil->motivo_bloque_renteseg = isset($buscarCodRenteseg->id) ? $buscarCodRenteseg->id : NULL;
                    $rowBuscarPorMovil->estado_validacion = "S";

                    $save = FormatoDiecisiete::guardarBloqueoAbonado((Array)$rowBuscarPorMovil);
                    if (!$save)
                    {
                        $message = 'Se producto un error al guardar bloqueo en SIG.';
                        $this->editarErrorFormato17($idFormato17->id, $message);
                        throw new Exception($message);
                    }
                }
            }

            #sms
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

                $responseSms = RentesegApi::sendSmsApi($request['numServicio'], $texto_sms_update);
                if ($responseSms == 0)
                {
                    $message = 'Se producto un error al enviar SMS al abonado.';
                    $this->editarErrorFormato17($idFormato17->id, $message);
                    throw new Exception($message);
                }

                $this->sendEmail("FORMATO 17: NUEVA PETICIÓN DE BLOQUEO, PREVIO ENVÍO DE SMS A ".$request['numServicio'], "Datos: <br><b>Imei: </b>".$request['imei'].
                                "<br><b>Imsi: </b>".$request['imei']." <br><b>Sms: </b>".$texto_sms_update." <br><b>Fecha Mensaje: </b>".$request['fechaMensaje']);

                if ($idFormato17)
                {
                    $updateForm = FormatoDiecisiete::findOrfail($idFormato17->id);
                    $updateForm->envio_sms = 1;
                    $updateForm->text_sms = $texto_sms_update;
                    $updateForm->fecha_envio_sms = date('Y-m-d H:i:s');
                    $updateForm->update();
                }else{
                    $message = 'Se producto un error al editar Formato 17.';
                    $this->editarErrorFormato17($idFormato17->id, $message);
                    throw new Exception($message);
                }
            }

            // DB::commit();
            return response([
                "fechaMensaje" => date('Ymdhis'),
                "codigoMensaje" => $request['codigoMensaje'],
                "idProceso" => $request['idProceso']
            ]);
        }
        catch (Exception $ex)
        {
            $this->sendEmail("ERROR AL GENERAR FORMATO 17", "Mostrar los errores: <br> ".$ex->getMessage());
            // DB::rollBack();
            //devolveremos un RENRC000000 que esun error de la aplicacion
            return response([
                "fechaMensaje" => date('Ymdhis'),
                "codigoMensaje" => $request['codigoMensaje'],
                "idProceso" => $request['idProceso'],
                "codigoRechazo" => 'RENRC000000'
            ], 400);
            Log::info("error en el foramto 17: ".$ex->getMessage());
        }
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

    public function robotSmsBloqueo()
    {
        try {
            $list = FormatoDiecisiete::buscarSmsEnviados();
            foreach ($list as $key => $item)
            {
                $createDate = new DateTime($item->fecha_envio_sms);
                $dateNow = new DateTime(date('Y-m-d H:i:s'));
                # Agregar 12 horas
                $createDate->add((new DateInterval('PT12H')));
                $dateAdd = $createDate->format('Y-m-d H:i:s');

                if ($dateAdd <= $dateNow->format('Y-m-d h:i:s'))
                {
                    $listMotivoBlock = ["","","","","","","","","BIN", "BCD", "BLB", "BEX"];
                    $requestM = [
                        "fec_hor" => $item->fec_hor_men,
                        "codigo_mensaje" => $item->codigo_mensaje,
                        "num_secuencial_renteseg" => $item->num_secuencial_renteseg,
                        "num_servicio" => $item->num_servicio,
                        "fec_hor_blo_des" => date('Ymdhis'),
                        "imei" => $item->imei,
                        "motsupension_reactservicio" => $listMotivoBlock[intval($item->accion_realizar)]
                    ];

                    $requestBlock = new Request($requestM);
                    $objResponse19 = json_decode(FormatoDiecinueveController::store($requestBlock));

                    $buscarCodRenteseg = FormatoDiecisiete::buscarPorMotivoRenteseg($item->accion_realizar);
                    $rowBuscarPorMovil = FormatoDiecisiete::buscarPorMovil($item->num_servicio);

                    if ($objResponse19->mensaje == 'Correcto')
                    {
                        $responseFtpOperator = RentesegApi::generateFtpOperator($item['imei']); #2
                        if ($responseFtpOperator)
                        {
                            $objAthonet = json_decode(RentesegApi::disableEstatusService($item['imei'])); #3
                            if (intval($objAthonet->code) == 0)
                            {
                                # Enviar correo de falla
                                throw new Exception('Se producto un error al bloquear en ATHONET: '.$item['imei']);
                            }
                        }else{
                            # Enviar correo de falla
                            throw new Exception('Se producto un error al enviar el FTP.');
                        }

                    }else{
                        # Enviar correo de falla
                        throw new Exception('Se producto un error al enviar el Formato 19.');
                    }

                    if (!$rowBuscarPorMovil)
                        throw new Exception('Se producto un error al buscar el número.');

                    if ($rowBuscarPorMovil and $objResponse19->codigo == 1 and $objAthonet->code == 1) # Guardar en SIG
                    {
                        $rowBuscarPorMovil->telefono_reporta = NULL;
                        $rowBuscarPorMovil->codigo_reporte = NULL;
                        $rowBuscarPorMovil->fecha_bloqueo_desbloqueo = date('Y-m-d h:i:s');
                        $rowBuscarPorMovil->fec_reg = date('Y-m-d h:i:s');
                        $rowBuscarPorMovil->usu_reg = 'jvega';
                        $rowBuscarPorMovil->activo = 'S';
                        $rowBuscarPorMovil->numero_abonado = $item->num_servicio;
                        $rowBuscarPorMovil->imei = $item->imei;
                        $rowBuscarPorMovil->imsi = $item->imsi;
                        $rowBuscarPorMovil->num_documento_legal = NULL;
                        $rowBuscarPorMovil->obs = isset($buscarCodRenteseg->descripcion) ? $buscarCodRenteseg->descripcion : NULL;;
                        $rowBuscarPorMovil->motivo_bloque_renteseg = isset($buscarCodRenteseg->id) ? $buscarCodRenteseg->id : NULL;

                        $save = FormatoDiecisiete::guardarBloqueoAbonado((Array)$rowBuscarPorMovil);
                        if (!$save){
                            throw new Exception('Se producto un error al guardar bloqueo en SIG.');
                        }
                    }
                }
            }

            FormatoDiecisiete::actualizarSmsBloqueado();
            return response(['rta' => 'ok']);
        } catch (Exception $th)
        {
            DB::rollBack();
            return response([
                "fechaMensaje" => date('Ymdhis'),
                "error" => $th->getMessage()
            ], 200);
        }
    }

    public function editarErrorFormato17($code, $errorJson)
    {
        $updateForm = FormatoDiecisiete::findOrfail($code);
        $updateForm->json_error = $errorJson;
        $updateForm->subsana = "S";
        $updateForm->update();
    }

    public function sendEmail($subject, $body)
    {
        $datos = [
            'type_subject' => $subject,
            'message' => $body
        ];
        Mail::to(['danzt159_ag@hotmail.com', 'danzt159vdga9@gmail.com'])->send(new FormatoEmailRenteseg($datos));
    }
}
