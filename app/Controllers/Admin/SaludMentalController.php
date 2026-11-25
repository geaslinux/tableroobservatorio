<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\FiltroDiagnostico;

/**
 * Panel de Salud mental: pacientes electrodependientes.
 * Pestañas: perfil de pacientes y territorio (mapa).
 */
class SaludMentalController extends BaseController
{
    private const TABS = ['perfil', 'mapa'];

    // Estado del paciente: por defecto solo activos; "desactivado" son las bajas (fallecidos y bajas del registro)
    private const ESTADOS = ['activo', 'desactivado', 'fallecido', 'todos'];

    // ─── Filtros (mismos nombres que ElectrodependienteController para que el Excel respete lo filtrado)
    private function leerFiltros(): array
    {
        $estado = $this->request->getGet('estado') ?? 'activo';
        [$desde, $hasta] = $this->periodo();

        return [
            'filtro_efector'   => $this->request->getGet('efector')       ?? '',
            'filtro_localidad' => $this->request->getGet('localidad')     ?? '',
            'filtro_tipo'      => $this->request->getGet('tipo')          ?? '',
            'filtro_factor'    => $this->request->getGet('factor_riesgo') ?? '',
            'filtro_diagnostico' => FiltroDiagnostico::valor($this->request->getGet('diagnostico')),
            'filtro_estado'    => in_array($estado, self::ESTADOS, true) ? $estado : 'activo',
            'filtro_desde'     => $desde,
            'filtro_hasta'     => $hasta,
        ];
    }

    // Período de alta en el registro (created_at), igual que el listado de electrodependientes.
    // Sin parámetros en la URL: año en curso. Vacíos (botón "Todo el padrón"): sin límite.
    private function periodo(): array
    {
        $valida = static function ($v): string {
            $v = trim((string) $v);
            if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $v, $m) || !checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
                return '';
            }

