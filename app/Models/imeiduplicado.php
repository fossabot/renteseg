<?php

namespace App\Models;

use Carbon\Carbon;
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
    public static function validar_sospechosos($fechap){

        $ayer=$fechap;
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
            $querysesionescdr = "select servedimeisv as imei,trim(left(servedimeisv, 14)) as imeim,serverimsi as imsi,chargingid,substring(cp.servedmsisdn ,length(cp.servedmsisdn) - 8, length(cp.servedmsisdn)) as msisdn,  min(EXTRACT(EPOCH FROM recordopeningtime)) as inicio,max(EXTRACT(EPOCH FROM timeofreport)) as fin, min(recordopeningtime) as iniciod,max( timeofreport) as find
                                from  public.cdr_pgw  cp
                                where serverimsi in ($imsissearch)
                                and to_char(recordopeningtime, 'YYYYMMDD')='$ayer'
                                group by servedimeisv,serverimsi,chargingid ,recordopeningtime,servedmsisdn
                                order by imei,recordopeningtime asc";
            //ejecutamos query de datos
            //echo $querysesionescdr;exit;
            $resultsesiones = DB::connection('pgsql_cdr')->select($querysesionescdr);


            $a=Static::validar($resultsesiones,$ayer);



        }
        /* return $imei_imsi; */

    }
    public static function validar($datos,$ayer){
        //dd($datos);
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
                $sesion=$datos[$i]->chargingid;
                $fechasesfin = Carbon::parse($datos[$i]->find); // Reemplaza con tu primera fecha y hora


                for ($y=1; $y <count($datos) ; $y++) {
                    //datos para comparar
                    $inicio_comp=$datos[$y]->inicio;
                    $fin_comp=$datos[$y]->fin;
                    $imsi_comp=$datos[$y]->imsi;
                    $imei_comp=$datos[$y]->imei;
                    $sesion_com=$datos[$y]->chargingid;
                    $fechasesinicomp = Carbon::parse($datos[$y]->iniciod); // Reemplaza con tu segunda fecha y hora
                    $fechasesfincomp = Carbon::parse($datos[$y]->find); // Reemplaza con tu segunda fecha y hora
                    // echo  $imsi." ".$inicio."<br>";
                    // echo  $imsi." ".$fin."<br>";
                    // echo  $imsi_comp." ".$inicio_comp."<br>";
                    // echo  $imsi_comp." ".$fin_comp."<br>";
                    // echo  $nro_ser."<br>";
                    // echo "---------------------------<br>";
                    if($imei == $imei_comp){
                        echo $imei."<br>";
                        //comparamos la fecha de inicio del segundo bucle con el del primero para ver si el inicio esta dentro del rango del primero
                        if($inicio_comp>=$inicio and $inicio_comp<=$fin){


                                //si las fechas coinciden validamos que no sean el mismo imsi ya que si son diferentes el imei estaria clonado
                                if($imsi_comp!=$imsi){
                                    $diferencisegmismasession=$fechasesinicomp->diffInSeconds($fechasesfincomp);
                                    $diferenciaMinutos = $fechasesinicomp->diffInSeconds($fechasesfin);
                                    echo "direncia " .$diferenciaMinutos. "<br>";
                                    if($diferencisegmismasession>120){
                                        if($diferenciaMinutos>120){
                                            echo "imei ". $imei."<br>";
                                            echo "imei  com ". $imei_comp."<br>";
                                            echo "imsi ".$imsi ."<br>";
                                            echo "imsi a comprarar ".$imsi_comp ."<br>";
                                            echo "sesion ".$sesion ."<br>";
                                            echo "sesion a comprarar ".$sesion_com ."<br>";
                                            echo "inicio".$inicio ."<br>";
                                            echo "fin ".$fin ."<br>";
                                            echo "inico a comprarar ".$inicio_comp ."<br>";
                                            echo "------------------------------<br>";
                                            //dd($fechasesfin,$fechasesinicomp,$diferenciaMinutos);
                                            if(!array_key_exists($imsi_comp,$insertsospechoso)){
                                                $datos[$y]->subsana='N';
                                                $insertsospechoso[$imsi_comp]=$datos[$y];
                                                if(!array_key_exists($imsi,$insertsospechoso)){
                                                    $datos[$i]->subsana='N';
                                                    $insertsospechoso[$imsi]=$datos[$i];

                                                }
                                            }
                                        }else{
                                            if(!array_key_exists($imsi_comp,$insertsospechoso)){
                                                $datos[$y]->subsana='SP';
                                                $insertsospechoso[$imsi_comp]=$datos[$y];
                                                if(!array_key_exists($imsi,$insertsospechoso)){
                                                    $datos[$i]->subsana='SP';
                                                    $insertsospechoso[$imsi]=$datos[$i];

                                                }
                                            }
                                        }
                                    }
                                }
                        }
                    }
                    // exit;
                }
            }
           $inser= Static::insert_sospechoso($insertsospechoso,$ayer);

        }
        public static function insert_sospechoso($insert,$ayer){
            set_time_limit(120000);

            //dd($insert);
        echo "insert sospechoso";
        // echo "<pre>";
        // print_r($insert);
        // echo "<pre>";
        $fila=1;
        foreach ($insert as $key => $value) {
            print_r($value);
            $fila_con=str_pad($fila, 8, "0", STR_PAD_LEFT);
            $imei=$value->imei;
            $imei_luhn=Static::cambiar_imei_luhn($value->imeim);
            $nro_ser=$value->msisdn;
            $imsi=$value->imsi;
            $subsana=$value->subsana;
            $sesion=$value->chargingid;
            $validarinsert="select * from renteseg.imei_duplicado_clonado_fase3_renteseg where imei='".$imei."' and num_ser_movil='".$nro_ser."' and imsi='".$imsi."' and fechadata='".$ayer."'";
            $ejecuvalidacion = DB::connection('pgsql')->select($validarinsert);
            if(empty($ejecuvalidacion)){

                $sospechosos="insert into renteseg.imei_duplicado_clonado_fase3_renteseg (num_fila,imei,modalidad,num_ser_movil,imsi,cod_subsanacion,imei_luhn,subsana,fechadata,sesion) values ('".$fila_con."','".$imei."','1','".$nro_ser."','".$imsi."','','".$imei_luhn."','".$subsana."','".$ayer."','".$sesion."')";
                $insertsospec = DB::connection('pgsql')->select($sospechosos);
                $fila++;
                echo $sospechosos;
            }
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
