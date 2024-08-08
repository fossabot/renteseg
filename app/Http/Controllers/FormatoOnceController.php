<?php
namespace App\Http\Controllers;

use App\Mail\FormatoEmailRenteseg;
use App\Models\FormatoOnce;
use App\Models\FormatoUno;
use Carbon\Carbon;
use Dotenv\Validator;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use phpseclib3\Crypt\RC2;

class FormatoOnceController extends Controller
{
    public function index(Request $request)
    {
        try {
            DB::beginTransaction();
            $i = 0;
            $errors = [];
            $date = Carbon::parse(date('Ymd'));
            $find=$date->format('Y-m-d');
            $dateYesterday = $date->subDay()->format('Ymd');
            //$dateYesterday = '20240319';
            $dateYesterday_formato = $request['fecha'];
            $AllImeiImsi = FormatoOnce::getAllChangesForDayjulio($dateYesterday);

            foreach ($AllImeiImsi as $key => $oneImsi)
            {
                $i++;
                $numFila = str_pad($i, 8, "0", STR_PAD_LEFT);
                $numTelefonico = $oneImsi->numero_telefonico;
                $imei = trim($oneImsi->imei);
                $fechaHoraPrimeraVinculacion = $oneImsi->fecha_hora_primera_vinculacion;
                $imsi = trim($oneImsi->imsi);
                $abonadoTipo = $oneImsi->tipo_abonado;
                $tipoDocumentoAbonado = intval($oneImsi->tipo_documento_abonado);
                $numDocumentoAbonado = $oneImsi->num_documento_abonado;
                $imeiModificado = $oneImsi->imei_modificado;
                $imeiLuhn = $this->cambiarImeiLuhn($imeiModificado);

                if (strlen($numTelefonico) <> 9){
                    $errors['numTelefonico'] = "Error en la longitud del número telefónico.";
                }
                if (strlen($imei) <> 15){
                    $errors['imei'] = "Error en la longitud del imei.";
                }

                FormatoOnce::create([
                    'num_fila' => $numFila,
                    'num_servicio' => $numTelefonico,
                    'imei' => $imei,
                    'fec_hor_vinculacion' => $fechaHoraPrimeraVinculacion,
                    'imsi' => $imsi,
                    'tipo_abonado' => $abonadoTipo,
                    'tipo_doc_legal' => $tipoDocumentoAbonado,
                    'numdocumento' => $numDocumentoAbonado,
                    'imei_luhn' => $imeiLuhn,
                    'subsana' => (count($errors) > 0) ? "S" : "N"
                ]);
            }

            #Enviar correo
            $asuntoMail = (count($errors) > 0) ? "ERROR AL GENERAR FORMATO 11" : "FORMATO 11 GENERADO CORRECTAMENTE";
            $bodyMail = (count($errors) > 0) ? "Mostrar los errores: ".implode(' </br> ',$errors) : "No se encontraron errores al generar Formato 11 de abonados";
            $datos = [
                'type_subject' => $asuntoMail,
                'message' => $bodyMail
            ];
            Mail::to(['danzt159vdga9@gmail.com', 'danzt159_ag@hotmail.com'])->send(new FormatoEmailRenteseg($datos));

            $descripcionFila = "";
            //$rowsFormatOnce = FormatoOnce::where([['subsana', '=', 'N'],['fec_hor_vinculacion','like',$dateYesterday.'%']])->get();
            $rowsFormatOnce = FormatoOnce::where([['subsana', '=', 'N'],['fecha_creacion','like',$find.'%']])->get();

            foreach ($rowsFormatOnce as $key => $rowFormatOnce)
            {
                $fila = $rowFormatOnce->num_fila;
                $numeroTelf = $rowFormatOnce->num_servicio;
                // $imei = $rowFormatOnce->imei;
                $imei_luhn = $rowFormatOnce->imei_luhn;
                $fecHorVinculacion = $rowFormatOnce->fec_hor_vinculacion;
                $imsi = $rowFormatOnce->imsi;
                $tipoAbonado = $rowFormatOnce->tipo_abonado;
                $tipoDocLegal = $rowFormatOnce->tipo_doc_legal;
                $numDocumento = $rowFormatOnce->numdocumento;
                $codigoSubsanacion = $rowFormatOnce->codigo_subsanacion;

                $descripcionFila .= "$fila|$numeroTelf|$imei_luhn|$fecHorVinculacion|$imsi|$tipoAbonado|$tipoDocLegal|$numDocumento|$codigoSubsanacion";
                if ($key < count($rowsFormatOnce) - 1)
                    $descripcionFila .= "\n";
            }

            $media = '';
             // Storage::disk('sftp_claro')->put('Bloqueo_IMEI/IN/F11/26_VINSERVIMEI_'.$dateYesterday.'.txt', $descripcionFila);
            // if (!empty($descripcionFila)){}
            $fileName =$dateYesterday_formato.'/26_VINSERVIMEI_'.$dateYesterday_formato.'.TXT';
            $media = Storage::disk('public')->put($fileName, $descripcionFila);

            DB::commit();
            return response(['state' => 1, 'message' => "Formato 11 generado correctamente, ".count($rowsFormatOnce)." registros.", 'media' => $media]);

        } catch (Exception $ex)
        {
            $datos = [
                'type_subject' => "ERROR AL GENERAR FORMATO 11" ,
                'message' => "Mostrar los errores: ".implode(' </br> ',$errors).' <br><strong>Obervacviones: </strong>'.$ex->getMessage()
            ];
            Mail::to(['danzt159vdga9@gmail.com', 'danzt159_ag@hotmail.com'])->send(new FormatoEmailRenteseg($datos));

            DB::rollback();
            return response(['error' => $ex->getMessage()], 400);
        }
    }

