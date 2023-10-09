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
        // dd($date);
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
        $query = "select distinct
            x.msisdn as numero_telefonico, --2
            case when trim(c_tipo_persona) = 'JURIDICA' then 2 else 1 end as tipo_abonado, --3
            case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_nombres end as nombre_abonado, --4
            case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_paterno end as ape_pat_abonado, --5
            case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_materno end as ape_mat_abonado, --6
            case when trim(c_tipo_persona) = 'JURIDICA' then razon_social else '' end as razon_social, --7
            c_id_doc_legal_rent as tipo_documento_abonado, --8
            c_num_doc as num_documento_abonado,--9
            case when fecha_vincula is not null then x.imsi else '' end as imsi, --16
            to_char(abo_fec_reg, 'YYYYMMDDHHMISS') as fecha_activacion, --18
            '0'||id_abonado_estado::varchar as estado_servicio, --19
            case when fecha_vincula is not null then 1 else 2 end as vinculacion_servicio, --22
            trim(left(imei,15)) as imei, --23
            trim(left(imei, 14)) as imei_modificado, --30
            to_char(x.fecha_vincula, 'YYYYMMDDHHMISS') as fecha_vincula,
            to_char(fecha_vincula , 'YYYYMMDDHHMISS') as fecha_hora_primera_vinculacion,
            x.fecha_vincula, y.co_fec_reg
            from
            (
                select
                a.msisdn,a.imsi,imei,tac,brand_name as marca,model_name as modelo,fecha_vincula
                from cdr_control.cdr_imsi_imei_realtime as a inner join
                (
                    select
                    msisdn, fecha_vincula as fecha_max
                    from cdr_control.cdr_imsi_imei_realtime
                    where to_char(fecha_vincula, 'YYYYMMDD') = '$date'
                )
                as b on a.fecha_vincula=b.fecha_max
            ) as x
            right join
            (
                SELECT * FROM
                dblink('dbname=sig host=10.1.129.143 user=postgres password=s3nd3r0','select * from omv.vs_cli_con_abo_cont_abo_asu_abo_aba') as
                    (
                        id_cliente integer, --1
                        razon_social character varying(100), --2
                        c_id_documento character varying(1), --3
                        c_tipo_persona character varying(20), --4
                        c_num_doc character varying(11), --5
                        c_id_doc_legal_rent character varying(2), --6
                        nacionalidad character varying(3), --7
                        c_nombres character varying(60), --8
                        c_ape_paterno character varying(40), --9
                        c_ape_materno character varying(40), --10
                        id_contrato integer, --11
                        id_modalidad_contrato character varying(1), --12
                        co_fec_reg timestamp without time zone, --13
                        co_fecha_alta timestamp without time zone, --14
                        id_abonado integer, --15
                        co_codigo character varying(100), --16
                        id_sim integer, --17
                        id_abonado_estado integer, --18
                        abo_fec_act timestamp without time zone, --19
                        abo_fec_reg timestamp without time zone, --20
                        abo_fecha_baja timestamp without time zone, --21
                        msisdn character varying(11), --22
                        abo_activo character varying(1), --23
                        imsi character varying(15), --24
                        abo_sim_estado integer, --25
                        id_contacto integer, --26
                        cc_id_documento integer, --27
                        cc_num_documento character varying(11), --28
                        cc_id_doc_legal_rent character varying(2), --29
                        cc_nombres character varying(100), --30
                        cc_ape_paterno character varying(100), --31
                        cc_ape_materno character varying(100), --32
                        cc_activo character varying(1), --33
                        id_motivo_suspension integer, --34
                        abo_asu_codigo character varying(3), --35
                        fecha_suspencion timestamp without time zone, --36
                        asu_activo character varying(1), --37
                        id_motivo_baja integer, --38
                        abo_aba_codigo character varying(3), --39
                        fecha_baja timestamp without time zone, --40
                        aba_activo character varying(1), --41
                        destino varchar, --42
                        cc_cliente_demo text --43
                    )
            ) as y
            on x.msisdn=right(y.msisdn,9)
            where x.imsi is not null
            order by x.fecha_vincula;";
        return DB::connection('pgsql_cdr')->select($query);
    }
}
