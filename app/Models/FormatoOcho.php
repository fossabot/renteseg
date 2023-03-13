<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormatoOcho extends Model
{
    use HasFactory;

    protected $table = "renteseg.formato8_fase3_renteseg";
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    public $fillable = ['num_fila', 'imei', 'motivo_reporte', 'fecha_creacion', 'subsana'];

}
