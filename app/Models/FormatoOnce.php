<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FormatoOnce extends Model
{
    use HasFactory;

    protected $table = "renteseg.formato11_fase3_renteseg";
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    public $fillable = ['id', 'num_fila', 'num_servicio', 'imei', 'fec_hor_vinculacion', 'imsi',
                        'tipo_abonado', 'tipo_doc_legal', 'numdocumento', 'imei_luhn', 'subsana',
                        'codigo_subsanacion'];

    /**
     * Retorna todos los cambios de equipo de un chip agrupado por dia
    */
    public static function getAllChangesForDay($date)
    {
        $query = "select
                x.msisdn as numero_telefonico,
                case when trim(c_tipo_persona) = 'JURIDICA' then 2 else 1 end as tipo_abonado,
                case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_nombres end as nombre_abonado,
                case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_paterno end as ape_pat_abonado,
                case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_materno end as ape_mat_abonado,
                case when trim(c_tipo_persona) = 'JURIDICA' then razon_social else '' end as razon_social,
                c_id_doc_legal_rent as tipo_documento_abonado,
                c_num_doc as num_documento_abonado,
                case when fecha_vincula is not null then x.imsi else '' end as imsi,
                to_char(abo_fec_reg, 'YYYYMMDDHHMISS') as fecha_activacion,
                '0'||id_abonado_estado::varchar as estado_servicio,
                case when fecha_vincula is not null then 1 else 2 end as vinculacion_servicio,
                trim(left(imei,15)) as imei,
                trim(left(imei, 14)) as imei_modificado,
                to_char(x.fecha_vincula, 'YYYYMMDDHHMISS') as fecha_vincula,
                to_char(fecha_vincula , 'YYYYMMDDHHMISS') as fecha_hora_primera_vinculacion,
                x.fecha_vincula, y.co_fec_reg
                from
                (select a.msisdn,a.imsi,imei,tac,brand_name as marca,model_name as modelo,fecha_vincula
                    from cdr_control.cdr_imsi_imei_realtime as a inner join
                    (select msisdn,max(fecha_vincula) as fecha_max
                        from cdr_control.cdr_imsi_imei_realtime
                        group by msisdn
                    )
                    as b on a.fecha_vincula=b.fecha_max
                ) as x
                right join
                (
                    SELECT * FROM
                    dblink('dbname=sig host=10.1.129.143 user=postgres password=s3nd3r0',
                    'select * from omv.vs_cli_con_abo_cont_abo_asu_abo_aba where id_abonado_estado <> 5') as
                    (
                        id_cliente integer,
                        razon_social character varying(100),
                        c_id_documento character varying(1),
                        c_tipo_persona character varying(20),
                        c_num_doc character varying(11),
                        c_id_doc_legal_rent character varying(2),
                        nacionalidad character varying(3),
                        c_nombres character varying(60),
                        c_ape_paterno character varying(40),
                        c_ape_materno character varying(40),
                        id_contrato integer,
                        id_modalidad_contrato character varying(1),
                        co_fec_reg timestamp without time zone,
                        co_fecha_alta timestamp without time zone,
                        id_abonado integer,
                        co_codigo character varying(100),
                        id_sim integer,
                        id_abonado_estado integer,
                        abo_fec_act timestamp without time zone,
                        abo_fec_reg timestamp without time zone,
                        abo_fecha_baja timestamp without time zone,
                        msisdn character varying(11),
                        abo_activo character varying(1),
                        imsi character varying(15),
                        abo_sim_estado integer,
                        id_contacto integer,
                        cc_id_documento integer,
                        cc_num_documento character varying(11),
                        cc_id_doc_legal_rent character varying(2),
                        cc_nombres character varying(100),
                        cc_ape_paterno character varying(100),
                        cc_ape_materno character varying(100),
                        cc_activo character varying(1),
                        id_motivo_suspension integer,
                        abo_asu_codigo character varying(3),
                        fecha_suspencion timestamp without time zone,
                        asu_activo character varying(1),
                        id_motivo_baja integer,
                        abo_aba_codigo character varying(3),
                        fecha_baja timestamp without time zone,
                        aba_activo character varying(1),
                        destino varchar,
                        cc_cliente_demo text,
                        id_contrato_estado integer
                    )
                ) as y
                on x.msisdn=right(y.msisdn,9)
                where x.imsi is not null
                and  to_char(x.fecha_vincula, 'YYYYMMDD')= '$date'
                order by x.fecha_vincula";
        return DB::connection('pgsql_cdr')->select($query);
    }

    public static function getAllChangesForDayjulio($date)
    {
        $query = "select
            x.msisdn as numero_telefonico,
            case when trim(c_tipo_persona) = 'JURIDICA' then 2 else 1 end as tipo_abonado,
            case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_nombres end as nombre_abonado,
            case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_paterno end as ape_pat_abonado,
            case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_materno end as ape_mat_abonado,
            case when trim(c_tipo_persona) = 'JURIDICA' then razon_social else '' end as razon_social,
            c_id_doc_legal_rent as tipo_documento_abonado,
            c_num_doc as num_documento_abonado,
            case when fecha_vincula is not null then x.imsi else '' end as imsi,
            to_char(abo_fec_reg, 'YYYYMMDDHHMISS') as fecha_activacion,
            '0'||id_abonado_estado::varchar as estado_servicio,
            case when fecha_vincula is not null then 1 else 2 end as vinculacion_servicio,
            trim(left(imei,15)) as imei,
            trim(left(imei, 14)) as imei_modificado,
            to_char(x.fecha_vincula, 'YYYYMMDDHHMISS') as fecha_vincula,
            to_char(fecha_vincula , 'YYYYMMDDHHMISS') as fecha_hora_primera_vinculacion,
            x.fecha_vincula, y.co_fec_reg
        from
        (select a.msisdn,a.imsi,imei,tac,brand_name as marca,model_name as modelo,fecha_vincula
            from cdr_control.cdr_imsi_imei_realtime as a inner join
            (select msisdn,max(fecha_vincula) as fecha_max
                from cdr_control.cdr_imsi_imei_realtime
                group by msisdn
            )
            as b on a.fecha_vincula=b.fecha_max
        ) as x
        right join
        (
            select b.*
            from public.cdr_pgw cp
            left join (SELECT * FROM
            dblink('dbname=sig host=10.1.129.143 user=postgres password=s3nd3r0',
            'select * from omv.vs_cli_con_abo_cont_abo_asu_abo_aba where id_abonado_estado <> 5') as
            (
                id_cliente integer,
                razon_social character varying(100),
                c_id_documento character varying(1),
                c_tipo_persona character varying(20),
                c_num_doc character varying(11),
                c_id_doc_legal_rent character varying(2),
                nacionalidad character varying(3),
                c_nombres character varying(60),
                c_ape_paterno character varying(40),
                c_ape_materno character varying(40),
                id_contrato integer,
                id_modalidad_contrato character varying(1),
                co_fec_reg timestamp without time zone,
                co_fecha_alta timestamp without time zone,
                id_abonado integer,
                co_codigo character varying(100),
                id_sim integer,
                id_abonado_estado integer,
                abo_fec_act timestamp without time zone,
                abo_fec_reg timestamp without time zone,
                abo_fecha_baja timestamp without time zone,
                msisdn character varying(11),
                abo_activo character varying(1),
                imsi character varying(15),
                abo_sim_estado integer,
                id_contacto integer,
                cc_id_documento integer,
                cc_num_documento character varying(11),
                cc_id_doc_legal_rent character varying(2),
                cc_nombres character varying(100),
                cc_ape_paterno character varying(100),
                cc_ape_materno character varying(100),
                cc_activo character varying(1),
                id_motivo_suspension integer,
                abo_asu_codigo character varying(3),
                fecha_suspencion timestamp without time zone,
                asu_activo character varying(1),
                id_motivo_baja integer,
                abo_aba_codigo character varying(3),
                fecha_baja timestamp without time zone,
                aba_activo character varying(1),
                destino varchar,
                cc_cliente_demo text,
                id_contrato_estado integer
            )) as b on b.imsi=cp.serverimsi
            where cp.timeofreport::date = '$date'
            group by cp.serverimsi,b.id_cliente,b.razon_social,b.c_id_documento,b.c_tipo_persona,b.c_num_doc,b.c_id_doc_legal_rent, b.nacionalidad,
            b.c_nombres, b.c_ape_paterno, b.c_ape_materno,b.id_contrato,b.id_modalidad_contrato,b.co_fecha_alta,b.co_fec_reg,b.id_abonado, b.co_codigo,
            b.id_sim, b.id_abonado_estado, b.abo_fec_act, b.abo_fec_reg,b.abo_fecha_baja, b.msisdn,b.abo_activo,b.imsi, b.abo_sim_estado,b.id_contacto,
            b.cc_id_documento, b.cc_num_documento, b.cc_id_doc_legal_rent,b.cc_nombres,b.cc_ape_paterno,b.cc_ape_materno,b.cc_activo,b.id_motivo_suspension,
            b.abo_asu_codigo,b.fecha_suspencion,b.asu_activo,b.id_motivo_baja,b.abo_aba_codigo,b.fecha_baja,b.aba_activo,b.destino,b.cc_cliente_demo,b.id_contrato_estado
        ) as y on x.imsi=y.imsi
        where x.imsi is not null
        order by x.fecha_vincula";
        return DB::connection('pgsql_cdr')->select($query);
    }
}




















