<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FormatoDiecisiete extends Model
{
    use HasFactory;

    protected $table = 'renteseg.formato17_fase3_renteseg';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['fec_hor_men', 'codigo_mensaje', 'num_secuencial_renteseg', 'num_servicio', 'imei', 'imsi', 'accion_realizar', 'subsana','json_error'];

    public static function buscarPorMovil($mobile)
    {
        $query = "select 2 AS id_motivo, 2 AS id_fuente, 4 AS id_medio, a.id_abonado, tdi.descripcion, c2.num_doc, c2.razon_social,
                  c2.nombre_comercial, c2.nombres, c2.ape_paterno, c2.ape_materno, c2.id_documento, c2.num_doc AS nro_documento, c2.correo_electronico1 AS email
                  from omv.sim_msisdn sa
                  left join omv.sim s on s.id_sim = sa.id_sim
                  left join omv.abonado a on a.id_sim =sa.id_sim
                  left join omv.contrato c on c.id_contrato =a.id_contrato
                  left join omv.cliente c2 on c2.id_cliente = c.id_cliente
                  left join omv.tipo_documento_identidad tdi on tdi.id_documento=c2.id_documento
                  where sa.msisdn like '%$mobile%' AND s.id_estado=1;";
        return db::selectOne($query);
    }

    /***
     * Guarda en Abonado Bloqueo: SIG
    */
    public static function guardarBloqueoAbonado($params=[])
    {
        return DB::insert("INSERT INTO omv.abonado_bloqueo
                   (id_motivo,
                   id_fuente,
                   id_abonado,
                   id_medio,
                   id_documento,
                   telefono_reporta,
                   codigo_reporte,
                   fecha_bloqueo_desbloqueo,
                   usu_reg,
                   activo,
                   numero_abonado,
                   imei,
                   imsi,
                   nro_documento,
                   nombres,
                   ape_paterno,
                   ape_materno,
                   num_documento_legal,
                   email,
                   obs,
                   motivo_bloque_renteseg,
                   estado_validacion)
                   VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);
                   ",[
                        $params['id_motivo'],
                        $params['id_fuente'],
                        $params['id_abonado'],
                        $params['id_medio'],
                        !empty($params['id_documento']) ? $params['id_documento'] : "",
                        $params['telefono_reporta'],
                        $params['codigo_reporte'],
                        $params['fecha_bloqueo_desbloqueo'],
                        $params['usu_reg'],
                        $params['activo'],
                        $params['numero_abonado'],
                        $params['imei'],
                        $params['imsi'],
                        $params['nro_documento'],
                        $params['nombres'],
                        $params['ape_paterno'],
                        $params['ape_materno'],
                        $params['num_documento_legal'],
                        $params['email'],
                        $params['obs'],
                        $params['motivo_bloque_renteseg'],
                        $params['estado_validacion'],
                   ]);
    }

    public static function buscarPorMotivoRenteseg($codigoNumerico)
    {
        return DB::selectOne("select * from omv.motivo_bloqueo_renteseg mbr where mbr.codigo_numerico like '%$codigoNumerico%'");
    }

    public static function buscarSmsEnviados()
    {
        return DB::select("select * from renteseg.formato17_fase3_renteseg ffr where ffr.accion_realizar IN('8','9','10','11') and ffr.envio_sms = '1'");
    }

    public static function actualizarSmsBloqueado()
    {
        $list = FormatoDiecisiete::buscarSmsEnviados();
        $strId = "";
        foreach ($list as $key => $item){
            $strId .= $item->id;
            if ($key < count($list)-1)
                $strId .= ',';
        }

        if (count($list) > 0)
            return DB::update("update renteseg.formato17_fase3_renteseg SET envio_sms='0' where id IN($strId)");
    }

    public static function actualizarBloqueoAbonado($id)
    {
        return DB::update("INSERT INTO omv.abonado_bloqueo(id_motivo,
            id_fuente,
            id_abonado,
            id_medio,
            id_documento,
            telefono_reporta,
            codigo_reporte,
            fecha_bloqueo_desbloqueo,
            usu_reg,
            activo,
            numero_abonado,
            imei,
            imsi,
            nro_documento,
            nombres,
            ape_paterno,
            ape_materno,
            num_documento_legal,
            email,
            obs,
            motivo_bloque_renteseg,
            estado_validacion)
            VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);
        ",[
            $params['id_motivo'],
            $params['id_fuente'],
            $params['id_abonado'],
            $params['id_medio'],
            !empty($params['id_documento']) ? $params['id_documento'] : "",
            $params['telefono_reporta'],
            $params['codigo_reporte'],
            $params['fecha_bloqueo_desbloqueo'],
            $params['usu_reg'],
            $params['activo'],
            $params['numero_abonado'],
            $params['imei'],
            $params['imsi'],
            $params['nro_documento'],
            $params['nombres'],
            $params['ape_paterno'],
            $params['ape_materno'],
            $params['num_documento_legal'],
            $params['email'],
            $params['obs'],
            $params['motivo_bloque_renteseg'],
            $params['estado_validacion']
        ]);
    }
}
