<?php

namespace App\Http\Controllers;

use App\Mail\FormatoEmailRenteseg;
use App\Models\FormatoDiez;
use App\Models\FormatoOnce;
use App\Models\FormatoUno;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class SftpRentesegController extends Controller
{
    public function index()  {
        //varibles de fecha para busqueda
            $date = Carbon::parse(date('Ymd'));
            $formato = $date->format('Ymd');
        //obtenemos la lista de archivos generados el dia de la varaible $formato generados a las 12 :15
            $listaarchivos=Storage::disk('public')->allFiles($formato);
        //definimos un arreglo donde pondremos la ruta a buscar y el formato a buscar
            $rutas=[
                'RA'=>['ruta'=>'RA','formato'=>'1'],
                'VINSERVIMEI'=>['ruta'=>'VINSERVIMEI','formato'=>'11'],
                'IMEI'=>['ruta'=>'DETECCION/CLO','formato'=>''],
                'BDGSMAYOTROSPAISES'=>['ruta'=>'BDGSMAYOTROSPAISES','formato'=>''],
                'RETIRADOS'=>['ruta'=>'RETIRADOS','formato'=>''],
                'EQSERV'=>['ruta'=>'EQSERV','formato'=>''],
                'DESVIN'=>['ruta'=>'DESVIN','formato'=>'10'],
                'EXCEPCIONES'=>['ruta'=>'LISTA_EXCEPCIONES','formato'=>''],
                'INOPEN'=>['ruta'=>'INOPEN','formato'=>'']
            ];
        //arreglo que contendra las rutas donde estan los archivos para enviarlos por correos
            $estado_archivos=[];
        // recorremos la lista de archivos
            foreach ($listaarchivos as $key => $value) {
                //solo validamos los archivos .txt
                if (strpos($value, '.TXT') !== false) {
                    //separemos los resultados por _ para obtener el nombre del archivo a buscar en el arrelo $rutas
                        $archivo=explode('_',$value);
                    //validamos donde se encuentra el archivo
                        $estado_p=Storage::disk('sftp_ren')->allFiles('/26/'.$rutas[$archivo[1]]['ruta']."/PROCESSED/".$formato);//procesado
                        $estado_e=Storage::disk('sftp_ren')->allFiles('/26/'.$rutas[$archivo[1]]['ruta']."/ERROR/".$formato); //con error
                    //si esta en procesado
                    //actualizamos el formato a correcto siempre , si posterior se encuentra en error se validara linea x linea
                    $this->actualizar_formatos_p($rutas[$archivo[1]]['formato'],$date);
                    if(count($estado_e)<1){
                        foreach ($estado_p as $key => $value) {
                            array_push($estado_archivos,$value);
                        }
                    }else{
                        foreach ($estado_e as $key => $value) {
                            array_push($estado_archivos,$value);
                            if (strpos($value, '.TXT') !== false) {
                                $a=Storage::disk('sftp_ren')->get($value);
                                foreach (explode("\n",$a) as $key => $value) {
                                    $fila=explode('|',$value);
                                    if(count($fila)>1){
                                        //$fila[0]=nro de fila  $fila[1]= codigo de error   $fila[2]=codigo para subsanar
                                        $this->actualizar_formatos_e($rutas[$archivo[1]]['formato'],$date,$fila[0],$fila[1],$fila[2]);
                                    }
                                }
                            }
                        }
                    }
                }
            }
            $datos = [
                'type_subject' =>'validacion de archivos en servidor sft rentenseg f3',
                'message' => count($estado_archivos)>0?"Ruta de los archivos subidos: ".implode(' </br> ',$estado_archivos):'Aun no se procesan los archivos'
            ];
            Mail::to(['danzt159vdga9@gmail.com', 'danzt159_ag@hotmail.com'])->send(new FormatoEmailRenteseg($datos));
            // dd($estado_p,$estado_e,$rutas[$archivo[1]]);
            // dd($estado_archivos);
            return $estado_archivos;

    }

    public function actualizar_formatos_p($formato,$date){

        if($formato==1){
            $RA=FormatoUno::whereDate('fecha_creacion', $date)->orderBy('num_fila','asc')->update(['ruta_sftp'=>'PROCESSED']);
        }else if($formato==10){
            $RA=FormatoDiez::whereDate('fecha_creacion', '=', $date)->orderBy('num_fila','asc')->update(['ruta_sftp'=>'PROCESSED']);
        }else if ($formato==11){
            $RA=FormatoOnce::whereDate('fecha_creacion', '=', $date)->orderBy('num_fila','asc')->update(['ruta_sftp'=>'PROCESSED']);
        }
        return $formato;
    }

    public function actualizar_formatos_e($formato,$date,$fila,$codigoe,$subsa){
        if($formato==1){
            $RA=FormatoUno::whereDate('fecha_creacion', $date)->where('num_fila','=',$fila)->update(['ruta_sftp'=>'ERROR','codigo_error_sftp'=>$codigoe,'codigo_subsanacion'=>$subsa]);
        }else if($formato==10){
            $RA=FormatoDiez::whereDate('fecha_creacion', '=', $date)->where('num_fila','=',$fila)->update(['ruta_sftp'=>'ERROR','codigo_error_sftp'=>$codigoe,'codigo_subsanacion'=>$subsa]);
        }else if ($formato==11){
            $RA=FormatoOnce::whereDate('fecha_creacion', '=', $date)->where('num_fila','=',$fila)->update(['ruta_sftp'=>'ERROR','codigo_error_sftp'=>$codigoe,'codigo_subsanacion'=>$subsa]);
        }
        return $formato;
    }
}


// ALTER TABLE renteseg.formato1_fase3_renteseg ADD ruta_sftp varchar NULL;
// ALTER TABLE renteseg.formato1_fase3_renteseg ADD codigo_error_sftp varchar NULL;
