<?php
namespace App\Http\Controllers;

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
            // $dateYesterday = $date->subDay()->format('Ymd');
            $dateYesterday = $request['fecha'] ;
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
                $tipoDocumentoAbonado = $oneImsi->tipo_documento_abonado;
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
            $bodyMail = (count($errors) > 0) ? "Mostrar los errores: ".implode(' </br> ',$errors) : "No se encontraron errores al generar el envío de registro de abonados";

            // Mail::raw($bodyMail, function ($message) use ($asuntoMail)
            // {
            //     $message->from('sigilvilcaj@gmail.com', 'Julio Cesar');
            //     $message->sender('sigilvilcaj@gmail.com', 'Sigil Vilca');
            //     // $message->to('john@johndoe.com', 'John Doe');
            //     // $message->cc('john@johndoe.com', 'John Doe');
            //     // $message->bcc('john@johndoe.com', 'John Doe');
            //     $message->subject($asuntoMail);
            //     $message->priority(1);
            // });

            $descripcionFila = "";
            $rowsFormatOnce = FormatoOnce::where([['fec_hor_vinculacion', 'like', '%'.$dateYesterday.'%'], ['subsana', '=', 'N']])->get();
            foreach ($rowsFormatOnce as $key => $rowFormatOnce)
            {
                $fila = $rowFormatOnce->num_fila;
                $numeroTelf = $rowFormatOnce->num_servicio;
                $imei = $rowFormatOnce->imei;
                $fecHorVinculacion = $rowFormatOnce->fec_hor_vinculacion;
                $imsi = $rowFormatOnce->imsi;
                $tipoAbonado = $rowFormatOnce->tipo_abonado;
                $tipoDocLegal = $rowFormatOnce->tipo_doc_legal;
                $numDocumento = $rowFormatOnce->numdocumento;

                $descripcionFila .= "$fila|$numeroTelf|$imei|$fecHorVinculacion|$imsi|$tipoAbonado|$tipoDocLegal|$numDocumento";
                if ($key < count($rowsFormatOnce) - 1)
                    $descripcionFila .= "\n";
            }

            if (!empty($descripcionFila))
                Storage::disk('public')->put('F11/26_VINSERVIMEI_'.$dateYesterday.'.txt', $descripcionFila);

            DB::commit();
            return response(['state' => 1, 'message' => "Formato 11 generado correctamente, ".count($rowsFormatOnce)." registros."]);

        } catch (Exception $ex) {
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
}
