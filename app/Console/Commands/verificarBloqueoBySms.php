<?php

namespace App\Console\Commands;

use App\Models\FormatoDiecisiete;
use Illuminate\Console\Command;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Storage;

class verificarBloqueoBySms extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'homework:verifiyBlockBySms';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bloquea cada 12 horas las lineas de abonados enviados por SMS, posteriores a su fecha de envío.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // FormatoDiecisiete->robot
        $texto = "[".date("Y-m-d H:i:s")."]: Hola mi nombre es jesus matriz";
        Storage::append('2.txt', $texto);
    }
}
