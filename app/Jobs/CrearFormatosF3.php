<?php
namespace App\Jobs;

use App\Http\Controllers\CrearHashController;
use App\Http\Controllers\FormatoDiezController;
use App\Http\Controllers\FormatoOnceController;
use App\Http\Controllers\FormatoUnoController;
use App\Http\Controllers\ImeiDuplicadosController;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Request;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class CrearFormatosF3 implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    // public $timeout = 240000; // 20 minutos

    public $timeout = 1200;
    // public $connection = 'sync'; // Conexión de cola

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $carpeta = 'nombre_de_la_carpeta';
        $date = Carbon::parse(date('Ymd'));
        $dateYesterday = $date->format('Ymd');
        $datemonth = $date->format('Ym');
        $fechaMenosUnMes = $date->subMonth();
        $fechab=$fechaMenosUnMes->format('Ym');
        if (!Storage::disk('public')->exists($dateYesterday)) {
            Storage::disk('public')->makeDirectory($dateYesterday);
        }

        $request = new Request();
        $request->merge(['fecha'=>$dateYesterday]);
        $request->merge(['fechad'=>$datemonth]);
        $request->merge(['fechab'=>$fechab]);

        //dd($request->all());

        $foramto1= new FormatoUnoController();
        $foramto1->index($request);

        $foramto11= new FormatoOnceController();
        $foramto11->index($request);
        //$foramto11->getAllVinculaciones($request);

        $foramtoduplicados= new ImeiDuplicadosController();
        $foramtoduplicados->obtenersospechosos();

        if ($date->day == 1) {
            // F8
            $fileName = $dateYesterday.'/26_INOPEN_'.$datemonth.'.TXT';
            $media = Storage::disk('public')->put($fileName,'');
        }

        if ($date->day == 2) {
            $foramtoduplicados->crear_duplicados($request);
        }


        // F10
        $formatoDiez = new FormatoDiezController();
        $formatoDiez->generarData($request);
        //lista exe f18
        $fileName = $dateYesterday.'/26_EXCEPCIONES_'.$dateYesterday.'.TXT';
        $media = Storage::disk('public')->put($fileName,'');

        //lista exe f20
        $fileName2 = $dateYesterday.'/26_BDGSMAYOTROSPAISES_'.$dateYesterday.'.TXT';
        $media2 = Storage::disk('public')->put($fileName2,'');


        //EQSERV f12
        $fileName2 = $dateYesterday.'/26_EQSERV_'.$dateYesterday.'.TXT';
        $media2 = Storage::disk('public')->put($fileName2,'');

        //EQSERV f12
        $retirados = $dateYesterday.'/26_RETIRADOS_SPI_'.$dateYesterday.'.TXT';
        $media2 = Storage::disk('public')->put($retirados,'');

        //deteccion cdr
        // $fileName = $dateYesterday.'/26_EXCEPCIONES_'.$dateYesterday.'.TXT';
        // $media = Storage::disk('public')->put($fileName,'');
        $crearhash=new CrearHashController();
        $crearhash->hash_sig($dateYesterday);
        //$crearhash->hash_sig_gz($dateYesterday);

    }
}
