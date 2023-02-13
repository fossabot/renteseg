<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormatosRenteseg extends Model
{
    use HasFactory;

    protected $table = "renteseg.formato17_fase3_renteseg";
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['fec_hor_men', 'codigo_mensaje', 'num_secuencial_renteseg', 'num_servicio', 'imei', 'imsi', 'accion_realizar'];

    

}
