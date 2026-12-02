<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class QuirofanoVController extends BaseController
{
    // Pestañas del panel
    private const TABS = ['prod', 'hosp'];

    // Complejidad de las cirugías programadas: opción del filtro => campo de la fila
    private const COMPLEJIDADES = ['Alta' => 'alta', 'Mediana' => 'mediana', 'Baja' => 'baja', 'Desconocida' => 'desconocido'];
    // Tipo de cirugía: opción del filtro => campo de la fila
    private const TIPOS_CIRUGIA = ['Urgencia' => 'urgencia', 'Programadas' => 'programadas'];

    // ─── Filtros (mismos nombres que los controllers de cada módulo) ─────
    private function leerFiltros(): array
    {
        return [
            'filtro_efector'   => $this->request->getGet('efector_id') ?? '',
            // Región, complejidad y tipo de cirugía pueden venir varios (pastillas de los gráficos)
            'filtro_region'      => filtro_lista('region'),
            'filtro_ejercicio' => $this->request->getGet('ejercicio')  ?? '',
            'filtro_complejidad' => filtro_lista('complejidad'),
            'filtro_tipo_cirugia' => filtro_lista('tipo_cirugia'),
        ];
    }

    // Tabla del módulo + efector, con los filtros aplicados
    // $sinRegion: no aplica el filtro de región (para contar las opciones de su propio filtro)
    private function builder($db, string $tabla, array $filtros, bool $sinRegion = false)
    {
        $builder = $db->table($tabla)
            ->join('efector', "efector.efector_id = {$tabla}.efector_id", 'left');

        if ($filtros['filtro_efector'] !== '')   $builder->where("{$tabla}.efector_id", $filtros['filtro_efector']);
        if (!$sinRegion) aplicar_filtro_lista($builder, 'efector.region', $filtros['filtro_region']);
        if ($filtros['filtro_ejercicio'] !== '') $builder->where("{$tabla}.ejercicio", $filtros['filtro_ejercicio']);

        return $builder;
    }

    public function quirofanov()
    {
        helper('auth');

        $db      = \Config\Database::connect();
        $filtros = $this->leerFiltros();

        // ── Opciones de filtros ──
        $efectores = $db->table('efector')->select('efector_id, nombre')->orderBy('nombre', 'ASC')->get()->getResultArray();
        $regiones  = array_column(
            $db->table('efector')->select('region')->distinct()
               ->where('region IS NOT NULL')->where('region !=', '')
               ->orderBy('region', 'ASC')->get()->getResultArray(),
            'region'
        );

        $ejercicios = [];
        foreach (['produccion_quirofano', 'produccion_quirofano_hosp'] as $t) {
            $ejercicios = array_merge($ejercicios, array_column($db->table($t)->select('ejercicio')->distinct()->get()->getResultArray(), 'ejercicio'));
        }
        $ejercicios = array_values(array_unique(array_filter($ejercicios)));
        rsort($ejercicios);

        $regionSql = "COALESCE(NULLIF(TRIM(efector.region), ''), 'SIN DATO')";

        // ══ 1. PRODUCCIÓN QUIRÓFANO ═════════════════════════════════════
        $prodKpi = $this->builder($db, 'produccion_quirofano', $filtros)
            ->select('
                COALESCE(SUM(produccion_quirofano.produccion), 0)    AS produccion,
                COUNT(DISTINCT produccion_quirofano.efector_id)      AS hospitales,
                COUNT(DISTINCT produccion_quirofano.ejercicio)       AS ejercicios
            ', false)
            ->get()->getRowArray();
        $prodKpi = array_map('intval', $prodKpi ?? []);
        $prodKpi['promedio'] = ($prodKpi['hospitales'] ?? 0) > 0 ? round($prodKpi['produccion'] / $prodKpi['hospitales'], 1) : 0;

        $prodFilas = $this->builder($db, 'produccion_quirofano', $filtros)
            ->select("efector.nombre AS hospital, {$regionSql} AS region, produccion_quirofano.ejercicio, SUM(produccion_quirofano.produccion) AS produccion", false)
            ->groupBy("produccion_quirofano.efector_id, efector.nombre, efector.region, produccion_quirofano.ejercicio")
            ->orderBy('produccion', 'DESC')
            ->get()->getResultArray();

        $prodPorHospital = $this->builder($db, 'produccion_quirofano', $filtros)
            ->select('efector.nombre AS hospital, SUM(produccion_quirofano.produccion) AS produccion')
            ->groupBy('produccion_quirofano.efector_id, efector.nombre')
            ->orderBy('produccion', 'DESC')
            ->get()->getResultArray();

        $prodPorRegion = $this->builder($db, 'produccion_quirofano', $filtros)
            ->select("{$regionSql} AS region, SUM(produccion_quirofano.produccion) AS produccion", false)
            ->groupBy($regionSql, false)
            ->orderBy('produccion', 'DESC')
            ->get()->getResultArray();

        // Opciones del filtro de región, con la producción de cada una (sin aplicar el propio filtro)
        $opcionesRegion = $this->builder($db, 'produccion_quirofano', $filtros, true)
            ->select("{$regionSql} AS valor, SUM(produccion_quirofano.produccion) AS cantidad", false)
            ->groupBy($regionSql, false)->orderBy('cantidad', 'DESC')
            ->get()->getResultArray();
        // Tarjeta: producción por ejercicio (el filtro de ejercicio no tenía ningún dato visible)
        $prodPorEjercicio = $this->builder($db, 'produccion_quirofano', $filtros)
            ->select('produccion_quirofano.ejercicio, SUM(produccion_quirofano.produccion) AS produccion, COUNT(DISTINCT produccion_quirofano.efector_id) AS hospitales')
            ->groupBy('produccion_quirofano.ejercicio')->orderBy('produccion_quirofano.ejercicio', 'ASC')
            ->get()->getResultArray();

        // ══ 2. PRODUCCIÓN QUIRÓFANO HOSPITALARIA ════════════════════════
        $sumasHosp = '
            COALESCE(SUM(produccion_quirofano_hosp.quirofanos_disponibles), 0)     AS quirofanos,
            COALESCE(SUM(produccion_quirofano_hosp.cirugias_urgencia), 0)          AS urgencia,
            COALESCE(SUM(produccion_quirofano_hosp.total_cirugias_programadas), 0) AS programadas,
            COALESCE(SUM(produccion_quirofano_hosp.sub_total), 0)                  AS total,
            COALESCE(SUM(produccion_quirofano_hosp.cirugias_prog_alta), 0)         AS alta,
            COALESCE(SUM(produccion_quirofano_hosp.cirugias_prog_mediana), 0)      AS mediana,
            COALESCE(SUM(produccion_quirofano_hosp.cirugias_prog_baja), 0)         AS baja,
            COALESCE(SUM(produccion_quirofano_hosp.cirugias_prog_desconocido), 0)  AS desconocido
        ';


        $hospFilas = $this->builder($db, 'produccion_quirofano_hosp', $filtros)
            ->select("
                efector.nombre AS hospital,
                produccion_quirofano_hosp.ejercicio,
                {$sumasHosp},
                GROUP_CONCAT(NULLIF(TRIM(produccion_quirofano_hosp.observacion), '') SEPARATOR ' | ') AS observacion
            ", false)
            ->groupBy('produccion_quirofano_hosp.efector_id, efector.nombre, produccion_quirofano_hosp.ejercicio')
            ->orderBy('total', 'DESC')
            ->get()->getResultArray();

        // Complejidad y tipo de cirugía son columnas: el filtro se aplica después de la consulta.
        // Opciones (con la cantidad de cada una, sin filtrar) y filas recalculadas con lo elegido.
        $complejidades = $filtros['filtro_complejidad'] ?: array_keys(self::COMPLEJIDADES);
        $tiposCirugia  = $filtros['filtro_tipo_cirugia'] ?: array_keys(self::TIPOS_CIRUGIA);
        $opcionesComplejidad = array_fill_keys(array_keys(self::COMPLEJIDADES), 0);
        $opcionesTipoCirugia = array_fill_keys(array_keys(self::TIPOS_CIRUGIA), 0);
        foreach ($hospFilas as &$f) {
            foreach (['quirofanos', 'urgencia', 'programadas', 'total', 'alta', 'mediana', 'baja', 'desconocido'] as $c) $f[$c] = (int) $f[$c];
            foreach (self::COMPLEJIDADES as $nombre => $c) $opcionesComplejidad[$nombre] += $f[$c];
            foreach (self::TIPOS_CIRUGIA as $nombre => $c) $opcionesTipoCirugia[$nombre] += $f[$c];

            $urgencia = in_array('Urgencia', $tiposCirugia, true) ? $f['urgencia'] : 0;
            // Programadas: sin las complejidades desmarcadas (y en 0 si se desmarcó "Programadas")
            $quitar = 0;
            foreach (self::COMPLEJIDADES as $nombre => $c) {
                if (!in_array($nombre, $complejidades, true)) { $quitar += $f[$c]; $f[$c] = 0; }
            }
            $programadas = in_array('Programadas', $tiposCirugia, true) ? max(0, $f['programadas'] - $quitar) : 0;
            if (!in_array('Programadas', $tiposCirugia, true)) {
                foreach (self::COMPLEJIDADES as $c) $f[$c] = 0;
            }
            $f['total'] = max(0, $f['total'] - ($f['urgencia'] - $urgencia) - ($f['programadas'] - $programadas));
            $f['urgencia'] = $urgencia;
            $f['programadas'] = $programadas;
        }
        unset($f);
        $hospFilas = array_values(array_filter($hospFilas, static fn ($f) => $f['total'] > 0));
        usort($hospFilas, static fn ($a, $b) => $b['total'] <=> $a['total']);

        // Totales de lo que queda y % sobre el total de la provincia (según lo filtrado)
        $hospKpi = ['quirofanos' => 0, 'urgencia' => 0, 'programadas' => 0, 'total' => 0, 'alta' => 0, 'mediana' => 0, 'baja' => 0, 'desconocido' => 0];
        foreach ($hospFilas as $f) {
            foreach ($hospKpi as $c => $v) $hospKpi[$c] += $f[$c];
        }
        foreach ($hospFilas as &$f) {
            $f['porcentaje'] = $hospKpi['total'] > 0 ? round($f['total'] * 100 / $hospKpi['total'], 1) : 0;
        }
        unset($f);
        $aOpciones = static fn (array $m) => array_values(array_filter(
            array_map(static fn ($n, $c) => ['valor' => $n, 'cantidad' => $c], array_keys($m), $m),
            static fn ($o) => $o['cantidad'] > 0
        ));
        $opcionesComplejidad = $aOpciones($opcionesComplejidad);
        $opcionesTipoCirugia = $aOpciones($opcionesTipoCirugia);

        // Pestaña visible
        $tab = in_array($this->request->getGet('tab'), self::TABS, true) ? $this->request->getGet('tab') : 'prod';

        return view('admin/quirofano_panel_views', array_merge($filtros, [
            'tab'             => $tab,
            'efectores'       => $efectores,
            'regiones'        => $regiones,
            'ejercicios'      => $ejercicios,

            'prodKpi'         => $prodKpi,
            'prodFilas'       => $prodFilas,
            'prodPorHospital' => $prodPorHospital,
            'prodPorRegion'   => $prodPorRegion,

            'hospKpi'         => $hospKpi,
            'hospFilas'       => $hospFilas,

            'opcionesRegion'      => $opcionesRegion,
            'prodPorEjercicio'    => $prodPorEjercicio,
            'opcionesComplejidad' => $opcionesComplejidad,
            'opcionesTipoCirugia' => $opcionesTipoCirugia,
        ]));
    }
}
