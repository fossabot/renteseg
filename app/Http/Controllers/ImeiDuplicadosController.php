<?php

namespace App\Http\Controllers;

use App\Models\imeiduplicado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ImeiDuplicadosController extends Controller
{
    public function obtenersospechosos(){

        $duplicados=imeiduplicado::obtner_sopechosos_dia();
        $fecha = date('Ymd', time());
        $ayer = date('Ymd', strtotime($fecha . ' - 1 day'));
        //$ayer='20231009';
        foreach ($duplicados as $key => $value) {
            if(count($duplicados[$key])>1){
                //dd($duplicados[$key]);
                Log::info($fecha.' imei duplicados',$duplicados[$key]);
                foreach ($duplicados[$key] as $key1 => $value1) {
                    //dd($value1->imsi);
                    echo "<pre>";
                    echo "el imei sospechoso es :".$key."<br>";
                    print_r($value1);
                    echo "</pre>";
                    $query_sos="insert into renteseg.imei_sospechoso(imei,imsi,fecha) values('".$value1->imei."','".$value1->imsi."','".$ayer."')";
                    $insertsospec = DB::connection('pgsql')->select($query_sos);
                }
            }
        }

        $generar=Static::validar_sospechosos();
        return $generar;
    }
    public static function validar_sospechosos(){
        $fecha = date('Ymd', time());
        $ayer = date('Ymd', strtotime($fecha . ' - 1 day'));
        $validar=imeiduplicado::validar_sospechosos($ayer);
        return  $validar;
    }

    public static function validar_sospechosos_fecha(){
        $timestamp = strtotime('2023-08-31'); // Cambia esta fecha por la fecha que desees formatear
        $fecha = date('Ymd', $timestamp);
        while($fecha!='20220731'){

            echo "fecha ".$fecha."<br>";
            $validar=imeiduplicado::validar_sospechosos($fecha);
            $fecha=date('Ymd', strtotime($fecha . ' - 1 day'));

        }
        /*$validar=imeiduplicado::validar_sospechosos();
        return  $validar; */
    }
    public function crear_duplicados(Request $request){
        $dateYesterday_formato = $request['fecha'];
        $dateYesterday_formato_d=$request['fechad'];
        $dateYesterday_formato_b=$request['fechad'];
        $fileName = $dateYesterday_formato.'/26_IMEI_CLONADOS_'.$dateYesterday_formato.'.TXT';

        $lista="select * from renteseg.imei_duplicado_clonado_fase3_renteseg where TO_CHAR(fecha_creacion , 'YYYYMM') ='$dateYesterday_formato_b' and subsana='N'";
        $insertsospec = DB::connection('pgsql')->select($lista);
        $descripcionFila="";
        $fila=1;
        foreach ($insertsospec as $key => $value) {
            $num_fila=str_pad($fila, 8, "0", STR_PAD_LEFT);
            $descripcionFila .= "$num_fila|$value->imei_luhn|$value->modalidad|$value->num_ser_movil|$value->imsi|$value->cod_subsanacion";
                if ($key < count($insertsospec) - 1){

                    $descripcionFila .= "\n";
                }
                $fila++;
        }
        /* dd($descripcionFila); */
        $media = Storage::disk('public')->put($fileName, $descripcionFila);
    }

}
