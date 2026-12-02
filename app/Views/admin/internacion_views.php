<?= $this->extend('layout/main'); ?>
<?= $this->section('title') ?> Internación · Ministerio de Salud <?= $this->endSection() ?>
<?= $this->section('menu') ?> <?= $this->include('admin/menu'); ?> <?= $this->endSection() ?>

<?= $this->section('content') ?>
<style>
    /* ── INTERNACION_PANEL SPECIFIC STYLES ── */
    .ml-breadcrumb {
        font-size: 12px; color: var(--text-muted);
        margin-bottom: 16px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;
    }
    .ml-breadcrumb i { color: var(--teal); font-size: 13px; }
    .ml-breadcrumb a { color: var(--text-muted); text-decoration: none; }
    .ml-breadcrumb a:hover { color: var(--teal); }
    .ml-breadcrumb strong { color: var(--text-main); font-weight: 600; }

    /* ── KPIS ── */
    .ml-kpi-cards {
        display: flex; gap: 16px; flex-wrap: wrap;
        margin-bottom: 16px;
        justify-content: center;
    }
    .ml-kpi-card {
        background: #ffffff;
        border-radius: 15px;
        padding: 13px;
        border: 1px solid #d0d7e0;
        flex: 0 1 260px;
        max-width: 320px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 13px;
        height: 90px;
        box-sizing: border-box;
    }
    .ml-kpi-content {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
        flex: 1;
        align-items: center;
    }
    .kpi-teal   { border-left: 6px solid #81e6d9; }
    .kpi-blue   { border-left: 6px solid #90cdf4; }
    .kpi-purple { border-left: 6px solid #d6bcfa; }
    .kpi-red    { border-left: 6px solid #feb2b2; }
    .kpi-navy   { border-left: 6px solid #a0aec0; }

    .ml-kpi-icon {
        width: 60px; height: 60px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 30px; flex-shrink: 0;
    }
    .kpi-teal   .ml-kpi-icon { background: #e6fffa; color: #319795; }
    .kpi-blue   .ml-kpi-icon { background: #ebf8ff; color: #3182ce; }
    .kpi-purple .ml-kpi-icon { background: #faf5ff; color: #805ad5; }
    .kpi-red    .ml-kpi-icon { background: #fff5f5; color: #e53e3e; }
    .kpi-navy   .ml-kpi-icon { background: #f7fafc; color: #4a5568; }

    /* Tasa de mortalidad: tono sobrio con lazo negro (en lugar del rojo y el corazón roto) */
    .kpi-luto { border-left: 6px solid #4a5568; background: linear-gradient(135deg, #ffffff 0%, #f7f8fa 100%); }
    .kpi-luto .ml-kpi-icon {
        background: radial-gradient(circle at 50% 40%, #ffffff 0%, #edf0f4 70%);
        color: #1f2933;
        box-shadow: inset 0 0 0 1px #e2e6ec;
    }
    .kpi-luto .ml-kpi-icon i { font-size: 28px; }
    .kpi-luto .ml-kpi-value { color: #1f2933; }

    .ml-kpi-label { font-size: 14px; font-weight: 700; color: #718096; text-transform: uppercase; text-align: center; }
    .ml-kpi-value { font-size: 25px; font-weight: 700; color: #2d3748; line-height: 1; margin-top: 2px; }

    .ml-panel {
        background: var(--white);
        border-radius: 12px;
        border: 0.5px solid var(--border);
        overflow: hidden;
        margin-bottom: 16px;
    }
    .ml-panel-header {
        padding: 14px 20px;
        background: var(--navy);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 10px;
    }
    .ml-panel-title {
        font-size: 15px; font-weight: 700; color: #fff;
        display: flex; align-items: center; gap: 10px;
    }
    .ml-panel-title i { color: #fff; font-size: 17px; }
    .ml-panel-body { padding: 18px 20px; }
    .ml-toolbar {
        display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .ml-filtro-bar {
        background: #f4f6f9;
        border: 0.5px solid var(--border);
        border-radius: 10px;
        padding: 14px 16px;
        display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap;
        margin-bottom: 16px;
    }
    .ml-filtro-group { display: flex; flex-direction: column; gap: 5px; min-width: 0; }
    .ml-filtro-label {
        font-size: 9.5px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 1px;
        color: var(--text-muted);
    }
    .ml-filtro-select {
        border: 1px solid var(--border);
        border-radius: 7px;
        padding: 7px 12px;
        font-size: 13px;
        color: var(--text-main);
        background: var(--white);
        outline: none;
        transition: border-color 0.15s;
        height: 36px;
        max-width: 100%;
    }
    .ml-filtro-select:focus { border-color: var(--teal); }

    .ml-stats-body {
        padding: 18px;
        display: grid;
        grid-template-columns: 1.1fr 1.3fr 0.9fr;
        gap: 18px;
    }
    .ml-stats-table-wrap { overflow-x: auto; }
    .ml-stats-table {
        width: 100%; border-collapse: collapse; font-size: 12.5px;
    }
    .ml-stats-table thead th {
        background: var(--teal-bg); color: var(--teal);
        font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;
        padding: 8px 10px; text-align: left; white-space: nowrap;
    }
    .ml-stats-table tbody td {
        padding: 7px 10px; border-bottom: 1px solid #eef0f3; color: var(--text-main);
    }
    .ml-stats-table tbody tr:hover { background: #f8f9fb; }
    .ml-stats-table .num { text-align: right; white-space: nowrap; }
    .ml-stats-table thead th.num { text-align: right; }
    .ml-stats-table tfoot td {
        padding: 8px 10px; font-weight: 700; color: var(--text-main);
        border-top: 2px solid var(--border);
    }
    .ml-stats-vacio { padding: 14px 10px; color: var(--text-muted); font-style: italic; text-align: center; }

    /* Paginador de tablas largas (tablas con data-paginar) */
    .ml-paginador {
        display: flex; align-items: center; justify-content: flex-end; gap: 8px;
        padding: 10px 4px 0; font-size: 12.5px; font-weight: 600; color: var(--text-main);
    }
    .ml-paginador span { margin-right: 4px; }
    .ml-paginador button {
        display: inline-flex; align-items: center; justify-content: center;
        width: 34px; height: 32px; padding: 0;
        border: none; border-radius: 8px; background: #1a2b45; color: #fff;
        font-size: 12px; cursor: pointer; box-shadow: 0 2px 5px rgba(26,43,69,0.25);
        transition: background 0.15s, transform 0.1s;
    }
    .ml-paginador button:hover:not(:disabled) { background: #2c4468; }
    .ml-paginador button:active:not(:disabled) { transform: scale(0.94); }
    .ml-paginador button:focus-visible { outline: none; box-shadow: 0 0 0 3px rgba(26,43,69,0.25); }
    .ml-paginador button:disabled { background: #e2e7ee; color: #9aa6b5; box-shadow: none; cursor: default; }

    /* Tabla a la izquierda y gráficos apilados a la derecha (barras arriba, dona abajo) */
    /* La tabla ocupa menos ancho que la columna de gráficos */
    .ml-stats-body.ml-stats-apilado { grid-template-columns: minmax(0, 2fr) minmax(0, 3fr); align-items: start; }
    .ml-charts-col { display: flex; flex-direction: column; gap: 24px; min-width: 0; }
    /* Variante con la tabla más angosta (un tercio) para darle más ancho al gráfico */
    .ml-stats-body.ml-stats-apilado.ml-tabla-angosta { grid-template-columns: minmax(0, 1fr) minmax(0, 2fr); }
    /* Nombre del hospital en dos líneas: la primera columna tiene un ancho máximo */
    .ml-col-nombre-corta td:first-child { max-width: 170px; min-width: 120px; white-space: normal; }
    .ml-charts-col .ml-chart-canvas.ml-dona { height: 380px; }

    /* Selector de gráfico (un gráfico visible a la vez) */
    .ml-chart-switch-wrap { min-width: 0; }
    .ml-chart-switch {
        display: flex; flex-wrap: wrap; gap: 6px; justify-content: center;
        margin: 0 auto 16px; padding: 5px; width: fit-content; max-width: 100%;
        background: #f4f6f9; border: 0.5px solid var(--border); border-radius: 10px;
    }
    .ml-chart-switch button {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 8px 14px; border: none; border-radius: 8px;
        background: transparent; color: var(--text-muted);
        font-family: inherit; font-size: 12px; font-weight: 700; letter-spacing: 0.3px; text-transform: uppercase;
        cursor: pointer; transition: background 0.15s, color 0.15s, box-shadow 0.15s;
    }
    .ml-chart-switch button:hover { background: #e9edf2; color: var(--text-main); }
    .ml-chart-switch button.is-active { background: #1a2b45; color: #fff; box-shadow: 0 2px 6px rgba(26,43,69,0.2); }
    .ml-chart-switch button:focus-visible { outline: none; box-shadow: 0 0 0 3px rgba(26,43,69,0.25); }
    /* Con el prefijo del contenedor para ganarle a ".ml-chart-box { display: flex }", que está más abajo */
    .ml-chart-switch-wrap .ml-chart-vista { display: none; }
    .ml-chart-switch-wrap .ml-chart-vista.is-active { display: flex; }
    /* Dona sin leyenda (la reemplazan las pastillas): más grande y con el título más separado */
    .ml-chart-switch-wrap .ml-chart-canvas.ml-dona { height: 470px; }
    .ml-chart-switch-wrap .ml-chart-vista[data-vista="dona"] .ml-chart-title { margin: 6px 0 22px; }

    /* Pastillas de filtro por estándar ocupacional (tabla + gráficos) */
    .ml-pills { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin: 0 0 14px; }
    .ml-pills:empty { display: none; }
    .ml-pill {
        --pill-color: #708090;
        display: inline-flex; align-items: center; gap: 7px;
        padding: 6px 14px 6px 10px; border-radius: 999px;
        border: 1.5px solid var(--pill-color);
        background: color-mix(in srgb, var(--pill-color) 16%, #fff);
        color: #1d2b3c; font-family: inherit; font-size: 12px; font-weight: 700; line-height: 1.2;
        cursor: pointer; transition: background 0.15s, opacity 0.15s, border-color 0.15s, transform 0.1s;
    }
    .ml-pill::before {
        content: ''; width: 10px; height: 10px; border-radius: 50%; background: var(--pill-color); flex-shrink: 0;
    }
    .ml-pill .ml-pill-cant { font-weight: 600; color: #5a6578; }
    .ml-pill:hover { background: color-mix(in srgb, var(--pill-color) 28%, #fff); }
    .ml-pill:active { transform: scale(0.96); }
    .ml-pill:focus-visible { outline: none; box-shadow: 0 0 0 3px color-mix(in srgb, var(--pill-color) 35%, transparent); }
    /* Desmarcada: gris y tachada (como la leyenda de Chart.js) */
    .ml-pill[aria-pressed="false"] {
        background: #f4f6f9; border-color: #d0d7e0; color: #9aa6b5; text-decoration: line-through;
    }
    .ml-pill[aria-pressed="false"]::before { background: #c4ccd6; }
    .ml-pill[aria-pressed="false"] .ml-pill-cant { color: #9aa6b5; }

    /* Rango de estándar ocupacional */
    .ml-badge {
        display: inline-block; padding: 2px 8px; border-radius: 10px;
        font-size: 11px; font-weight: 700; color: #2d3748; white-space: nowrap;
    }

    .ml-chart-box { display: flex; flex-direction: column; min-width: 0; }
    .ml-chart-canvas { position: relative; width: 100%; height: 330px; }
    .ml-chart-title {
        font-size: 10.5px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 8px; text-align: center;
    }

    .ml-stats-header {
        padding: 10px 16px;
        font-size: 12px; font-weight: 700; color: var(--text-muted);
        display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
        background: #f4f6f9;
        border-bottom: 0.5px solid var(--border);
        border-radius: 12px 12px 0 0;
    }
    .ml-stats-header i { color: var(--teal); }
    .ml-stats-panel { margin-bottom: 16px; box-shadow: none; transition: margin-bottom 0.15s; }
    .ml-stats-panel.is-collapsed { margin-bottom: 12px; }
    .ml-stats-panel.is-collapsed .ml-stats-header { border-radius: 12px; border-bottom: none; }
    .ml-stats-panel.is-collapsed .ml-stats-body { display: none; }

    /* ── PESTAÑAS ── */
    .ml-tabs {
        display: flex; gap: 8px; flex-wrap: wrap;
        margin-bottom: 18px;
        padding: 6px;
        background: #f4f6f9;
        border: 0.5px solid var(--border);
        border-radius: 12px;
    }
    .ml-tab {
        flex: 1 1 160px;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        padding: 11px 14px;
        border: none; border-radius: 9px;
        background: transparent;
        font-size: 12.5px; font-weight: 700; letter-spacing: 0.3px;
        text-transform: uppercase;
        color: var(--text-muted);
        cursor: pointer;
        transition: background 0.15s, color 0.15s, box-shadow 0.15s;
    }
    .ml-tab:hover { background: #e9edf2; color: var(--text-main); }
    .ml-tab.is-active {
        background: var(--navy); color: #fff;
        box-shadow: 0 2px 6px rgba(14,42,77,0.18);
    }
    .ml-tab.is-active i { color: #fff; }
    .ml-tab-pane { display: none; }
    .ml-tab-pane.is-active { display: block; }

    @media (max-width: 992px) {
        .ml-stats-body, .ml-stats-body.ml-stats-apilado,
        .ml-stats-body.ml-stats-apilado.ml-tabla-angosta { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .ml-panel-body { padding: 14px 12px; }
        .ml-stats-body { padding: 12px; }
        .ml-filtro-group { flex: 1 1 100%; }
        .ml-filtro-select { width: 100%; }
        .ml-kpi-card { flex: 1 1 100%; max-width: none; }
        .ml-chart-canvas { height: 280px; }
        .ml-chart-switch-wrap .ml-chart-canvas.ml-dona { height: 320px; }
        .ml-tab { flex: 1 1 45%; font-size: 11.5px; padding: 10px 8px; }
    }
</style>

<?php
    $fmt  = function ($n) { return number_format((int) $n, 0, ',', '.'); };
    $dec  = function ($n, $d = 1) { return number_format((float) $n, $d, ',', '.'); };

    // Colores por rango de estándar ocupacional
    $coloresEstandar = [
        // Misma paleta que los gráficos (public/js/dashboard-colors.js)
        '≤ 30%'    => '#D98B73', // coral
        '31 - 59%' => '#F2A272', // warning
        '60 - 84%' => '#5BB8A6', // success
        '≥ 85%'    => '#D96C6C', // danger
    ];
    $badge = function ($estandar) use ($coloresEstandar) {
        $color = $coloresEstandar[$estandar] ?? '#e2e8f0';
        return '<span class="ml-badge" style="background:' . $color . ';">' . esc($estandar) . '</span>';
    };

    // Link de Excel de cada pestaña, con los filtros que acepta su módulo.
    // Los filtros de lista (pastillas) viajan como arreglo: tipo[]=PUBLICO&tipo[]=PRIVADO
    $linkExcel = function ($ruta, array $params) {
        $params = array_filter($params, static fn ($v) => is_array($v) ? $v !== [] : strlen((string) $v) > 0);
        $q = http_build_query($params);
        return base_url(route_to($ruta)) . ($q !== '' ? '?' . $q : '');
    };
    $pHospRegion = ['efector_id' => $filtro_efector, 'region' => $filtro_region];
    $pPeriodo    = $pHospRegion + ['ejercicio' => $filtro_ejercicio, 'semestre' => $filtro_semestre];

    $excel = [
        'camas'     => $linkExcel('lista_espera_export', $pHospRegion + ['ejercicio' => $filtro_ejercicio, 'complejidad' => $filtro_complejidad]),
        'salud'     => $linkExcel('salud_mental_camas_export', $pHospRegion + ['tipo' => $filtro_tipo, 'modalidad' => $filtro_modalidad]),
        'rend'      => $linkExcel('rendimiento_hospitalario_export', $pPeriodo + ['estandar' => $filtro_estandar]),
        'uti'       => $linkExcel('rendimiento_hospitalario_uti_export', $pPeriodo + ['estandar' => $filtro_estandar]),
        'materno'   => $linkExcel('rh_materno_export', $pPeriodo + ['servicio' => $filtro_servicio, 'sector' => $filtro_sector]),
        'capacidad' => $linkExcel('capacidad_camas_export', $pHospRegion + ['tipo' => $filtro_tipo]),
    ];

    $tabs = [
        'camas'     => ['icono' => 'fa-bed',            'titulo' => 'Camas hospitalarias'],
        'salud'     => ['icono' => 'fa-brain',          'titulo' => 'Salud mental'],
        'rend'      => ['icono' => 'fa-chart-line',     'titulo' => 'Rendimiento'],
        'uti'       => ['icono' => 'fa-heartbeat',      'titulo' => 'Rendimiento UTI'],
        'materno'   => ['icono' => 'fa-baby-carriage',  'titulo' => 'RH Materno'],
        'capacidad' => ['icono' => 'fa-procedures',     'titulo' => 'Capacidad de camas'],
    ];

    // Botón de ocultar/mostrar estadísticas (se repite en cada pestaña)
    $headerStats = function ($titulo) {
        return '<div class="ml-stats-header">
                    <span><i class="fas fa-chart-pie"></i> ' . esc($titulo) . '</span>
                    <button type="button" class="bl-btn ghost sm" data-stats-toggle title="Mostrar/ocultar estadísticas">
                        <i class="fas fa-eye-slash"></i> <span>Ocultar estadísticas</span>
                    </button>
                </div>';
    };

    $alto = function ($cantidad) { return max(330, $cantidad * 26 + 40); };
?>

<!-- BREADCRUMB -->
<div class="ml-breadcrumb">
    <a href="<?= base_url(route_to('home')); ?>" class="fas fa-home"></a>
    <a href="<?= base_url(route_to('inicio_views')); ?>">Inicio</a> ›
    <a href="<?= base_url(route_to('hospitalario_views')); ?>">Hospitalario</a> ›
    <strong>Internación — Estadísticas</strong>
</div>

<!-- PANEL PRINCIPAL -->
<div class="ml-panel">
    <div class="ml-panel-header">
        <span class="ml-panel-title">
            <i class="fas fa-procedures"></i> INTERNACIÓN
        </span>
    </div>

    <div class="ml-panel-body">

        <!-- ── TOOLBAR ── -->
        <div class="ml-toolbar">
            <a href="<?= base_url(route_to('hospitalario_views')); ?>" class="bl-btn ghost">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
            <?php foreach ($excel as $clave => $url): ?>
                <a href="<?= $url ?>" class="bl-btn green" data-tab-only="<?= $clave ?>" <?= $tab !== $clave ? 'style="display:none;"' : '' ?>>
                    <i class="fas fa-file-excel"></i> Descargar Excel
                </a>
            <?php endforeach; ?>
        </div>

        <!-- ── FILTROS ── -->
        <form method="GET" action="<?= base_url(route_to('internacion_views')); ?>" id="searchForm"
              onsubmit="Array.prototype.forEach.call(this.querySelectorAll('[data-filtro-tabs]'), function (g) {
                  if (g.style.display !== 'none') return;
                  g.querySelectorAll('select[name]').forEach(function (sel) {
                      var visible = Array.prototype.some.call(document.getElementsByName(sel.name), function (o) { return o !== sel && o.closest('[data-filtro-tabs]') && o.closest('[data-filtro-tabs]').style.display !== 'none'; });
                      if (visible) sel.disabled = true;   // tipo[] está en dos pestañas: va el de la pestaña visible
                  });
              });">
            <input type="hidden" name="tab" id="inputTab" value="<?= esc($tab) ?>">
            <div class="ml-filtro-bar">
                <!-- HOSPITAL -->
                <div class="ml-filtro-group">
                    <span class="ml-filtro-label">Hospital</span>
                    <select name="efector_id" class="ml-filtro-select">
                        <option value="">Todos</option>
                        <?php foreach ($efectores as $e): ?>
                            <option value="<?= esc($e['efector_id']) ?>" <?= $filtro_efector == $e['efector_id'] ? 'selected' : '' ?>><?= esc($e['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- REGIÓN -->
                <div class="ml-filtro-group">
                    <span class="ml-filtro-label">Región</span>
                    <select name="region" class="ml-filtro-select">
                        <option value="">Todas</option>
                        <?php foreach ($regiones as $r): ?>
                            <option value="<?= esc($r) ?>" <?= $filtro_region == $r ? 'selected' : '' ?>><?= esc($r) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- EJERCICIO -->
                <div class="ml-filtro-group" data-filtro-tabs="camas rend uti materno">
                    <span class="ml-filtro-label">Ejercicio</span>
                    <select name="ejercicio" class="ml-filtro-select">
                        <option value="">Todos</option>
                        <?php foreach ($ejercicios as $ej): ?>
                            <option value="<?= esc($ej) ?>" <?= $filtro_ejercicio == $ej ? 'selected' : '' ?>><?= esc($ej) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- SEMESTRE -->
                <div class="ml-filtro-group" data-filtro-tabs="rend uti materno">
                    <span class="ml-filtro-label">Semestre</span>
                    <select name="semestre" class="ml-filtro-select">
                        <option value="">Todos</option>
                        <?php foreach ($semestres as $s): ?>
                            <option value="<?= esc($s) ?>" <?= $filtro_semestre == $s ? 'selected' : '' ?>><?= esc($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- Filtros de selección múltiple de cada pestaña: los mismos que las pastillas de los gráficos -->
                <!-- COMPLEJIDAD (Camas) -->
                <div class="ml-filtro-group" data-filtro-tabs="camas">
                    <span class="ml-filtro-label">Complejidad</span>
                    <?= select_lista('complejidad', $opcionesComplejidad, $filtro_complejidad, 'ml-filtro-select', 'Todas') ?>
                </div>
                <!-- TIPO (Salud mental) y MODALIDAD -->
                <div class="ml-filtro-group" data-filtro-tabs="salud">
                    <span class="ml-filtro-label">Tipo</span>
                    <?= select_lista('tipo', $opcionesTipoSalud, $filtro_tipo) ?>
                </div>
                <div class="ml-filtro-group" data-filtro-tabs="salud">
                    <span class="ml-filtro-label">Modalidad</span>
                    <?= select_lista('modalidad', $opcionesModalidad, $filtro_modalidad, 'ml-filtro-select', 'Todas') ?>
                </div>
                <!-- ESTÁNDAR OCUPACIONAL (Rendimiento y UTI) -->
                <div class="ml-filtro-group" data-filtro-tabs="rend uti">
                    <span class="ml-filtro-label">Estándar ocupacional</span>
                    <?= select_lista('estandar', array_map(static fn ($e) => ['valor' => $e], ['≤ 30%', '31 - 59%', '60 - 84%', '≥ 85%']), $filtro_estandar) ?>
                </div>
                <!-- SERVICIO y SECTOR (RH Materno) -->
                <div class="ml-filtro-group" data-filtro-tabs="materno">
                    <span class="ml-filtro-label">Servicio</span>
                    <?= select_lista('servicio', $opcionesServicio, $filtro_servicio) ?>
                </div>
                <div class="ml-filtro-group" data-filtro-tabs="materno">
                    <span class="ml-filtro-label">Sector</span>
                    <?= select_lista('sector', $opcionesSector, $filtro_sector) ?>
                </div>
                <!-- TIPO (Capacidad de camas) -->
                <div class="ml-filtro-group" data-filtro-tabs="capacidad">
                    <span class="ml-filtro-label">Tipo</span>
                    <?= select_lista('tipo', $opcionesTipoCapacidad, $filtro_tipo) ?>
                </div>
                <!-- ACCIONES -->
                <div class="ml-filtro-group">
                    <span class="ml-filtro-label">&nbsp;</span>
                    <div style="display:flex; gap:6px;">
                        <button type="submit" class="bl-btn teal" style="height:36px; padding:0 16px;" title="Filtrar">
                            <i class="fas fa-filter"></i>
                        </button>
                        <a href="<?= base_url(route_to('internacion_views')) . '?tab=' . esc($tab, 'url'); ?>" class="bl-btn ghost" id="btnLimpiar"
                           style="height:36px; padding:0 14px;" title="Limpiar filtros">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>

        <!-- ── PESTAÑAS ── -->
        <div class="ml-tabs" role="tablist">
            <?php foreach ($tabs as $clave => $t): ?>
                <button type="button" class="ml-tab <?= $tab === $clave ? 'is-active' : '' ?>" data-tab="<?= $clave ?>" role="tab">
                    <i class="fas <?= $t['icono'] ?>"></i> <?= esc($t['titulo']) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- ══════════════ 1. CAMAS HOSPITALARIAS (lista de espera) ══════════════ -->
        <div class="ml-tab-pane <?= $tab === 'camas' ? 'is-active' : '' ?>" data-pane="camas">
            <div class="ml-kpi-cards">
                <div class="ml-kpi-card kpi-navy">
                    <div class="ml-kpi-icon"><i class="fas fa-user-clock"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Pacientes en espera</div>
                        <div class="ml-kpi-value"><?= $fmt($esperaKpi['pacientes'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-red">
                    <div class="ml-kpi-icon"><i class="fas fa-exclamation-triangle"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Complejidad alta</div>
                        <div class="ml-kpi-value"><?= $fmt($esperaKpi['alta'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-blue">
                    <div class="ml-kpi-icon"><i class="fas fa-procedures"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Complejidad mediana</div>
                        <div class="ml-kpi-value"><?= $fmt($esperaKpi['mediana'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-teal">
                    <div class="ml-kpi-icon"><i class="fas fa-band-aid"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Complejidad baja</div>
                        <div class="ml-kpi-value"><?= $fmt($esperaKpi['baja'] ?? 0) ?></div>
                    </div>
                </div>
            </div>

            <div class="ml-panel ml-stats-panel" data-stats-panel>
                <?= $headerStats('ESTADÍSTICAS DE LISTA DE ESPERA') ?>
                <div class="ml-stats-body ml-stats-apilado">
                    <div class="ml-stats-table-wrap">
                        <div class="ml-chart-title" style="text-align:left;">Pacientes por hospital / especialidad</div>
                        <!-- data-col: columnas que se ocultan / recalculan con las pastillas de complejidad -->
                        <table class="ml-stats-table" data-paginar="10" data-tabla-espera>
                            <thead>
                                <tr><th>Hospital</th><th>Especialidad</th><th class="num">Pacientes</th><th class="num" data-col="alta">Alta</th><th class="num" data-col="mediana">Med.</th><th class="num" data-col="baja">Baja</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($esperaFilas)): ?>
                                    <tr><td colspan="6" class="ml-stats-vacio">Sin pacientes en espera para los filtros elegidos</td></tr>
                                <?php endif; ?>
                                <?php foreach (array_values($esperaFilas) as $i => $f): ?>
                                <tr data-fila="<?= $i ?>">
                                    <td><?= esc($f['hospital']) ?></td>
                                    <td><?= esc($f['especialidad']) ?></td>
                                    <td class="num" data-col="pacientes"><?= $fmt($f['pacientes']) ?></td>
                                    <td class="num" data-col="alta"><?= $fmt($f['alta']) ?></td>
                                    <td class="num" data-col="mediana"><?= $fmt($f['mediana']) ?></td>
                                    <td class="num" data-col="baja"><?= $fmt($f['baja']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <?php if (!empty($esperaFilas)): ?>
                            <tfoot>
                                <tr>
                                    <td colspan="2">Total</td>
                                    <td class="num" data-col="pacientes"><?= $fmt($esperaKpi['pacientes']) ?></td>
                                    <td class="num" data-col="alta"><?= $fmt($esperaKpi['alta']) ?></td>
                                    <td class="num" data-col="mediana"><?= $fmt($esperaKpi['mediana']) ?></td>
                                    <td class="num" data-col="baja"><?= $fmt($esperaKpi['baja']) ?></td>
                                </tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>

                    <!-- Un gráfico a la vez: los botones cambian entre barras y dona -->
                    <div class="ml-chart-switch-wrap" data-chart-switch>
                        <div class="ml-chart-switch" role="tablist" aria-label="Elegir gráfico">
                            <button type="button" class="is-active" role="tab" aria-selected="true" data-ver="barras">
                                <i class="fas fa-chart-bar"></i> Pacientes por hospital
                            </button>
                            <button type="button" role="tab" aria-selected="false" data-ver="dona">
                                <i class="fas fa-chart-pie"></i> Complejidad quirúrgica
                            </button>
                        </div>

                        <!-- Filtro por complejidad (pastillas): afecta la tabla, las barras y la dona -->
                        <div class="ml-pills" data-pills-espera role="group" aria-label="Filtrar por complejidad quirúrgica"></div>

                        <div class="ml-chart-box ml-chart-vista is-active" data-vista="barras">
                            <div class="ml-chart-title">Pacientes en espera por hospital</div>
                            <div class="ml-chart-canvas" style="height:<?= $alto(count($esperaPorHospital)) ?>px;"><canvas id="chartEsperaHospital"></canvas></div>
                        </div>

                        <div class="ml-chart-box ml-chart-vista" data-vista="dona">
                            <div class="ml-chart-title">Complejidad quirúrgica</div>
                            <div class="ml-chart-canvas ml-dona"><canvas id="chartEsperaComplejidad"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══════════════ 2. SALUD MENTAL CAMAS ══════════════ -->
        <div class="ml-tab-pane <?= $tab === 'salud' ? 'is-active' : '' ?>" data-pane="salud">
            <div class="ml-kpi-cards">
                <div class="ml-kpi-card kpi-purple">
                    <div class="ml-kpi-icon"><i class="fas fa-brain"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Total camas</div>
                        <div class="ml-kpi-value"><?= $fmt($saludKpi['total'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-blue">
                    <div class="ml-kpi-icon"><i class="fas fa-user"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Adultos</div>
                        <div class="ml-kpi-value"><?= $fmt($saludKpi['adultos'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-teal">
                    <div class="ml-kpi-icon"><i class="fas fa-child"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Pediátricas</div>
                        <div class="ml-kpi-value"><?= $fmt($saludKpi['pediatricas'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-navy">
                    <div class="ml-kpi-icon"><i class="fas fa-landmark"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Públicas</div>
                        <div class="ml-kpi-value"><?= $fmt($saludKpi['publicas'] ?? 0) ?></div>
                    </div>
                </div>
            </div>

            <div class="ml-panel ml-stats-panel" data-stats-panel>
                <?= $headerStats('ESTADÍSTICAS DE SALUD MENTAL') ?>
                <div class="ml-stats-body ml-stats-apilado">
                    <div class="ml-stats-table-wrap">
                        <div class="ml-chart-title" style="text-align:left;">Camas por hospital</div>
                        <table class="ml-stats-table" data-paginar="10" data-tabla-categoria="salud">
                            <thead>
                                <tr><th>Hospital</th><th>Modalidad</th><th>Tipo</th><th class="num">Adultos</th><th class="num">Pediát.</th><th class="num">Total</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($saludFilas)): ?>
                                    <tr><td colspan="6" class="ml-stats-vacio">Sin camas de salud mental para los filtros elegidos</td></tr>
                                <?php endif; ?>
                                <?php foreach (array_values($saludFilas) as $i => $f): ?>
                                <tr data-fila="<?= $i ?>">
                                    <td><?= esc($f['hospital']) ?></td>
                                    <td><?= esc($f['modalidad']) ?></td>
                                    <td><?= esc($f['tipo']) ?></td>
                                    <td class="num"><?= $fmt($f['adultos']) ?></td>
                                    <td class="num"><?= $fmt($f['pediatricas']) ?></td>
                                    <td class="num"><strong><?= $fmt($f['total']) ?></strong></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <?php if (!empty($saludFilas)): ?>
                            <tfoot>
                                <tr>
                                    <td colspan="3">Total</td>
                                    <td class="num" data-total="adultos"><?= $fmt($saludKpi['adultos']) ?></td>
                                    <td class="num" data-total="pediatricas"><?= $fmt($saludKpi['pediatricas']) ?></td>
                                    <td class="num" data-total="total"><?= $fmt($saludKpi['total']) ?></td>
                                </tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>

                    <!-- Un gráfico a la vez: los botones cambian entre barras y dona -->
                    <div class="ml-chart-switch-wrap" data-chart-switch>
                        <div class="ml-chart-switch" role="tablist" aria-label="Elegir gráfico">
                            <button type="button" class="is-active" role="tab" aria-selected="true" data-ver="barras">
                                <i class="fas fa-chart-bar"></i> Camas por modalidad
                            </button>
                            <button type="button" role="tab" aria-selected="false" data-ver="dona">
                                <i class="fas fa-chart-pie"></i> Público / privado
                            </button>
                        </div>

                        <!-- Filtro por tipo (pastillas): afecta la tabla, las barras y la dona -->
                        <div class="ml-pills" data-pills-categoria="salud" role="group" aria-label="Filtrar por tipo"></div>

                        <div class="ml-chart-box ml-chart-vista is-active" data-vista="barras">
                            <div class="ml-chart-title">Camas por modalidad</div>
                            <div class="ml-chart-canvas" style="height:380px;"><canvas id="chartSaludModalidad"></canvas></div>
                        </div>

                        <div class="ml-chart-box ml-chart-vista" data-vista="dona">
                            <div class="ml-chart-title">Público / privado</div>
                            <div class="ml-chart-canvas ml-dona"><canvas id="chartSaludTipo"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══════════════ 3 y 4. RENDIMIENTO HOSPITALARIO (general y UTI) ══════════════ -->
        <?php foreach (['rend' => ['datos' => $rend, 'titulo' => 'RENDIMIENTO HOSPITALARIO'],
                        'uti'  => ['datos' => $uti,  'titulo' => 'RENDIMIENTO HOSPITALARIO UTI']] as $clave => $bloque):
            $k = $bloque['datos']['kpi'];
            $filasRend = $bloque['datos']['filas'];
        ?>
        <div class="ml-tab-pane <?= $tab === $clave ? 'is-active' : '' ?>" data-pane="<?= $clave ?>">
            <div class="ml-kpi-cards">
                <div class="ml-kpi-card kpi-navy">
                    <div class="ml-kpi-icon"><i class="fas fa-sign-out-alt"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Egresos</div>
                        <div class="ml-kpi-value"><?= $fmt($k['egresos'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-teal">
                    <div class="ml-kpi-icon"><i class="fas fa-bed"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">% Ocupacional</div>
                        <div class="ml-kpi-value"><?= $dec($k['ocupacion'] ?? 0) ?>%</div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-blue">
                    <div class="ml-kpi-icon"><i class="fas fa-calendar-day"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Prom. días estada</div>
                        <div class="ml-kpi-value"><?= $dec($k['estada'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-luto">
                    <div class="ml-kpi-icon" title="En memoria"><i class="fas fa-ribbon"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Tasa mortalidad</div>
                        <div class="ml-kpi-value"><?= $dec($k['mortalidad'] ?? 0, 2) ?>%</div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-purple">
                    <div class="ml-kpi-icon"><i class="fas fa-hospital"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Hospitales</div>
                        <div class="ml-kpi-value"><?= $fmt($k['hospitales'] ?? 0) ?></div>
                    </div>
                </div>
            </div>


            <div class="ml-panel ml-stats-panel" data-stats-panel>
                <?= $headerStats('ESTADÍSTICAS DE ' . $bloque['titulo']) ?>
                <div class="ml-stats-body ml-stats-apilado">
                    <div class="ml-stats-table-wrap">
                        <div class="ml-chart-title" style="text-align:left;">Indicadores por hospital</div>
                        <table class="ml-stats-table" data-tabla-categoria="<?= $clave ?>">
                            <thead>
                                <tr><th>Hospital</th><th class="num">Egresos</th><th class="num">% Ocup.</th><th>Estándar</th><th class="num">Estada</th><th class="num">Mort. %</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($filasRend)): ?>
                                    <tr><td colspan="6" class="ml-stats-vacio">Sin datos de rendimiento hospitalario para los filtros elegidos</td></tr>
                                <?php endif; ?>
                                <?php foreach (array_values($filasRend) as $i => $f): ?>
                                <tr data-fila="<?= $i ?>">
                                    <td><?= esc($f['hospital']) ?></td>
                                    <td class="num"><?= $fmt($f['egresos']) ?></td>
                                    <td class="num"><?= $dec($f['ocupacion']) ?>%</td>
                                    <td><?= $badge($f['estandar']) ?></td>
                                    <td class="num"><?= $dec($f['estada']) ?></td>
                                    <td class="num"><?= $dec($f['mortalidad'], 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <?php if (!empty($filasRend)): ?>
                            <tfoot>
                                <tr>
                                    <td>Total</td>
                                    <td class="num" data-total="egresos"><?= $fmt($k['egresos']) ?></td>
                                    <td class="num" data-total="ocupacion"><?= $dec($k['ocupacion']) ?>%</td>
                                    <td></td>
                                    <td class="num" data-total="estada"><?= $dec($k['estada']) ?></td>
                                    <td class="num" data-total="mortalidad"><?= $dec($k['mortalidad'], 2) ?></td>
                                </tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>

                    <!-- Un gráfico a la vez: los botones cambian entre barras y dona -->
                    <div class="ml-chart-switch-wrap" data-chart-switch>
                        <div class="ml-chart-switch" role="tablist" aria-label="Elegir gráfico">
                            <button type="button" class="is-active" role="tab" aria-selected="true" data-ver="barras">
                                <i class="fas fa-chart-bar"></i> % ocupacional por hospital
                            </button>
                            <button type="button" role="tab" aria-selected="false" data-ver="dona">
                                <i class="fas fa-chart-pie"></i> Por estándar ocupacional
                            </button>
                        </div>

                        <!-- Filtro por estándar ocupacional (pastillas): afecta la tabla y los dos gráficos.
                             Las pastillas las arma el JS con los estándares que tienen datos. -->
                        <div class="ml-pills" data-pills-categoria="<?= $clave ?>" role="group" aria-label="Filtrar por estándar ocupacional"></div>

                        <div class="ml-chart-box ml-chart-vista is-active" data-vista="barras">
                            <div class="ml-chart-title">% ocupacional por hospital</div>
                            <!-- Más alto por fila: los nombres van en dos líneas -->
                            <div class="ml-chart-canvas" style="height:<?= max(330, count($filasRend) * 40 + 50) ?>px;"><canvas id="chartOcupacion_<?= $clave ?>"></canvas></div>
                        </div>

                        <div class="ml-chart-box ml-chart-vista" data-vista="dona">
                            <div class="ml-chart-title">Hospitales por estándar ocupacional</div>
                            <div class="ml-chart-canvas ml-dona"><canvas id="chartEstandar_<?= $clave ?>"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <!-- ══════════════ 5. RH MATERNO ══════════════ -->
        <div class="ml-tab-pane <?= $tab === 'materno' ? 'is-active' : '' ?>" data-pane="materno">
            <div class="ml-kpi-cards">
                <div class="ml-kpi-card kpi-purple">
                    <div class="ml-kpi-icon"><i class="fas fa-sign-in-alt"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Ingresos</div>
                        <div class="ml-kpi-value"><?= $fmt($maternoKpi['ingresos'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-navy">
                    <div class="ml-kpi-icon"><i class="fas fa-sign-out-alt"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Egresos</div>
                        <div class="ml-kpi-value"><?= $fmt($maternoKpi['egresos'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-teal">
                    <div class="ml-kpi-icon"><i class="fas fa-bed"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">% Ocupacional</div>
                        <div class="ml-kpi-value"><?= $dec($maternoKpi['ocupacion'] ?? 0) ?>%</div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-luto">
                    <div class="ml-kpi-icon" title="En memoria"><i class="fas fa-ribbon"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Tasa mortalidad</div>
                        <div class="ml-kpi-value"><?= $dec($maternoKpi['mortalidad'] ?? 0, 2) ?>%</div>
                    </div>
                </div>
            </div>


            <div class="ml-panel ml-stats-panel" data-stats-panel>
                <?= $headerStats('ESTADÍSTICAS DE RH MATERNO') ?>
                <div class="ml-stats-body ml-stats-apilado">
                    <div class="ml-stats-table-wrap">
                        <div class="ml-chart-title" style="text-align:left;">Indicadores por servicio / sector</div>
                        <table class="ml-stats-table" data-tabla-categoria="materno">
                            <thead>
                                <tr><th>Servicio</th><th>Sector</th><th class="num">Egresos</th><th class="num">% Ocup.</th><th class="num">Estada</th><th class="num">Mort. %</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($maternoFilas)): ?>
                                    <tr><td colspan="6" class="ml-stats-vacio">Sin datos de RH materno-infantil para los filtros elegidos</td></tr>
                                <?php endif; ?>
                                <?php foreach (array_values($maternoFilas) as $i => $f): ?>
                                <tr data-fila="<?= $i ?>">
                                    <td><?= esc($f['servicio']) ?></td>
                                    <td><?= esc($f['sector']) ?></td>
                                    <td class="num"><?= $fmt($f['egresos']) ?></td>
                                    <td class="num"><span class="ml-badge" style="background:<?= $coloresEstandar[$f['estandar']] ?>;"><?= $dec($f['ocupacion']) ?>%</span></td>
                                    <td class="num"><?= $dec($f['estada']) ?></td>
                                    <td class="num"><?= $dec($f['mortalidad'], 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <?php if (!empty($maternoFilas)): ?>
                            <tfoot>
                                <tr>
                                    <td colspan="2">Total</td>
                                    <td class="num" data-total="egresos"><?= $fmt($maternoKpi['egresos']) ?></td>
                                    <td class="num" data-total="ocupacion"><?= $dec($maternoKpi['ocupacion']) ?>%</td>
                                    <td class="num" data-total="estada"><?= $dec($maternoKpi['estada']) ?></td>
                                    <td class="num" data-total="mortalidad"><?= $dec($maternoKpi['mortalidad'], 2) ?></td>
                                </tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>

                    <!-- Un gráfico a la vez: los botones cambian entre barras y dona -->
                    <div class="ml-chart-switch-wrap" data-chart-switch>
                        <div class="ml-chart-switch" role="tablist" aria-label="Elegir gráfico">
                            <button type="button" class="is-active" role="tab" aria-selected="true" data-ver="barras">
                                <i class="fas fa-chart-bar"></i> % ocupacional por sector
                            </button>
                            <button type="button" role="tab" aria-selected="false" data-ver="dona">
                                <i class="fas fa-chart-pie"></i> Egresos por servicio
                            </button>
                        </div>

                        <!-- Filtro por servicio (pastillas): afecta la tabla, las barras y la dona.
                             Las pastillas las arma el JS con los servicios que tienen datos. -->
                        <div class="ml-pills" data-pills-categoria="materno" role="group" aria-label="Filtrar por servicio"></div>

                        <div class="ml-chart-box ml-chart-vista is-active" data-vista="barras">
                            <div class="ml-chart-title">% ocupacional por sector</div>
                            <!-- Más alto por fila: los nombres van en dos líneas -->
                            <div class="ml-chart-canvas" style="height:<?= max(330, count($maternoFilas) * 40 + 50) ?>px;"><canvas id="chartMaternoOcupacion"></canvas></div>
                        </div>

                        <div class="ml-chart-box ml-chart-vista" data-vista="dona">
                            <div class="ml-chart-title">Egresos por servicio</div>
                            <div class="ml-chart-canvas ml-dona"><canvas id="chartMaternoServicio"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══════════════ 6. CAPACIDAD DE CAMAS ══════════════ -->
        <div class="ml-tab-pane <?= $tab === 'capacidad' ? 'is-active' : '' ?>" data-pane="capacidad">
            <div class="ml-kpi-cards">
                <div class="ml-kpi-card kpi-navy">
                    <div class="ml-kpi-icon"><i class="fas fa-procedures"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Camas disponibles</div>
                        <div class="ml-kpi-value"><?= $fmt($capacidadKpi['disponibles'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-red">
                    <div class="ml-kpi-icon"><i class="fas fa-heartbeat"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">UTI</div>
                        <div class="ml-kpi-value"><?= $fmt($capacidadKpi['uti'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-purple">
                    <div class="ml-kpi-icon"><i class="fas fa-notes-medical"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">UTIN</div>
                        <div class="ml-kpi-value"><?= $fmt($capacidadKpi['utin'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-teal">
                    <div class="ml-kpi-icon"><i class="fas fa-bed"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Cuidados básicos</div>
                        <div class="ml-kpi-value"><?= $fmt($capacidadKpi['basicas'] ?? 0) ?></div>
                    </div>
                </div>
            </div>

            <div class="ml-panel ml-stats-panel" data-stats-panel>
                <?= $headerStats('ESTADÍSTICAS DE CAPACIDAD DE CAMAS') ?>
                <div class="ml-stats-body ml-stats-apilado ml-tabla-angosta">
                    <div class="ml-stats-table-wrap">
                        <div class="ml-chart-title" style="text-align:left;">Camas por hospital</div>
                        <table class="ml-stats-table ml-col-nombre-corta" data-tabla-categoria="capacidad" data-paginar="10">
                            <thead>
                                <tr><th>Hospital</th><th>Tipo</th><th class="num">UTI</th><th class="num">UTIN</th><th class="num">Básicas</th><th class="num">Total</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($capacidadFilas)): ?>
                                    <tr><td colspan="6" class="ml-stats-vacio">Sin capacidad de camas para los filtros elegidos</td></tr>
                                <?php endif; ?>
                                <?php foreach (array_values($capacidadFilas) as $i => $f): ?>
                                <tr data-fila="<?= $i ?>">
                                    <td><?= esc($f['hospital']) ?></td>
                                    <td><?= esc($f['tipo']) ?></td>
                                    <td class="num"><?= $fmt($f['uti']) ?></td>
                                    <td class="num"><?= $fmt($f['utin']) ?></td>
                                    <td class="num"><?= $fmt($f['basicas']) ?></td>
                                    <td class="num"><strong><?= $fmt($f['disponibles']) ?></strong></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <?php if (!empty($capacidadFilas)): ?>
                            <tfoot>
                                <tr>
                                    <td colspan="2">Total</td>
                                    <td class="num" data-total="uti"><?= $fmt($capacidadKpi['uti']) ?></td>
                                    <td class="num" data-total="utin"><?= $fmt($capacidadKpi['utin']) ?></td>
                                    <td class="num" data-total="basicas"><?= $fmt($capacidadKpi['basicas']) ?></td>
                                    <td class="num" data-total="disponibles"><?= $fmt($capacidadKpi['disponibles']) ?></td>
                                </tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>

                    <!-- Un gráfico a la vez: los botones cambian entre barras y dona -->
                    <div class="ml-chart-switch-wrap" data-chart-switch>
                        <div class="ml-chart-switch" role="tablist" aria-label="Elegir gráfico">
                            <button type="button" class="is-active" role="tab" aria-selected="true" data-ver="barras">
                                <i class="fas fa-chart-bar"></i> Camas por región
                            </button>
                            <button type="button" role="tab" aria-selected="false" data-ver="dona">
                                <i class="fas fa-chart-pie"></i> Público / privado
                            </button>
                        </div>

                        <!-- Filtro por tipo (pastillas): afecta la tabla, las barras por región y la dona.
                             Las pastillas las arma el JS con los tipos que tienen datos. -->
                        <div class="ml-pills" data-pills-categoria="capacidad" role="group" aria-label="Filtrar por tipo"></div>

                        <div class="ml-chart-box ml-chart-vista is-active" data-vista="barras">
                            <div class="ml-chart-title">Camas por región</div>
                            <div class="ml-chart-canvas" style="height:380px;"><canvas id="chartCapacidadRegion"></canvas></div>
                        </div>

                        <div class="ml-chart-box ml-chart-vista" data-vista="dona">
                            <div class="ml-chart-title">Público / privado</div>
                            <div class="ml-chart-canvas ml-dona"><canvas id="chartCapacidadTipo"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
<script>

    if (typeof ChartDataLabels !== 'undefined') {
        Chart.register(ChartDataLabels);
    }

    // ── Selector de gráfico: muestra uno a la vez (barras o dona) ──
    document.querySelectorAll('[data-chart-switch]').forEach(function (cont) {
        var botones = cont.querySelectorAll('.ml-chart-switch button');
        var vistas  = cont.querySelectorAll('.ml-chart-vista');
        botones.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var ver = btn.dataset.ver;
                botones.forEach(function (b) {
                    var activo = b === btn;
                    b.classList.toggle('is-active', activo);
                    b.setAttribute('aria-selected', activo ? 'true' : 'false');
                });
                vistas.forEach(function (v) {
                    var activa = v.dataset.vista === ver;
                    v.classList.toggle('is-active', activa);
                    // Si el gráfico se creó estando oculto, al mostrarlo se recalcula su tamaño
                    var canvas = v.querySelector('canvas');
                    var chart = activa && canvas && window.Chart ? Chart.getChart(canvas) : null;
                    if (chart) chart.resize();
                });
            });
        });
    });

    // ── Paginador de tablas largas: solo si tienen más filas que data-paginar ("1 - 10 / 25" con flechas) ──
    // Respeta los filtros de las pastillas: las filas con data-filtrada="1" no se cuentan ni se muestran.
    // Los filtros llaman a tabla.repaginar() después de marcar las filas.
    document.querySelectorAll('table[data-paginar]').forEach(function (tabla) {
        var porPagina = parseInt(tabla.dataset.paginar, 10);
        var todas = Array.prototype.slice.call(tabla.tBodies[0].rows);

        var pagina = 0;
        var nav = document.createElement('div');
        nav.className = 'ml-paginador';
        nav.innerHTML = '<span></span>'
            + '<button type="button" title="Anterior" aria-label="Página anterior"><i class="fas fa-chevron-left"></i></button>'
            + '<button type="button" title="Siguiente" aria-label="Página siguiente"><i class="fas fa-chevron-right"></i></button>';
        tabla.parentNode.appendChild(nav);
        var info    = nav.querySelector('span');
        var btnPrev = nav.querySelectorAll('button')[0];
        var btnNext = nav.querySelectorAll('button')[1];

        function mostrar() {
            var filas = todas.filter(function (tr) { return tr.dataset.filtrada !== '1'; });
            todas.forEach(function (tr) { if (tr.dataset.filtrada === '1') tr.style.display = 'none'; });

            // Con pocas filas no hace falta paginar
            if (filas.length <= porPagina) {
                filas.forEach(function (tr) { tr.style.display = ''; });
                nav.style.display = 'none';
                return;
            }
            nav.style.display = '';
            var paginas = Math.ceil(filas.length / porPagina);
            if (pagina > paginas - 1) pagina = paginas - 1;

            var desde = pagina * porPagina;
            var hasta = Math.min(desde + porPagina, filas.length);
            filas.forEach(function (tr, i) { tr.style.display = (i >= desde && i < hasta) ? '' : 'none'; });
            info.textContent = (desde + 1) + ' - ' + hasta + ' / ' + filas.length;
            btnPrev.disabled = pagina === 0;
            btnNext.disabled = hasta >= filas.length;
        }
        btnPrev.addEventListener('click', function () { pagina--; mostrar(); });
        btnNext.addEventListener('click', function () { pagina++; mostrar(); });
        // Al cambiar un filtro se vuelve a la primera página
        tabla.repaginar = function () { pagina = 0; mostrar(); };
        mostrar();
    });

    var esperaKpi          = <?= json_encode($esperaKpi) ?>;
    var esperaPorHospital  = <?= json_encode($esperaPorHospital) ?>;
    var esperaFilas        = <?= json_encode(array_values($esperaFilas)) ?>;
    var saludFilas         = <?= json_encode(array_values($saludFilas)) ?>;
    var saludPorModalidad  = <?= json_encode($saludPorModalidad) ?>;
    var saludPorTipo       = <?= json_encode($saludPorTipo) ?>;
    var rendimiento        = {
        rend: <?= json_encode($rend) ?>,
        uti:  <?= json_encode($uti) ?>
    };
    var maternoFilas       = <?= json_encode($maternoFilas) ?>;
    var maternoPorServicio = <?= json_encode($maternoPorServicio) ?>;
    var capacidadPorRegion = <?= json_encode($capacidadPorRegion) ?>;
    var capacidadFilas     = <?= json_encode(array_values($capacidadFilas)) ?>;

    // Filtros de varios valores: opciones completas (con su cantidad) y las elegidas.
    // Las pastillas muestran todas las opciones, también las desmarcadas, para poder volver a marcarlas.
    var opcionesFiltro = {
        complejidad: <?= json_encode($opcionesComplejidad) ?>,
        tipoSalud:   <?= json_encode($opcionesTipoSalud) ?>,
        servicio:    <?= json_encode($opcionesServicio) ?>,
        tipoCapacidad: <?= json_encode($opcionesTipoCapacidad) ?>,
        estandarRend: <?= json_encode($rend['opcionesEstandar']) ?>,
        estandarUti:  <?= json_encode($uti['opcionesEstandar']) ?>
    };
    var filtrosLista = {
        complejidad: <?= json_encode($filtro_complejidad) ?>,
        tipo:        <?= json_encode($filtro_tipo) ?>,
        servicio:    <?= json_encode($filtro_servicio) ?>,
        estandar:    <?= json_encode($filtro_estandar) ?>
    };
    // Pastillas de filtro real (public/js/panel-graficos.js): al hacer clic se recarga la página con el filtro,
    // así cambian juntos la tabla, las tarjetas, los gráficos y el Excel
    function pastillasReal(contenedor, param, opciones, colorDe, graficos) {
        if (!window.PanelGraficos) return;
        PanelGraficos.pastillasFiltro({
            pastillas: contenedor, param: param, seleccion: filtrosLista[param], ocultarLeyenda: graficos,
            opciones: opciones.map(function (o) { return { valor: o.valor, color: colorDe(o.valor), cantidad: Number(o.cantidad) || 0 }; })
        });
    }
    var capacidadPorTipo   = <?= json_encode($capacidadPorTipo) ?>;
    var coloresEstandar    = <?= json_encode($coloresEstandar) ?>;

    // Paleta común de los gráficos (public/js/dashboard-colors.js)
    var paleta = chartPalette;

    // Colores fijos por categoría
    var coloresTipo = { 'PUBLICO': dashboardColors.primary, 'PRIVADO': dashboardColors.secondary, 'SIN DATO': dashboardColors.slate };

    function esMovil() {
        return window.matchMedia('(max-width: 600px)').matches;
    }

    function formatoNumero(n, decimales) {
        return Number(n).toLocaleString('es-AR', { maximumFractionDigits: decimales || 0 });
    }

    // ── Gráficos sin datos: en lugar del gráfico se muestra un aviso ──
    function sinDatos(valores) {
        return !(valores || []).some(function (v) { return Number(v) > 0; });
    }
    function mostrarSinDatos(canvasId, mensaje) {
        var canvas = document.getElementById(canvasId);
        if (!canvas) return;
        var aviso = document.createElement('div');
        aviso.style.cssText = 'height:100%;min-height:220px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;color:#718096;font-size:13px;font-style:italic;text-align:center;border:1px dashed #d8dee6;border-radius:10px;padding:16px;box-sizing:border-box;';
        aviso.innerHTML = '<i class="fas fa-chart-bar" style="font-size:28px;opacity:.4;font-style:normal;"></i>';
        aviso.appendChild(document.createTextNode(mensaje));
        canvas.replaceWith(aviso);
    }

    // ── Colapsar / expandir paneles de estadísticas ──
    document.querySelectorAll('[data-stats-panel]').forEach(function (panel) {
        var btn   = panel.querySelector('[data-stats-toggle]');
        var icono = btn.querySelector('i');
        var texto = btn.querySelector('span');

        btn.addEventListener('click', function () {
            var colapsado = panel.classList.toggle('is-collapsed');
            icono.className   = colapsado ? 'fas fa-eye' : 'fas fa-eye-slash';
            texto.textContent = colapsado ? 'Mostrar estadísticas' : 'Ocultar estadísticas';
        });
    });

    // ── Plugin: total en el centro de las donas ──
    var centerTextPlugin = {
        id: 'centerText',
        // afterDatasetsDraw: después de las porciones y antes del tooltip (el tooltip queda encima)
        afterDatasetsDraw: function (chart) {
            if (chart.config.type !== 'doughnut') return;
            var arco = chart.getDatasetMeta(0).data[0];
            if (!arco) return;
            // Total fijado por la vista (p. ej. dona paginada) o suma de las secciones visibles en la leyenda
            var total = chart.options.plugins.centerTotal;
            if (typeof total !== 'number') {
                total = chart.data.datasets[0].data.reduce(function (a, v, i) {
                    return a + (chart.getDataVisibility(i) ? Number(v) || 0 : 0);
                }, 0);
            }
            // Letra proporcional al hueco: se ve igual en donas grandes y chicas
            var tamNumero = Math.round(Math.max(12, Math.min(24, arco.innerRadius * 0.34)));
            var tamTitulo = Math.round(Math.max(10, Math.min(16, arco.innerRadius * 0.22)));
            var ctx = chart.ctx;
            ctx.save();
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.font = 'bold ' + tamTitulo + 'px sans-serif';
            ctx.fillStyle = '#555555';
            ctx.fillText('TOTAL', arco.x, arco.y - tamNumero * 0.55);
            ctx.font = 'bold ' + tamNumero + 'px sans-serif';
            ctx.fillStyle = '#222222';
            ctx.fillText(total.toLocaleString('es-AR'), arco.x, arco.y + tamTitulo * 0.65);
            ctx.restore();
        }
    };

    function crearDona(canvasId, etiquetas, valores, colores, mensajeSinDatos) {
        if (sinDatos(valores)) { mostrarSinDatos(canvasId, mensajeSinDatos); return null; }
        var seccionesConDatos = valores.filter(function (v) { return Number(v) > 0; }).length;

        return new Chart(document.getElementById(canvasId), {
            type: 'doughnut',
            data: {
                labels: etiquetas,
                datasets: [{
                    data: valores,
                    backgroundColor: colores || etiquetas.map(function (e, i) { return paleta[i % paleta.length]; }),
                    borderColor: '#ffffff',
                    borderWidth: 0,
                    spacing: seccionesConDatos > 1 ? 6 : 0,
                    offset: seccionesConDatos > 1 ? 10 : 0,
                    borderRadius: 5
                }]
            },
            plugins: [centerTextPlugin, donaVisible],
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',
                plugins: {
                    legend: {
                        position: esMovil() ? 'bottom' : 'right',
                        labels: { boxWidth: 12, padding: 8, font: { size: 11 } }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) { return ctx.label + ': ' + formatoNumero(ctx.parsed); }
                        }
                    },
                    datalabels: {
                        color: window.colorEtiqueta || '#1d2b3c',
                        font: { weight: 'bold', size: 12 },
                        formatter: function (value, ctx) {
                            var total = totalVisible(ctx.chart); // solo las secciones visibles: con una sola, 100%
                            if (total === 0) return '';
                            var pct = Math.round((value / total) * 100);
                            return pct > 4 ? pct + '%' : '';
                        }
                    }
                }
            }
        });
    }

    // Barras horizontales (una barra por fila)
    // fuenteEtiquetas (opcional): tamaño de letra de los nombres del eje (por defecto 10)
    // mostrarCeros (opcional): dibuja el gráfico aunque todos los valores sean 0 (p. ej. un hospital con 0% de ocupación);
    //                          solo muestra "sin datos" si no hay ninguna fila
    function crearBarrasH(canvasId, etiquetas, valores, colores, sufijo, mensajeSinDatos, fuenteEtiquetas, mostrarCeros) {
        var vacio = mostrarCeros ? !(valores || []).length : sinDatos(valores);
        if (vacio) { mostrarSinDatos(canvasId, mensajeSinDatos); return null; }
        sufijo = sufijo || '';
        fuenteEtiquetas = fuenteEtiquetas || 10;
        return new Chart(document.getElementById(canvasId), {
            type: 'bar',
            data: {
                labels: etiquetas,
                datasets: [{
                    data: valores,
                    backgroundColor: colores,
                    borderRadius: 4,
                    maxBarThickness: 22
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) { return formatoNumero(ctx.parsed.x, 1) + sufijo; }
                        }
                    },
                    datalabels: {
                        anchor: 'end',
                        align: 'end',
                        color: '#333333',
                        font: { weight: 'bold', size: 10 },
                        formatter: function (v) { return formatoNumero(v, 1) + sufijo; }
                    }
                },
                scales: {
                    x: { beginAtZero: true, grace: '15%', ticks: { callback: function (v) { return formatoNumero(v) + sufijo; } } },
                    y: { ticks: { autoSkip: false, font: { size: fuenteEtiquetas } } }
                },
                layout: { padding: { right: 20 } }
            }
        });
    }

    // Barras apiladas: series = { nombreSerie: { etiqueta: valor } }
    function crearBarrasApiladas(canvasId, etiquetas, series, colores, mensajeSinDatos) {
        var nombres = Object.keys(series);
        var todos = [];
        nombres.forEach(function (n) { Object.keys(series[n]).forEach(function (k) { todos.push(series[n][k]); }); });
        if (sinDatos(todos)) { mostrarSinDatos(canvasId, mensajeSinDatos); return null; }

        // Total de cada barra y el más alto: los tramos muy chicos no llevan número (se pisarían);
        // su valor queda en el tooltip y el total de la barra se muestra arriba.
        // Se recalculan en cada actualización (p. ej. al filtrar con las pastillas)
        var totales = [], maximo = 0;
        var ultimo = nombres.length - 1;
        var recalcularTotales = {
            id: 'recalcularTotales',
            beforeUpdate: function (chart) {
                totales = chart.data.labels.map(function (e, i) {
                    return chart.data.datasets.reduce(function (s, ds) { return s + (Number(ds.data[i]) || 0); }, 0);
                });
                maximo = Math.max.apply(null, totales.concat([0]));
            }
        };

        return new Chart(document.getElementById(canvasId), {
            type: 'bar',
            plugins: [recalcularTotales],
            data: {
                labels: etiquetas,
                datasets: nombres.map(function (n, i) {
                    var etiquetasDato = {
                        valor: {
                            color: window.colorEtiqueta || '#1d2b3c',
                            font: { weight: 'bold', size: 11 },
                            display: function (ctx) {
                                var v = ctx.dataset.data[ctx.dataIndex];
                                // Si es el único tramo de la barra no se repite: ya está el total arriba
                                return v > 0 && v >= maximo * 0.06 && v < totales[ctx.dataIndex];
                            },
                            formatter: function (v) { return formatoNumero(v); }
                        }
                    };
                    // La última serie (la de arriba) lleva además el total de la barra
                    if (i === ultimo) {
                        etiquetasDato.total = {
                            anchor: 'end', align: 'end', offset: 2,
                            color: '#1d2b3c',
                            font: { weight: 'bold', size: 12 },
                            display: function (ctx) { return totales[ctx.dataIndex] > 0; },
                            formatter: function (v, ctx) { return formatoNumero(totales[ctx.dataIndex]); }
                        };
                    }
                    return {
                        label: n,
                        backgroundColor: (colores && colores[n]) || paleta[i % paleta.length],
                        borderRadius: 4,
                        maxBarThickness: 60,
                        data: etiquetas.map(function (e) { return series[n][e] || 0; }),
                        datalabels: { labels: etiquetasDato }
                    };
                })
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) { return ctx.dataset.label + ': ' + formatoNumero(ctx.parsed.y); },
                            footer: function (items) { return items.length ? 'Total: ' + formatoNumero(totales[items[0].dataIndex]) : ''; }
                        }
                    }
                },
                scales: {
                    x: { stacked: true, ticks: { autoSkip: false } },
                    // grace: espacio arriba para el total de cada barra
                    y: { stacked: true, beginAtZero: true, grace: '10%', ticks: { precision: 0 } }
                },
                layout: { padding: 10 }
            }
        });
    }

    // Barras agrupadas (una al lado de la otra): series = { nombreSerie: { etiqueta: valor } }
    // Todas las barras arrancan de cero, así se comparan directo; el total de cada grupo va en la etiqueta del eje
    function crearBarrasAgrupadas(canvasId, etiquetas, series, colores, mensajeSinDatos) {
        var nombres = Object.keys(series);
        var todos = [];
        nombres.forEach(function (n) { Object.keys(series[n]).forEach(function (k) { todos.push(series[n][k]); }); });
        if (sinDatos(todos)) { mostrarSinDatos(canvasId, mensajeSinDatos); return null; }

        // Total de un grupo contando solo las series visibles (si se desmarca una en la leyenda, el total baja)
        function totalGrupoVisible(chart, indice) {
            return chart.data.datasets.reduce(function (s, ds, i) {
                return s + (chart.isDatasetVisible(i) ? (Number(ds.data[indice]) || 0) : 0);
            }, 0);
        }
        // Antes de cada actualización rearma la etiqueta del eje: nombre y total visible del grupo
        var totalEnEtiqueta = {
            id: 'totalEnEtiqueta',
            beforeUpdate: function (chart) {
                chart.data.labels = etiquetas.map(function (e, i) {
                    return [e, 'Total: ' + formatoNumero(totalGrupoVisible(chart, i))];
                });
            }
        };

        return new Chart(document.getElementById(canvasId), {
            type: 'bar',
            plugins: [totalEnEtiqueta],
            data: {
                labels: etiquetas.slice(),
                datasets: nombres.map(function (n, i) {
                    return {
                        label: n,
                        backgroundColor: (colores && colores[n]) || paleta[i % paleta.length],
                        borderRadius: 4,
                        maxBarThickness: 48,
                        categoryPercentage: 0.6,
                        barPercentage: 0.9,
                        data: etiquetas.map(function (e) { return series[n][e] || 0; })
                    };
                })
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        callbacks: {
                            title: function (items) { return items.length ? etiquetas[items[0].dataIndex] : ''; },
                            label: function (ctx) { return ctx.dataset.label + ': ' + formatoNumero(ctx.parsed.y); },
                            footer: function (items) { return items.length ? 'Total: ' + formatoNumero(totalGrupoVisible(items[0].chart, items[0].dataIndex)) : ''; }
                        }
                    },
                    datalabels: {
                        anchor: 'end', align: 'end', offset: 2,
                        color: '#1d2b3c',
                        font: { weight: 'bold', size: 11 },
                        display: function (ctx) { return ctx.dataset.data[ctx.dataIndex] > 0; },
                        formatter: function (v) { return formatoNumero(v); }
                    }
                },
                scales: {
                    x: { ticks: { autoSkip: false } },
                    // grace: espacio arriba para el número de cada barra
                    y: { beginAtZero: true, grace: '12%', ticks: { precision: 0 } }
                },
                layout: { padding: 10 }
            }
        });
    }

    // Parte un texto largo en dos líneas por la palabra más cercana a la mitad
    // (Chart.js dibuja en varias líneas las etiquetas que son un array)
    function enDosLineas(texto) {
        texto = String(texto || '');
        if (texto.length <= 22) return texto;
        var mitad = texto.length / 2, corte = -1;
        for (var i = 0; i < texto.length; i++) {
            if (texto[i] === ' ' && (corte === -1 || Math.abs(i - mitad) < Math.abs(corte - mitad))) corte = i;
        }
        return corte === -1 ? texto : [texto.slice(0, corte), texto.slice(corte + 1)];
    }

    // ══ Gráficos por pestaña ══
    var graficos = {
        // 1. Camas hospitalarias (lista de espera)
        camas: function () {
            var barras = crearBarrasH(
                'chartEsperaHospital',
                esperaPorHospital.map(function (h) { return enDosLineas(h.hospital); }),   // nombres en dos líneas
                esperaPorHospital.map(function (h) { return parseInt(h.pacientes, 10); }),
                dashboardColors.primary,
                '',
                'Sin pacientes en lista de espera para los filtros elegidos'
            );

            // Los pacientes que no tienen complejidad cargada van como "Sin clasificar"
            var clasificados = (esperaKpi.alta || 0) + (esperaKpi.mediana || 0) + (esperaKpi.baja || 0);
            var sinClasificar = Math.max(0, (esperaKpi.pacientes || 0) - clasificados);
            var etiquetas = ['Alta', 'Mediana', 'Baja'];
            var valores   = [esperaKpi.alta || 0, esperaKpi.mediana || 0, esperaKpi.baja || 0];
            var colores   = [dashboardColors.danger, dashboardColors.warning, dashboardColors.success];
            if (sinClasificar > 0) {
                etiquetas.push('Sin clasificar');
                valores.push(sinClasificar);
                colores.push(dashboardColors.slate);
            }
            var dona = crearDona('chartEsperaComplejidad', etiquetas, valores, colores, 'Sin pacientes en lista de espera para los filtros elegidos');

            // Pastillas de filtro real por complejidad (mismos colores que la dona)
            var colorComplejidad = { 'Alta': dashboardColors.danger, 'Mediana': dashboardColors.warning, 'Baja': dashboardColors.success, 'Sin clasificar': dashboardColors.slate };
            pastillasReal('[data-pills-espera]', 'complejidad', opcionesFiltro.complejidad, function (v) { return colorComplejidad[v] || dashboardColors.slate; }, ['chartEsperaComplejidad']);
        },

        // 2. Salud mental
        salud: function () {
            var modalidades = [];
            Object.keys(saludPorModalidad).forEach(function (tipo) {
                Object.keys(saludPorModalidad[tipo]).forEach(function (m) {
                    if (modalidades.indexOf(m) === -1) modalidades.push(m);
                });
            });
            var barras = crearBarrasAgrupadas('chartSaludModalidad', modalidades, saludPorModalidad, coloresTipo, 'Sin camas de salud mental para los filtros elegidos');
            // Las pastillas reemplazan a la leyenda de las barras (PUBLICO / PRIVADO)
            if (barras) { barras.options.plugins.legend.display = false; barras.update(); }

            var tipos = Object.keys(saludPorTipo);
            var colorTipo = function (t) {
                var i = tipos.indexOf(t);
                return coloresTipo[t] || paleta[(i === -1 ? 0 : i) % paleta.length];
            };
            var dona = crearDona('chartSaludTipo', tipos, tipos.map(function (t) { return saludPorTipo[t]; }),
                tipos.map(colorTipo),
                'Sin camas de salud mental para los filtros elegidos');

            // Pastillas por tipo (público / privado): filtran tabla, barras y dona
            pastillasReal('[data-pills-categoria="salud"]', 'tipo', opcionesFiltro.tipoSalud, colorTipo, ['chartSaludTipo']);
        },

        // 5. RH Materno
        materno: function () {
            var etiquetaSector = function (f) { return enDosLineas(f.sector); };   // nombres en dos líneas

            // Pastillas y dona: un color por servicio
            var servicios = Object.keys(maternoPorServicio);
            var todosServicios = opcionesFiltro.servicio.map(function (o) { return o.valor; });
            var colorServicio = function (s) {
                var i = todosServicios.indexOf(s);
                return i === -1 ? dashboardColors.slate : paleta[i % paleta.length];
            };
            // Barras: color según el estándar de ocupación (≤ 30%, 31 - 59%, 60 - 84%, ≥ 85%)
            var colorFila = function (f) { return coloresEstandar[f.estandar] || dashboardColors.slate; };

            var barras = crearBarrasH(
                'chartMaternoOcupacion',
                maternoFilas.map(etiquetaSector),
                maternoFilas.map(function (f) { return f.ocupacion; }),
                maternoFilas.map(colorFila),
                '%',
                'Sin datos de ocupación materno-infantil para los filtros elegidos',
                12,     // letra un poco más grande
                true    // sectores con 0% igual se dibujan
            );

            var dona = crearDona('chartMaternoServicio', servicios, servicios.map(function (s) { return maternoPorServicio[s]; }),
                servicios.map(colorServicio),
                'Sin datos de servicios materno-infantiles para los filtros elegidos');

            // Pastillas por servicio: filtran tabla, barras y dona (las barras conservan el color de ocupación)
            pastillasReal('[data-pills-categoria="materno"]', 'servicio', opcionesFiltro.servicio, colorServicio, ['chartMaternoServicio']);
        },

        // 6. Capacidad de camas
        capacidad: function () {
            var regiones = Object.keys(capacidadPorRegion);
            var series = { 'UTI': {}, 'UTIN': {}, 'Básicas': {} };
            regiones.forEach(function (r) {
                series['UTI'][r]     = capacidadPorRegion[r].uti;
                series['UTIN'][r]    = capacidadPorRegion[r].utin;
                series['Básicas'][r] = capacidadPorRegion[r].basicas;
            });
            // Barras agrupadas (UTI, UTIN y Básicas una al lado de la otra); el total de cada región va en el eje
            var barras = crearBarrasAgrupadas('chartCapacidadRegion', regiones, series, { 'UTI': colorPaleta(0), 'UTIN': colorPaleta(1), 'Básicas': colorPaleta(2) },
                'Sin capacidad de camas cargada para los filtros elegidos');

            var tipos = Object.keys(capacidadPorTipo);
            var colorTipo = function (t) {
                var i = tipos.indexOf(t);
                return coloresTipo[t] || paleta[(i === -1 ? 0 : i) % paleta.length];
            };
            var dona = crearDona('chartCapacidadTipo', tipos, tipos.map(function (t) { return capacidadPorTipo[t]; }),
                tipos.map(colorTipo),
                'Sin capacidad de camas cargada para los filtros elegidos');

            // Pastillas por tipo (público / privado): filtran tabla, barras por región y dona
            pastillasReal('[data-pills-categoria="capacidad"]', 'tipo', opcionesFiltro.tipoCapacidad, colorTipo, ['chartCapacidadTipo']);
        }
    };

    // 3 y 4. Rendimiento (general y UTI) comparten gráficos
    ['rend', 'uti'].forEach(function (clave) {
        graficos[clave] = function () {
            var datos = rendimiento[clave];
            var barras = crearBarrasH(
                'chartOcupacion_' + clave,
                datos.filas.map(function (f) { return enDosLineas(f.hospital); }),   // nombres en dos líneas
                datos.filas.map(function (f) { return f.ocupacion; }),
                datos.filas.map(function (f) { return coloresEstandar[f.estandar] || dashboardColors.slate; }),
                '%',
                'Sin datos de ocupación hospitalaria para los filtros elegidos',
                12,     // letra un poco más grande que el resto de los gráficos
                true    // si hay hospitales con 0% igual se dibujan (no es "sin datos")
            );
            var dona = crearDona(
                'chartEstandar_' + clave,
                datos.estandares.map(function (e) { return e.estandar; }),
                datos.estandares.map(function (e) { return e.cantidad; }),
                datos.estandares.map(function (e) { return coloresEstandar[e.estandar]; }),
                'Sin datos de rendimiento hospitalario para los filtros elegidos'
            );

            // Pastillas por estándar ocupacional: filtran tabla, barras y dona
            var colorEstandar = function (est) { return coloresEstandar[est] || dashboardColors.slate; };
            pastillasReal('[data-pills-categoria="' + clave + '"]', 'estandar', clave === 'uti' ? opcionesFiltro.estandarUti : opcionesFiltro.estandarRend, colorEstandar, ['chartEstandar_' + clave]);
        };
    });

    // ══ Pestañas ══
    // Los gráficos se dibujan la primera vez que se muestra su pestaña
    // (Chart.js no puede medir un canvas oculto).
    (function () {
        var dibujados  = {};
        var inputTab   = document.getElementById('inputTab');
        var btnLimpiar = document.getElementById('btnLimpiar');

        function mostrar(tab) {
            document.querySelectorAll('.ml-tab').forEach(function (b) {
                b.classList.toggle('is-active', b.dataset.tab === tab);
            });
            document.querySelectorAll('.ml-tab-pane').forEach(function (p) {
                p.classList.toggle('is-active', p.dataset.pane === tab);
            });
            // Excel de la pestaña activa
            document.querySelectorAll('[data-tab-only]').forEach(function (el) {
                el.style.display = el.dataset.tabOnly === tab ? '' : 'none';
            });
            // Filtros que aplican a la pestaña activa
            document.querySelectorAll('[data-filtro-tabs]').forEach(function (el) {
                el.style.display = el.dataset.filtroTabs.split(' ').indexOf(tab) !== -1 ? '' : 'none';
            });

            // Mantener la pestaña al filtrar, limpiar o recargar
            inputTab.value = tab;
            btnLimpiar.href = btnLimpiar.href.split('?')[0] + '?tab=' + tab;
            var params = new URLSearchParams(window.location.search);
            params.set('tab', tab);
            history.replaceState(null, '', window.location.pathname + '?' + params.toString());

            if (!dibujados[tab] && graficos[tab]) {
                graficos[tab]();
                dibujados[tab] = true;
            }
        }

        document.querySelectorAll('.ml-tab').forEach(function (b) {
            b.addEventListener('click', function () { mostrar(b.dataset.tab); });
        });

        mostrar(inputTab.value || 'camas');
    })();
</script>
<?= $this->endSection() ?>