<?php

namespace App\Http\Controllers;

use App\Mail\FormatoEmailRenteseg;
use App\Models\FormatoDoce;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class FormatoDoceController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {

            $equiposPruebas = FormatoDoce::where('subsana','=','N')->orderBy('id','ASC')->get();
            $errors = [];
            $descripcionFila = "";
            foreach ($equiposPruebas as $key => $equiposIno)
            {
                $descripcionFila .= $equiposIno->num_fila."|".$equiposIno->imei."|".$equiposIno->uso_equipo;
                if ($key < count($equiposPruebas)-1)
                    $descripcionFila .= "\n";
            }

            Storage::disk('public')->put('F12/26_EQSERV_'.date('Ymdhis').'.txt', $descripcionFila);

            # Enviar correo
            $asuntoMail = (count($errors) > 0) ? "ERROR AL GENERAR FORMATO 12" : "FORMATO 12 GENERADO CORRECTAMENTE";
            $bodyMail = (count($errors) > 0) ? "Mostrar los errores: ".implode(' </br> ',$errors) : "No se encontrarón errores al generar el Formato 12.";
            $datos = [
                'type_subject' => $asuntoMail,
                'message' => $bodyMail
            ];

            Mail::to(['juniorvegareyes12@gmail.com', 'junior_vega2008@hotmail.com'])->send(new FormatoEmailRenteseg($datos));
            return response(['state' => 1 , 'message' => "Formato 12 generado correctamente."]);

        } catch (Exception $exe) {
            return response(['state' => 0 , 'message' => $exe->getMessage()]);
        }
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
