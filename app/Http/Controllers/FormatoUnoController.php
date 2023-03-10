<?php

namespace App\Http\Controllers;

use App\Mail\FormatoEmailRenteseg;
use App\Mail\FormatoUnoMail;
use App\Models\FormatoUno;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class FormatoUnoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {

            DB::beginTransaction();
            $i = 0;
            $errors = [];
            $success = [];
            $date = Carbon::parse(date('Ymd'));
            // $dateYesterday = $date->subDay()->format('Ymd');
            $dateYesterday = $request['fecha'] ;
            $listViewImei = FormatoUno::getLastImeiWithView($dateYesterday);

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
                $origenEquipoTerminalMovil = 2;
                $fechaDeclaracionJurada = null;
                $fechaActualizacion = $viewImei->fecha_actualizacion;
                $imeiModificado = $viewImei->imei_modificado;
                $imei_luhn = $this->cambiarImeiLuhn($imeiModificado);

                //VALIDA CAMPO 1 longitud de 8 y numerico
                if(strlen($numFila) == 8 and is_numeric($numFila)){
                    array_push($success,1);
                }else{
                    array_push($errors,1);
                }

                //VALIDA CAMPO 3 longitud de 9 y numerico
                if(strlen($numServicioTelef) == 9 and is_numeric($numServicioTelef)){
                    array_push($success,3);
                }else{
                    array_push($errors,3);
                }

                //validar campo 4 longitud 1 y numerico
                if(strlen($tipoAbonado) ==1 and is_numeric(($tipoAbonado))){
                    array_push($success,4);
                }else{
                    array_push($errors,4);
                }

                // validar campo 5  caracteres no mayor a 60
                if(strlen($nombresAbonado)<=60){
                    array_push($success,5);
                }else{
                    array_push($errors,5);
                }

                //validar campo 6 maximo 40
                if(strlen($apellidosPaternoAbonado) <= 40)
                {
                    //si el tipo de abonado es 1 y el valor es vacio se reemplaza por un punto
                    if($tipoAbonado == 1 and empty($apellidosPaternoAbonado)){
                        $apellidosPaternoAbonado=".";
                    }
                    array_push($success,6);
                }else{
                    array_push($errors,6);
                }

                //validar campo 7 maximo 40
                if(strlen($apellidosMaternoAbonado)<=40)
                {
                    //si el tipo de abonado es 1 y el valor es vacio se reemplaza por un punto
                    if($tipoAbonado==1 and empty($apellidosMaternoAbonado)){
                        $apellidosMaternoAbonado=".";
                    }
                    array_push($success,7);
                }else{
                    array_push($errors,7);
                }


                //validar campo 8 maximo 100
                if(strlen($razonSocial) <= 100)
                {
                    array_push($success,8);
                }else{
                    array_push($errors,8);
                }

                
                // validar campo 9 longitud de 2 y  si tipo abonado es 1 el documento no puede ser ruc
                if(strlen($tipoDocumentoLegal)==1 and $tipoAbonado==1 and $tipoDocumentoLegal != 2){
                    array_push($success,9);
                }// si tipo abonado 2 no puede ser otra cosa que ruc
                elseif(strlen($tipoDocumentoLegal)==1 and $tipoAbonado == 2 and $tipoDocumentoLegal == 2){
                    array_push($success,9);
                }else{

                    array_push($errors,9);
                }

                //validar campo 10
                //abonado dni no debe superar los 8 digitos
                if($numDocumentoLegal=="01" and strlen($numDocumentoLegal)==8){
                    array_push($success,10);
                }//abonado ruc no debe superar los 11 digitos
                elseif($numDocumentoLegal=="02" and strlen($numDocumentoLegal)==11){
                    array_push($success,10);
                }//abonado cualquier otro documento no mayor de 20 aracteres
                elseif($numDocumentoLegal !="01" and $numDocumentoLegal != "02" and strlen($numDocumentoLegal)<=20){
                    array_push($success,10);
                }else{
                    array_push($errors,10);
                }

                //validar campo 11 maximo 60
                if( $tipoAbonado == 2 and strlen($nombresRepresentanteLegal) <= 60){
                    array_push($success,11);
                }else{
                    array_push($errors,11);
                }

                //validar campo 12 maximo 40
                if(strlen($apellidoPaternoRepresentanteLegal)<=40){
                    //si el tipo de abonado es 2 y el valor es vacio se reemplaza por un punto
                    if($tipoAbonado==2 and empty($apellidoPaternoRepresentanteLegal)){
                        $apellidoPaternoRepresentanteLegal=".";
                    }
                    array_push($success,12);
                }else{
                    array_push($errors,12);
                }

                //validar campo 13 maximo 40
                if(strlen($apellidoMaternaRepresentanteLegal)<=40)
                {
                    //si el tipo de abonado es 2 y el valor es vacio se reemplaza por un punto
                    if($tipoAbonado==2 and empty($apellidoMaternaRepresentanteLegal)){
                        $apellidoMaternaRepresentanteLegal=".";
                    }
                    array_push($success,13);
                }else{
                    array_push($errors,13);
                }

                //validar campo 14  no aceptar ruc
                if(strlen($tipoDocumentoPresentanteLegal)==1 and $tipoDocumentoPresentanteLegal!=2){
                    array_push($success,14);
                }else{
                    array_push($errors,14);
                }

                //validar 15 si es dni solo 8 caracteres
                if($tipoAbonado == 2 and $tipoDocumentoPresentanteLegal ==1 and strlen($numeroPresentanteLegal)==8){
                    array_push($success,15);
                }//si es distinto al dni maximo 20 caracteres
                elseif($tipoAbonado == 2 and $tipoDocumentoPresentanteLegal !=1 and strlen($numeroPresentanteLegal)<=20){
                    array_push($success,15);
                }else{
                    array_push($errors,15);
                }

                //validar campo 16 solo 3 caracteres
                if($tipoAbonado == 1 and strlen($nacionalidadAbonado)==3){
                    array_push($success, 16);
                }elseif($tipoAbonado ==2 and $nacionalidadAbonado=="PER"){
                    array_push($success, 16);
                }else{
                    array_push($errors, 16);
                }

                // Validar campo 17 si es de tipo 1 el imsi tiene datos y a su vez es maximo de 15
                if ($vinculacionServicio == 1 and !empty($imsi) and strlen($imsi)==15) {
                    array_push($success, 17);
                }//si es 2 y el imsi esta vacio
                elseif ($vinculacionServicio == 2 and empty($imsi)){
                    array_push($success, 17);
                }else{
                    array_push($errors, 17);
                }

                //validar campo 18 solo contiene 1 caracter y solo se aceptan 1 2 y 3
                if(strlen($modalidadContrato) == 1 and $modalidadContrato > 0 and $modalidadContrato < 4){
                    array_push($success, 18);
                }else{
                    array_push($errors,18);
                }

                //validar campo 19 14 caracteres y no vacion
                if(!empty($fechayHoraActivacion) and strlen($fechayHoraActivacion)==14 ) {
                    array_push($success, 19);
                }else{
                    array_push($errors,19);
                }

                //validar campo 20 vacio y 2 caracteres
                if(!empty($estadoServicio) and strlen($estadoServicio) ==1 ){
                    array_push($success, 20);
                }else{
                    array_push($errors,20);
                }

                //validar 21 si el campo 20 es 02 no tiene que estar vacio y caracteres es 3
                if ($estadoServicio=="02" and !empty($motivoSuspensionServicio) and strlen($motivoSuspensionServicio)==3) {
                    array_push($success, 21);
                }elseif($estadoServicio !="02" and empty($motivoSuspensionServicio)){
                    array_push($success, 21);
                }else{
                    array_push($errors,21);
                }

                //validar 22 si el campo 20 es 02 no tiene que estar vacio y caracteres es 3
                if ($estadoServicio == "04" and !empty($motivoBajaServicio) and strlen($motivoBajaServicio)==3) {
                    array_push($success, 22);
                }// si  no es 04 no tiene que tener datos
                elseif($estadoServicio !="04" and empty($motivoBajaServicio)){
                    array_push($success, 22);
                }else{
                    array_push($errors,22);
                }

                //validar 23  solo 1 caracter y que no sea nulo
                if (strlen($vinculacionServicio) ==1 and !empty($vinculacionServicio)){
                    array_push($success, 23);
                }else{
                    array_push($errors,23);
                }

                //validar 24 si vinculacion es 1 y el ime esta con datos y la longitud es de 15
                if($vinculacionServicio ==1 and !empty($imei_luhn) and strlen($imei_luhn)==15){
                    array_push($success, 24);
                }// si la vinculacion es 2 y el imei esta vacio
                elseif($vinculacionServicio ==2 and empty($imei_luhn)){
                    array_push($success, 24);
                }else{
                    array_push($errors,24);
                }

                //validar campo 27 14 caracteres y no vacio
                if(!empty($fechaHoraPrimeraVinculacion) and strlen($fechaHoraPrimeraVinculacion)==14 ) {
                    array_push($success,27);
                }// si la vinculacion es 2  y esta vacio
                elseif($vinculacionServicio ==2 and empty($fechaHoraPrimeraVinculacion)){
                    array_push($success, 27);
                }else{
                    array_push($errors,27);
                }

                //validar campo 30 14 caracteres y no vacio
                if($origenEquipoTerminalMovil ==1 and !empty($fechaDeclaracionJurada) and strlen($fechaDeclaracionJurada) == 8){
                    array_push($success,30);
                } // si el origen es vacio o 2 y la fecha esta vacia
                elseif(empty($origenEquipoTerminalMovil) || $origenEquipoTerminalMovil == 2 and empty($fechaDeclaracionJurada) || !empty($fechaDeclaracionJurada)){
                    array_push($success,30);
                }else{
                    array_push($errors,30);
                }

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

            # Leer los datos almacenados en renteseg
            $descripcionFila = "";
            $rowsFormatOne = FormatoUno::where([['subsana', '=', 'N'], ['fecha_declarado', '=', $dateYesterday]])->get();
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

                $descripcionFila .= $fila.'|'.$cambioNum.'|'.$numServicioTelf.'|'.$titularServicio."|".$tipoAbonado."|".
                                    $nombresAbonado."|".$apePaternoAbonado."|".$apeMaternoAbonado."|".$razonSocial."|".$tipoDocLegal."|".
                                    $numDocumento."|".$nomRepresentante."|".$apepaternoRepresentante."|".$apematernoRepresentante."|".
                                    $tipoDocuRepresentante."|".$numDocuLegalRepresentante."|".$nacionalidadAbonado."|".$imsi."|".$tipoContratacion."|".
                                    $modalidadContrato."|".$fecHoraActivacion."|".$estadoServicio."|".$motivoSuspension."|".$motivo_BajaServ."|".$vinculacionServicio.
                                    $imei."|".$fecHoraVinculacion."|".$origenEquipoTerminal."|".$fecDeclaracionJurada."|".$fecActualizacion;

                if ($key < count($rowsFormatOne)-1)
                    $descripcionFila .= "\n";
            }

            if (!empty($descripcionFila))
                Storage::disk('public')->put('RA/26_RA_'.$date->format('Ymdhis').'.txt', $descripcionFila);

            # Enviar correo
            $asuntoMail = (count($errors) > 0) ? "ERROR AL GENERAR FORMATO RA" : "FORMATO RA GENERADO CORRECTAMENTE";
            $bodyMail = (count($errors) > 0) ? "Mostrar los errores: ".implode(' </br> ',$errors) : "No se encontraron errores al generar el envio de registro de abonados.";
            $datos = [
                'type_subject' => $asuntoMail,
                'message' => $bodyMail
            ];
            Mail::to(['juniorvegareyes12@gmail.com', 'junior_vega2008@hotmail.com'])->send(new FormatoEmailRenteseg($datos));

            DB::commit();
            return response(['state' => 1 , 'message' => "Formato RA generado correctamente, ".count($rowsFormatOne)." registros.","errors" => implode('</br> ', $errors)]);

        } catch (Exception $ex){
            $datos = [
                'type_subject' => 'ERROR AL GENERAR FORMATO RA',
                'message' => "Mostrar los errores: <br> ".implode(' </br> ',$errors).' <br><strong>Obervacviones: </strong>'.$ex->getMessage()
            ];
            Mail::to(['sigilvilcaj@gmail.com', 'junior_vega2008@hotmail.com'])->send(new FormatoEmailRenteseg($datos));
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
