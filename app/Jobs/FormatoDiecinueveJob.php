<?php

namespace App\Jobs;

use App\Http\Controllers\FormatoDiecinueveController;
use App\Models\EntelApi;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Request;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class FormatoDiecinueveJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $timeout = 1200;
    protected $data;
    /**
     * Determine the time at which the job should timeout.
     *
     * @return \DateTime
     */
    // public function retryUntil()
    // {
    //     return now()->addMinutes(1);
    // }
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data=(object)$data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {



        $consultaimei=EntelApi::consulta_entel($this->data->imei);

        if ($this->data->accion=="D"){//si la accion es desbloqueo validamos que este en lista blanca sino retornamos error controlado
            //dd($consultaimei["response"]->LIM_MIR_vEIR->status);
            if($consultaimei["response"]->LIM_MIR_vEIR->status!="WhiteList"){
                $this->fail();
            }
        }
        if($this->data->accion=="B"){//si la accion es bloqueo validamos que este en lista blanca sino retornamos error controlado
            //dd($consultaimei["response"]->LIM_MIR_vEIR->status);
            if($consultaimei["response"]->LIM_MIR_vEIR->status!="BlackList"){
                $this->fail();
            }
        }

        if($this->data->accionServicio =='NAA' || $this->data->accionServicio =='NNN' ){
            $requestM = [
                "fec_hor" => $this->data->fechaMensaje,
                "codigo_mensaje" => $this->data->codigoMensaje,
                "num_secuencial_renteseg" => $this->data->idProceso,
                "num_servicio" => $this->data->numServicio,
                "fec_hor_blo_des" => date('Ymdhis'),
                "imei" => $this->data->imei,
                "motivo_blo_des_equi"=>$this->data->motivo_blo_des_equi,
                "fec_hor_suspension"=>'',
                "motsupension_reactservicio" => '',

            ];
        }else{
            $requestM = [
                "fec_hor" => $this->data->fechaMensaje,
                "codigo_mensaje" => $this->data->codigoMensaje,
                "num_secuencial_renteseg" => $this->data->idProceso,
                "num_servicio" => $this->data->numServicio,
                "fec_hor_blo_des" => date('Ymdhis'),
                "imei" => $this->data->imei,
                "motivo_blo_des_equi"=>$this->data->motivo_blo_des_equi,
                "fec_hor_suspension"=>date('Ymdhis'),
                "motsupension_reactservicio" => $this->data->motsupension_reactservicio,

            ];
        }



        $requestBlock = new Request($requestM);
        //Log::info([$requestBlock]);
        $objResponse19 = json_decode(FormatoDiecinueveController::store($requestBlock));
        $mostrar=["envio"=>[$requestBlock],"respueta"=>[$objResponse19]];
        Log::alert("Creando formato 19 para solicitud",$mostrar);
        return print_r($mostrar);
        // Indicates if the batch has finished executing...

        //$objResponse19 = json_decode(FormatoDiecinueveController::store($requestBlock));

    }
}
