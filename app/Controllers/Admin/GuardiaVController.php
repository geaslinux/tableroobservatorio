<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class GuardiaVController extends BaseController
{
    private $semestresValidos = ['PRIMER', 'SEGUNDO'];

    // ─── Filtros (mismos nombres que GuardiaController para que el Excel respete lo filtrado)
    private function leerFiltros(): array
    {
        return [
            // Año, servicio y región pueden venir varios (pastillas de los gráficos y desplegables múltiples)
            'filtro_anio'     => filtro_lista('anio'),
            'filtro_semestre' => $this->request->getGet('semestre')    ?? '',
            'filtro_efector'  => $this->request->getGet('efector_id')  ?? '',
            'filtro_servicio' => filtro_lista('servicio_id'),
            'filtro_region'   => filtro_lista('region'),
        ];
    }

    // guardia + efector + servicio con los filtros aplicados.
    // $sinFiltro: filtro de lista que NO se aplica (para contar las opciones de su propio filtro)
    private function builder($db, array $filtros, ?string $sinFiltro = null)
    {
        $builder = $db->table('guardia')
            ->join('efector', 'efector.efector_id = guardia.efector_id')
            ->join('servicio', 'servicio.servicio_id = guardia.servicio_id');

        if ($sinFiltro !== 'anio')        aplicar_filtro_lista($builder, 'guardia.anio', $filtros['filtro_anio']);
        if ($filtros['filtro_semestre'] !== '') $builder->where('guardia.semestre', $filtros['filtro_semestre']);
        if ($filtros['filtro_efector'] !== '')  $builder->where('guardia.efector_id', $filtros['filtro_efector']);
        if ($sinFiltro !== 'servicio_id') aplicar_filtro_lista($builder, 'guardia.servicio_id', $filtros['filtro_servicio']);
        if ($sinFiltro !== 'region')      aplicar_filtro_lista($builder, 'efector.region', $filtros['filtro_region']);

        return $builder;
    }

    public function guardiav()
    {
        helper('auth');

        $db      = \Config\Database::connect();
        $filtros = $this->leerFiltros();

        // ── Opciones de filtros ──
        $anios = array_column(
            $db->table('guardia')->select('anio')->distinct()->orderBy('anio', 'DESC')->get()->getResultArray(),
            'anio'
        );
        $efectores = $db->table('efector')->select('efector_id, nombre')->orderBy('nombre', 'ASC')->get()->getResultArray();
        $servicios = $db->table('servicio')->select('servicio_id, nombre')->orderBy('orden', 'ASC')->get()->getResultArray();

        // ── KPI ──
        $kpi = $this->builder($db, $filtros)
            ->select('
                COALESCE(SUM(guardia.cantidad), 0)  AS total,
                COUNT(DISTINCT guardia.efector_id)  AS hospitales,
                COUNT(DISTINCT guardia.servicio_id) AS servicios
            ', false)
            ->get()->getRowArray();
        $kpi = array_map('intval', $kpi ?? []);
        $kpi['promedio'] = ($kpi['hospitales'] ?? 0) > 0 ? (int) round($kpi['total'] / $kpi['hospitales']) : 0;

        // Años a comparar en los gráficos: los filtrados o todos
        $aniosGrafico = $filtros['filtro_anio'] ? array_map('intval', $filtros['filtro_anio']) : array_map('intval', $anios);
        sort($aniosGrafico);

        // ── Opciones de los filtros de lista, contadas con los demás filtros pero sin el propio ──
        $opcionesAnio = $this->builder($db, $filtros, 'anio')
            ->select('guardia.anio AS valor, SUM(guardia.cantidad) AS cantidad')
            ->groupBy('guardia.anio')->orderBy('guardia.anio', 'ASC')
            ->get()->getResultArray();
        $opcionesServicio = $this->builder($db, $filtros, 'servicio_id')
            ->select('servicio.servicio_id AS valor, servicio.nombre AS texto, SUM(guardia.cantidad) AS cantidad')
            ->groupBy('servicio.servicio_id, servicio.nombre, servicio.orden')->orderBy('servicio.orden', 'ASC')
            ->get()->getResultArray();
        $opcionesRegion = $this->builder($db, $filtros, 'region')
            ->select("COALESCE(NULLIF(TRIM(efector.region), ''), 'SIN DATO') AS valor, SUM(guardia.cantidad) AS cantidad", false)
            ->groupBy("COALESCE(NULLIF(TRIM(efector.region), ''), 'SIN DATO')", false)->orderBy('cantidad', 'DESC')
            ->get()->getResultArray();

        // ── Tarjetas: desglose por semestre y principales servicio / hospital ──
        $porSemestre = $this->builder($db, $filtros)
            ->select("COALESCE(NULLIF(TRIM(guardia.semestre), ''), 'SIN DATO') AS semestre, SUM(guardia.cantidad) AS cantidad, COUNT(DISTINCT guardia.efector_id) AS hospitales", false)
            ->groupBy("COALESCE(NULLIF(TRIM(guardia.semestre), ''), 'SIN DATO')", false)->orderBy('semestre', 'ASC')
            ->get()->getResultArray();

        // ══ POR SERVICIO ══════════════════════════════════════════════
        $porServicioAnio = $this->builder($db, $filtros)
            ->select('servicio.nombre AS servicio, servicio.orden, guardia.anio, SUM(guardia.cantidad) AS cantidad')
            ->groupBy('servicio.servicio_id, servicio.nombre, servicio.orden, guardia.anio')
            ->orderBy('servicio.orden', 'ASC')
            ->orderBy('guardia.anio', 'ASC')
            ->get()->getResultArray();

        // Pivot servicio → [anio => cantidad, total]
        $tablaServicios = [];
        foreach ($porServicioAnio as $f) {
            $s = $f['servicio'];
            if (!isset($tablaServicios[$s])) {
                $tablaServicios[$s] = ['servicio' => $s, 'anios' => [], 'total' => 0];
            }
            $tablaServicios[$s]['anios'][$f['anio']] = (int) $f['cantidad'];
            $tablaServicios[$s]['total'] += (int) $f['cantidad'];
        }
        $tablaServicios = array_values($tablaServicios);

        // ══ POR HOSPITAL ══════════════════════════════════════════════
        $tablaHospitales = $this->builder($db, $filtros)
            ->select("efector.nombre AS hospital, COALESCE(NULLIF(TRIM(efector.region), ''), 'SIN DATO') AS region, SUM(guardia.cantidad) AS cantidad", false)
            ->groupBy('efector.efector_id, efector.nombre, efector.region')
            ->orderBy('cantidad', 'DESC')
            ->get()->getResultArray();

        $porRegion = $this->builder($db, $filtros)
            ->select("COALESCE(NULLIF(TRIM(efector.region), ''), 'SIN DATO') AS region, SUM(guardia.cantidad) AS cantidad", false)
            ->groupBy("COALESCE(NULLIF(TRIM(efector.region), ''), 'SIN DATO')", false)
            ->orderBy('cantidad', 'DESC')
            ->get()->getResultArray();

        $kpi['servicio_top'] = $tablaServicios ? array_reduce($tablaServicios, static fn ($a, $b) => ($a === null || $b['total'] > $a['total']) ? $b : $a) : null;
        $kpi['hospital_top'] = $tablaHospitales[0] ?? null;

        // Pestaña visible: por servicio o por hospital
        $tab = $this->request->getGet('tab') === 'hospital' ? 'hospital' : 'servicio';

        return view('admin/guardia_panel_views', array_merge($filtros, [
            'tab'             => $tab,
            'anios'           => $anios,
            'semestres'       => $this->semestresValidos,
            'efectores'       => $efectores,
            'servicios'       => $servicios,
            'kpi'             => $kpi,
            'aniosGrafico'    => $aniosGrafico,
            'tablaServicios'  => $tablaServicios,
            'tablaHospitales' => $tablaHospitales,
            'porRegion'       => $porRegion,
            'porSemestre'     => $porSemestre,
            'opcionesAnio'    => $opcionesAnio,
            'opcionesServicio' => $opcionesServicio,
            'opcionesRegion'  => $opcionesRegion,
        ]));
    }
}
