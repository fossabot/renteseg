<?php

namespace App\Console;

use App\Jobs\CrearFormatosF3;
use App\Jobs\ValidarArchivosRenteseg;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {

        // $schedule->command('inspire')->hourly();
        // $schedule->job(new CrearFormatosF3());
        // $schedule->job(CrearFormatosF3::dispatch()->onConnection('sync'));
        $schedule->command('telescope:prune')->daily();
        $date = Carbon::now();
        $hora = $date->format('H');
        $dateYesterday = $date->format('YMD');
        if($hora>6 and $hora<12){
            //dd($hora);
            ValidarArchivosRenteseg::dispatch()->onConnection('sync');

        }else if($hora<=5){
            CrearFormatosF3::dispatch()->onConnection('sync');
            //dd('creamos formato fase3');
        }
        else{
            dd("estas despues de horario");
        }

    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
