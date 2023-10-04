<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FormatoUno extends Model
{
    use HasFactory;

    protected $table = "renteseg.formato1_fase3_renteseg";
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;


    protected $fillable = [
        'num_fila',
        'cambio_num',
        'num_servicio',
        'titular_servicio',
        'tipo_abonado',
        'nom_abonado',
        'apepaterno_abonado',
        'apematerno_abonado',
        'razon_social',
        'tipo_doc_legal',
        'numdocumento',
        'nom_representante',
        'apepaterno_representante',
        'apematerno_representante',
        'tipdocumento_representante',
        'numdocumento_representante',
        'nacionalidad_abonado',
        'imsi',
        'tipo_contratacion',
        'modalidad_contrato',
        'fec_hor_activacion',
        'estado_servicio',
        'motivo_suspension',
        'motivo_baja',
        'vinculacion_servicio',
        'imei',
        'fec_hor_vinculacion',
        'orig_equip_terminal',
        'fec_declaracion_jurada',
        'fec_actualizacion',
        'imei_luhn',
        'fecha_declarado',
        'subsana',
        'num_servicio_anterior',
        'codigo_subsanacion'
    ];


    public static function getLastImeiWithView($fecha)
    {
        $query = "select
            26 as concecionario,
            x.msisdn as numero_telefonico,
            case when trim(c_tipo_persona) = 'JURIDICA' then 2 else 1 end as tipo_abonado,
            case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_nombres end as nombre_abonado,
            case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_paterno end as ape_pat_abonado,
            case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_materno end as ape_mat_abonado,
            case when trim(c_tipo_persona) = 'JURIDICA' then razon_social else '' end as razon_social,
            c_id_doc_legal_rent as tipo_documento_abonado, c_num_doc as num_documento_abonado,
            cc_nombres as nom_rep_legal,
            cc_ape_paterno as ape_pat_rep_legal,
            cc_ape_materno as ape_mat_rep_legal,
            cc_id_doc_legal_rent as tip_doc_rep_legal,
            cc_num_documento  as num_doc_rep_legal,
            nacionalidad as nacionalidad_abonado,
            case when fecha_vincula is not null then x.imsi else '' end as imsi,
            id_modalidad_contrato as modalidad_contrato,
            to_char(abo_fec_reg, 'YYYYMMDDHHMISS') as fecha_activacion,
            '0'||id_abonado_estado::varchar as estado_servicio,
            abo_asu_codigo as motivo_suspension,
            abo_aba_codigo as motivo_baja,
            case when fecha_vincula is not null then 1 else 2 end as vinculacion_servicio,
            trim(left(imei,15)) as imei,
            REPLACE(marca, ' ', '' ) as brand_name,
            REPLACE(modelo, ' ', '' ) as model_name,
            to_char(fecha_vincula , 'YYYYMMDDHHMISS') as fecha_hora_primera_vinculacion,
            case when fecha_vincula is not null then 1 else null end as uso_equipo,
            '' as origen_equipo,
            '' as fecha_declaracion_jurada,
            trim(left(imei, 14)) as imei_modificado,
            to_char(x.fecha_vincula, 'YYYYMMDD') as fecha_actualizacion
            from
            (
                select --fecha,
                a.msisdn,a.imsi,imei,tac,brand_name as marca,model_name as modelo,fecha_vincula
                from cdr_control.cdr_imsi_imei_realtime as a inner join
                (
                    select
                    msisdn,max(fecha_vincula) as fecha_max
                    from cdr_control.cdr_imsi_imei_realtime
                    where to_char(fecha_vincula, 'YYYYMMDD') = '$fecha'
                    group by --CAST(fecha_vincula AS date),
                    msisdn
                )
                as b on a.fecha_vincula =b.fecha_max order by fecha_vincula
            ) as x
            right join
            (
                SELECT * FROM
                dblink('dbname=sig host=10.1.129.143 user=postgres password=s3nd3r0',
                        'select * from omv.vs_cli_con_abo_cont_abo_asu_abo_aba') as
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
                        cc_cliente_demo text
                    )
            ) as y
            on x.msisdn=right(y.msisdn,9)
            where x.imsi is not null
            order by x.fecha_vincula,y.co_fec_reg";
        return DB::connection('pgsql_cdr')->select($query);
    }
}