            return $v;
        };

        $desde = $this->request->getGet('desde');
        $hasta = $this->request->getGet('hasta');
        if ($desde === null && $hasta === null) {
            return [date('Y') . '-01-01', date('Y') . '-12-31'];
        }
        $desde = $valida($desde);
        $hasta = $valida($hasta);
        if ($desde !== '' && $hasta !== '' && $desde > $hasta) {
            [$desde, $hasta] = [$hasta, $desde];
        }

        return [$desde, $hasta];
    }

    // electrodependiente + relaciones, sin los eliminados, con filtros
    private function builder($db, array $filtros)
    {
        $builder = $db->table('electrodependiente')
            ->join('localidad l',   'l.localidad_id   = electrodependiente.localidad_id',   'left')
            ->join('efector e',     'e.efector_id     = electrodependiente.efector_id',     'left')
            ->join('diagnostico d', 'd.diagnostico_id = electrodependiente.diagnostico_id', 'left');

        // Estado: un fallecido cuenta solo como fallecido (igual que las tarjetas Bajas / Fallecidos
        // y el listado de electrodependientes), así Activos + Dados de baja + Fallecidos = Todos
        $builder->whereIn('electrodependiente.estado', ['activo', 'desactivado']);
        if ($filtros['filtro_estado'] === 'fallecido') {
            $builder->where('electrodependiente.estado_vital', 'fallecido');
        } elseif ($filtros['filtro_estado'] !== 'todos') {
            $builder->where('electrodependiente.estado', $filtros['filtro_estado'])
                    ->where("COALESCE(electrodependiente.estado_vital, '') <>", 'fallecido');
        }

        if (($filtros['filtro_desde'] ?? '') !== '') $builder->where('electrodependiente.created_at >=', $filtros['filtro_desde'] . ' 00:00:00');
        if (($filtros['filtro_hasta'] ?? '') !== '') $builder->where('electrodependiente.created_at <=', $filtros['filtro_hasta'] . ' 23:59:59');
        if ($filtros['filtro_efector'] !== '')   $builder->where('electrodependiente.efector_id', $filtros['filtro_efector']);
        if ($filtros['filtro_localidad'] !== '') $builder->where('electrodependiente.localidad_id', $filtros['filtro_localidad']);
        if ($filtros['filtro_tipo'] !== '')      $builder->where('electrodependiente.tipo', $filtros['filtro_tipo']);
        if ($filtros['filtro_factor'] !== '')    $builder->where('electrodependiente.factor_riesgo', $filtros['filtro_factor']);
        // Diagnóstico: principal o cualquiera de los del paciente; "SIN" = sin diagnóstico cargado
        if ($cond = FiltroDiagnostico::condicion($filtros['filtro_diagnostico'] ?? '', $db)) $builder->where($cond, null, false);

        return $builder;
    }

    public function salud()
    {
        helper('auth');

        $db      = \Config\Database::connect();
        $filtros = $this->leerFiltros();

        // ── Opciones de filtros (solo valores que tienen pacientes) ──
        $efectores = $db->table('efector e')
            ->select('e.efector_id, e.nombre')->distinct()
            ->join('electrodependiente', 'electrodependiente.efector_id = e.efector_id')
            ->orderBy('e.nombre', 'ASC')->get()->getResultArray();
        $localidades = $db->table('localidad l')
            ->select('l.localidad_id, l.nombre')->distinct()
            ->join('electrodependiente', 'electrodependiente.localidad_id = l.localidad_id')
            ->orderBy('l.nombre', 'ASC')->get()->getResultArray();

        $riesgoSql = "COALESCE(NULLIF(TRIM(electrodependiente.factor_riesgo), ''), 'S/D')";

        // ── KPI ──
        $kpi = $this->builder($db, $filtros)
            ->select("
                COUNT(*)                                                         AS pacientes,
                SUM(electrodependiente.estado = 'activo' AND COALESCE(electrodependiente.estado_vital, '') <> 'fallecido')  AS activos,
                SUM(electrodependiente.estado <> 'activo' AND COALESCE(electrodependiente.estado_vital, '') <> 'fallecido') AS bajas,
                SUM(electrodependiente.estado_vital = 'fallecido')               AS fallecidos,
                SUM(electrodependiente.tipo = 'ADULTO')                          AS adultos,
                SUM(electrodependiente.tipo <> 'ADULTO')                         AS ninos,
                SUM(electrodependiente.factor_riesgo = 'ALTO')                   AS riesgo_alto,
                SUM(electrodependiente.factor_riesgo = 'MEDIANO')                AS riesgo_mediano,
                SUM(electrodependiente.cud = 'SI')                               AS con_cud,
                SUM(TRIM(COALESCE(electrodependiente.coordenadas, '')) <> '')    AS geolocalizados,
                COUNT(DISTINCT electrodependiente.efector_id)                    AS hospitales,
                COUNT(DISTINCT electrodependiente.localidad_id)                  AS localidades,
                SUM(TRIM(COALESCE(electrodependiente.seguimiento, '')) LIKE 'EVALUACION PENDI%') AS eval_pendiente
            ", false)
            ->get()->getRowArray();

        // Activos, Bajas y Fallecidos se cuentan siempre sobre todo el padrón (sin el filtro de estado),
        // respetando los demás filtros; si no, con "solo activos" las bajas y fallecidos darían 0.
        $porEstado = $this->builder($db, ['filtro_estado' => 'todos'] + $filtros)
            ->select("
                SUM(electrodependiente.estado = 'activo' AND COALESCE(electrodependiente.estado_vital, '') <> 'fallecido')  AS activos,
                SUM(electrodependiente.estado <> 'activo' AND COALESCE(electrodependiente.estado_vital, '') <> 'fallecido') AS bajas,
                SUM(electrodependiente.estado_vital = 'fallecido')               AS fallecidos
            ", false)
            ->get()->getRowArray();
        if (is_array($kpi) && is_array($porEstado)) {
            $kpi = array_merge($kpi, $porEstado);
        }
        $kpi = array_map('intval', $kpi ?? []);

        // ══ PERFIL DE PACIENTES ═════════════════════════════════════════
        // Sin el filtro de diagnóstico: la tabla y el gráfico siguen mostrando todos los diagnósticos
        // (el elegido se resalta y cada fila / barra aplica su filtro). "id" vacío = sin diagnóstico.
        $porDiagnostico = $this->builder($db, ['filtro_diagnostico' => ''] + $filtros)
            ->select("
                d.diagnostico_id                                AS id,
                COALESCE(d.nombre, 'SIN DIAGNÓSTICO') AS diagnostico,
                COUNT(*)                                        AS pacientes,
                SUM(electrodependiente.factor_riesgo = 'ALTO')  AS alto,
                SUM(electrodependiente.tipo = 'ADULTO')         AS adultos,
                SUM(electrodependiente.tipo <> 'ADULTO')        AS ninos
            ", false)
            ->groupBy('d.diagnostico_id, d.nombre')
            ->orderBy('pacientes', 'DESC')
            ->get()->getResultArray();

        $porRiesgo = $this->builder($db, $filtros)
            ->select("{$riesgoSql} AS riesgo, COUNT(*) AS pacientes", false)
            ->groupBy($riesgoSql, false)
            ->get()->getResultArray();

        // Orden fijo: ALTO, MEDIANO, BAJO, S/D
        $ordenRiesgo = array_flip(['ALTO', 'MEDIANO', 'BAJO', 'S/D']);
        usort($porRiesgo, function ($a, $b) use ($ordenRiesgo) {
            return ($ordenRiesgo[$a['riesgo']] ?? 9) <=> ($ordenRiesgo[$b['riesgo']] ?? 9);
        });

        // Riesgo según tipo de paciente (para barras apiladas)
        $riesgoPorTipo = [];
        $filasRT = $this->builder($db, $filtros)
            ->select("electrodependiente.tipo, {$riesgoSql} AS riesgo, COUNT(*) AS pacientes", false)
            ->groupBy("electrodependiente.tipo, {$riesgoSql}", false)
            ->get()->getResultArray();
        foreach ($filasRT as $f) {
            $riesgoPorTipo[$f['riesgo']][$f['tipo'] ?: 'S/D'] = (int) $f['pacientes'];
        }

        // Estado del padrón por tipo y por riesgo (gráficos "Estado del padrón" del perfil).
        // Como las tarjetas Bajas / Fallecidos: todo el padrón, sin el filtro de estado; un fallecido
        // cuenta solo como fallecido.
        $estadoSql = "CASE WHEN electrodependiente.estado_vital = 'fallecido' THEN 'FALLECIDOS'
                           WHEN electrodependiente.estado = 'activo' THEN 'ACTIVOS' ELSE 'BAJAS' END";
        $tipoSql   = "CASE WHEN electrodependiente.tipo = 'ADULTO' THEN 'ADULTOS'
                           WHEN TRIM(COALESCE(electrodependiente.tipo, '')) = '' THEN 'S/D' ELSE 'NIÑOS' END";
        $estadoPadron = $this->builder($db, ['filtro_estado' => 'todos'] + $filtros)
            ->select("{$estadoSql} AS estado, {$tipoSql} AS tipo, {$riesgoSql} AS riesgo, COUNT(*) AS pacientes", false)
            ->groupBy("{$estadoSql}, {$tipoSql}, {$riesgoSql}", false)
            ->get()->getResultArray();

        // ══ TERRITORIO Y MAPA ═══════════════════════════════════════════
        $porLocalidad = $this->builder($db, $filtros)
            ->select("
                COALESCE(l.nombre, 'SIN LOCALIDAD') AS localidad,
                COUNT(*)                                       AS pacientes,
                SUM(electrodependiente.factor_riesgo = 'ALTO') AS alto,
                SUM(TRIM(COALESCE(electrodependiente.coordenadas, '')) <> '') AS geo
            ", false)
            ->groupBy('electrodependiente.localidad_id, l.nombre')
            ->orderBy('pacientes', 'DESC')
            ->get()->getResultArray();

        $porHospital = $this->builder($db, $filtros)
            ->select("COALESCE(e.nombre, 'SIN HOSPITAL') AS hospital, COUNT(*) AS pacientes", false)
            ->groupBy('electrodependiente.efector_id, e.nombre')
            ->orderBy('pacientes', 'DESC')
            ->get()->getResultArray();

        // Pacientes del filtro: los que tienen coordenadas válidas van al mapa ($puntos);
        // el resto ($sinUbicacion) aparece en el listado al elegir "S/D" (sin datos)
        $filasPacientes = $this->builder($db, $filtros)
            ->select("
                electrodependiente.electrodependiente_id AS id,
                electrodependiente.paciente, electrodependiente.dni,
                electrodependiente.edad, electrodependiente.tipo,
                electrodependiente.estado, electrodependiente.estado_vital,
                electrodependiente.coordenadas, electrodependiente.factor_riesgo AS riesgo,
                l.nombre AS localidad, e.nombre AS efector, d.nombre AS diagnostico
            ", false)
            ->orderBy('electrodependiente.paciente', 'ASC')
            ->get()->getResultArray();

        // Equipos activos de cada paciente (una sola consulta), para el botón "Equipo" de la tarjeta
        $equiposPor = [];
        $idsPacientes = array_column($filasPacientes, 'id');
        if ($idsPacientes) {
            $equipos = model('EquipamientoModel')
                ->select('electrodependiente_id, equipamiento, tiempo_uso, marca, modelo, serie, fecha_entrega, medico_tratante')
                ->whereIn('electrodependiente_id', $idsPacientes)
                ->where('estado', 'activo')
                ->orderBy('equipamiento_id', 'ASC')
                ->findAll();
            foreach ($equipos as $eq) {
                $equiposPor[$eq['electrodependiente_id']][] = $eq;
            }
        }

        $puntos       = [];
        $sinUbicacion = [];
        foreach ($filasPacientes as $f) {
            $coords = array_map('trim', explode(',', (string) $f['coordenadas']));
            $lat    = (float) ($coords[0] ?? 0);
            $lng    = (float) ($coords[1] ?? 0);
            unset($f['coordenadas']);
            $f['equipos'] = $equiposPor[$f['id']] ?? [];

            // Vacías, incompletas o fuera de rango: no se pueden ubicar en el mapa
            if (count($coords) < 2 || ($lat == 0 && $lng == 0) || abs($lat) > 90 || abs($lng) > 180) {
                $sinUbicacion[] = $f;
                continue;
            }

            $puntos[] = $f + ['lat' => $lat, 'lng' => $lng];
        }
        $kpi['geo_validos'] = count($puntos);

        // Pestaña visible
        $tab = in_array($this->request->getGet('tab'), self::TABS, true) ? $this->request->getGet('tab') : 'perfil';

        return view('admin/saludmental_views', array_merge($filtros, [
            'tab'            => $tab,
            'efectores'      => $efectores,
            'diagnosticosOpciones' => FiltroDiagnostico::opciones($db),
            'localidades'    => $localidades,
            'kpi'            => $kpi,
            'porDiagnostico' => $porDiagnostico,
            'porRiesgo'      => $porRiesgo,
            'estadoPadron'   => $estadoPadron,
            'riesgoPorTipo'  => $riesgoPorTipo,
            'porLocalidad'   => $porLocalidad,
            'porHospital'    => $porHospital,
            'puntos'         => $puntos,
            'sinUbicacion'   => $sinUbicacion,
        ]));
    }
}