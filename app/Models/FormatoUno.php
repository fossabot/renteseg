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
        'codigo_subsanacion',
        'ruta_sftp',
        'codigo_error_sftp'
    ];

    public static function getLastImeiWithView($fecha)
    {
        //  //Eliminar table temporal
        $query_drop_table = "DROP TABLE IF EXISTS cdr_control.tmp_realtime;";
        DB::connection('pgsql_cdr')->select($query_drop_table);
        //GENERAMOS EL SELECT A LA DB QUE NOS TRAERA LA DATA COMPLETA DE IMEIS x IMSIS Y TAMBIEN
        //DATA DE LA LINEA MOVIL
        $query = "select
        26 as concecionario, right(y.msisdn,9) as numero_telefonico,
        case when trim(c_tipo_persona) = 'JURIDICA' then 2 else 1 end as tipo_abonado,
        case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_nombres end as nombre_abonado,
        case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_paterno end as ape_pat_abonado,
        case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_materno end as ape_mat_abonado,
        case when trim(c_tipo_persona) = 'JURIDICA' then razon_social else '' end as razon_social,
        c_id_doc_legal_rent as tipo_documento_abonado, c_num_doc as num_documento_abonado,
        cc_nombres as nom_rep_legal,
        case when cc_ape_paterno = '' then '.' else cc_ape_paterno end as ape_pat_rep_legal,
        case when cc_ape_materno = '' then '.' else cc_ape_materno end as ape_mat_rep_legal,
        cc_id_doc_legal_rent as tip_doc_rep_legal,
        cc_num_documento  as num_doc_rep_legal,
        nacionalidad as nacionalidad_abonado,
        case when fecha_vincula is not null then x.imsi else '' end as imsi,
        id_modalidad_contrato as modalidad_contrato,
        to_char(abo_fec_act, 'YYYYMMDDHH24MISS') as fecha_activacion,
        '0'||id_abonado_estado::varchar as estado_servicio,
        abo_asu_codigo as motivo_suspension,
        abo_aba_codigo as motivo_baja,
        case when fecha_vincula is not null then 1 else 2 end as vinculacion_servicio,
        trim(left(imei,15)) as imei,
        REPLACE(marca, ' ', '' ) as brand_name,
        REPLACE(modelo, ' ', '' ) as model_name,
        to_char(fecha_vincula , 'YYYYMMDDHH24MISS') as fecha_hora_primera_vinculacion,
        case when fecha_vincula is not null then 1 else null end as uso_equipo,
        '' as origen_equipo,
        '' as fecha_declaracion_jurada,
        trim(left(imei, 14)) as imei_modificado,
        ('26'||COALESCE(right(y.msisdn,9), '')||COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then '2' else '1' end, '')||COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_nombres end, '')||
        COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_paterno end, '')||
        COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_materno end, '')||
        COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then razon_social else '' end, '')||
        COALESCE(c_id_doc_legal_rent, '')||COALESCE(c_num_doc, '')||COALESCE(cc_nombres, '')||
        COALESCE(case when cc_ape_paterno = '' then '.' else cc_ape_paterno end, '')||
        COALESCE(case when cc_ape_materno = '' then '.' else cc_ape_materno end, '')||
        COALESCE(cc_id_doc_legal_rent, '')||COALESCE(cc_num_documento,'')||COALESCE(nacionalidad, '')||
        COALESCE(case when fecha_vincula is not null then x.imsi else '' end, '')||COALESCE(id_modalidad_contrato, '')||COALESCE(to_char(abo_fec_act, 'YYYYMMDDHH24MISS'), '')||'0'||COALESCE(id_abonado_estado::varchar, '')||
        COALESCE(abo_asu_codigo, '')||
        COALESCE(abo_aba_codigo, '')||COALESCE(case when fecha_vincula is not null then '1' else '2' end, '')||COALESCE(trim(left(imei,15)), '')||COALESCE(REPLACE(marca, ' ', '' ), '')||COALESCE(REPLACE(modelo, ' ', '' ), '')||
        COALESCE(to_char(fecha_vincula , 'YYYYMMDDHH24MISS'), '')||COALESCE(case when fecha_vincula is not null then '1' else null end, '')||''||''||COALESCE(trim(left(imei, 14)), '')) AS hash,
        COALESCE(id_abonado::varchar, '') as id_abonado,
        to_char(x.fecha_vincula, 'YYYYMMDD') as fecha_actualizacion
        into cdr_control.tmp_realtime from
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
        left join
        (
        select a.msisdn,a.imsi,imei,tac,brand_name as marca,model_name as modelo,fecha_vincula
        from cdr_control.cdr_imsi_imei_realtime as a inner join
        (
            select msisdn,max(fecha_vincula) as fecha_max
            from cdr_control.cdr_imsi_imei_realtime
            group by msisdn
        )
        as b on a.fecha_vincula =b.fecha_max and a.msisdn = b.msisdn order by fecha_vincula
        ) as x
        on x.msisdn=right(y.msisdn,9)
        where DATE(y.abo_fec_act) < '$fecha'
        order by x.fecha_vincula,y.co_fec_reg";

        DB::connection('pgsql_cdr')->select($query);
        $query="select * from cdr_control.tmp_realtime tp where tp.hash not in (select ciib.hash
        from cdr_control.cdr_imsi_imei_base ciib where ciib.estado = 1 and ciib.estado_servicio::integer <> 5)";
        /*dd(DB::connection('pgsql_cdr')->select($query)); */
        return DB::connection('pgsql_cdr')->select($query);
    }

    /*** Todos menos abonados de baja */
    public static function getBaseRA($date)
    {
        $query = "select
                26 as concecionario, right(y.msisdn,9) as numero_telefonico,
                case when trim(c_tipo_persona) = 'JURIDICA' then 2 else 1 end as tipo_abonado,
                case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_nombres end as nombre_abonado,
                case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_paterno end as ape_pat_abonado,
                case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_materno end as ape_mat_abonado,
                case when trim(c_tipo_persona) = 'JURIDICA' then razon_social else '' end as razon_social,
                c_id_doc_legal_rent as tipo_documento_abonado, c_num_doc as num_documento_abonado,
                cc_nombres as nom_rep_legal,
                case when cc_ape_paterno = '' then '.' else cc_ape_paterno end as ape_pat_rep_legal,
                case when cc_ape_materno = '' then '.' else cc_ape_materno end as ape_mat_rep_legal,
                cc_id_doc_legal_rent as tip_doc_rep_legal,
                cc_num_documento  as num_doc_rep_legal,
                nacionalidad as nacionalidad_abonado,
                case when fecha_vincula is not null then x.imsi else '' end as imsi,
                id_modalidad_contrato as modalidad_contrato,
                to_char(abo_fec_act, 'YYYYMMDDHH24MISS') as fecha_activacion,
                '0'||id_abonado_estado::varchar as estado_servicio,
                abo_asu_codigo as motivo_suspension,
                abo_aba_codigo as motivo_baja,
                case when fecha_vincula is not null then 1 else 2 end as vinculacion_servicio,
                trim(left(imei,15)) as imei,
                REPLACE(marca, ' ', '' ) as brand_name,
                REPLACE(modelo, ' ', '' ) as model_name,
                to_char(fecha_vincula , 'YYYYMMDDHH24MISS') as fecha_hora_primera_vinculacion,
                case when fecha_vincula is not null then 1 else null end as uso_equipo,
                '' as origen_equipo,
                '' as fecha_declaracion_jurada,
                trim(left(imei, 14)) as imei_modificado,
                ('26'||COALESCE(right(y.msisdn,9), '')||COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then '2' else '1' end, '')||COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_nombres end, '')||
                COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_paterno end, '')||
                COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_materno end, '')||
                COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then razon_social else '' end, '')||
                COALESCE(c_id_doc_legal_rent, '')||COALESCE(c_num_doc, '')||COALESCE(cc_nombres, '')||
                COALESCE(case when cc_ape_paterno = '' then '.' else cc_ape_paterno end, '')||
                COALESCE(case when cc_ape_materno = '' then '.' else cc_ape_materno end, '')||
                COALESCE(cc_id_doc_legal_rent, '')||COALESCE(cc_num_documento,'')||COALESCE(nacionalidad, '')||
                COALESCE(case when fecha_vincula is not null then x.imsi else '' end, '')||COALESCE(id_modalidad_contrato, '')||COALESCE(to_char(abo_fec_act, 'YYYYMMDDHH24MISS'), '')||'0'||COALESCE(id_abonado_estado::varchar, '')||
                COALESCE(abo_asu_codigo, '')||
                COALESCE(abo_aba_codigo, '')||COALESCE(case when fecha_vincula is not null then '1' else '2' end, '')||COALESCE(trim(left(imei,15)), '')||COALESCE(REPLACE(marca, ' ', '' ), '')||COALESCE(REPLACE(modelo, ' ', '' ), '')||
                COALESCE(to_char(fecha_vincula , 'YYYYMMDDHH24MISS'), '')||COALESCE(case when fecha_vincula is not null then '1' else null end, '')||''||''||COALESCE(trim(left(imei, 14)), '')) AS hash,
                COALESCE(id_abonado::varchar, '') as id_abonado,
                (case when x.fecha_vincula is not null then to_char(x.fecha_vincula, 'YYYYMMDD') else to_char(abo_fec_act, 'YYYYMMDD') end) as fecha_actualizacion
            from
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
            left  join
            (
            select a.msisdn,a.imsi,imei,tac,brand_name as marca,model_name as modelo,fecha_vincula
            from cdr_control.cdr_imsi_imei_realtime as a inner join
            (
                select msisdn,max(fecha_vincula) as fecha_max
                from cdr_control.cdr_imsi_imei_realtime
                group by msisdn
            )
            as b on a.fecha_vincula =b.fecha_max and a.msisdn = b.msisdn order by fecha_vincula
            ) as x
            on x.msisdn=right(y.msisdn,9)
            where id_abonado_estado in (01,02,03);";
        return DB::connection('pgsql_cdr')->select($query);
    }


    // esta funcion solo sera poara el inicio de produccion de renteseg fase 3 nunca mas se usara o asi dicen :v
    public static function getLastImeiWithViewlast($fecha)
    {
         //Eliminar table temporal
        $query_drop_table = "DROP TABLE IF EXISTS cdr_control.tmp_realtime;";
        DB::connection('pgsql_cdr')->select($query_drop_table);
        //GENERAMOS EL SELECT A LA DB QUE NOS TRAERA LA DATA COMPLETA DE IMEIS x IMSIS Y TAMBIEN
        //DATA DE LA LINEA MOVIL
        $query = "select
                26 as concecionario, right(y.msisdn,9) as numero_telefonico,
                case when trim(c_tipo_persona) = 'JURIDICA' then 2 else 1 end as tipo_abonado,
                case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_nombres end as nombre_abonado,
                case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_paterno end as ape_pat_abonado,
                case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_materno end as ape_mat_abonado,
                case when trim(c_tipo_persona) = 'JURIDICA' then razon_social else '' end as razon_social,
                c_id_doc_legal_rent as tipo_documento_abonado, c_num_doc as num_documento_abonado,
                cc_nombres as nom_rep_legal,
                case when cc_ape_paterno = '' then '.' else cc_ape_paterno end as ape_pat_rep_legal,
                case when cc_ape_materno = '' then '.' else cc_ape_materno end as ape_mat_rep_legal,
                cc_id_doc_legal_rent as tip_doc_rep_legal,
                cc_num_documento  as num_doc_rep_legal,
                nacionalidad as nacionalidad_abonado,
                case when fecha_vincula is not null then x.imsi else '' end as imsi,
                id_modalidad_contrato as modalidad_contrato,
                to_char(abo_fec_act, 'YYYYMMDDHH24MISS') as fecha_activacion,
                '0'||id_abonado_estado::varchar as estado_servicio,
                abo_asu_codigo as motivo_suspension,
                abo_aba_codigo as motivo_baja,
                case when fecha_vincula is not null then 1 else 2 end as vinculacion_servicio,
                trim(left(imei,15)) as imei,
                REPLACE(marca, ' ', '' ) as brand_name,
                REPLACE(modelo, ' ', '' ) as model_name,
                to_char(fecha_vincula , 'YYYYMMDDHH24MISS') as fecha_hora_primera_vinculacion,
                case when fecha_vincula is not null then 1 else null end as uso_equipo,
                '' as origen_equipo,
                '' as fecha_declaracion_jurada,
                trim(left(imei, 14)) as imei_modificado,
                ('26'||COALESCE(right(y.msisdn,9), '')||COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then '2' else '1' end, '')||COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_nombres end, '')||
                COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_paterno end, '')||
                COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_materno end, '')||
                COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then razon_social else '' end, '')||
                COALESCE(c_id_doc_legal_rent, '')||COALESCE(c_num_doc, '')||COALESCE(cc_nombres, '')||
                COALESCE(case when cc_ape_paterno = '' then '.' else cc_ape_paterno end, '')||
                COALESCE(case when cc_ape_materno = '' then '.' else cc_ape_materno end, '')||
                COALESCE(cc_id_doc_legal_rent, '')||COALESCE(cc_num_documento,'')||COALESCE(nacionalidad, '')||
                COALESCE(case when fecha_vincula is not null then x.imsi else '' end, '')||COALESCE(id_modalidad_contrato, '')||COALESCE(to_char(abo_fec_act, 'YYYYMMDDHH24MISS'), '')||'0'||COALESCE(id_abonado_estado::varchar, '')||
                COALESCE(abo_asu_codigo, '')||
                COALESCE(abo_aba_codigo, '')||COALESCE(case when fecha_vincula is not null then '1' else '2' end, '')||COALESCE(trim(left(imei,15)), '')||COALESCE(REPLACE(marca, ' ', '' ), '')||COALESCE(REPLACE(modelo, ' ', '' ), '')||
                COALESCE(to_char(fecha_vincula , 'YYYYMMDDHH24MISS'), '')||COALESCE(case when fecha_vincula is not null then '1' else null end, '')||''||''||COALESCE(trim(left(imei, 14)), '')) AS hash,
                COALESCE(id_abonado::varchar, '') as id_abonado,
                (case when x.fecha_vincula is not null then to_char(x.fecha_vincula, 'YYYYMMDD') else to_char(abo_fec_act, 'YYYYMMDD') end) as fecha_actualizacion
                from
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
            left  join
            (
            select a.msisdn,a.imsi,imei,tac,brand_name as marca,model_name as modelo,fecha_vincula
            from cdr_control.cdr_imsi_imei_realtime as a inner join
            (
                select msisdn,max(fecha_vincula) as fecha_max
                from cdr_control.cdr_imsi_imei_realtime
                group by msisdn
            )
            as b on a.fecha_vincula =b.fecha_max and a.msisdn = b.msisdn order by fecha_vincula
            ) as x
            on x.msisdn=right(y.msisdn,9)
            where id_abonado_estado in (01,02,03);";
        // DB::connection('pgsql_cdr')->select($query);
        // $query="select * from cdr_control.tmp_realtime tp where tp.hash not in (select ciib.hash
        // from cdr_control.cdr_imsi_imei_base ciib where ciib.estado = 1 and ciib.estado_servicio::integer <> 5)";
       /*  dd(DB::connection('pgsql_cdr')->select($query)); */
        return DB::connection('pgsql_cdr')->select($query);
    }


    public static function getLastImeiWithViewlastsub($fecha)
    {
         //Eliminar table temporal
        $query_drop_table = "DROP TABLE IF EXISTS cdr_control.tmp_realtime;";
        DB::connection('pgsql_cdr')->select($query_drop_table);
        //GENERAMOS EL SELECT A LA DB QUE NOS TRAERA LA DATA COMPLETA DE IMEIS x IMSIS Y TAMBIEN
        //DATA DE LA LINEA MOVIL
        $query = "select
        26 as concecionario, right(y.msisdn,9) as numero_telefonico,
        case when trim(c_tipo_persona) = 'JURIDICA' then 2 else 1 end as tipo_abonado,
        case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_nombres end as nombre_abonado,
        case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_paterno end as ape_pat_abonado,
        case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_materno end as ape_mat_abonado,
        case when trim(c_tipo_persona) = 'JURIDICA' then razon_social else '' end as razon_social,
        c_id_doc_legal_rent as tipo_documento_abonado, c_num_doc as num_documento_abonado,
        cc_nombres as nom_rep_legal,
        case when cc_ape_paterno = '' then '.' else cc_ape_paterno end as ape_pat_rep_legal,
        case when cc_ape_materno = '' then '.' else cc_ape_materno end as ape_mat_rep_legal,
        cc_id_doc_legal_rent as tip_doc_rep_legal,
        cc_num_documento  as num_doc_rep_legal,
        nacionalidad as nacionalidad_abonado,
        case when fecha_vincula is not null then x.imsi else '' end as imsi,
        id_modalidad_contrato as modalidad_contrato,
        to_char(abo_fec_act, 'YYYYMMDDHH24MISS') as fecha_activacion,
        '0'||id_abonado_estado::varchar as estado_servicio,
        abo_asu_codigo as motivo_suspension,
        abo_aba_codigo as motivo_baja,
        case when fecha_vincula is not null then 1 else 2 end as vinculacion_servicio,
        trim(left(imei,15)) as imei,
        REPLACE(marca, ' ', '' ) as brand_name,
        REPLACE(modelo, ' ', '' ) as model_name,
        to_char(fecha_vincula , 'YYYYMMDDHH24MISS') as fecha_hora_primera_vinculacion,
        case when fecha_vincula is not null then 1 else null end as uso_equipo,
        '' as origen_equipo,
        '' as fecha_declaracion_jurada,
        trim(left(imei, 14)) as imei_modificado,
        ('26'||COALESCE(right(y.msisdn,9), '')||COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then '2' else '1' end, '')||COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_nombres end, '')||
        COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_paterno end, '')||
        COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then '' else c_ape_materno end, '')||
        COALESCE(case when trim(c_tipo_persona) = 'JURIDICA' then razon_social else '' end, '')||
        COALESCE(c_id_doc_legal_rent, '')||COALESCE(c_num_doc, '')||COALESCE(cc_nombres, '')||
        COALESCE(case when cc_ape_paterno = '' then '.' else cc_ape_paterno end, '')||
        COALESCE(case when cc_ape_materno = '' then '.' else cc_ape_materno end, '')||
        COALESCE(cc_id_doc_legal_rent, '')||COALESCE(cc_num_documento,'')||COALESCE(nacionalidad, '')||
        COALESCE(case when fecha_vincula is not null then x.imsi else '' end, '')||COALESCE(id_modalidad_contrato, '')||COALESCE(to_char(abo_fec_act, 'YYYYMMDDHH24MISS'), '')||'0'||COALESCE(id_abonado_estado::varchar, '')||
        COALESCE(abo_asu_codigo, '')||
        COALESCE(abo_aba_codigo, '')||COALESCE(case when fecha_vincula is not null then '1' else '2' end, '')||COALESCE(trim(left(imei,15)), '')||COALESCE(REPLACE(marca, ' ', '' ), '')||COALESCE(REPLACE(modelo, ' ', '' ), '')||
        COALESCE(to_char(fecha_vincula , 'YYYYMMDDHH24MISS'), '')||COALESCE(case when fecha_vincula is not null then '1' else null end, '')||''||''||COALESCE(trim(left(imei, 14)), '')) AS hash,
        COALESCE(id_abonado::varchar, '') as id_abonado,
        (case when x.fecha_vincula is not null then to_char(x.fecha_vincula, 'YYYYMMDD') else to_char(abo_fec_act, 'YYYYMMDD') end) as fecha_actualizacion
        from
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
        left  join
        (
        select a.msisdn,a.imsi,imei,tac,brand_name as marca,model_name as modelo,fecha_vincula
        from cdr_control.cdr_imsi_imei_realtime as a inner join
        (
            select msisdn,max(fecha_vincula) as fecha_max
            from cdr_control.cdr_imsi_imei_realtime
            group by msisdn
        )
        as b on a.fecha_vincula =b.fecha_max and a.msisdn = b.msisdn order by fecha_vincula
        ) as x
        on x.msisdn=right(y.msisdn,9)
        where
        right (y.msisdn,9) in ('926360547','926360885','926360887','926360909','926360892','926360891','926360894','926360893','926360897','926360913','926360914','926360915','926360906','926360900','926360905','926360903','926360899','926360902','926360908','926360890','926360898','926360896','926360912','926360895','926360889','926360911','926360916','926360910','926360901','926360904','926360907')

        ";
        // DB::connection('pgsql_cdr')->select($query);
        // $query="select * from cdr_control.tmp_realtime tp where tp.hash not in (select ciib.hash
        // from cdr_control.cdr_imsi_imei_base ciib where ciib.estado = 1 and ciib.estado_servicio::integer <> 5)";
       /*  dd(DB::connection('pgsql_cdr')->select($query)); */
        return DB::connection('pgsql_cdr')->select($query);
    }
}
