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
    public $fillable = ['id', 'num_fila', 'num_servicio', 'imei', 'fec_hor_vinculacion', 'imsi', 'tipo_abonado', 'tipo_doc_legal', 'numdocumento','fecha_creacion', 'imei_luhn', 'subsana'];

    /**
     * Retorna todos los cambios de equipo de un chip agrupado por dia
    */
    public static function getAllChangesForDay($date)
    {
        $query = "select
            26 as concecionario, --1
            x.msisdn as numero_telefonico, --2
            case when trim(c_tipo_persona) = 'JURIDICA' then 2 else 1 end as tipo_abonado, --3
            case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_nombres end as nombre_abonado, --4
            case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_paterno end as ape_pat_abonado, --5
            case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_materno end as ape_mat_abonado, --6
            case when trim(c_tipo_persona) = 'JURIDICA' then razon_social else '' end as razon_social, --7
            c_id_doc_legal_rent as tipo_documento_abonado, --8
            c_num_doc as num_documento_abonado,--9
            cc_nombres as nom_rep_legal,  --10
            cc_ape_paterno as ape_pat_rep_legal, --11
            cc_ape_materno as ape_mat_rep_legal, --12
            cc_id_doc_legal_rent as tip_doc_rep_legal, --13
            cc_num_documento as num_doc_rep_legal, --14
            nacionalidad as nacionalidad_abonado, --15
            case when fecha_vincula is not null then x.imsi else '' end as imsi, --16
            id_modalidad_contrato as modalidad_contrato, --17
            to_char(abo_fec_reg, 'YYYYMMDDHHMISS') as fecha_activacion, --18
            '0'||id_abonado_estado::varchar as estado_servicio, --19
            abo_asu_codigo as motivo_suspension, --20
            abo_aba_codigo as motivo_baja, --21
            case when fecha_vincula is not null then 1 else 2 end as vinculacion_servicio, --22
            trim(left(imei,15)) as imei, --23
            REPLACE(marca, ' ', '' ) as brand_name, --24
            REPLACE(modelo, ' ', '' ) as model_name, --25
            to_char(fecha_vincula , 'YYYYMMDDHHMISS') as fecha_hora_primera_vinculacion, --26
            case when fecha_vincula is not null then 1 else null end as uso_equipo, --27
            '' as origen_equipo, --28
            '' as fecha_declaracion_jurada, --29
            trim(left(imei, 14)) as imei_modificado, --30
            to_char(x.fecha_vincula, 'YYYYMMDD') as fecha_vincula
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
            left join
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
            where x.imsi is not null and  to_char(x.fecha_vincula, 'YYYYMMDD') = '$date'
            order by x.fecha_vincula,y.co_fec_reg;";
        return DB::connection('pgsql_cdr')->select($query);
    }
}