    public function getAllVinculaciones(Request $request)
    {
        try {
            DB::beginTransaction();
            $i = 0;
            $errors = [];
            $date = Carbon::parse(date('Ymd'));
            $dateYesterday = $date->subDay()->format('Ymd');
            //$dateYesterday = '20240319';
            $dateYesterday_formato = $request['fecha'];
            $AllImeiImsi = FormatoOnce::getAllChangesForDay($dateYesterday);

            foreach ($AllImeiImsi as $key => $oneImsi)
            {
                $i++;
                $numFila = str_pad($i, 8, "0", STR_PAD_LEFT);
                $numTelefonico = $oneImsi->numero_telefonico;
                $imei = trim($oneImsi->imei);
                $fechaHoraPrimeraVinculacion = $oneImsi->fecha_hora_primera_vinculacion;
                $imsi = trim($oneImsi->imsi);
                $abonadoTipo = $oneImsi->tipo_abonado;
                $tipoDocumentoAbonado = intval($oneImsi->tipo_documento_abonado);
                $numDocumentoAbonado = $oneImsi->num_documento_abonado;
                $imeiModificado = $oneImsi->imei_modificado;
                $imeiLuhn = $this->cambiarImeiLuhn($imeiModificado);

                if (strlen($numTelefonico) <> 9){
                    $errors['numTelefonico'] = "Error en la longitud del número telefónico.";
                }
                if (strlen($imei) <> 15){
                    $errors['imei'] = "Error en la longitud del imei.";
                }

                FormatoOnce::create([
                    'num_fila' => $numFila,
                    'num_servicio' => $numTelefonico,
                    'imei' => $imei,
                    'fec_hor_vinculacion' => $fechaHoraPrimeraVinculacion,
                    'imsi' => $imsi,
                    'tipo_abonado' => $abonadoTipo,
                    'tipo_doc_legal' => $tipoDocumentoAbonado,
                    'numdocumento' => $numDocumentoAbonado,
                    'imei_luhn' => $imeiLuhn,
                    'subsana' => (count($errors) > 0) ? "S" : "N"
                ]);
            }

            #Enviar correo
            $asuntoMail = (count($errors) > 0) ? "ERROR AL GENERAR FORMATO 11" : "FORMATO 11 GENERADO CORRECTAMENTE";
            $bodyMail = (count($errors) > 0) ? "Mostrar los errores: ".implode(' </br> ',$errors) : "No se encontraron errores al generar Formato 11 de abonados";
            $datos = [
                'type_subject' => $asuntoMail,
                'message' => $bodyMail
            ];
            Mail::to(['danzt159vdga9@gmail.com', 'danzt159_ag@hotmail.com', 'sigilvilcaj@gmail.com'])->send(new FormatoEmailRenteseg($datos));

            $descripcionFila = "";
            $rowsFormatOnce = FormatoOnce::whereDate('fecha_creacion', date('Ymd'))->where('subsana', 'N')->orderBy('num_fila','asc')->get();
            foreach ($rowsFormatOnce as $key => $rowFormatOnce)
            {
                $fila = $rowFormatOnce->num_fila;
                $numeroTelf = $rowFormatOnce->num_servicio;
                // $imei = $rowFormatOnce->imei;
                $imei_luhn = $rowFormatOnce->imei_luhn;
                $fecHorVinculacion = $rowFormatOnce->fec_hor_vinculacion;
                $imsi = $rowFormatOnce->imsi;
                $tipoAbonado = $rowFormatOnce->tipo_abonado;
                $tipoDocLegal = $rowFormatOnce->tipo_doc_legal;
                $numDocumento = $rowFormatOnce->numdocumento;
                $codigoSubsanacion = $rowFormatOnce->codigo_subsanacion;

                $descripcionFila .= "$fila|$numeroTelf|$imei_luhn|$fecHorVinculacion|$imsi|$tipoAbonado|$tipoDocLegal|$numDocumento|$codigoSubsanacion";
                if ($key < count($rowsFormatOnce) - 1)
                    $descripcionFila .= "\n";
            }

            $media = '';
             // Storage::disk('sftp_claro')->put('Bloqueo_IMEI/IN/F11/26_VINSERVIMEI_'.$dateYesterday.'.txt', $descripcionFila);
            // if (!empty($descripcionFila)){}
            $fileName = $dateYesterday_formato.'/26_VINSERVIMEI_'.$dateYesterday_formato.'.TXT';
            $media = Storage::disk('public')->put($fileName, $descripcionFila);

            DB::commit();
            return response(['state' => 1, 'message' => "Formato 11 generado correctamente, ".count($rowsFormatOnce)." registros.", 'media' => $media]);

        } catch (Exception $ex)
        {
            $datos = [
                'type_subject' => "ERROR AL GENERAR FORMATO 11" ,
                'message' => "Mostrar los errores: ".implode(' </br> ',$errors).' <br><strong>Obervacviones: </strong>'.$ex->getMessage()
            ];
            Mail::to(['danzt159vdga9@gmail.com', 'danzt159_ag@hotmail.com','sigilvilcaj@gmail.com'])->send(new FormatoEmailRenteseg($datos));

            DB::rollback();
            return response(['error' => $ex->getMessage()], 400);
        }
    }

