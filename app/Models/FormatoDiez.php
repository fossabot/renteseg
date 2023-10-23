<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormatoDiez extends Model
{
    use HasFactory;
    protected $table = "renteseg.formato10_fase3_renteseg";
    protected $primaryKey = 'id';
    // public $incrementing = false;
    public $timestamps = false;
    public $fillable = [
        'num_fila',
        'fec_hor_desvinculacion',
        'imei', 'num_servicio',
        'tipo_abonado',
        'tipo_doc_legal',
        'numdocumento',
        'subsana',
        'codigo_subsanacion',
        'fecha_declarado',
        'imei_luhn'
    ];
}
