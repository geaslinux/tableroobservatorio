<?= $this->extend('layout/main'); ?> //777
<?= $this->section('title') ?> Consultas y Reclamos · Ministerio de Salud <?= $this->endSection() ?>
<?= $this->section('menu') ?> <?= $this->include('admin/menu'); ?> <?= $this->endSection() ?>

<?= $this->section('content') ?>
<style>
    /* ── CONSULTA_RECLAMO_LIST SPECIFIC STYLES (MATCHING ATENCION_LIST) ── */
    .cr-breadcrumb {
        font-size: 12px; color: var(--text-muted);
        margin-bottom: 16px; display: flex; align-items: center; gap: 6px;
    }
    .cr-breadcrumb i { color: var(--teal); font-size: 13px; }
    .cr-breadcrumb a { color: var(--text-muted); text-decoration: none; }
    .cr-breadcrumb a:hover { color: var(--teal); }
    .cr-breadcrumb strong { color: var(--text-main); font-weight: 600; }

.cr-kpi-cards {
        display: flex; gap: 16px; flex-wrap: wrap;
        margin-bottom: 16px;
        justify-content: center;
    }
    .cr-kpi-card {
        background: #ffffff;
        border-radius: 15px;
        padding: 13px;
        border: 1px solid #d0d7e0;
        flex: 0 1 300px;
        max-width: 260px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 13px;
        height: 80px;
        box-sizing: border-box;
    }

    .kpi-teal   { border-left: 6px solid #81e6d9; } 
    .kpi-blue   { border-left: 6px solid #90cdf4; }
    .kpi-green  { border-left: 6px solid #9ae6b4; }
    .kpi-red    { border-left: 6px solid #feb2b2; } 
    .kpi-amber  { border-left: 6px solid #fbd38d; } 
    .kpi-purple { border-left: 6px solid #d6bcfa; } 
    .kpi-navy   { border-left: 6px solid #a0aec0; } 

    .cr-kpi-icon {
        width: 60px; height:60px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 30px;
    }
    .kpi-teal .cr-kpi-icon { background: #e6fffa; color: #319795; }
    .kpi-blue .cr-kpi-icon { background: #ebf8ff; color: #3182ce; }
    .kpi-red  .cr-kpi-icon { background: #fff5f5; color: #e53e3e; }
    .kpi-amber .cr-kpi-icon { background: #fffaf0; color: #dd6b20; }
    .kpi-purple .cr-kpi-icon { background: #faf5ff; color: #805ad5; }
    .kpi-navy .cr-kpi-icon { background: #eef3f8; color: var(--navy); }

    .cr-kpi-label { font-size: 15px; font-weight: 700; color: #718096; text-transform: uppercase; }
    .cr-kpi-value { font-size: 25px; font-weight: 700; color: #2d3748; line-height: 1; margin-top: 2px; }

    .cr-panel {
        background: var(--white);
        border-radius: 12px;
        border: 0.5px solid var(--border);
        overflow: hidden;
        margin-bottom: 16px;
    }
    .cr-panel-header {
        padding: 14px 20px;
        background: var(--navy);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 10px;
    }
    .cr-panel-title {
        font-size: 15px; font-weight: 700; color: #fff;
        display: flex; align-items: center; gap: 10px;
    }
    .cr-panel-title i { color: #fff; font-size: 17px; }
    .cr-panel-body { padding: 18px 20px; }

    .cr-toolbar {
        display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .cr-filtro-bar {
        background: #f4f6f9;
        border: 0.5px solid var(--border);
        border-radius: 10px;
        padding: 14px 16px;
        display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap;
        margin-bottom: 16px;
    }
    .cr-filtro-group { display: flex; flex-direction: column; gap: 5px; }
    .cr-filtro-label {
        font-size: 9.5px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 1px;
        color: var(--text-muted);
    }
    .cr-filtro-select {
        border: 1px solid var(--border);
        border-radius: 7px;
        padding: 7px 12px;
        font-size: 13px;
        color: var(--text-main);
        background: var(--white);
        outline: none;
        transition: border-color 0.15s;
        height: 36px;
    }
    .cr-filtro-select:focus { border-color: var(--teal); }

    .cr-stats-body {
        padding: 25px;
        display: grid;
        grid-template-columns: 1.1fr 1.3fr 0.9fr;
        gap: 30px;
    }
    .cr-stats-table-wrap {
        grid-area: table;
        max-height: 1000px;
        overflow-y: auto;
    }
    .cr-stats-table { width: 90%; border-collapse: collapse; font-size: 12.5px; }
    .cr-stats-table thead th {
        background: var(--teal-bg); color: var(--teal);
        font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;
        padding: 8px 5px; text-align: left;
    }
    .cr-stats-table tbody td {
        padding: 7px 5px; border-bottom: 1px solid #eef0f3; color: var(--text-main);
    }
    .cr-stats-table tbody tr:hover { background: #f8f9fb; }
    .cr-chart-box { position: relative; width: 100%; height: 550px; padding: 30px; }
    .cr-chart-box.is-large { height: 500px; }
    .cr-chart-box canvas { height: 100% !important; width: 100% !important; }
    .cr-chart-title {
        font-size: 20px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 8px; text-align: center;
    }
    .cr-stats-header {
        padding: 10px 16px;
        font-size: 12px; font-weight: 700; color: var(--text-muted);
        display: flex; align-items: center; justify-content: space-between;
        background: #f4f6f9;
        border-bottom: 0.5px solid var(--border);
        border-radius: 12px 12px 0 0;
    }
    .cr-stats-header i { color: var(--teal); }
    .cr-stats-panel { margin-bottom: 16px; box-shadow: none; transition: margin-bottom 0.15s; }
    .cr-stats-panel.is-collapsed { margin-bottom: 12px; }
    .cr-stats-panel.is-collapsed .cr-stats-header { border-radius: 12px; border-bottom: none; padding: 10px 16px; }

    .cr-stats-body.is-hidden { display: none; }

    .cr-kpi-badge.green { background: #f0fff4; color: #38a169; }
    .cr-kpi-badge.orange { background: #fffaf0; color: #dd6b20; }
    .cr-kpi-badge.teal { background: #e6fffa; color: #319795; }

    /* El botón "Ocultar estadísticas" marca #statsBody con is-hidden */
    #statsBody.is-hidden { display: none; }

    .cr-filtro-group  { min-width: 0; }
    .cr-filtro-select { max-width: 100%; }

    /* Filtro de categorías con selección múltiple: mismo diseño que los demás desplegables (public/css/ej-select.css) */
    .cr-multi { position: relative; }
    .cr-multi-boton {
        width: 240px; height: 38px; display: flex; align-items: center; gap: 8px; padding: 0 12px; margin: 0;
        border: 1px solid #d0d7e0 !important; border-radius: 8px; background: #fff !important; box-shadow: none;
        color: #1a2b45; font-family: inherit; font-size: 13px; font-weight: 600; line-height: 1.2; text-align: left;
        cursor: pointer; transition: border-color .15s, box-shadow .15s;
    }
    .cr-multi-boton:hover { border-color: #9fb0c6 !important; }
    .cr-multi-boton:focus-visible, .cr-multi.is-open .cr-multi-boton { outline: none; border-color: #1a2b45 !important; box-shadow: 0 0 0 3px rgba(26,43,69,.12); }
    .cr-multi.vacio .cr-multi-boton { font-weight: 500; color: #4a5568; }
    .cr-multi-texto { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .cr-multi-boton > i { font-size: 11px; color: #1a2b45; transition: transform .15s; }
    .cr-multi.is-open .cr-multi-boton > i { transform: rotate(180deg); }
    .cr-multi-panel {
        display: none; position: absolute; top: calc(100% + 6px); left: 0; z-index: 4000;
        width: max-content; min-width: 100%; max-width: min(380px, 90vw); max-height: 360px; overflow-y: auto;
        margin: 0; padding: 6px; background: #fff; color: #2d3748;
        border: 1px solid #d0d7e0; border-radius: 12px; box-shadow: 0 12px 32px rgba(17,30,48,0.22);
        animation: cr-multi-in .12s ease-out;
    }
    @keyframes cr-multi-in { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: none; } }
    .cr-multi.is-open .cr-multi-panel { display: block; }
    .cr-multi-opcion {
        display: flex; align-items: center; gap: 9px; min-height: 36px; padding: 7px 10px; margin: 0;
        border-radius: 8px; color: #2d3748; font-size: 13px; font-weight: 500; line-height: 1.3; cursor: pointer;
    }
    .cr-multi-opcion:hover { background: rgba(26,43,69,0.07); color: #1a2b45; }
    .cr-multi-opcion input { width: 16px; height: 16px; accent-color: #1a2b45; flex-shrink: 0; cursor: pointer; margin: 0; }
    .cr-multi-opcion span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .cr-multi-opcion:has(input:checked) span { color: #1a2b45; font-weight: 700; }
    /* "Seleccionar todas": como la opción "Todos" de los demás desplegables (gris y con separador) */
    .cr-multi-todas { color: #5a6578; position: relative; margin-bottom: 5px; }
    .cr-multi-todas::after { content: ''; position: absolute; left: 6px; right: 6px; bottom: -3px; border-top: 1px solid #edf0f4; }
    .cr-multi-opcion.cr-multi-todas span { color: #5a6578; font-weight: 600; }
    .cr-multi-acciones {
        position: sticky; bottom: -6px; margin: 6px -6px -6px; padding: 8px 10px;
        background: #fff; border-top: 1px solid #edf0f4; border-radius: 0 0 12px 12px; text-align: right;
    }


    /* Estadísticas: tablas a la izquierda, gráficos a la derecha */
    .cr-stats-body {
        padding: 18px;
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.4fr);
        gap: 22px;
        align-items: start;
    }
    .cr-stats-tablas   { display: flex; flex-direction: column; gap: 22px; min-width: 0; }
    .cr-stats-graficos { display: flex; flex-direction: column; gap: 26px; min-width: 0; }
    .cr-graficos-fila  { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 18px; }
    .cr-stats-table-wrap { overflow-x: auto; grid-area: auto; }
    .cr-stats-table thead th { white-space: nowrap; }
    .cr-stats-table .num { text-align: right; white-space: nowrap; }
    .cr-stats-table thead th.num { text-align: right; }
    .cr-stats-table tfoot td {
        padding: 8px 10px; font-weight: 700; color: var(--text-main);
        border-top: 2px solid var(--border);
    }
    .cr-stats-table td.cr-total { background: #3aafbf; color: #fff; font-weight: 700; }
    .cr-punto { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 6px; vertical-align: middle; }
    .cr-stats-vacio { padding: 14px 10px; color: var(--text-muted); font-style: italic; text-align: center; }

    .cr-paginador {
        display: flex; align-items: center; justify-content: flex-end; gap: 8px;
        padding: 6px 4px 0; font-size: 12px; color: var(--text-muted);
    }
    .cr-paginador button {
        border: 1px solid var(--border); background: var(--white); color: var(--text-main);
        border-radius: 6px; width: 28px; height: 26px; cursor: pointer;
    }
    .cr-paginador button:disabled { opacity: 0.35; cursor: default; }

    .cr-chart-box { display: flex; flex-direction: column; min-width: 0; position: static; height: auto; padding: 0; grid-area: auto; }
    .cr-chart-canvas { position: relative; width: 100%; height: 330px; }
    .cr-chart-canvas canvas { height: 100% !important; width: 100% !important; }
    .cr-chart-title {
        font-size: 10.5px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 8px; text-align: center;
    }

    @media (max-width: 1200px) {
        .cr-graficos-fila { grid-template-columns: 1fr; }
    }
    @media (max-width: 992px) {
        .cr-stats-body { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .cr-panel-body { padding: 14px 12px; }
        .cr-stats-body { padding: 12px; }
        .cr-filtro-group { flex: 1 1 100%; }
        .cr-filtro-select { width: 100%; }
        .cr-chart-canvas { height: 280px; }
    }
</style>

<?php
    $fmt = function ($n) { return number_format((int) $n, 0, ',', '.'); };
    $pct = function ($parte, $total) { return $total > 0 ? number_format($parte * 100 / $total, 1, ',', '.') . '%' : '—'; };

    // Colores por tipo (consultas verde, reclamos rojo, como la planilla), de la paleta de public/js/dashboard-colors.js
    $coloresTipo = [
        'CONSULTA'     => '#5BB8A6', // success
        'RECLAMO'      => '#D96C6C', // danger
        'SUGERENCIA'   => '#F2A272', // warning
        'FELICITACION' => '#39A9C6', // primary
    ];
    foreach ($tipos as $t) {
        if (!isset($coloresTipo[$t])) $coloresTipo[$t] = '#708090'; // slate
    }
    $nombreTipo = function ($t) {
        return ['CONSULTA' => 'Consultas', 'RECLAMO' => 'Reclamos', 'SUGERENCIA' => 'Sugerencias', 'FELICITACION' => 'Felicitaciones'][$t] ?? ucfirst(strtolower($t));
    };
    $abrevTipo = function ($t) {
        return ['CONSULTA' => 'Cons.', 'RECLAMO' => 'Recl.', 'SUGERENCIA' => 'Sug.', 'FELICITACION' => 'Felic.'][$t] ?? $t;
    };

    $porTipoOrdenado = $porTipo;
    arsort($porTipoOrdenado);

    // Los filtros de lista viajan como arreglo (tipo_llamado[]=RECLAMO&tipo_llamado[]=CONSULTA)
    $queryExport = http_build_query(array_filter([
        'ejercicio'    => $filtro_ejercicio,
        'mes'          => $filtro_mes,
        'tipo_llamado' => $filtro_tipo,
        'categoria'    => $filtro_categoria,
        'estado'       => $filtro_estado,
    ], static fn ($v) => is_array($v) ? $v !== [] : strlen((string) $v) > 0));

    // Texto del botón del filtro de categorías
    $totalOpcionesCat = count($categorias) + 1;   // + "Sin categoría"
    if (empty($filtro_categoria) || count($filtro_categoria) >= $totalOpcionesCat) {
        $textoCategoria = 'Todas';
    } elseif (count($filtro_categoria) === 1) {
        $textoCategoria = 'Sin categoría';
        foreach ($categorias as $cat) {
            if ((int) $cat->categoria_id === $filtro_categoria[0]) $textoCategoria = $cat->nombre;
        }
    } else {
        $textoCategoria = count($filtro_categoria) . ' seleccionadas';
    }
    // Sin filtro = todas marcadas
    $catMarcada = function ($id) use ($filtro_categoria) {
        return empty($filtro_categoria) || in_array((int) $id, $filtro_categoria, true);
    };
?>

<!-- BREADCRUMB -->
<div class="cr-breadcrumb">
    <a href="<?= base_url(route_to('home')); ?>" class="fas fa-home"></a>
    <a href="<?= base_url(route_to('inicio_views')); ?>">Inicio</a> ›
    <a href="<?= base_url(route_to('paciente_views')); ?>">Gestión Paciente</a> ›
    <strong>Consultas y Reclamos — Estadísticas</strong>
</div>

<!-- PANEL PRINCIPAL -->
<div class="cr-panel">
    <div class="cr-panel-header">
        <span class="cr-panel-title">
            <i class="fas fa-headset"></i> CONSULTAS Y RECLAMOS
        </span>
    </div>

    <div class="cr-panel-body">
        <!-- ── TOOLBAR ── -->
        <div class="cr-toolbar">
            <a href="<?= base_url(route_to('paciente_views')); ?>" class="bl-btn ghost">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
            <a href="<?= base_url(route_to('consulta_reclamo_export')) . ($queryExport !== '' ? '?' . $queryExport : ''); ?>" class="bl-btn green">
                <i class="fas fa-file-excel"></i> Descargar Excel
            </a>
        </div>

        <!-- ── FILTROS ── -->
        <form method="GET" action="<?= base_url(route_to('consulta_reclamo_list')) ?>" id="searchForm">
            <div class="cr-filtro-bar">
                <div class="cr-filtro-group">
                    <span class="cr-filtro-label">Ejercicio</span>
                    <!-- Selección múltiple: es el mismo filtro que las pastillas de los gráficos -->
                    <?= select_lista('ejercicio', array_map(static fn ($e) => ['valor' => $e], $ejercicios), $filtro_ejercicio, 'cr-filtro-select') ?>
                </div>

                <div class="cr-filtro-group">
                    <span class="cr-filtro-label">Mes</span>
                    <?= select_lista('mes', array_map(static fn ($m) => ['valor' => $m], $meses), $filtro_mes, 'cr-filtro-select') ?>
                </div>

                <div class="cr-filtro-group">
                    <span class="cr-filtro-label">Tipo</span>
                    <?= select_lista('tipo_llamado', array_map(static fn ($t) => ['valor' => $t], $tipos), $filtro_tipo, 'cr-filtro-select') ?>
                </div>

                <!-- CATEGORÍA: selección múltiple (como en la planilla) -->
                <div class="cr-filtro-group">
                    <span class="cr-filtro-label">Categoría</span>
                    <div class="cr-multi <?= $textoCategoria === 'Todas' ? 'vacio' : '' ?>" id="multiCategoria">
                        <button type="button" class="cr-filtro-select cr-multi-boton" title="<?= esc($textoCategoria) ?>" aria-haspopup="listbox" aria-expanded="false">
                            <span class="cr-multi-texto"><?= esc($textoCategoria) ?></span>
                            <i class="fas fa-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div class="cr-multi-panel">
                            <label class="cr-multi-opcion cr-multi-todas">
                                <input type="checkbox" data-todas> <span>Seleccionar todas</span>
                            </label>
                            <label class="cr-multi-opcion">
                                <input type="checkbox" name="categoria[]" value="0" <?= $catMarcada(0) ? 'checked' : '' ?>>
                                <span><em>Sin categoría</em></span>
                            </label>
                            <?php foreach ($categorias as $cat): ?>
                            <label class="cr-multi-opcion" title="<?= esc($cat->nombre) ?>">
                                <input type="checkbox" name="categoria[]" value="<?= $cat->categoria_id ?>" <?= $catMarcada($cat->categoria_id) ? 'checked' : '' ?>>
                                <span><?= esc($cat->nombre) ?></span>
                            </label>
                            <?php endforeach; ?>
                            <div class="cr-multi-acciones">
                                <button type="submit" class="bl-btn teal sm"><i class="fas fa-check"></i> Aplicar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ESTADO — toggle -->
                <div class="cr-filtro-group campo-toggle" id="col-estado" style="display:none;">
                    <span class="cr-filtro-label">Estado</span>
                    <select name="estado" class="cr-filtro-select">
                        <option value="">Todos</option>
                        <option value="activo"      <?= $filtro_estado == 'activo'      ? 'selected' : '' ?>>Activo</option>
                        <option value="desactivado" <?= $filtro_estado == 'desactivado' ? 'selected' : '' ?>>Desactivado</option>
                    </select>
                </div>

                <!-- ACCIONES FILTRO -->
                <div class="cr-filtro-group">
                    <span class="cr-filtro-label">&nbsp;</span>
                    <div style="display:flex; gap:6px;">
                        <button type="submit" class="bl-btn teal" style="height:36px; padding:0 16px;" title="Filtrar">
                            <i class="fas fa-filter"></i>
                        </button>
                        <a href="<?= base_url(route_to('consulta_reclamo_list')); ?>" class="bl-btn ghost"
                           style="height:36px; padding:0 14px;" title="Limpiar filtros">
                            <i class="fas fa-times"></i>
                        </a>
                        <button type="button" class="bl-btn ghost" id="btnToggle"
                                style="height:36px; padding:0 14px;" title="Mostrar/ocultar Estado">
                            <i class="fas fa-sliders-h" id="iconoToggle"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <!-- ── TARJETAS POR TIPO ── -->
        <?php
            // Una tarjeta por tipo de llamado, con el mismo color que en los gráficos
            $iconosTipo = ['CONSULTA' => 'fa-question-circle', 'RECLAMO' => 'fa-exclamation-circle', 'SUGERENCIA' => 'fa-lightbulb', 'FELICITACION' => 'fa-thumbs-up', 'FELICITACIÓN' => 'fa-thumbs-up'];
            $tarjetasTipo = [];
            foreach ($tipos as $t) {
                $tarjetasTipo[] = ['label' => $nombreTipo($t), 'valor' => (int) $porTipo[$t], 'icono' => $iconosTipo[mb_strtoupper($t)] ?? 'fa-comment-dots',
                                   'colorHex' => $coloresTipo[$t], 'sub' => $pct($porTipo[$t], $kpi['total']) . ' del total'];
            }
            $tarjetasTipo[] = ['label' => 'Total', 'valor' => (int) $kpi['total'], 'icono' => 'fa-phone-alt', 'color' => 'navy',
                               'sub' => ($kpi['meses'] ? 'prom. ' . $fmt($kpi['promedio']) . ' por mes' : 'sin datos')
                                      . ($kpi['mes_pico'] ? ' · pico ' . ucfirst(strtolower($kpi['mes_pico']['mes'])) . ' ' . $kpi['mes_pico']['ejercicio'] : '')];
        ?>
        <?= view('partials/kpi_cards', ['tarjetas' => $tarjetasTipo]) ?>

        <!-- ── PANEL ESTADÍSTICAS ── -->
        <div class="cr-panel cr-stats-panel" id="statsPanel">
            <div class="cr-stats-header">
                <span><i class="fas fa-chart-pie"></i> ESTADÍSTICAS</span>
                <button type="button" class="bl-btn ghost sm" id="btnToggleStats" title="Mostrar/ocultar estadísticas">
                    <i class="fas fa-eye-slash" id="iconoToggleStats"></i> <span id="textoToggleStats">Ocultar estadísticas</span>
                </button>
            </div>
            <div id="statsBody">
                <!-- pg-layout: tablas 40% / gráficos 60% (public/css/panel-graficos.css) -->
                <div class="cr-stats-body pg-layout">

                    <!-- ════ TABLAS ════ -->
                    <div class="cr-stats-tablas">

                        <!-- 1. Por tipo -->
                        <div class="cr-stats-table-wrap">
                            <div class="cr-chart-title" style="text-align:left;">Cantidad de atenciones por tipo</div>
                            <table class="cr-stats-table" id="tablaTipo">
                                <thead>
                                    <tr><th>Tipo</th><th class="num">Atenciones</th><th class="num">%</th></tr>
                                </thead>
                                <tbody>
                                    <?php if ($kpi['total'] == 0): ?>
                                        <tr><td colspan="3" class="cr-stats-vacio">Sin consultas ni reclamos para los filtros elegidos</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($porTipoOrdenado as $t => $cant): ?>
                                        <tr>
                                            <td><span class="cr-punto" style="background:<?= $coloresTipo[$t] ?>;"></span><?= esc($t) ?></td>
                                            <td class="num"><?= $fmt($cant) ?></td>
                                            <td class="num"><?= $pct($cant, $kpi['total']) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                                <?php if ($kpi['total'] > 0): ?>
                                <tfoot>
                                    <tr><td>Total</td><td class="num"><?= $fmt($kpi['total']) ?></td><td class="num">100%</td></tr>
                                </tfoot>
                                <?php endif; ?>
                            </table>
                        </div>

                        <!-- 2. Por mes y tipo -->
                        <div class="cr-stats-table-wrap">
                            <div class="cr-chart-title" style="text-align:left;">Atenciones por mes y tipo</div>
                            <table class="cr-stats-table" id="tablaMes" data-pg-paginar="12">
                                <thead>
                                    <tr>
                                        <th>Ejercicio</th><th>Mes</th>
                                        <?php foreach ($tipos as $t): ?>
                                            <th class="num" title="<?= esc($t) ?>"><?= esc($abrevTipo($t)) ?></th>
                                        <?php endforeach; ?>
                                        <th class="num">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($porMes)): ?>
                                        <tr><td colspan="<?= count($tipos) + 3 ?>" class="cr-stats-vacio">Sin atenciones por mes para los filtros elegidos</td></tr>
                                    <?php endif; ?>
                                    <?php foreach (array_reverse($porMes) as $f): ?>
                                    <tr>
                                        <td><?= esc($f['ejercicio']) ?></td>
                                        <td><?= esc($f['mes']) ?></td>
                                        <?php foreach ($tipos as $t): ?>
                                            <td class="num"><?= $fmt($f['tipos'][$t] ?? 0) ?></td>
                                        <?php endforeach; ?>
                                        <td class="num cr-total"><?= $fmt($f['total']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <?php if (!empty($porMes)): ?>
                                <tfoot>
                                    <tr>
                                        <td colspan="2">Total</td>
                                        <?php foreach ($tipos as $t): ?>
                                            <td class="num"><?= $fmt($porTipo[$t]) ?></td>
                                        <?php endforeach; ?>
                                        <td class="num"><?= $fmt($kpi['total']) ?></td>
                                    </tr>
                                </tfoot>
                                <?php endif; ?>
                            </table>
                        </div>

                        <!-- 3. Por categoría -->
                        <div class="cr-stats-table-wrap">
                            <div class="cr-chart-title" style="text-align:left;">Atenciones por categoría</div>
                            <table class="cr-stats-table" id="tablaCategoria" data-pg-paginar="10">
                                <thead>
                                    <tr><th>Categoría</th><th class="num">Atenciones</th><th class="num">%</th></tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($porCategoria)): ?>
                                        <tr><td colspan="3" class="cr-stats-vacio">Sin atenciones por categoría para los filtros elegidos</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($porCategoria as $cat => $cant): ?>
                                    <tr>
                                        <td><?= esc($cat) ?></td>
                                        <td class="num"><?= $fmt($cant) ?></td>
                                        <td class="num"><?= $pct($cant, $kpi['total']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <?php if (!empty($porCategoria)): ?>
                                <tfoot>
                                    <tr><td>Total</td><td class="num"><?= $fmt($kpi['total']) ?></td><td class="num">100%</td></tr>
                                </tfoot>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>

                    <!-- ════ GRÁFICOS: uno a la vez (public/js/panel-graficos.js) ════ -->
                    <div class="pg-switch-wrap" data-pg-switch>
                        <div class="pg-switch" role="tablist" aria-label="Elegir gráfico">
                            <button type="button" class="is-active" role="tab" aria-selected="true" data-pg-ver="tipos">
                                <i class="fas fa-chart-bar"></i> Por tipo
                            </button>
                            <button type="button" role="tab" aria-selected="false" data-pg-ver="meses">
                                <i class="fas fa-chart-area"></i> Evolución mensual
                            </button>
                            <button type="button" role="tab" aria-selected="false" data-pg-ver="dona-categoria">
                                <i class="fas fa-chart-pie"></i> Por categoría
                            </button>
                            <button type="button" role="tab" aria-selected="false" data-pg-ver="dona-ejercicio">
                                <i class="fas fa-chart-pie"></i> Por ejercicio
                            </button>
                        </div>

                        <!-- Barras por tipo (como la planilla) -->
                        <div class="cr-chart-box pg-vista is-active" data-pg-vista="tipos">
                            <div class="cr-chart-title">Atenciones por tipo</div>
                            <div class="pg-pills" id="pastillasTipos" role="group" aria-label="Filtrar por tipo"></div>
                            <div class="cr-chart-canvas" style="height:380px;"><canvas id="chartTipos"></canvas></div>
                        </div>

                        <!-- Evolución mensual apilada por tipo -->
                        <div class="cr-chart-box pg-vista" data-pg-vista="meses">
                            <div class="cr-chart-title">Evolución mensual por tipo</div>
                            <div class="pg-pills" id="pastillasTipoMes" role="group" aria-label="Filtrar por tipo"></div>
                            <div class="cr-chart-canvas" style="height:380px;"><canvas id="chartMeses"></canvas></div>
                        </div>

                        <!-- Dona por categoría; pastillas por categoría (filtran la dona y la tabla de categorías) -->
                        <div class="cr-chart-box pg-vista" data-pg-vista="dona-categoria">
                            <div class="cr-chart-title">Distribución por categoría</div>
                            <div class="pg-pills" id="pastillasCategoria" role="group" aria-label="Filtrar por categoría"></div>
                            <div class="cr-chart-canvas pg-dona"><canvas id="chartCategoria"></canvas></div>
                        </div>

                        <!-- Dona por ejercicio; pastillas por ejercicio (filtran la dona y la tabla por mes) -->
                        <div class="cr-chart-box pg-vista" data-pg-vista="dona-ejercicio">
                            <div class="cr-chart-title">Distribución por ejercicio</div>
                            <div class="pg-pills" id="pastillasEjercicio" role="group" aria-label="Filtrar por ejercicio"></div>
                            <div class="cr-chart-canvas pg-dona"><canvas id="chartDonaEjercicio"></canvas></div>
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
document.addEventListener('DOMContentLoaded', function () {

    if (typeof ChartDataLabels !== 'undefined') {
        Chart.register(ChartDataLabels);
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
    // Crea el gráfico solo si la configuración trae algún valor mayor a 0
    function crearGrafico(canvas, mensaje, config) {
        var valores = [];
        ((config.data && config.data.datasets) || []).forEach(function (ds) {
            (ds.data || []).forEach(function (v) { valores.push(v && typeof v === 'object' ? v.y : v); });
        });
        if (sinDatos(valores)) { mostrarSinDatos(canvas, mensaje); return null; }
        return new Chart(canvas, config);
    }

    function formatoNumero(n) { return Number(n).toLocaleString('es-AR'); }
    function formatoEje(v)    { return v >= 1000 ? formatoNumero(v / 1000) + ' mil' : formatoNumero(v); }
    function porcentaje(v, total) {
        var p = total ? v * 100 / total : 0;
        return p.toLocaleString('es-AR', { maximumFractionDigits: 1 }) + '%';
    }
    // Texto blanco sobre fondos oscuros, oscuro sobre los claros
    function colorTexto(hex) {
        var n = parseInt(String(hex).slice(1, 7), 16);
        return (0.299 * (n >> 16) + 0.587 * ((n >> 8) & 255) + 0.114 * (n & 255)) < 150 ? '#ffffff' : '#2d3748';
    }

    // ── Mostrar / ocultar el filtro de estado ──
    var colEstado   = document.getElementById('col-estado');
    var btnToggle   = document.getElementById('btnToggle');
    var iconoToggle = document.getElementById('iconoToggle');
    var estadoVisible = !!new URLSearchParams(window.location.search).get('estado');
    function aplicarVisibilidadEstado() {
        if (!colEstado || !iconoToggle || !btnToggle) return;
        colEstado.style.display = estadoVisible ? '' : 'none';
        iconoToggle.className = estadoVisible ? 'fas fa-times' : 'fas fa-sliders-h';
        btnToggle.title = estadoVisible ? 'Ocultar Estado' : 'Mostrar Estado';
    }
    aplicarVisibilidadEstado();
    if (btnToggle) {
        btnToggle.addEventListener('click', function () {
            estadoVisible = !estadoVisible;
            aplicarVisibilidadEstado();
        });
    }

    // ── Filtro de categorías con selección múltiple ──
    (function () {
        var multi = document.getElementById('multiCategoria');
        if (!multi) return;
        var boton  = multi.querySelector('.cr-multi-boton');
        var todas  = multi.querySelector('input[data-todas]');
        var checks = Array.prototype.slice.call(multi.querySelectorAll('input[name="categoria[]"]'));

        function actualizarTodas() {
            var marcadas = checks.filter(function (c) { return c.checked; }).length;
            todas.checked = marcadas === checks.length;
            todas.indeterminate = marcadas > 0 && marcadas < checks.length;
        }
        actualizarTodas();

        function abrir(si) {
            multi.classList.toggle('is-open', si);
            boton.setAttribute('aria-expanded', si ? 'true' : 'false');
        }
        boton.addEventListener('click', function () { abrir(!multi.classList.contains('is-open')); });
        document.addEventListener('click', function (e) {
            if (!multi.contains(e.target)) abrir(false);
        });
        // Escape cierra la lista (como los demás desplegables)
        multi.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && multi.classList.contains('is-open')) { e.preventDefault(); abrir(false); boton.focus(); }
        });
        todas.addEventListener('change', function () {
            checks.forEach(function (c) { c.checked = todas.checked; });
            actualizarTodas();
        });
        checks.forEach(function (c) { c.addEventListener('change', actualizarTodas); });

        // Si están todas (o ninguna) marcadas no se envía el filtro: equivale a "Todas"
        multi.closest('form').addEventListener('submit', function () {
            var marcadas = checks.filter(function (c) { return c.checked; }).length;
            if (marcadas === 0 || marcadas === checks.length) {
                checks.forEach(function (c) { c.disabled = true; });
            }
        });
    })();

    // La paginación de las tablas la hace public/js/panel-graficos.js (data-pg-paginar),
    // compatible con el filtro de las pastillas

    // ── Datos desde PHP ──
    var tipos        = <?= json_encode(array_values($tipos)) ?>;
    var porTipo      = <?= json_encode($porTipoOrdenado) ?>;   // ordenado de mayor a menor
    var porMes       = <?= json_encode($porMes) ?>;            // orden cronológico
    var porCategoria = <?= json_encode($porCategoria) ?>;
    var porEjercicio = <?= json_encode($porEjercicio) ?>;
    var coloresTipo  = <?= json_encode($coloresTipo) ?>;
    // Filtros de varios valores: opciones completas (con su cantidad) y las elegidas
    var opcionesEjercicio = <?= json_encode($opcionesEjercicio) ?>;
    var opcionesTipo      = <?= json_encode($opcionesTipo) ?>;
    var opcionesCategoria = <?= json_encode($opcionesCategoria) ?>;
    var filtrosLista = {
        ejercicio:    <?= json_encode($filtro_ejercicio) ?>,
        tipo_llamado: <?= json_encode($filtro_tipo) ?>,
        categoria:    <?= json_encode(array_map('strval', $filtro_categoria)) ?>
    };
    var todosLosEjercicios = <?= json_encode($todosLosEjercicios) ?>;

    var COLOR_BARRA = dashboardColors.secondary;
    var coloresTorta = chartPalette;

    // Colores por año de la paleta común, el más viejo primero (public/js/dashboard-colors.js)
    var paletaEjercicios = chartPalette;
    function colorParaEjercicio(ej) {
        var i = todosLosEjercicios.indexOf(parseInt(ej, 10));
        return paletaEjercicios[(i < 0 ? 0 : i) % paletaEjercicios.length];
    }

    var variosAnios  = porMes.some(function (m) { return m.ejercicio !== porMes[0].ejercicio; });
    var etiquetasMes = porMes.map(function (m) { return m.mes + (variosAnios ? ' ' + m.ejercicio : ''); });

    var chartsInicializados = false;

    function inicializarCharts() {
        if (chartsInicializados) return;
        chartsInicializados = true;

        // 1. Barras por tipo (azul marino, de mayor a menor)
        var nombresTipo = Object.keys(porTipo);
        crearGrafico(document.getElementById('chartTipos'), 'Sin consultas ni reclamos para los filtros elegidos', {
            type: 'bar',
            data: {
                labels: nombresTipo,
                datasets: [{
                    label: 'ATENCIONES',
                    data: nombresTipo.map(function (t) { return porTipo[t]; }),
                    backgroundColor: COLOR_BARRA,
                    maxBarThickness: 160
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { top: 18 } },
                plugins: {
                    legend: { position: 'top', align: 'start', labels: { boxWidth: 28, boxHeight: 10, font: { size: 11 } } },
                    tooltip: { callbacks: { label: function (ctx) { return 'Atenciones: ' + formatoNumero(ctx.parsed.y); } } },
                    datalabels: {
                        anchor: 'end', align: 'end', offset: 2,
                        color: '#2d3748', font: { size: 11, weight: 'bold' },
                        formatter: function (v) { return v > 0 ? formatoNumero(v) : ''; }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                    y: { beginAtZero: true, grace: '10%', ticks: { callback: formatoEje } }
                }
            }
        });

        // 2. Evolución mensual apilada por tipo
        crearGrafico(document.getElementById('chartMeses'), 'Sin atenciones por mes para los filtros elegidos', {
            type: 'bar',
            data: {
                labels: etiquetasMes,
                datasets: tipos.map(function (t) {
                    return {
                        label: t,
                        data: porMes.map(function (m) { return m.tipos[t] || 0; }),
                        backgroundColor: coloresTipo[t],
                        maxBarThickness: 44
                    };
                })
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', align: 'start', labels: { usePointStyle: true, boxWidth: 10, font: { size: 11 } } },
                    tooltip: { mode: 'index', callbacks: { label: function (ctx) { return ctx.dataset.label + ': ' + formatoNumero(ctx.parsed.y); } } },
                    datalabels: { display: false }
                },
                scales: {
                    x: { stacked: true, grid: { display: false }, ticks: { font: { size: 10 }, maxRotation: 45 } },
                    y: { stacked: true, beginAtZero: true, grace: '8%', ticks: { callback: formatoEje } }
                }
            }
        });

        // Plugin: total en el centro de las donas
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

        // Opciones comunes de las donas. Los porcentajes se calculan sobre las porciones visibles
        // (las desmarcadas en las pastillas no cuentan)
        function opcionesTorta() {
            return {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',
                plugins: {
                    legend: {
                        position: window.matchMedia('(max-width: 600px)').matches ? 'bottom' : 'right',
                        labels: { usePointStyle: true, boxWidth: 10, font: { size: 11 } }
                    },
                    tooltip: { callbacks: { label: function (ctx) { return ctx.label + ': ' + formatoNumero(ctx.parsed) + ' (' + porcentaje(ctx.parsed, totalVisible(ctx.chart)) + ')'; } } },
                    datalabels: {
                        color: function (ctx) { return colorTexto(ctx.dataset.backgroundColor[ctx.dataIndex]); },
                        font: { size: 11, weight: 'bold' },
                        formatter: function (v, ctx) {
                            var total = totalVisible(ctx.chart);
                            return total && v * 100 / total >= 4 ? porcentaje(v, total) : '';
                        }
                    }
                }
            };
        }

        // 3. Dona por categoría (color fijo por categoría según la lista completa: no cambia al filtrar)
        function colorCategoria(nombre) {
            var i = opcionesCategoria.map(function (o) { return o.texto; }).indexOf(nombre);
            return coloresTorta[(i < 0 ? 0 : i) % coloresTorta.length];
        }
        var cats      = Object.keys(porCategoria);
        var valoresCat = cats.map(function (c) { return porCategoria[c]; });
        crearGrafico(document.getElementById('chartCategoria'), 'Sin atenciones por categoría para los filtros elegidos', {
            type: 'doughnut',
            plugins: [centerTextPlugin],
            data: {
                labels: cats,
                datasets: [{
                    data: valoresCat,
                    backgroundColor: cats.map(colorCategoria),
                    borderColor: '#ffffff',
                    borderWidth: cats.length > 1 ? 2 : 0
                }]
            },
            options: opcionesTorta()
        });

        // 4. Dona por ejercicio
        var ejercicios = Object.keys(porEjercicio);
        var valoresEj  = ejercicios.map(function (e) { return porEjercicio[e]; });
        crearGrafico(document.getElementById('chartDonaEjercicio'), 'Sin atenciones por ejercicio para los filtros elegidos', {
            type: 'doughnut',
            plugins: [centerTextPlugin],
            data: {
                labels: ejercicios,
                datasets: [{
                    data: valoresEj,
                    backgroundColor: ejercicios.map(colorParaEjercicio),
                    borderColor: '#ffffff',
                    borderWidth: ejercicios.length > 1 ? 3 : 0,
                    hoverOffset: ejercicios.length > 1 ? 8 : 0
                }]
            },
            options: opcionesTorta()
        });

        // Pastillas de filtro real (public/js/panel-graficos.js): al hacer clic se recarga la página con el filtro,
        // así cambian juntos las tablas, las tarjetas, los gráficos y el Excel
        if (window.PanelGraficos) {
            var colorTipo = function (t) { return coloresTipo[t] || dashboardColors.slate; };
            [['pastillasTipos', 'chartTipos'], ['pastillasTipoMes', 'chartMeses']].forEach(function (par) {
                PanelGraficos.pastillasFiltro({
                    pastillas: par[0], param: 'tipo_llamado', seleccion: filtrosLista.tipo_llamado, ocultarLeyenda: [par[1]],
                    opciones: opcionesTipo.map(function (o) { return { valor: o.valor, color: colorTipo(o.valor), cantidad: o.cantidad }; })
                });
            });
            PanelGraficos.pastillasFiltro({
                pastillas: 'pastillasCategoria', param: 'categoria', seleccion: filtrosLista.categoria, ocultarLeyenda: ['chartCategoria'],
                opciones: opcionesCategoria.map(function (o) { return { valor: o.valor, texto: o.texto, color: colorCategoria(o.texto), cantidad: o.cantidad }; })
            });
            PanelGraficos.pastillasFiltro({
                pastillas: 'pastillasEjercicio', param: 'ejercicio', seleccion: filtrosLista.ejercicio, ocultarLeyenda: ['chartDonaEjercicio'],
                opciones: opcionesEjercicio.map(function (o) { return { valor: o.valor, color: colorParaEjercicio(o.valor), cantidad: o.cantidad }; })
            });
        }
    }

    // ── Mostrar / ocultar estadísticas ──
    var statsPanel   = document.getElementById('statsPanel');
    var statsBody    = document.getElementById('statsBody');
    var btnStats     = document.getElementById('btnToggleStats');
    var iconoStats   = document.getElementById('iconoToggleStats');
    var textoStats   = document.getElementById('textoToggleStats');
    var statsVisible = true;

    if (btnStats) {
        btnStats.addEventListener('click', function () {
            statsVisible = !statsVisible;
            statsBody.classList.toggle('is-hidden', !statsVisible);
            statsPanel.classList.toggle('is-collapsed', !statsVisible);
            iconoStats.className   = statsVisible ? 'fas fa-eye-slash' : 'fas fa-eye';
            textoStats.textContent = statsVisible ? 'Ocultar estadísticas' : 'Mostrar estadísticas';
            if (statsVisible) inicializarCharts();
        });
    }

    inicializarCharts();
});
</script>
<?= $this->endSection() ?>