<?php

namespace App\Http\Controllers;

use App\Mail\FormatoEmailRenteseg;
use App\Mail\FormatoUnoMail;
use App\Models\FormatoUno;
use Carbon\Carbon;
use Exception;
use Hamcrest\Type\IsNumeric;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

use function PHPUnit\Framework\isNull;

class FormatoUnoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $errors = [];
        $success = [];

        try {

            DB::beginTransaction();
            $i = 0;
            $date = Carbon::parse(date('Ymd'));
            $dateprimer = Carbon::parse(date('Ymd'));
            $dateprimer =$dateprimer->format('Ymd');
            $fechaparara = $date->format('Y-m-d');
            $dateYesterday = $date->subDay()->format('Ymd');
            $dateYesterday_formato = $request['fecha'];
            $listViewImei = FormatoUno::getLastImeiWithView($fechaparara);
            Log::alert("inicio RA");
            //dd($dateprimer);
            Log::warning($listViewImei);
            //$listViewImei = FormatoUno::getBaseRA($dateYesterday);
            /* dd($listViewImei); */
            foreach ($listViewImei as $key => $viewImei)
            {
                $i++;
                $numFila = str_pad($i, 8, "0", STR_PAD_LEFT);
                $cambioNumeroTelef = 2;
                $numServicioTelef = $viewImei->numero_telefonico;
                $titularidadServicio = 1;
                $tipoAbonado = $viewImei->tipo_abonado;
                $nombresAbonado = !empty($viewImei->nombre_abonado) ? $viewImei->nombre_abonado : null;
                $apellidosPaternoAbonado = !empty($viewImei->ape_pat_abonado) ? $viewImei->ape_pat_abonado : null;
                $apellidosMaternoAbonado = !empty($viewImei->ape_mat_abonado) ? $viewImei->ape_mat_abonado : null;
                $razonSocial = $viewImei->razon_social;
                $tipoDocumentoLegal = intval($viewImei->tipo_documento_abonado);
                $numDocumentoLegal = $viewImei->num_documento_abonado;
                $nombresRepresentanteLegal = $viewImei->nom_rep_legal;
                $apellidoPaternoRepresentanteLegal = $viewImei->ape_pat_rep_legal;
                $apellidoMaternaRepresentanteLegal = $viewImei->ape_mat_rep_legal;
                $tipoDocumentoPresentanteLegal = intval($viewImei->tip_doc_rep_legal);
                $numeroPresentanteLegal = $viewImei->num_doc_rep_legal;
                $nacionalidadAbonado = $viewImei->nacionalidad_abonado;
                $imsi = $viewImei->imsi;
                $tipoContratacion = '1';
                $modalidadContrato = $viewImei->modalidad_contrato;
                $fechayHoraActivacion = $viewImei->fecha_activacion;
                $estadoServicio = intval($viewImei->estado_servicio);
                $motivoSuspensionServicio = $viewImei->motivo_suspension;
                $motivoBajaServicio = $viewImei->motivo_baja;
                $vinculacionServicio = $viewImei->vinculacion_servicio;
                $imei = $viewImei->imei;
                $fechaHoraPrimeraVinculacion = $viewImei->fecha_hora_primera_vinculacion;
                $origenEquipoTerminalMovil = $viewImei->vinculacion_servicio==2?'':2;
                $fechaDeclaracionJurada = null;

                if($viewImei->vinculacion_servicio==2 and $viewImei->fecha_actualizacion=='') {

                    $fechaActualizacion = $dateYesterday;
                    $test=1;
                }else{
                    //$fechaActualizacion =$viewImei->fecha_actualizacion;
                    $fechaActualizacion=$dateYesterday;
                    $test=2;
                }
                $imeiModificado = $viewImei->imei_modificado;

                $imei_luhn = $imeiModificado==''? '':$this->cambiarImeiLuhn($imeiModificado);
                //ACTUALIZACION -PORTABILIDAD 
                if (substr($numServicioTelef, 0, 3) == '926') {
                        $tipoContratacion = '1';
                    } else {
                        $tipoContratacion = '2';
                    }
                // CAMPO 1
                if (strlen($numFila) == 8 and is_numeric($numFila)){
                    array_push($success, 1);
                }else{
                    array_push($errors, 1);
                }

                // CAMPO 2
                if ($cambioNumeroTelef == 1 or $cambioNumeroTelef == 2){
                    array_push($success, 2);
                }else{
                    array_push($errors, 2);
                }

                // CAMPO 3
                if(!empty($numServicioTelef) and strlen($numServicioTelef) == 9 and is_numeric($numServicioTelef) and $numServicioTelef[0] == 9){
                    array_push($success, 3);
                }else{
                    array_push($errors, 3);
                }

                // CAMPO 4
                $titularidad = ['', 1, 2, 3];
                if(strlen($titularidadServicio) == 1 and is_numeric(($titularidadServicio)) and $titularidad[$titularidadServicio]) {
                    array_push($success, 4);
                }else{
                    array_push($errors, 4);
                }

                // CAMPO 5
                $abonado = ['',1, 2];
                if(!empty($tipoAbonado) and is_numeric(($tipoAbonado)) and $abonado[$tipoAbonado])
                    array_push($success, 5);
                else
                    array_push($errors, 5);

                // CAMPO 6
                if($tipoAbonado == 1 and strlen($nombresAbonado) <= 60)
                    array_push($success, 6);
                else if ($tipoAbonado == 2)
                    array_push($success, 6);
                else
                    array_push($errors,6);

                // CAMPO 7
                if($tipoAbonado == 1 and strlen($apellidosPaternoAbonado) <= 40)
                    array_push($success, 7);
                else if ($tipoAbonado == 2)
                    array_push($success, 7);
                else
                    array_push($errors,7);

                // CAMPO 8
                if(($tipoAbonado == 1 and strlen($apellidosMaternoAbonado) <= 40) or $tipoAbonado == 2)
                    array_push($success, 8);
                else
                    array_push($errors, 8);

                //validar campo 9
                if(($tipoAbonado == 2 and strlen($razonSocial) <= 100) or $tipoAbonado == 1)
                    array_push($success,9);
                else
                    array_push($errors,9);

                // validar campo 10
                if (strlen($tipoDocumentoLegal)==1 and is_numeric($tipoDocumentoLegal))
                {
                    if($tipoAbonado == 1 and in_array($tipoDocumentoLegal, [3,4,5]))
                        array_push($errors, 10);
                    else if($tipoAbonado == 2 and $tipoDocumentoLegal != 2)
                        array_push($errors, 10);
                    else
                        array_push($success, 10);
                }else
                    array_push($errors, 10);

                // validar campo 11
                if (strlen($numDocumentoLegal) <= 20)
                {
                    if($tipoDocumentoLegal == 1 and strlen($numDocumentoLegal) !=8)
                        array_push($errors,11);
                    elseif($tipoDocumentoLegal == 2 and strlen($numDocumentoLegal) !=11)
                        array_push($errors,11);
                    elseif(($tipoDocumentoLegal ==1 or $tipoDocumentoLegal ==2) and !is_numeric($numDocumentoLegal))
                        array_push($errors,11);
                    else
                        array_push($success,11);
                }else
                    array_push($errors, 11);

                // validar campo 12
                if (strlen($nombresRepresentanteLegal) <= 60)
                    array_push($success, 12);
                else
                    array_push($errors, 12);

                // validar campo 13
                if(strlen($apellidoPaternoRepresentanteLegal) <= 40)
                    array_push($success,13);
                else
                    array_push($errors,13);

                // validar campo 14
                if(strlen($apellidoMaternaRepresentanteLegal) <= 40)
                {
                    array_push($success,14);
                }else{
                    array_push($errors,14);
                }

                //validar campo 15
                if(strlen($tipoDocumentoPresentanteLegal)==1 and is_numeric($tipoDocumentoPresentanteLegal)){
                    array_push($success,15);
                }else{
                    array_push($errors,15);
                }

                // validar 16
                if (strlen($numeroPresentanteLegal) <= 20)
                {
                    if($tipoDocumentoPresentanteLegal == 1 and strlen($numeroPresentanteLegal) !=8 and !is_numeric($numeroPresentanteLegal))
                        array_push($errors,16);
                    elseif($tipoDocumentoPresentanteLegal !=1 and strlen($numeroPresentanteLegal) > 20)
                        array_push($errors,16);
                    else
                        array_push($success,16);
                }else
                    array_push($errors, 16);

                // Validar campo 17
                if($tipoAbonado == 2 and strlen($nacionalidadAbonado)==3 and $nacionalidadAbonado !="PER")
                    array_push($errors, 17);
                else
                    array_push($success, 17);

                // Validar campo 18
                if ($vinculacionServicio == 1 and !empty($imsi) and strlen($imsi)==15)
                    array_push($success, 18);
                else if ($vinculacionServicio == 2 and empty($imsi))
                    array_push($success, 18);
                else if (substr(trim($imsi), 0,5) == "71619")
                    array_push($success, 18);
                else
                    array_push($errors, 18);

                // validar campo 19
                if(strlen($tipoContratacion) == 1 and $tipoContratacion > 0 and $tipoContratacion < 3)
                    array_push($success, 19);
                else
                    array_push($errors,19);

                // validar campo 20
                if($modalidadContrato == 1 or $modalidadContrato == 2 or $modalidadContrato == 3)
                    array_push($success, 20);
                else
                    array_push($errors,20);

                // validar campo 21
                if(!empty($fechayHoraActivacion) and strlen($fechayHoraActivacion)==14)
                    array_push($success, 21);
                else
                    array_push($errors,21);

                // validar campo 22
                if(!empty($estadoServicio) and in_array($estadoServicio, [1,2,3,4,5]))
                {
                    if ($estadoServicio == 5 and $vinculacionServicio != 2)
                        array_push($errors, 22);
                    else
                        array_push($success, 22);
                }else{
                    array_push($errors,22);
                }

                // validar 23
                $motivosSus = ['SSP', 'SIS', 'SLB', 'SIN', 'SCL', 'SCU', 'SEI', 'SAC', 'SUP', 'SRF'];
                if ($estadoServicio == 2)
                {
                    if (isset($motivosSus[$motivoSuspensionServicio]))
                        array_push($success, 23);
                    else
                        array_push($errors, 23);
                }

                // validar 24
                $motivosBaja = ['DSP', 'DIS', 'DLB', 'DIN', 'DCL', 'DCU', 'DEI', 'DAC', 'DUP', 'DRF'];
                if ($estadoServicio == 4)
                {
                    if (isset($motivosBaja[$motivoBajaServicio]))
                        array_push($success, 24);
                    else
                        array_push($errors, 24);
                }

                // validar 25
                if (strlen($vinculacionServicio) == 1 and ($vinculacionServicio == 1 or $vinculacionServicio == 2)){
                    array_push($success, 25);
                }else{
                    array_push($errors, 25);
                }

                // validar 26
                if($vinculacionServicio==1)
                {
                    if(strlen($imei_luhn) != 15)
                        array_push($errors, 26);
                }

                // validar campo 27
                if ($vinculacionServicio == 1)
                {
                    if(!empty($fechaHoraPrimeraVinculacion) and strlen($fechaHoraPrimeraVinculacion)==14)
                        array_push($success, 27);
                    else
                        array_push($errors, 27);
                }

                // validar campo 28
                if($vinculacionServicio == 1 and ($origenEquipoTerminalMovil == 1 or $origenEquipoTerminalMovil == 2 or $origenEquipoTerminalMovil == 3)){
                    array_push($success,28);
                }else if ($vinculacionServicio == 1 and empty($origenEquipoTerminalMovil)){
                    array_push($errors,28);
                }

                // validar campo 29
                if(!empty($nacionalidadAbonado) and $nacionalidadAbonado !="PER" and empty($fechaDeclaracionJurada)){
                    array_push($errors, 29);
                }else{
                    array_push($success, 29);
                }

                // validar campo 30
                if(empty($fechaActualizacion)){
                    array_push($errors, 30);
                }else{
                    array_push($success, 30);
                }

                // validar campo 31
                if(empty($fechaActualizacion)){
                    array_push($errors, 30);
                }else{
                    array_push($success, 30);
                }

                $validarrenteseginsert=[   'num_fila' => $numFila,
                'cambio_num' => $cambioNumeroTelef,
                'num_servicio' => $numServicioTelef,
                'titular_servicio' => $titularidadServicio,
                'tipo_abonado' => $tipoAbonado,
                'nom_abonado' => $nombresAbonado,
                'apepaterno_abonado' => $apellidosPaternoAbonado,
                'apematerno_abonado' => $apellidosMaternoAbonado,
                'razon_social' => $razonSocial,
                'tipo_doc_legal' => $tipoDocumentoLegal,
                'numdocumento' => $numDocumentoLegal,
                'nom_representante' => $nombresRepresentanteLegal,
                'apepaterno_representante' => $apellidoPaternoRepresentanteLegal,
                'apematerno_representante' => $apellidoMaternaRepresentanteLegal,
                'tipdocumento_representante' => $tipoDocumentoPresentanteLegal,
                'numdocumento_representante' => $numeroPresentanteLegal,
                'nacionalidad_abonado' => $nacionalidadAbonado,
                'imsi' => $imsi,
                'tipo_contratacion' => $tipoContratacion,
                'modalidad_contrato' => $modalidadContrato,
                'fec_hor_activacion' => $fechayHoraActivacion,
                'estado_servicio' => $estadoServicio,
                'motivo_suspension' => $motivoSuspensionServicio,
                'motivo_baja' => $motivoBajaServicio,
                'vinculacion_servicio' => $vinculacionServicio,
                'imei' => $imei,
                'fec_hor_vinculacion' => $fechaHoraPrimeraVinculacion,
                'orig_equip_terminal' => $origenEquipoTerminalMovil,
                'fec_declaracion_jurada' => $fechaDeclaracionJurada,
                'test'=>$test,
                'fec_actualizacion' => $fechaActualizacion,
                'imei_luhn' => $imei_luhn,
                'fecha_declarado' => $dateYesterday,
                'subsana' => (count($errors) > 0) ? 'S' : 'N'
                ];
                Log::info("datos a insertar renteseg ".$numFila,$validarrenteseginsert);
        FormatoUno::create([
                    'num_fila' => $numFila,
                    'cambio_num' => $cambioNumeroTelef,
                    'num_servicio' => $numServicioTelef,
                    'titular_servicio' => $titularidadServicio,
                    'tipo_abonado' => $tipoAbonado,
                    'nom_abonado' => $nombresAbonado,
                    'apepaterno_abonado' => $apellidosPaternoAbonado,
                    'apematerno_abonado' => $apellidosMaternoAbonado,
                    'razon_social' => $razonSocial,
                    'tipo_doc_legal' => $tipoDocumentoLegal,
                    'numdocumento' => $numDocumentoLegal,
                    'nom_representante' => $nombresRepresentanteLegal,
                    'apepaterno_representante' => $apellidoPaternoRepresentanteLegal,
                    'apematerno_representante' => $apellidoMaternaRepresentanteLegal,
                    'tipdocumento_representante' => $tipoDocumentoPresentanteLegal,
                    'numdocumento_representante' => $numeroPresentanteLegal,
                    'nacionalidad_abonado' => $nacionalidadAbonado,
                    'imsi' => $imsi,
                    'tipo_contratacion' => $tipoContratacion,
                    'modalidad_contrato' => $modalidadContrato,
                    'fec_hor_activacion' => $fechayHoraActivacion,
                    'estado_servicio' => $estadoServicio,
                    'motivo_suspension' => $motivoSuspensionServicio,
                    'motivo_baja' => $motivoBajaServicio,
                    'vinculacion_servicio' => $vinculacionServicio,
                    'imei' => $imei,
                    'fec_hor_vinculacion' => $fechaHoraPrimeraVinculacion,
                    'orig_equip_terminal' => $origenEquipoTerminalMovil,
                    'fec_declaracion_jurada' => $fechaDeclaracionJurada,
                    'fec_actualizacion' => $fechaActualizacion,
                    'imei_luhn' => $imei_luhn,
                    'fecha_declarado' => $dateYesterday,
                    'subsana' => (count($errors) > 0) ? 'S' : 'N'
                ]);
            }

            /* $dateYesterday = '20230922'; */
            # Leer los datos almacenados en renteseg
            $descripcionFila = "";
            $rowsFormatOne = FormatoUno::where([['fecha_declarado', '=', $dateYesterday]])->orderBy('num_fila','asc')->get();
            foreach ($rowsFormatOne as $key => $row)
            {
                $fila = $row->num_fila;
                $cambioNum = $row->cambio_num;
                $numServicioTelf = $row->num_servicio;
                $titularServicio = $row->titular_servicio;
                $tipoAbonado = $row->tipo_abonado;
                $nombresAbonado = $row->nom_abonado;
                $apePaternoAbonado = $row->apepaterno_abonado;
                $apeMaternoAbonado = $row->apematerno_abonado;
                $razonSocial = $row->razon_social;
                $tipoDocLegal = $row->tipo_doc_legal;
                $numDocumento = $row->numdocumento;
                $nomRepresentante = $row->nom_representante;
                $apepaternoRepresentante = $row->apepaterno_representante;
                $apematernoRepresentante = $row->apematerno_representante;
                $tipoDocuRepresentante = $row->tipdocumento_representante;
                $numDocuLegalRepresentante = $row->numdocumento_representante;
                $nacionalidadAbonado = $row->nacionalidad_abonado;
                $imsi = $row->imsi;
                $tipoContratacion = $row->tipo_contratacion;
                $modalidadContrato = $row->modalidad_contrato;
                $fecHoraActivacion = $row->fec_hor_activacion;
                $estadoServicio = $row->estado_servicio;
                $motivoSuspension = $row->motivo_suspension;
                $motivo_BajaServ = $row->motivo_baja;
                $vinculacionServicio = $row->vinculacion_servicio;
                $imei = $row->imei;
                $fecHoraVinculacion = $row->fec_hor_vinculacion;
                $origenEquipoTerminal = $row->orig_equip_terminal;
                $fecDeclaracionJurada = $row->fec_declaracion_jurada;
                $fecActualizacion = $row->fec_actualizacion;
                $imeiLuhn = $row->imei_luhn;
                $numServicioAnterior = $row->num_servicio_anterior;
                $codigoSubsanacion = $row->codigo_subsanacion;

                $descripcionFila .= $fila.'|'.
                                    $cambioNum.'|'.
                                    $numServicioTelf.'|'.
                                    $titularServicio."|".
                                    $tipoAbonado."|".
                                    $nombresAbonado."|".
                                    $apePaternoAbonado."|".
                                    $apeMaternoAbonado."|".
                                    $razonSocial."|".
                                    $tipoDocLegal."|".
                                    $numDocumento."|".
                                    $nomRepresentante."|".
                                    $apepaternoRepresentante."|".
                                    $apematernoRepresentante."|".
                                    $tipoDocuRepresentante."|".
                                    $numDocuLegalRepresentante."|".
                                    $nacionalidadAbonado."|".
                                    $imsi."|".
                                    $tipoContratacion."|".
                                    $modalidadContrato."|".
                                    $fecHoraActivacion."|". //21
                                    $estadoServicio."|". //22
                                    $motivoSuspension."|". //23
                                    $motivo_BajaServ."|". //24
                                    $vinculacionServicio."|". //25
                                    $imeiLuhn."|". //26
                                    $fecHoraVinculacion."|". //27
                                    $origenEquipoTerminal."|". //28
                                    $fecDeclaracionJurada."|". // 29
                                    $fecActualizacion."|".
                                    $numServicioAnterior."|".
                                    $codigoSubsanacion; //30

                if ($key < count($rowsFormatOne)-1)
                    $descripcionFila .= "\n";
            }

            $media = '';
            // $media = Storage::disk('sftp_claro')->put('Bloqueo_IMEI/IN/RA/26_RA_'.$dateYesterday.'.txt', $descripcionFila);
            // if (!empty($descripcionFila)){}
            $fileName = $dateYesterday_formato.'/26_RA_'.$dateYesterday_formato.'.TXT';
            //$fileName = $dateYesterday_formato.'/26_RA_inicio_'.$dateYesterday_formato.'.TXT';
            $media = Storage::disk('public')->put($fileName, $descripcionFila);

            # Enviar correo
            $asuntoMail = (count($errors) > 0) ? "ERROR AL GENERAR FORMATO RA" : "FORMATO RA GENERADO CORRECTAMENTE";
            $bodyMail = (count($errors) > 0) ? "Mostrar los errores: ".implode(' </br> ',$errors) : "No se encontraron errores al generar el envio de registro de abonados.";
            $datos = [
                'type_subject' => $asuntoMail,
                'message' => $bodyMail
            ];
            Mail::to(['alert@dolphin.pe', 'soporte@dolphin.pe'])->send(new FormatoEmailRenteseg($datos));
            DB::commit();
            return response(['state' => 1 , 'message' => "Formato RA generado correctamente, ".count($rowsFormatOne)." registros.","errors" => implode('</br> ', $errors), 'media' => $media]);

        } catch (Exception $ex)
        {
            $datos = [
                'type_subject' => 'ERROR AL GENERAR FORMATO RA',
                'message' => "Mostrar los errores: <br> ".implode(' </br> ',$errors).' <br><strong>Obervaciones: </strong>'.$ex->getMessage()
            ];
            Mail::to(['alert@dolphin.pe', 'soporte@dolphin.pe'])->send(new FormatoEmailRenteseg($datos));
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
            }else{
              $num_nuevo = $num;
            }
            $sum += array_sum(str_split($num_nuevo));
        }

        return "$number".($sum * 9) % 10;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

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