    public function cambiarImeiLuhn($number)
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
            $sum += array_sum(str_split($num_nuevo));
        }

        return "$number".($sum * 9) % 10;
    }



    public function crearsub() {
        $descripcionFila = "";
        $fecha=date('Ymd');
        $i=0;
        $rowsFormatOnce = FormatoOnce::whereDate('fecha_creacion', $fecha)->where('ruta_sftp', 'ERROR')->orderBy('num_fila','asc')->get();
        foreach ($rowsFormatOnce as $key => $rowFormatOnce)
        {
            $i++;
            $fila = str_pad($i, 8, "0", STR_PAD_LEFT);
            $numeroTelf = $rowFormatOnce->num_servicio;
            // $imei = $rowFormatOnce->imei;
            $imei_luhn = $rowFormatOnce->imei_luhn;
            $fecHorVinculacion = $rowFormatOnce->fec_hor_vinculacion;
            $imsi = $rowFormatOnce->imsi;
            $tipoAbonado = $rowFormatOnce->tipo_abonado;
            $tipoDocLegal = $rowFormatOnce->tipo_doc_legal;
            $numDocumento = $rowFormatOnce->numdocumento;
            $codigoSubsanacion = $rowFormatOnce->codigo_subsanacion;

            $descripcionFila .= "$fila|$numeroTelf|$imei_luhn|$fecHorVinculacion|$imsi|$tipoAbonado|$tipoDocLegal|$numDocumento|$codigoSubsanacion";
            if ($key < count($rowsFormatOnce) - 1)
                $descripcionFila .= "\n";
        }

        $media = '';
         // Storage::disk('sftp_claro')->put('Bloqueo_IMEI/IN/F11/26_VINSERVIMEI_'.$dateYesterday.'.txt', $descripcionFila);
        // if (!empty($descripcionFila)){}
        $fileName = $fecha.'/26_VINSERVIMEI_'.$fecha.'_SUB.TXT';
        $media = Storage::disk('public')->put($fileName, $descripcionFila);
    }
}
