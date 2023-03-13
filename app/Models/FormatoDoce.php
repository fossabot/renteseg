<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormatoDoce extends Model
{
    use HasFactory;
    protected $table = "renteseg.formato12_fase3_renteseg";
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    public $fillable = ['num_fila', 'imei', 'uso_equipo', 'fecha_creacion', 'subsana'];
}
