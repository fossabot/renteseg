<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class imeiduplicado extends Model
{
    use HasFactory;

    public static function obtner_sopechosos_dia() {

        //ejecutar en una hora
        // sacar fecha maxima del primer ime y fecha minima del segundo imei para compara si la segunda hora esta dentro de la primera
        $fecha = date('Ymd', time());
        $ayer = date('Ymd', strtotime($fecha . ' - 1 day'));
        //$ayer='20231009';
        //$fecha = '20230118';
        $fecha_mes = date('Ym', time());
        //EXTRAEMOS TODOS LOS IMSIS --PORQUE AQUI CON SEGURIDAD ESTAN TODOS
        //$querySelectImsis = "select distinct trim(cp.serverimsi) as imsi from cdr_history.cdr_pgw_history cp order by imsi";
        $querySelectImsis = "select servedimeisv as imei,serverimsi as imsi,min(recordopeningtime),max(timeofreport)
                            from  cdr_control.cdr_consumo_dia  cp
                            where to_char(recordopeningtime, 'YYYYMMDD')='$ayer'
                            and servedimeisv <>''
                            group by servedimeisv,serverimsi
                            order by servedimeisv desc";
                            //from cdr_history.cdr_pgw_history_20231016  cp
                            //from  cdr_control.cdr_consumo_dia  cp
        $resultSelectImsis = DB::connection('pgsql_cdr')->select($querySelectImsis);
        $imei_imsi=[];
        //recorremos todas las imsis
        foreach ($resultSelectImsis as $key => $value) {
            $imei_imsi[$value->imei][$value->imsi]=$value;
        }
        // dd($imei_imsi);
        return $imei_imsi;
    }
    public static function validar_sospechosos(){
        $fecha = date('Ymd', time());
        $ayer = date('Ymd', strtotime($fecha . ' - 1 day'));
        //$ayer='20231009';
        //$fecha = '20230118';
        $fecha_mes = date('Ym', time());


        //EXTRAEMOS TODOS LOS IMSIS --PORQUE AQUI CON SEGURIDAD ESTAN TODOS
        //$querySelectImsis = "select distinct trim(cp.serverimsi) as imsi from cdr_history.cdr_pgw_history cp order by imsi";
        $querySelectImsis = "select * from renteseg.imei_sospechoso where fecha='$ayer' order by id asc";
        $resultSelectImsis = DB::connection('pgsql')->select($querySelectImsis);

        $imei_imsi=[];
        //recorremos todas las imsis
        foreach ($resultSelectImsis as $key => $value) {


            //agregamos
            if(array_key_exists($value->imei,$imei_imsi)){
            array_push($imei_imsi[$value->imei],"'".$value->imsi."'");
            }else{
                $imei_imsi[$value->imei]=["'".$value->imsi."'"];
            }

        }
        foreach ($imei_imsi as $key => $value) {
            //separamos el array para poder buscar los imsis en los cdr
            $imsissearch=implode(",", $imei_imsi[$key]);
            //consultamos a los cdr de datos
            $querysesionescdr = "select trim(left(servedimeisv, 14)) as imei,serverimsi as imsi,chargingid,substring(cp.servedmsisdn ,length(cp.servedmsisdn) - 8, length(cp.servedmsisdn)) as msisdn,  min(EXTRACT(EPOCH FROM recordopeningtime)) as inicio,max(EXTRACT(EPOCH FROM timeofreport)) as fin
                                from  public.cdr_pgw  cp
                                where serverimsi in ($imsissearch)
                                and to_char(recordopeningtime, 'YYYYMMDD')='$ayer'
                                group by servedimeisv,serverimsi,chargingid ,recordopeningtime,servedmsisdn
                                order by recordopeningtime asc";
            //ejecutamos query de datos
            $resultsesiones = DB::connection('pgsql_cdr')->select($querysesionescdr);


            $a=Static::validar($resultsesiones);



        }
        /* return $imei_imsi; */

    }
    public static function validar($datos){
        echo "validar sospechoso";
            /* echo "<pre>";
            print_r($datos);
            echo "</pre>"; */

            //recorremos los datos traidos de la query para validar los intervalos de timepo
            $insertsospechoso=[];
            for ($i=0; $i <count($datos) ; $i++) {
                //echo  $datos[$i]['imei']."<br>";
                $inicio=$datos[$i]->inicio;
                $fin=$datos[$i]->fin;
                $imsi=$datos[$i]->imsi;
                $imei=$datos[$i]->imei;
                $nro_ser=$datos[$i]->msisdn;
                for ($y=1; $y <count($datos) ; $y++) {
                    //datos para comparar
                    $inicio_comp=$datos[$y]->inicio;
                    $fin_comp=$datos[$y]->fin;
                    $imsi_comp=$datos[$y]->imsi;
                    // echo  $imsi." ".$inicio."<br>";
                    // echo  $imsi." ".$fin."<br>";
                    // echo  $imsi_comp." ".$inicio_comp."<br>";
                    // echo  $imsi_comp." ".$fin_comp."<br>";
                    // echo  $nro_ser."<br>";
                    // echo "---------------------------<br>";
                    //comparamos la fecha de inicio del segundo bucle con el del primero para ver si el inicio esta dentro del rango del primero
                    if($inicio_comp>=$inicio and $inicio_comp<=$fin){
                        //si las fechas coinciden validamos que no sean el mismo imsi ya que si son diferentes el imei estaria clonado
                        if($imsi_comp!=$imsi){

                            if(!array_key_exists($imsi_comp,$insertsospechoso)){
                                $insertsospechoso[$imsi_comp]=$datos[$y];
                                if(!array_key_exists($imsi,$insertsospechoso)){
                                    $insertsospechoso[$imsi]=$datos[$i];

                                }
                            }
                        }
                    }
                    // exit;
                }
            }
           $inser= Static::insert_sospechoso($insertsospechoso);

        }
        public static function insert_sospechoso($insert){
        echo "insert sospechoso";
        // echo "<pre>";
        // print_r($insert);
        // echo "<pre>";
        $fila=1;
        foreach ($insert as $key => $value) {
            print_r($value);
            $fila_con=str_pad($fila, 8, "0", STR_PAD_LEFT);
            $imei=$value->imei;
            $imei_luhn=Static::cambiar_imei_luhn($value->imei);
            $nro_ser=$value->msisdn;
            $imsi=$value->imsi;
            $sospechosos="insert into renteseg.imei_duplicado_clonado_fase3_renteseg (num_fila,imei,modalidad,num_ser_movil,imsi,cod_subsanacion,imei_luhn) values ('".$fila_con."','".$imei."','1','".$nro_ser."','".$imsi."','','".$imei_luhn."')";
            $insertsospec = DB::connection('pgsql')->select($sospechosos);
            $fila++;
            echo $sospechosos;
        }
    }

    public static function cambiar_imei_luhn($number){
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
}
