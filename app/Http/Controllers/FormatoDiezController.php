<?php
namespace App\Http\Controllers;

use App\Mail\FormatoEmailRenteseg;
use App\Models\FormatoDiez;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class FormatoDiezController extends Controller
{
    public function generarData(Request $request)
    {
        $fecha = $request->fecha;
        $date = Carbon::parse(date('Ymd'));
        $dateYesterday = $date->subDay()->format('Ymd');
        $query = "select ad.*, to_char(ad.fec_creacion, 'YYYYMMDDHHIISS') as datetime_crea, to_char(ad.fec_creacion, 'YYYYMMDD') as date_crea from omv.abonado_desvinculacion ad
                where DATE(fec_creacion)='$dateYesterday' and estado=1;";
        $filasDesvincula = DB::connection('pgsql')->select($query);

        $fila=1;
        $subsana = 'N';
        $errors = [];
        foreach ($filasDesvincula as $key => $filaDesvincula)
        {
            $num_fila = str_pad($fila, 8, "0", STR_PAD_LEFT);
            $imeiLuhn = $this->cambiar_imei_luhn(substr(trim($filaDesvincula->imei), 0,14));
            $fechaDesvincun = trim($filaDesvincula->datetime_crea);
            $dateDeclara = trim($filaDesvincula->date_crea);
            $telefono = $filaDesvincula->num_telefonico;
            $tipoAbonado = $filaDesvincula->tipo_abonado;
            $tipoDocumento = $filaDesvincula->tipo_documento;
            $numDocumento = $filaDesvincula->num_documento;
            $fila++;

            //Validaciones
            if (strlen($num_fila) != 8) { // 1
                $subsana = 'S';
                array_push($errors, 1);
            }
            if (strlen($fechaDesvincun) != 14) { // 2
                $subsana = 'S';
                array_push($errors, 2);
            }
            if (strlen($imeiLuhn) != 15) { // 3
                $subsana = 'S';
                array_push($errors, 3);
            }
            if (strlen($telefono) != 9) { //4
                $subsana = 'S';
                array_push($errors, 4);
            }
            if (!in_array($tipoAbonado, [1,2])) { //5
                $subsana = 'S';
                array_push($errors, 5);
            }
            if (!in_array($tipoDocumento, [1,2,3,4,5])) { //6
                $subsana = 'S';
                array_push($errors, 6);
            }
            if (strlen($numDocumento) < 7 and strlen($numDocumento) > 20) { //7
                $subsana = 'S';
                array_push($errors, 7);
            }

            FormatoDiez::create(
                [
                    'num_fila' => $num_fila,
                    'fec_hor_desvinculacion' => $fechaDesvincun,
                    'imei' => $filaDesvincula->imei,
                    'num_servicio' => $telefono,
                    'tipo_abonado' => $tipoAbonado,
                    'tipo_doc_legal' => $tipoDocumento,
                    'numdocumento' => $numDocumento,
                    'subsana' => $subsana,
                    'codigo_subsanacion' => NULL,
                    'fecha_declarado' => $dateYesterday,
                    'imei_luhn' => $imeiLuhn
                ]
            );
        }

        if ($subsana == 'S')
        {
            $bodyMail = (count($errors) > 0) ? "Mostrar los errores: ".implode(' </br> ',$errors) : "No se encontrarón errores al generar el Formato 10.";
            $datos = [
                'type_subject' => "ERRORES DE 26_DESVIN_$fecha.TXT",
                'message' => $bodyMail
            ];
            Mail::to(['danzt159vdga9@gmail.com', 'danzt159_ag@hotmail.com'])->send(new FormatoEmailRenteseg($datos));
        }

        $this->generarFormato($fecha, $dateYesterday);
    }

    public function generarFormato($fechaformat, $fechaDeclara)
    {
        $fileName = $fechaformat.'/26_DESVIN_'.$fechaformat.'.TXT';
        $lista = FormatoDiez::where(
            [
                ['subsana', '=' ,'N'],
                [DB::raw("fecha_declarado"), '=' ,$fechaDeclara
            ]
        ])->get();

        $descripcionFila = "";
        foreach ($lista as $key => $value)
        {
            $descripcionFila .= "$value->num_fila|$value->fec_hor_desvinculacion|$value->imei_luhn|$value->num_servicio|$value->tipo_abonado|$value->tipo_doc_legal|$value->numdocumento|$value->codigo_subsanacion";
            if ($key < count($lista) - 1){
                $descripcionFila .= "\n";
            }
        }

        return Storage::disk('public')->put($fileName, $descripcionFila);
    }

    public function cambiar_imei_luhn($number){
        $sum = 0;
        foreach (str_split($number) as $clave => $num){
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

    public function generarDataTest()
    {
        $request = new Request();

        $date = Carbon::parse(date('Ymd'));
        $dateYesterday = $date->format('Ymd');
        $datemonth = $date->format('Ym');
        $fechaMenosUnMes = $date->subMonth();
        $fechab=$fechaMenosUnMes->format('Ym');

        if (!Storage::disk('public')->exists($dateYesterday)) {
            Storage::disk('public')->makeDirectory($dateYesterday);
        }

        $request->merge(['fecha'=>$dateYesterday]);
        $request->merge(['fechad'=>$datemonth]);
        $request->merge(['fechab'=>$fechab]);

        $this->generarData($request);
    }
}
