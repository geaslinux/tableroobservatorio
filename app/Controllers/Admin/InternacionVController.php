<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class InternacionVController extends BaseController
{
    // Pestañas del panel (clave => tabla principal)
    private const TABS = ['camas', 'salud', 'rend', 'uti', 'materno', 'capacidad'];

    // Rangos del estándar ocupacional, en orden
    private const ESTANDARES = ['≤ 30%', '31 - 59%', '60 - 84%', '≥ 85%'];

    // Complejidad quirúrgica de la lista de espera: opción del filtro => columna (sin_clasificar se calcula)
    private const COMPLEJIDADES = [
        'Alta'           => 'alta',
        'Mediana'        => 'mediana',
        'Baja'           => 'baja',
        'Sin clasificar' => 'sin_clasificar',
    ];

    // Filtros de varios valores (pastillas y desplegables múltiples) => tabla y columna donde se aplican.
    // complejidad y estandar no son columnas: se aplican después de la consulta.
    private const FILTROS_LISTA = [
        'servicio'  => ['rh_materno' => 'rh_materno.servicio'],
        'sector'    => ['rh_materno' => 'rh_materno.sector'],
        'tipo'      => ['salud_mental_camas' => 'salud_mental_camas.tipo', 'capacidad_camas' => 'capacidad_camas.tipo'],
        'modalidad' => ['salud_mental_camas' => 'salud_mental_camas.modalidad'],
    ];

    // ─── Filtros ──────────────────────────────────────────────────────────
    // Mismos nombres de parámetro que los controllers de cada módulo,
    // así el Excel de cada pestaña respeta lo filtrado.
    private function leerFiltros(): array
    {
        $filtros = [
            'filtro_efector'   => $this->request->getGet('efector_id') ?? '',
            'filtro_region'    => $this->request->getGet('region')     ?? '',
            'filtro_ejercicio' => $this->request->getGet('ejercicio')  ?? '',
            'filtro_semestre'  => $this->request->getGet('semestre')   ?? '',
        ];
        // Servicio y sector (RH Materno), tipo (Salud mental y Capacidad), modalidad (Salud mental),
        // complejidad (Camas) y estándar ocupacional (Rendimiento y UTI): pueden venir varios
        foreach (array_merge(array_keys(self::FILTROS_LISTA), ['complejidad', 'estandar']) as $campo) {
            $filtros['filtro_' . $campo] = filtro_lista($campo);
        }

        return $filtros;
    }

    // Tabla del módulo + efector, con filtros de hospital/región y (si corresponde) de período.
    // $sinFiltro: filtro de lista que NO se aplica (para contar las opciones de su propio filtro)
    private function builder($db, string $tabla, array $filtros, bool $conPeriodo = false, ?string $sinFiltro = null)
    {
        $builder = $db->table($tabla)
            ->join('efector', "efector.efector_id = {$tabla}.efector_id", 'left');

        if ($filtros['filtro_efector'] !== '') $builder->where("{$tabla}.efector_id", $filtros['filtro_efector']);
        if ($filtros['filtro_region'] !== '')  $builder->where('efector.region', $filtros['filtro_region']);

        if ($conPeriodo) {
            if ($filtros['filtro_ejercicio'] !== '') $builder->where("{$tabla}.ejercicio", $filtros['filtro_ejercicio']);
            // lista_espera tiene ejercicio pero no semestre
            if ($filtros['filtro_semestre'] !== '' && $tabla !== 'lista_espera') {
                $builder->where("{$tabla}.semestre", $filtros['filtro_semestre']);
            }
        }

        foreach (self::FILTROS_LISTA as $campo => $tablas) {
            if (isset($tablas[$tabla]) && $campo !== $sinFiltro) {
                aplicar_filtro_lista($builder, $tablas[$tabla], $filtros['filtro_' . $campo]);
            }
        }

        return $builder;
    }

    // Opciones de un filtro de lista con su cantidad, contadas con los demás filtros pero sin el propio
    private function opciones($db, string $tabla, string $campo, string $suma, array $filtros, bool $conPeriodo = false): array
    {
        $expr = "COALESCE(NULLIF(TRIM(" . self::FILTROS_LISTA[$campo][$tabla] . "), ''), 'SIN DATO')";

        return $this->builder($db, $tabla, $filtros, $conPeriodo, $campo)
            ->select("{$expr} AS valor, {$suma} AS cantidad", false)
            ->groupBy($expr, false)->orderBy('cantidad', 'DESC')
            ->get()->getResultArray();
    }

    // Indicadores calculados desde las sumas (no se promedian porcentajes)
    private function indicadores(array $f): array
    {
        $egresos     = (int) ($f['egresos'] ?? 0);
        $pacienteDia = (float) ($f['paciente_dia'] ?? 0);
        $camaDisp    = (float) ($f['cama_disponible'] ?? 0);

        return [
            'ocupacion'   => $camaDisp > 0 ? round($pacienteDia * 100 / $camaDisp, 1) : 0,
            'estada'      => $egresos > 0 ? round(($f['dias_estada'] ?? 0) / $egresos, 1) : 0,
            'mortalidad'  => $egresos > 0 ? round(($f['defuncion'] ?? 0) * 100 / $egresos, 2) : 0,
        ];
    }

    // Rango de estándar según el % ocupacional
    public static function estandar(float $ocupacion): string
    {
        if ($ocupacion <= 30) return '≤ 30%';
        if ($ocupacion < 60)  return '31 - 59%';
        if ($ocupacion < 85)  return '60 - 84%';
        return '≥ 85%';
    }

    /**
     * Hospitales cuyo % ocupacional (con los filtros dados) cae en alguno de los estándares elegidos.
     * Lo usan el panel y el Excel de rendimiento: el estándar se calcula, no es una columna.
     *
     * @param array $f efector_id, ejercicio, region, semestre (valores simples, '' = sin filtro)
     */
    public static function efectoresConEstandar($db, string $tabla, array $estandares, array $f): array
    {
        $b = $db->table($tabla)->join('efector', "efector.efector_id = {$tabla}.efector_id", 'left')
            ->select("{$tabla}.efector_id, COALESCE(SUM({$tabla}.paciente_dia), 0) AS paciente_dia, COALESCE(SUM({$tabla}.cama_disponible), 0) AS cama_disponible", false)
            ->groupBy("{$tabla}.efector_id");
        if (($f['efector_id'] ?? '') !== '') $b->where("{$tabla}.efector_id", $f['efector_id']);
        if (($f['ejercicio'] ?? '') !== '')  $b->where("{$tabla}.ejercicio", $f['ejercicio']);
        if (($f['semestre'] ?? '') !== '')   $b->where("{$tabla}.semestre", $f['semestre']);
        if (($f['region'] ?? '') !== '')     $b->where('efector.region', $f['region']);

        $ids = [];
        foreach ($b->get()->getResultArray() as $fila) {
            $ocup = (float) $fila['cama_disponible'] > 0 ? round($fila['paciente_dia'] * 100 / $fila['cama_disponible'], 1) : 0;
            if (in_array(self::estandar($ocup), $estandares, true)) $ids[] = (int) $fila['efector_id'];
        }

        return $ids;
    }

    // Egresos e indicadores por período (ejercicio · semestre), para la tarjeta de desglose
    private function porPeriodo($db, string $tabla, array $filtros, string $sumas, ?array $efectores = null): array
    {
        $b = $this->builder($db, $tabla, $filtros, true);
        if ($efectores !== null) $b->whereIn("{$tabla}.efector_id", $efectores ?: [0]);
        $filas = $b->select("CONCAT({$tabla}.ejercicio, ' · ', COALESCE(NULLIF(TRIM({$tabla}.semestre), ''), 'SIN DATO')) AS periodo, {$sumas}", false)
            ->groupBy("{$tabla}.ejercicio, {$tabla}.semestre")
            ->orderBy("{$tabla}.ejercicio", 'ASC')->orderBy("{$tabla}.semestre", 'ASC')
            ->get()->getResultArray();
        foreach ($filas as &$f) {
            $f = array_merge($f, $this->indicadores($f));
        }

        return $filas;
    }

    // Rendimiento hospitalario (general y UTI comparten estructura)
    private function datosRendimiento($db, string $tabla, array $filtros): array
    {
        $sumas = "
            COALESCE(SUM({$tabla}.total_egresos), 0)   AS egresos,
            COALESCE(SUM({$tabla}.altas), 0)           AS altas,
            COALESCE(SUM({$tabla}.defuncion), 0)       AS defuncion,
            COALESCE(SUM({$tabla}.dias_estada), 0)     AS dias_estada,
            COALESCE(SUM({$tabla}.paciente_dia), 0)    AS paciente_dia,
            COALESCE(SUM({$tabla}.cama_disponible), 0) AS cama_disponible
        ";

        $todas = $this->builder($db, $tabla, $filtros, true)
            ->select("{$tabla}.efector_id, efector.nombre AS hospital, {$sumas}", false)
            ->groupBy("{$tabla}.efector_id, efector.nombre")
            ->get()->getResultArray();

        // Estándar de cada hospital y opciones del filtro (con la cantidad de hospitales de cada rango)
        $porEstandar = [];
        foreach ($todas as &$f) {
            $f = array_merge($f, $this->indicadores($f));
            $f['estandar'] = self::estandar($f['ocupacion']);
            $porEstandar[$f['estandar']] = ($porEstandar[$f['estandar']] ?? 0) + 1;
        }
        unset($f);
        $opcionesEstandar = [];
        foreach (self::ESTANDARES as $e) {
            if (!empty($porEstandar[$e])) $opcionesEstandar[] = ['valor' => $e, 'cantidad' => $porEstandar[$e]];
        }

        // Filtro de estándar: solo los hospitales de los rangos elegidos
        $elegidos = $filtros['filtro_estandar'];
        $filas = $elegidos ? array_values(array_filter($todas, static fn ($f) => in_array($f['estandar'], $elegidos, true))) : $todas;
        usort($filas, static fn ($a, $b) => $b['ocupacion'] <=> $a['ocupacion']);

        // Totales e indicadores de los hospitales que quedan (desde las sumas)
        $total = [];
        foreach (['egresos', 'altas', 'defuncion', 'dias_estada', 'paciente_dia', 'cama_disponible'] as $c) {
            $total[$c] = array_sum(array_column($filas, $c));
        }
        $kpi = array_merge(array_map('intval', $total), $this->indicadores($total));
        $kpi['hospitales'] = count($filas);

        // Dona: hospitales por estándar (de los que quedan)
        $estandares = [];
        foreach (self::ESTANDARES as $e) {
            $n = count(array_filter($filas, static fn ($f) => $f['estandar'] === $e));
            if ($n) $estandares[] = ['estandar' => $e, 'cantidad' => $n];
        }

        $periodos = $this->porPeriodo($db, $tabla, $filtros, $sumas, $elegidos ? array_column($filas, 'efector_id') : null);

        return ['kpi' => $kpi, 'filas' => $filas, 'estandares' => $estandares, 'opcionesEstandar' => $opcionesEstandar, 'periodos' => $periodos];
    }

    public function internacionv()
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
        $semestres  = [];
        foreach (['lista_espera', 'rendimiento_hospitalario', 'rendimiento_hospitalario_uti', 'rh_materno'] as $t) {
            $ejercicios = array_merge($ejercicios, array_column($db->table($t)->select('ejercicio')->distinct()->get()->getResultArray(), 'ejercicio'));
            if ($t !== 'lista_espera') {
                $semestres = array_merge($semestres, array_column($db->table($t)->select('semestre')->distinct()->get()->getResultArray(), 'semestre'));
            }
        }
        $ejercicios = array_values(array_unique(array_filter($ejercicios)));
        rsort($ejercicios);
        $semestres = array_values(array_unique(array_filter($semestres)));
        sort($semestres);

        // ══ 1. CAMAS HOSPITALARIAS (lista de espera quirúrgica) ═════════
        // La complejidad son columnas: el filtro se aplica después de la consulta.
        // Los pacientes de cada fila pasan a ser la suma de las complejidades elegidas.
        $esperaFilas = $this->builder($db, 'lista_espera', $filtros, true)
            ->join('especialidad', 'especialidad.especialidad_id = lista_espera.especialidad_id', 'left')
            ->select("
                efector.nombre AS hospital,
                COALESCE(especialidad.nombre, 'SIN ESPECIALIDAD') AS especialidad,
                SUM(lista_espera.cantidad_pacientes)      AS pacientes,
                SUM(lista_espera.comp_quirurgica_alta)    AS alta,
                SUM(lista_espera.comp_quirurgica_mediana) AS mediana,
                SUM(lista_espera.comp_quirurgica_baja)    AS baja
            ", false)
            ->groupBy('lista_espera.efector_id, efector.nombre, especialidad.nombre')
            ->having('pacientes >', 0)
            ->orderBy('pacientes', 'DESC')
            ->get()->getResultArray();

        $complejidades = $filtros['filtro_complejidad'] ?: array_keys(self::COMPLEJIDADES);
        $opcionesComplejidad = array_fill_keys(array_keys(self::COMPLEJIDADES), 0);
        foreach ($esperaFilas as &$f) {
            foreach (['pacientes', 'alta', 'mediana', 'baja'] as $c) $f[$c] = (int) $f[$c];
            $f['sin_clasificar'] = max(0, $f['pacientes'] - $f['alta'] - $f['mediana'] - $f['baja']);
            foreach (self::COMPLEJIDADES as $nombre => $col) {
                $opcionesComplejidad[$nombre] += $f[$col];
                if (!in_array($nombre, $complejidades, true)) $f[$col] = 0;
            }
            $f['pacientes'] = $f['alta'] + $f['mediana'] + $f['baja'] + $f['sin_clasificar'];
        }
        unset($f);
        $esperaFilas = array_values(array_filter($esperaFilas, static fn ($f) => $f['pacientes'] > 0));
        usort($esperaFilas, static fn ($a, $b) => $b['pacientes'] <=> $a['pacientes']);

        $esperaKpi = ['pacientes' => 0, 'alta' => 0, 'mediana' => 0, 'baja' => 0, 'sin_clasificar' => 0];
        $esperaPorHospital = [];
        foreach ($esperaFilas as $f) {
            foreach ($esperaKpi as $c => $v) $esperaKpi[$c] += $f[$c];
            $esperaPorHospital[$f['hospital']] = ($esperaPorHospital[$f['hospital']] ?? 0) + $f['pacientes'];
        }
        arsort($esperaPorHospital);
        $esperaPorHospital = array_map(static fn ($h, $p) => ['hospital' => $h, 'pacientes' => $p], array_keys($esperaPorHospital), $esperaPorHospital);
        $opcionesComplejidad = array_values(array_filter(
            array_map(static fn ($n, $c) => ['valor' => $n, 'cantidad' => $c], array_keys($opcionesComplejidad), $opcionesComplejidad),
            static fn ($o) => $o['cantidad'] > 0
        ));

        // ══ 2. SALUD MENTAL CAMAS ═══════════════════════════════════════
        $saludKpi = $this->builder($db, 'salud_mental_camas', $filtros)
            ->select("
                COALESCE(SUM(salud_mental_camas.cb_adultos), 0)     AS adultos,
                COALESCE(SUM(salud_mental_camas.cb_pediatricos), 0) AS pediatricas,
                COALESCE(SUM(CASE WHEN salud_mental_camas.tipo = 'PUBLICO'
                    THEN COALESCE(salud_mental_camas.cb_adultos, 0) + COALESCE(salud_mental_camas.cb_pediatricos, 0) END), 0) AS publicas,
                COUNT(DISTINCT salud_mental_camas.efector_id)       AS hospitales
            ", false)
            ->get()->getRowArray();
        $saludKpi = array_map('intval', $saludKpi ?? []);
        $saludKpi['total'] = ($saludKpi['adultos'] ?? 0) + ($saludKpi['pediatricas'] ?? 0);

        $saludFilas = $this->builder($db, 'salud_mental_camas', $filtros)
            ->select("
                efector.nombre AS hospital,
                COALESCE(NULLIF(TRIM(salud_mental_camas.modalidad), ''), 'SIN DATO') AS modalidad,
                COALESCE(NULLIF(TRIM(salud_mental_camas.tipo), ''), 'SIN DATO')      AS tipo,
                COALESCE(salud_mental_camas.cb_adultos, 0)     AS adultos,
                COALESCE(salud_mental_camas.cb_pediatricos, 0) AS pediatricas
            ", false)
            ->orderBy('efector.nombre', 'ASC')
            ->get()->getResultArray();

        $saludPorModalidad = [];   // [tipo => [modalidad => camas]]
        $saludPorTipo      = [];
        foreach ($saludFilas as &$f) {
            $f['total'] = (int) $f['adultos'] + (int) $f['pediatricas'];
            $saludPorModalidad[$f['tipo']][$f['modalidad']] = ($saludPorModalidad[$f['tipo']][$f['modalidad']] ?? 0) + $f['total'];
            $saludPorTipo[$f['tipo']] = ($saludPorTipo[$f['tipo']] ?? 0) + $f['total'];
        }
        unset($f);

        $camasSalud = 'COALESCE(SUM(COALESCE(salud_mental_camas.cb_adultos, 0) + COALESCE(salud_mental_camas.cb_pediatricos, 0)), 0)';
        $opcionesTipoSalud = $this->opciones($db, 'salud_mental_camas', 'tipo', $camasSalud, $filtros);
        $opcionesModalidad = $this->opciones($db, 'salud_mental_camas', 'modalidad', $camasSalud, $filtros);

        // ══ 3 y 4. RENDIMIENTO HOSPITALARIO (general y UTI) ═════════════
        $rend = $this->datosRendimiento($db, 'rendimiento_hospitalario', $filtros);
        $uti  = $this->datosRendimiento($db, 'rendimiento_hospitalario_uti', $filtros);

        // ══ 5. RH MATERNO ═══════════════════════════════════════════════
        $sumasMaterno = '
            COALESCE(SUM(rh_materno.ingresos), 0)        AS ingresos,
            COALESCE(SUM(rh_materno.total_egresos), 0)   AS egresos,
            COALESCE(SUM(rh_materno.defuncion), 0)       AS defuncion,
            COALESCE(SUM(rh_materno.dias_estada), 0)     AS dias_estada,
            COALESCE(SUM(rh_materno.paciente_dia), 0)    AS paciente_dia,
            COALESCE(SUM(rh_materno.cama_disponible), 0) AS cama_disponible
        ';

        $maternoTotal = $this->builder($db, 'rh_materno', $filtros, true)->select($sumasMaterno, false)->get()->getRowArray() ?? [];
        $maternoKpi   = array_merge(array_map('intval', $maternoTotal), $this->indicadores($maternoTotal));

        $maternoFilas = $this->builder($db, 'rh_materno', $filtros, true)
            ->select("
                COALESCE(NULLIF(TRIM(rh_materno.servicio), ''), 'SIN DATO') AS servicio,
                COALESCE(NULLIF(TRIM(rh_materno.sector), ''), 'SIN DATO')   AS sector,
                {$sumasMaterno}
            ", false)
            ->groupBy("COALESCE(NULLIF(TRIM(rh_materno.servicio), ''), 'SIN DATO'), COALESCE(NULLIF(TRIM(rh_materno.sector), ''), 'SIN DATO')", false)
            ->orderBy('servicio', 'ASC')
            ->orderBy('egresos', 'DESC')
            ->get()->getResultArray();

        $maternoPorServicio = [];
        foreach ($maternoFilas as &$f) {
            $f = array_merge($f, $this->indicadores($f));
            $f['estandar'] = self::estandar($f['ocupacion']);
            $maternoPorServicio[$f['servicio']] = ($maternoPorServicio[$f['servicio']] ?? 0) + (int) $f['egresos'];
        }
        unset($f);

        $opcionesServicio  = $this->opciones($db, 'rh_materno', 'servicio', 'COALESCE(SUM(rh_materno.total_egresos), 0)', $filtros, true);
        $opcionesSector    = $this->opciones($db, 'rh_materno', 'sector', 'COALESCE(SUM(rh_materno.total_egresos), 0)', $filtros, true);
        $maternoPeriodos   = $this->porPeriodo($db, 'rh_materno', $filtros, $sumasMaterno);

        // ══ 6. CAPACIDAD DE CAMAS ═══════════════════════════════════════
        $capacidadKpi = $this->builder($db, 'capacidad_camas', $filtros)
            ->select('
                COALESCE(SUM(capacidad_camas.camas_disponibles), 0)          AS disponibles,
                COALESCE(SUM(capacidad_camas.camas_disponibles_publicas), 0) AS publicas,
                COALESCE(SUM(capacidad_camas.total_uti), 0)                  AS uti,
                COALESCE(SUM(capacidad_camas.total_utin), 0)                 AS utin,
                COALESCE(SUM(capacidad_camas.total_basicas), 0)              AS basicas,
                COALESCE(SUM(capacidad_camas.camas_disponibles_publicas_salud_mental), 0) AS salud_mental
            ', false)
            ->get()->getRowArray();
        $capacidadKpi = array_map('intval', $capacidadKpi ?? []);

        $capacidadFilas = $this->builder($db, 'capacidad_camas', $filtros)
            ->select("
                efector.nombre AS hospital,
                COALESCE(NULLIF(TRIM(efector.region), ''), 'SIN DATO')        AS region,
                COALESCE(NULLIF(TRIM(capacidad_camas.tipo), ''), 'SIN DATO')  AS tipo,
                COALESCE(capacidad_camas.total_uti, 0)         AS uti,
                COALESCE(capacidad_camas.total_utin, 0)        AS utin,
                COALESCE(capacidad_camas.total_basicas, 0)     AS basicas,
                COALESCE(capacidad_camas.camas_disponibles, 0) AS disponibles
            ", false)
            ->orderBy('disponibles', 'DESC')
            ->get()->getResultArray();

        $capacidadPorRegion = [];   // [region => [uti, utin, basicas]]
        $capacidadPorTipo   = [];
        foreach ($capacidadFilas as $f) {
            $r = $f['region'];
            if (!isset($capacidadPorRegion[$r])) $capacidadPorRegion[$r] = ['uti' => 0, 'utin' => 0, 'basicas' => 0];
            $capacidadPorRegion[$r]['uti']     += (int) $f['uti'];
            $capacidadPorRegion[$r]['utin']    += (int) $f['utin'];
            $capacidadPorRegion[$r]['basicas'] += (int) $f['basicas'];
            $capacidadPorTipo[$f['tipo']] = ($capacidadPorTipo[$f['tipo']] ?? 0) + (int) $f['disponibles'];
        }
        ksort($capacidadPorRegion);
        $opcionesTipoCapacidad = $this->opciones($db, 'capacidad_camas', 'tipo', 'COALESCE(SUM(capacidad_camas.camas_disponibles), 0)', $filtros);

        // Pestaña visible
        $tab = in_array($this->request->getGet('tab'), self::TABS, true) ? $this->request->getGet('tab') : 'camas';

        return view('admin/internacion_views', array_merge($filtros, [
            'tab'                => $tab,
            'efectores'          => $efectores,
            'regiones'           => $regiones,
            'ejercicios'         => $ejercicios,
            'semestres'          => $semestres,

            'esperaKpi'          => $esperaKpi,
            'esperaFilas'        => $esperaFilas,
            'esperaPorHospital'  => $esperaPorHospital,
            'opcionesComplejidad' => $opcionesComplejidad,

            'saludKpi'           => $saludKpi,
            'saludFilas'         => $saludFilas,
            'saludPorModalidad'  => $saludPorModalidad,
            'saludPorTipo'       => $saludPorTipo,
            'opcionesTipoSalud'  => $opcionesTipoSalud,
            'opcionesModalidad'  => $opcionesModalidad,

            'rend'               => $rend,
            'uti'                => $uti,

            'maternoKpi'         => $maternoKpi,
            'maternoFilas'       => $maternoFilas,
            'maternoPorServicio' => $maternoPorServicio,
            'maternoPeriodos'    => $maternoPeriodos,
            'opcionesServicio'   => $opcionesServicio,
            'opcionesSector'     => $opcionesSector,

            'capacidadKpi'       => $capacidadKpi,
            'capacidadFilas'     => $capacidadFilas,
            'capacidadPorRegion' => $capacidadPorRegion,
            'capacidadPorTipo'   => $capacidadPorTipo,
            'opcionesTipoCapacidad' => $opcionesTipoCapacidad,
        ]));
    }
}
