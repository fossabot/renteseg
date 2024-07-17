<?php

namespace App\Models;

use App\Casts\json as CastsJson;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use PHPUnit\Util\Json;

class reprocesorenteseg extends Model
{
    use HasFactory;



    protected $table='public.temp_data_renteseg_pros';
    protected $primaryKey='sequence';
    public $timestamps=false;
    protected $guarded =['sequence'];
    protected $filiable=[

    ];
    protected $casts = [
        'content' => CastsJson::class,
    ];
}
