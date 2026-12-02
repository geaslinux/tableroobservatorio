<?= $this->extend('layout/main'); ?>
<?= $this->section('title') ?> Quirófano · Ministerio de Salud <?= $this->endSection() ?>
<?= $this->section('menu') ?> <?= $this->include('admin/menu'); ?> <?= $this->endSection() ?>

<?= $this->section('content') ?>
<style>
    /* ── QUIROFANO_PANEL SPECIFIC STYLES ── */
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

    /* Tabla a la izquierda (40%) y un gráfico a la vez a la derecha (60%) */
    .ml-stats-body.ml-stats-apilado { grid-template-columns: minmax(0, 2fr) minmax(0, 3fr); align-items: start; }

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
    /* Con el prefijo del contenedor para ganarle a ".ml-chart-box { display: flex }" */
    .ml-chart-switch-wrap .ml-chart-vista { display: none; }
    .ml-chart-switch-wrap .ml-chart-vista.is-active { display: flex; }
    /* Dona sin leyenda (la reemplazan las pastillas): más grande y con el título más separado */
    .ml-chart-switch-wrap .ml-chart-canvas.ml-dona { height: 470px; }
    .ml-chart-switch-wrap .ml-chart-vista[data-vista="dona"] .ml-chart-title { margin: 6px 0 22px; }

    /* Pastillas de filtro (tabla + gráficos) */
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

    @media (max-width: 992px) {
        .ml-stats-body, .ml-stats-body.ml-stats-apilado { grid-template-columns: 1fr; }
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
    $fmt = function ($n) { return number_format((int) $n, 0, ',', '.'); };
    $dec = function ($n, $d = 1) { return number_format((float) $n, $d, ',', '.'); };

    // Link de Excel de cada pestaña, con los filtros que acepta su módulo
    // (los filtros de lista de las pastillas viajan como arreglo: region[]=VALLE&region[]=PUNA)
    $linkExcel = function ($ruta, array $params) {
        $params = array_filter($params, static fn ($v) => is_array($v) ? $v !== [] : strlen((string) $v) > 0);
        $q = http_build_query($params);
        return base_url(route_to($ruta)) . ($q !== '' ? '?' . $q : '');
    };
    $base  = ['efector_id' => $filtro_efector, 'ejercicio' => $filtro_ejercicio, 'region' => $filtro_region];
    $excel = [
        'prod' => $linkExcel('produccion_quirofano_export', $base),
        'hosp' => $linkExcel('quirofano_export', $base + ['complejidad' => $filtro_complejidad, 'tipo_cirugia' => $filtro_tipo_cirugia]),
    ];

    $tabs = [
        'prod' => ['icono' => 'fa-procedures', 'titulo' => 'Producción quirófano'],
        'hosp' => ['icono' => 'fa-hospital',   'titulo' => 'Producción hospitalaria'],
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

    // Alto de los gráficos de barras: 40px por hospital (los nombres van en dos líneas)
    $alto = function ($cantidad) { return max(330, $cantidad * 40 + 50); };
?>

<!-- BREADCRUMB -->
<div class="ml-breadcrumb">
    <a href="<?= base_url(route_to('home')); ?>" class="fas fa-home"></a>
    <a href="<?= base_url(route_to('inicio_views')); ?>">Inicio</a> ›
    <a href="<?= base_url(route_to('hospitalario_views')); ?>">Hospitalario</a> ›
    <strong>Quirófano — Estadísticas</strong>
</div>

<!-- PANEL PRINCIPAL -->
<div class="ml-panel">
    <div class="ml-panel-header">
        <span class="ml-panel-title">
            <i class="fas fa-syringe"></i> QUIRÓFANO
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
        <form method="GET" action="<?= base_url(route_to('quirofano_views')); ?>" id="searchForm">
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
                    <?= select_lista('region', array_map(static fn ($r) => ['valor' => $r], $regiones), $filtro_region, 'ml-filtro-select', 'Todas') ?>
                </div>
                <!-- EJERCICIO -->
                <div class="ml-filtro-group">
                    <span class="ml-filtro-label">Ejercicio</span>
                    <select name="ejercicio" class="ml-filtro-select">
                        <option value="">Todos</option>
                        <?php foreach ($ejercicios as $ej): ?>
                            <option value="<?= esc($ej) ?>" <?= $filtro_ejercicio == $ej ? 'selected' : '' ?>><?= esc($ej) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- TIPO DE CIRUGÍA y COMPLEJIDAD (solo Producción hospitalaria): los mismos filtros que las pastillas -->
                <div class="ml-filtro-group" data-filtro-tabs="hosp">
                    <span class="ml-filtro-label">Tipo de cirugía</span>
                    <?= select_lista('tipo_cirugia', $opcionesTipoCirugia, $filtro_tipo_cirugia) ?>
                </div>
                <div class="ml-filtro-group" data-filtro-tabs="hosp">
                    <span class="ml-filtro-label">Complejidad</span>
                    <?= select_lista('complejidad', $opcionesComplejidad, $filtro_complejidad, 'ml-filtro-select', 'Todas') ?>
                </div>
                <!-- ACCIONES -->
                <div class="ml-filtro-group">
                    <span class="ml-filtro-label">&nbsp;</span>
                    <div style="display:flex; gap:6px;">
                        <button type="submit" class="bl-btn teal" style="height:36px; padding:0 16px;" title="Filtrar">
                            <i class="fas fa-filter"></i>
                        </button>
                        <a href="<?= base_url(route_to('quirofano_views')) . '?tab=' . esc($tab, 'url'); ?>" class="bl-btn ghost" id="btnLimpiar"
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

        <!-- ══════════════ 1. PRODUCCIÓN QUIRÓFANO ══════════════ -->
        <div class="ml-tab-pane <?= $tab === 'prod' ? 'is-active' : '' ?>" data-pane="prod">
            <div class="ml-kpi-cards">
                <div class="ml-kpi-card kpi-teal">
                    <div class="ml-kpi-icon"><i class="fas fa-procedures"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Producción</div>
                        <div class="ml-kpi-value"><?= $fmt($prodKpi['produccion'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-blue">
                    <div class="ml-kpi-icon"><i class="fas fa-hospital"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Hospitales</div>
                        <div class="ml-kpi-value"><?= $fmt($prodKpi['hospitales'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-purple">
                    <div class="ml-kpi-icon"><i class="fas fa-chart-line"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Promedio x hospital</div>
                        <div class="ml-kpi-value"><?= $dec($prodKpi['promedio'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-navy">
                    <div class="ml-kpi-icon"><i class="fas fa-calendar-alt"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Ejercicios</div>
                        <div class="ml-kpi-value"><?= $fmt($prodKpi['ejercicios'] ?? 0) ?></div>
                    </div>
                </div>
            </div>


            <div class="ml-panel ml-stats-panel" data-stats-panel>
                <?= $headerStats('ESTADÍSTICAS DE PRODUCCIÓN QUIRÓFANO') ?>
                <div class="ml-stats-body ml-stats-apilado">
                    <div class="ml-stats-table-wrap">
                        <div class="ml-chart-title" style="text-align:left;">Producción por hospital / ejercicio</div>
                        <table class="ml-stats-table" data-paginar="10" data-tabla-prod>
                            <thead>
                                <tr><th>Hospital</th><th>Región</th><th class="num">Ejercicio</th><th class="num">Producción</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($prodFilas)): ?>
                                    <tr><td colspan="4" class="ml-stats-vacio">Sin producción de quirófano para los filtros elegidos</td></tr>
                                <?php endif; ?>
                                <?php foreach (array_values($prodFilas) as $i => $f): ?>
                                <tr data-fila="<?= $i ?>">
                                    <td><?= esc($f['hospital']) ?></td>
                                    <td><?= esc($f['region']) ?></td>
                                    <td class="num"><?= esc($f['ejercicio']) ?></td>
                                    <td class="num"><?= $fmt($f['produccion']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <?php if (!empty($prodFilas)): ?>
                            <tfoot>
                                <tr><td colspan="3">Total</td><td class="num" data-total="produccion"><?= $fmt($prodKpi['produccion']) ?></td></tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>

                    <!-- Un gráfico a la vez: los botones cambian entre barras y dona -->
                    <div class="ml-chart-switch-wrap" data-chart-switch>
                        <div class="ml-chart-switch" role="tablist" aria-label="Elegir gráfico">
                            <button type="button" class="is-active" role="tab" aria-selected="true" data-ver="barras">
                                <i class="fas fa-chart-bar"></i> Producción por hospital
                            </button>
                            <button type="button" role="tab" aria-selected="false" data-ver="dona">
                                <i class="fas fa-chart-pie"></i> Distribución por región
                            </button>
                        </div>

                        <!-- Filtro por región (pastillas): afecta la tabla, las barras y la dona -->
                        <div class="ml-pills" data-pills-prod role="group" aria-label="Filtrar por región"></div>

                        <div class="ml-chart-box ml-chart-vista is-active" data-vista="barras">
                            <div class="ml-chart-title">Producción por hospital</div>
                            <div class="ml-chart-canvas" style="height:<?= $alto(count($prodPorHospital)) ?>px;"><canvas id="chartProdHospital"></canvas></div>
                        </div>

                        <div class="ml-chart-box ml-chart-vista" data-vista="dona">
                            <div class="ml-chart-title">Distribución por región</div>
                            <div class="ml-chart-canvas ml-dona"><canvas id="chartProdRegion"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══════════════ 2. PRODUCCIÓN QUIRÓFANO HOSPITALARIA ══════════════ -->
        <div class="ml-tab-pane <?= $tab === 'hosp' ? 'is-active' : '' ?>" data-pane="hosp">
            <div class="ml-kpi-cards">
                <div class="ml-kpi-card kpi-navy">
                    <div class="ml-kpi-icon"><i class="fas fa-syringe"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Total cirugías</div>
                        <div class="ml-kpi-value"><?= $fmt($hospKpi['total'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-red">
                    <div class="ml-kpi-icon"><i class="fas fa-ambulance"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Urgencia</div>
                        <div class="ml-kpi-value"><?= $fmt($hospKpi['urgencia'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-teal">
                    <div class="ml-kpi-icon"><i class="fas fa-calendar-check"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Programadas</div>
                        <div class="ml-kpi-value"><?= $fmt($hospKpi['programadas'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-purple">
                    <div class="ml-kpi-icon"><i class="fas fa-door-open"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Quirófanos</div>
                        <div class="ml-kpi-value"><?= $fmt($hospKpi['quirofanos'] ?? 0) ?></div>
                    </div>
                </div>
            </div>

            <div class="ml-panel ml-stats-panel" data-stats-panel>
                <?= $headerStats('ESTADÍSTICAS DE PRODUCCIÓN HOSPITALARIA') ?>
                <div class="ml-stats-body ml-stats-apilado">
                    <div class="ml-stats-table-wrap">
                        <div class="ml-chart-title" style="text-align:left;">Cirugías por hospital</div>
                        <!-- data-col: celdas que se recalculan con las pastillas de complejidad -->
                        <table class="ml-stats-table" data-paginar="10" data-tabla-hosp>
                            <thead>
                                <tr><th>Hospital</th><th class="num">Quirof.</th><th class="num">Urgencia</th><th class="num">Program.</th><th class="num">Total</th><th class="num">% Prov.</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($hospFilas)): ?>
                                    <tr><td colspan="6" class="ml-stats-vacio">Sin cirugías registradas para los filtros elegidos</td></tr>
                                <?php endif; ?>
                                <?php foreach (array_values($hospFilas) as $i => $f): ?>
                                <tr data-fila="<?= $i ?>">
                                    <td>
                                        <?= esc($f['hospital']) ?>
                                        <?php if (!empty($f['observacion'])): ?>
                                            <i class="fas fa-info-circle" style="color:var(--teal); cursor:help;" title="<?= esc($f['observacion']) ?>"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td class="num"><?= $fmt($f['quirofanos']) ?></td>
                                    <td class="num"><?= $fmt($f['urgencia']) ?></td>
                                    <td class="num" data-col="programadas"><?= $fmt($f['programadas']) ?></td>
                                    <td class="num"><strong data-col="total"><?= $fmt($f['total']) ?></strong></td>
                                    <td class="num" data-col="porcentaje"><?= $dec($f['porcentaje']) ?>%</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <?php if (!empty($hospFilas)): ?>
                            <tfoot>
                                <tr>
                                    <td>Total</td>
                                    <td class="num"><?= $fmt($hospKpi['quirofanos']) ?></td>
                                    <td class="num"><?= $fmt($hospKpi['urgencia']) ?></td>
                                    <td class="num" data-col="programadas"><?= $fmt($hospKpi['programadas']) ?></td>
                                    <td class="num" data-col="total"><?= $fmt($hospKpi['total']) ?></td>
                                    <td class="num">100%</td>
                                </tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>

                    <!-- Un gráfico a la vez: los botones cambian entre barras y dona -->
                    <div class="ml-chart-switch-wrap" data-chart-switch>
                        <div class="ml-chart-switch" role="tablist" aria-label="Elegir gráfico">
                            <button type="button" class="is-active" role="tab" aria-selected="true" data-ver="barras">
                                <i class="fas fa-chart-bar"></i> Urgencia / programadas
                            </button>
                            <button type="button" role="tab" aria-selected="false" data-ver="dona">
                                <i class="fas fa-chart-pie"></i> Cirugías por complejidad
                            </button>
                        </div>

                        <!-- Filtro por complejidad de las programadas (pastillas): afecta la tabla, las barras y la dona -->
                        <div class="ml-pills" data-pills-hosp role="group" aria-label="Filtrar por complejidad"></div>

                        <div class="ml-chart-box ml-chart-vista is-active" data-vista="barras">
                            <div class="ml-chart-title">Urgencia / programadas por hospital</div>
                        <div class="pg-pills" data-pills-tipo-cirugia role="group" aria-label="Filtrar por tipo de cirugía"></div>
                            <div class="ml-chart-canvas" style="height:<?= $alto(count($hospFilas)) ?>px;"><canvas id="chartHospCirugias"></canvas></div>
                        </div>

                        <div class="ml-chart-box ml-chart-vista" data-vista="dona">
                            <div class="ml-chart-title">Cirugías programadas por complejidad</div>
                            <div class="ml-chart-canvas ml-dona"><canvas id="chartHospComplejidad"></canvas></div>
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

    var prodPorHospital = <?= json_encode($prodPorHospital) ?>;
    var prodPorRegion   = <?= json_encode($prodPorRegion) ?>;
    var prodFilas       = <?= json_encode(array_values($prodFilas)) ?>;
    var hospKpi         = <?= json_encode($hospKpi) ?>;
    var hospFilas       = <?= json_encode(array_values($hospFilas)) ?>;

    // Filtros de varios valores: opciones completas (con su cantidad) y las elegidas
    var opcionesRegion      = <?= json_encode($opcionesRegion) ?>;
    var opcionesComplejidad = <?= json_encode($opcionesComplejidad) ?>;
    var opcionesTipoCirugia = <?= json_encode($opcionesTipoCirugia) ?>;
    var filtrosLista = {
        region:       <?= json_encode($filtro_region) ?>,
        complejidad:  <?= json_encode($filtro_complejidad) ?>,
        tipo_cirugia: <?= json_encode($filtro_tipo_cirugia) ?>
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

    // Paleta común de los gráficos (public/js/dashboard-colors.js)
    var paleta = chartPalette;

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
    function mostrarSinDatos(canvas, mensaje) {
        if (typeof canvas === 'string') canvas = document.getElementById(canvas);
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
                        color: window.colorEtiqueta || '#1d2b3c', // blanco u oscuro según el segmento (dashboard-colors.js)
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

    // Barras horizontales; datasets = [{ label, data, color }]. Con más de uno se apilan.
    function crearBarrasH(canvasId, etiquetas, datasets, mensajeSinDatos) {
        var todos = [];
        datasets.forEach(function (d) { todos = todos.concat(d.data); });
        if (sinDatos(todos)) { mostrarSinDatos(canvasId, mensajeSinDatos); return null; }
        var apiladas = datasets.length > 1;
        return new Chart(document.getElementById(canvasId), {
            type: 'bar',
            data: {
                labels: etiquetas,
                datasets: datasets.map(function (d) {
                    return { label: d.label, data: d.data, backgroundColor: d.color, borderRadius: 4, maxBarThickness: 22 };
                })
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: apiladas, position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) { return (apiladas ? ctx.dataset.label + ': ' : '') + formatoNumero(ctx.parsed.x); }
                        }
                    },
                    datalabels: apiladas ? {
                        color: '#333333',
                        font: { weight: 'bold', size: 10 },
                        formatter: function (v) { return v > 0 ? formatoNumero(v) : ''; }
                    } : {
                        anchor: 'end',
                        align: 'end',
                        color: '#333333',
                        font: { weight: 'bold', size: 10 },
                        formatter: function (v) { return formatoNumero(v); }
                    }
                },
                scales: {
                    x: { stacked: apiladas, beginAtZero: true, grace: apiladas ? 0 : '15%', ticks: { precision: 0, callback: function (v) { return formatoNumero(v); } } },   // precision 0: sin marcas en 0,5 que se redondean y se repiten
                    y: { stacked: apiladas, ticks: { autoSkip: false, font: { size: 11 }, padding: 6 } }
                },
                layout: { padding: { right: 20 } }
            }
        });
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

    // ── Utilidades de los filtros ──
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
        // 1. Producción quirófano — pastillas de filtro real por región
        prod: function () {
            crearBarrasH(
                'chartProdHospital',
                prodPorHospital.map(function (h) { return enDosLineas(h.hospital); }),   // nombres en dos líneas
                [{ label: 'Producción', data: prodPorHospital.map(function (h) { return parseInt(h.produccion, 10); }), color: dashboardColors.primary }],
                'Sin producción de quirófano por hospital para los filtros elegidos'
            );
            // Color fijo por región según la lista completa (no cambia al filtrar)
            var todasRegiones = opcionesRegion.map(function (o) { return o.valor; });
            var colorRegion = function (r) {
                var i = todasRegiones.indexOf(r);
                return paleta[(i === -1 ? 0 : i) % paleta.length];
            };
            var regiones = prodPorRegion.map(function (r) { return r.region; });
            crearDona(
                'chartProdRegion',
                regiones,
                prodPorRegion.map(function (r) { return parseInt(r.produccion, 10); }),
                regiones.map(colorRegion),
                'Sin producción de quirófano por región para los filtros elegidos'
            );
            pastillasReal('[data-pills-prod]', 'region', opcionesRegion, colorRegion, ['chartProdRegion']);
        },

        // 2. Producción hospitalaria — pastillas de filtro real por tipo de cirugía y por complejidad
        hosp: function () {
            crearBarrasH(
                'chartHospCirugias',
                hospFilas.map(function (f) { return enDosLineas(f.hospital); }),   // nombres en dos líneas
                [
                    { label: 'Urgencia',    data: hospFilas.map(function (f) { return parseInt(f.urgencia, 10); }),    color: dashboardColors.danger },
                    { label: 'Programadas', data: hospFilas.map(function (f) { return parseInt(f.programadas, 10); }), color: dashboardColors.success }
                ],
                'Sin cirugías registradas para los filtros elegidos'
            );

            var colorComplejidad = { 'Alta': dashboardColors.danger, 'Mediana': dashboardColors.warning, 'Baja': dashboardColors.success, 'Desconocida': dashboardColors.slate };
            var etiquetas = ['Alta', 'Mediana', 'Baja'];
            var valores   = [hospKpi.alta || 0, hospKpi.mediana || 0, hospKpi.baja || 0];
            if ((hospKpi.desconocido || 0) > 0) { etiquetas.push('Desconocida'); valores.push(hospKpi.desconocido); }
            crearDona('chartHospComplejidad', etiquetas, valores, etiquetas.map(function (e) { return colorComplejidad[e]; }),
                'Sin cirugías programadas por complejidad para los filtros elegidos');

            var colorTipo = { 'Urgencia': dashboardColors.danger, 'Programadas': dashboardColors.success };
            pastillasReal('[data-pills-tipo-cirugia]', 'tipo_cirugia', opcionesTipoCirugia, function (v) { return colorTipo[v]; }, ['chartHospCirugias']);
            pastillasReal('[data-pills-hosp]', 'complejidad', opcionesComplejidad, function (v) { return colorComplejidad[v]; }, ['chartHospComplejidad']);
        }
    };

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
            // Filtros que corresponden solo a una pestaña (tipo de cirugía y complejidad)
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

        mostrar(inputTab.value || 'prod');
    })();
</script>
<?= $this->endSection() ?>
