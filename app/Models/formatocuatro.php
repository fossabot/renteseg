<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class formatocuatro extends Model
{
    use HasFactory;

    protected $table='renteseg.formato4_fase3_renteseg';
    protected $primaryKey='id';
    public $timestamps=false;

    protected $guarded =['id'];

    protected $filiable=[
            'fec_hor_men',
            'codigo_mensaje',
            'num_secuencial_renteseg',
            'imei',
            'acc_rea_imei',
            'acc_rea_ser',
            'codigo_error'
    ];


}
