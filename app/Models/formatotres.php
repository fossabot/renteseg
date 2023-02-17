<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class formatotres extends Model
{
    use HasFactory;
   /*  protected $table='omv.abonado_bloqueo'; */
    protected $table='renteseg.formato3_fase3_renteseg';
    protected $primaryKey='id';
    //quitamos las tablas por defecto create_at y update_at que usa laravel para poder usar el motodo create en el controller sin problemas
    public $timestamps=false;

    protected $guarded =['id'];
    //campos de la base tabla
    protected $fillable=[
            'id',
            'fec_hor_men',
            'codigo_mensaje',
            'num_secuencial_renteseg',
            'num_servicio',
            'imsi',
            'imei',
            'medio_reporte',
            'num_servicio_reporta',
            'fuente_reporte',
            'motivo_reporte',
            'codigo_reporte',
            'fec_hor_rep',
            'nombres_usuario',
            'apepaterno_usuario',
            'apematerno_usuario',
            'tipo_doc_legal',
            'numdocumento',
            'subsana'
    ];
 /*    protected $connection='mysql2'; */

}


