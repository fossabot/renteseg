<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class formatodicinueve extends Model
{
    use HasFactory;

    protected $table='renteseg.formato19_fase3_renteseg';
    protected $primaryKey='id';
    public $timestamps=false;

    protected $guarded =['id'];

    protected $filiable=[
            'fec_hor',
            'codigo_mensaje',
            'num_secuencial_renteseg',
            'num_servicio',
            'imei',
            'fec_hor_blo_des',
            'motivo_blo_des_equi',
            'fec_hor_suspension',
            'motsupension_reactservicio',
            'respuesta_renteseg'
    ];
}



