<?php

namespace App\Http\Controllers;

use App\Mail\FormatoUnoMail;
use App\Models\FormatoUno;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class FormatoUnoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {

            DB::beginTransaction();
            $listViewImei = FormatoUno::getLastImeiWithView();
            $i = 0;
            foreach ($listViewImei as $key => $viewImei)
            {
                $i++;
                $numFila = str_pad($i, 8, "0", STR_PAD_LEFT);
                $cambioNumeroTelef = '2';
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
                $origenEquipoTerminalMovil = !empty($viewImei->origen_equipo) ? $viewImei->origen_equipo : null;
                $fechaDeclaracionJurada = !empty($viewImei->fecha_declaracion_jurada) ? $viewImei->fecha_declaracion_jurada : null;
                $fechaActualizacion = date('Ymd');
                $imeiModificado = $viewImei->imei_modificado;
                $imei_luhn = $this->cambiarImeiLuhn($imeiModificado);

                # Realizar validaciones
                $errors = [];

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
                    'fecha_declarado' => $imeiModificado,
                    'subsana' => (count($errors) > 0) ? 'S' : 'N'
                ]);
            }

            DB::commit();

            # Enviar correo
            $asuntoMail =( count($errors) > 0) ? "ERROR AL GENERAR FORMATO RA" : "FORMATO RA GENERADO CORRECTAMENTE";
            $bodyMail = (count($errors) > 0) ? "Mostrar los errores: " : "No se encontraron errores al generar el envio de registro de abonados";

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

            // Mail::ra(['desarrollador01@dolphin.pe', 'cesar.valdivia@dolphin.pe' , 'igor.medina@dolphin.pe'])
            //         ->send(new FormatoUnoMail($asuntoMail, $bodyMail));

            # Leer los datos almacenados en renteseg
            $rowsFormat1 = FormatoUno::where('subsana', '=', 'N')->get();

            foreach ($rowsFormat1 as $key => $row)
            {
                $fila = $row->num_fila;
                $cambio_num = $row->cambio_num;
                $num_servicio = $row->num_servicio;
                $titular_servicio = $row->titular_servicio;
                $tipo_abonado = $row->tipo_abonado;
                $nom_abonado = $row->nom_abonado;
                $apepaterno_abonado = $row->apepaterno_abonado;
                $apematerno_abonado = $row->apematerno_abonado;
                $razon_social = $row->razon_social;
                $tipo_doc_legal = $row->tipo_doc_legal;
                $numdocumento = $row->numdocumento;
                $nom_representante = $row->nom_representante;
                $apepaterno_representante = $row->apepaterno_representante;
                $tipdocumento_representante = $row->tipdocumento_representante;
                $numdocumento_representante = $row->numdocumento_representante;
                $nacionalidad_abonado = $row->nacionalidad_abonado;
                $imsi = $row->imsi;
                $tipo_contratacion = $row->tipo_contratacion;
                $modalidad_contrato = $row->modalidad_contrato;
                $fec_hor_activacion = $row->fec_hor_activacion;
                $estado_servicio = $row->estado_servicio;
                $motivo_suspension = $row->motivo_suspension;
                $motivo_baja = $row->motivo_baja;
                $vinculacion_servicio = $row->vinculacion_servicio;
                $imei = $row->imei;
                $fec_hor_vinculacion = $row->fec_hor_vinculacion;
                $orig_equip_terminal = $row->orig_equip_terminal;
                $fec_declaracion_jurada = $row->fec_declaracion_jurada;
                $fec_actualizacion = $row->fec_actualizacion;
                $imei_luhn = $row->imei_luhn;
                $fecha_declarado = $row->fecha_declarado;

                $descripcionfila = $row->num_fila.'|'.$row->cambio_num.'|'.$row->num_servicio.'|'.$row->titular_servicio.
                                   "|".$row->tipo_abonado."|".$row->nom_abonado."|".$row->apepaterno_abonado."|".$row->apematerno_abonado.
                                   "|";
            }

            return response(['state' => 1]);

        } catch (Exception $ex) {
            DB::rollback();
            return response(['error' => $ex->getMessage()], 400);
        }
    }

    function cambiarImeiLuhn($number)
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
            $sum += array_sum( str_split($num_nuevo));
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
