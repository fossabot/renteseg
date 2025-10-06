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

   /* public static function getAllChangesForDayjulio($date)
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
/*public static function getAllChangesForDayjulio($date)
{
    try {
        // ⚙️ Configurar parámetros de rendimiento para esta sesión
        DB::connection('pgsql_cdr')->statement("SET work_mem = '512MB'");
        DB::connection('pgsql_cdr')->statement("SET effective_cache_size = '4GB'");
        DB::connection('pgsql_cdr')->statement("SET random_page_cost = 1.1");

        // 1️⃣ Borrar tabla temporal si existe (por compatibilidad con PG < 9.5)
        DB::connection('pgsql_cdr')->statement("DROP TABLE IF EXISTS temp_daily_imsis");

        // 2️⃣ Crear tabla temporal
        $tempTableCreate = "
            CREATE TEMP TABLE temp_daily_imsis AS
            SELECT DISTINCT serverimsi AS imsi
            FROM public.cdr_pgw
            WHERE timeofreport::date = '$date'
            AND serverimsi IS NOT NULL
        ";
        DB::connection('pgsql_cdr')->statement($tempTableCreate);

        // 3️⃣ Crear índice para mejorar el JOIN
        $tempTableIndex = "
            CREATE INDEX idx_temp_daily_imsis ON temp_daily_imsis(imsi)
        ";
        DB::connection('pgsql_cdr')->statement($tempTableIndex);

        // 4️⃣ Query principal usando la tabla temporal
        $mainQuery = "
            WITH latest_imsi_imei AS (
                SELECT DISTINCT ON (rt.msisdn)
                    rt.msisdn,
                    rt.imsi,
                    rt.imei,
                    rt.tac,
                    rt.brand_name AS marca,
                    rt.model_name AS modelo,
                    rt.fecha_vincula
                FROM cdr_control.cdr_imsi_imei_realtime rt
                INNER JOIN temp_daily_imsis tdi ON rt.imsi = tdi.imsi
                ORDER BY rt.msisdn, rt.fecha_vincula DESC
            ),
            remote_data AS (
                SELECT * FROM dblink(
                    'dbname=sig host=10.1.129.143 user=postgres password=s3nd3r0',
                    'SELECT id_cliente, razon_social, c_id_documento, c_tipo_persona, c_num_doc,
                            c_id_doc_legal_rent, nacionalidad, c_nombres, c_ape_paterno, c_ape_materno,
                            id_contrato, id_modalidad_contrato, co_fec_reg, co_fecha_alta, id_abonado,
                            co_codigo, id_sim, id_abonado_estado, abo_fec_act, abo_fec_reg, abo_fecha_baja,
                            msisdn, abo_activo, imsi, abo_sim_estado, id_contacto, cc_id_documento,
                            cc_num_documento, cc_id_doc_legal_rent, cc_nombres, cc_ape_paterno, cc_ape_materno,
                            cc_activo, id_motivo_suspension, abo_asu_codigo, fecha_suspencion, asu_activo,
                            id_motivo_baja, abo_aba_codigo, fecha_baja, aba_activo, destino, cc_cliente_demo, id_contrato_estado
                    FROM omv.vs_cli_con_abo_cont_abo_asu_abo_aba
                    WHERE id_abonado_estado <> 5'
                ) AS rd(
                    id_cliente integer, razon_social varchar(100), c_id_documento varchar(1),
                    c_tipo_persona varchar(20), c_num_doc varchar(11), c_id_doc_legal_rent varchar(2),
                    nacionalidad varchar(3), c_nombres varchar(60), c_ape_paterno varchar(40),
                    c_ape_materno varchar(40), id_contrato integer, id_modalidad_contrato varchar(1),
                    co_fec_reg timestamp, co_fecha_alta timestamp, id_abonado integer,
                    co_codigo varchar(100), id_sim integer, id_abonado_estado integer,
                    abo_fec_act timestamp, abo_fec_reg timestamp, abo_fecha_baja timestamp,
                    msisdn varchar(11), abo_activo varchar(1), imsi varchar(15),
                    abo_sim_estado integer, id_contacto integer, cc_id_documento integer,
                    cc_num_documento varchar(11), cc_id_doc_legal_rent varchar(2),
                    cc_nombres varchar(100), cc_ape_paterno varchar(100), cc_ape_materno varchar(100),
                    cc_activo varchar(1), id_motivo_suspension integer, abo_asu_codigo varchar(3),
                    fecha_suspencion timestamp, asu_activo varchar(1), id_motivo_baja integer,
                    abo_aba_codigo varchar(3), fecha_baja timestamp, aba_activo varchar(1),
                    destino varchar, cc_cliente_demo text, id_contrato_estado integer
                )
            )
            SELECT
                lie.msisdn AS numero_telefonico,
                CASE WHEN TRIM(rd.c_tipo_persona) = 'JURIDICA' THEN 2 ELSE 1 END AS tipo_abonado,
                CASE WHEN TRIM(rd.c_tipo_persona) = 'JURIDICA' THEN '' ELSE rd.c_nombres END AS nombre_abonado,
                CASE WHEN TRIM(rd.c_tipo_persona) = 'JURIDICA' THEN '' ELSE rd.c_ape_paterno END AS ape_pat_abonado,
                CASE WHEN TRIM(rd.c_tipo_persona) = 'JURIDICA' THEN '' ELSE rd.c_ape_materno END AS ape_mat_abonado,
                CASE WHEN TRIM(rd.c_tipo_persona) = 'JURIDICA' THEN rd.razon_social ELSE '' END AS razon_social,
                rd.c_id_doc_legal_rent AS tipo_documento_abonado,
                rd.c_num_doc AS num_documento_abonado,
                CASE WHEN lie.fecha_vincula IS NOT NULL THEN lie.imsi ELSE '' END AS imsi,
                TO_CHAR(rd.abo_fec_reg, 'YYYYMMDDHHMISS') AS fecha_activacion,
                '0' || rd.id_abonado_estado::varchar AS estado_servicio,
                CASE WHEN lie.fecha_vincula IS NOT NULL THEN 1 ELSE 2 END AS vinculacion_servicio,
                TRIM(LEFT(lie.imei, 15)) AS imei,
                TRIM(LEFT(lie.imei, 14)) AS imei_modificado,
                TO_CHAR(lie.fecha_vincula, 'YYYYMMDDHHMISS') AS fecha_vincula,
                TO_CHAR(lie.fecha_vincula, 'YYYYMMDDHHMISS') AS fecha_hora_primera_vinculacion,
                lie.fecha_vincula AS fecha_vincula_raw,
                rd.co_fec_reg
            FROM latest_imsi_imei lie
            INNER JOIN remote_data rd ON lie.imsi = rd.imsi
            WHERE lie.imsi IS NOT NULL
            ORDER BY lie.fecha_vincula
        ";

        $results = DB::connection('pgsql_cdr')->select($mainQuery);

        // 5️⃣ Limpiar tabla temporal al finalizar
        DB::connection('pgsql_cdr')->statement("DROP TABLE IF EXISTS temp_daily_imsis");

        return $results;

    } catch (\Exception $e) {
        // Limpiar en caso de error
        DB::connection('pgsql_cdr')->statement("DROP TABLE IF EXISTS temp_daily_imsis");
        throw $e;
    }
}*/
        public static function getAllChangesForDayjulio($date)
        {
            $query = "
                select
                    msisdn as numero_telefonico,
                    trim(left(imei,15)) as imei,
                    trim(left(imei,14)) as imei_modificado,
                    to_char(fecha_vincula , 'YYYYMMDDHHMISS') as fecha_hora_primera_vinculacion,
                    imsi,
                    vt.tipo_abonado,
                    vt.tipo_documento_abonado,
                    vt.num_documento_abonado
                from cdr_control.cdr_imsi_imei_realtime ciir
                 join cdr_control.vinc_temporal vt
                    on trim(ciir.imsi) = trim(vt.imsi_abona)
                where ciir.fecha_vincula::date =  ?
            ";

            return DB::connection('pgsql_cdr')->select($query, [$date]);
        }


}




















