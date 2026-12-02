<?= $this->extend('layout/main'); ?>
<?= $this->section('title') ?> Salud mental · Ministerio de Salud <?= $this->endSection() ?>
<?= $this->section('menu') ?> <?= $this->include('admin/menu'); ?> <?= $this->endSection() ?>

<?= $this->section('content') ?>
<style>
    /* ── SALUD_MENTAL_PANEL SPECIFIC STYLES ── */
    .ml-breadcrumb {
        font-size: 12px; color: var(--text-muted);
        margin-bottom: 16px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;
    }
    .ml-breadcrumb i { color: var(--teal); font-size: 13px; }
    .ml-breadcrumb a { color: var(--text-muted); text-decoration: none; }
    .ml-breadcrumb a:hover { color: var(--teal); }
    .ml-breadcrumb strong { color: var(--text-main); font-weight: 600; }

    /* ── KPIS ── */
    /* Perfil: las seis tarjetas en una sola fila */
    .ml-kpi-cards.ml-kpi-una-fila { flex-wrap: nowrap; gap: 12px; }
    .ml-kpi-una-fila .ml-kpi-card { flex: 1 1 0; min-width: 0; max-width: none; padding: 12px; gap: 10px; }
    .ml-kpi-una-fila .ml-kpi-content { min-width: 0; }
    .ml-kpi-una-fila .ml-kpi-label { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    @media (max-width: 1280px) {
        .ml-kpi-cards.ml-kpi-una-fila { flex-wrap: wrap; }
        .ml-kpi-una-fila .ml-kpi-card { flex: 1 1 calc(33.333% - 12px); }
    }
    @media (max-width: 600px) { .ml-kpi-una-fila .ml-kpi-card { flex: 1 1 100%; }R }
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
    .kpi-green  { border-left: 6px solid #9ae6b4; }
    .kpi-amber  { border-left: 6px solid #fbd38d; }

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
    .kpi-green  .ml-kpi-icon { background: #f0fff4; color: #38a169; }
    .kpi-amber  .ml-kpi-icon { background: #fffaf0; color: #dd6b20; }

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
    /* Período de alta: primera franja de la barra de filtros (atajos + desde / hasta) */
    /* Bloque del período: los atajos en una línea, debajo Desde y Hasta, y una línea punteada que lo
       separa de los demás filtros */
    .sm-periodos { flex: 1 1 100%; display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
    /* Desde / Hasta: el rótulo a la izquierda del campo, en la misma línea (no encima) */
    .sm-periodo-campo { flex-direction: row; align-items: center; gap: 8px; }
    .sm-periodo-campo .ml-filtro-label { min-width: 44px; }
    /* Filtro por diagnóstico: desplegable más ancho (nombres largos) */
    .sm-filtro-dx { min-width: 220px; max-width: 320px; }
    /* Tabla "Pacientes por diagnóstico": cada fila aplica el filtro; la elegida se resalta */
    .sm-dx-enlace { color: inherit; text-decoration: none; }
    .sm-dx-enlace:hover { color: var(--teal-dark, #087e83); text-decoration: underline; }
    .sm-dx-fila.is-elegido td { background: #e6f6f4; font-weight: 700; }
    .sm-dx-fila.is-elegido td:first-child { box-shadow: inset 4px 0 0 var(--teal, #2ab7a6); }
    .sm-dx-fila.is-elegido .sm-dx-enlace span { margin-left: 4px; opacity: .7; }
    .sm-periodos .ml-filtro-label { margin-right: 6px; }
    .sm-periodos .ej-periodo { height: 28px; padding: 0 12px; font-size: 12px; }
    /* Desde / Hasta: mismo alto que los desplegables (36px), con el ícono del calendario adentro */
    .sm-fecha { position: relative; width: 132px; }
    .sm-fecha input { width: 100%; padding-right: 30px; cursor: pointer; font-variant-numeric: tabular-nums; }
    .sm-fecha i { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 13px; pointer-events: none; }
    /* Línea punteada a todo el ancho: corta la fila y deja los demás filtros abajo */
    .sm-filtro-sep { flex: 1 1 100%; height: 0; border-top: 1px dashed #d5dce5; margin: 0; }
    .sm-periodo-campo .sm-fecha { width: 140px; }
    @media (max-width: 768px) {
        /* Celular: Desde y Hasta comparten el ancho */
        .sm-periodo-campo { flex: 1 1 calc(50% - 6px) !important; }
        .sm-periodo-campo .sm-fecha { width: 100%; }
    }
    .sm-activos { margin: -4px 0 14px; }
    /* Leyenda de estado del mapa: usa el filtro Estado de arriba (recarga con ese estado) */
    .sm-estado-btn { text-decoration: none; color: inherit; }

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
    /* Estado del padrón: tres gráficos del mismo ancho (uno debajo del otro en pantallas chicas) */
    .ml-stats-body.sm-estado-graficos { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
    @media (max-width: 1100px) { .ml-stats-body.sm-estado-graficos { grid-template-columns: 1fr; } }
    .sm-estado-nota { padding: 0 18px 14px; font-size: 11px; color: var(--text-muted); text-align: right; }
    .ml-stats-panel.is-collapsed .sm-estado-nota { display: none; }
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

    /* ── PERFIL: tabla paginada + visor de un gráfico a la vez ── */
    /* La tabla toma solo el ancho que necesita; los gráficos usan el resto */
    .ml-stats-body.perfil-col { grid-template-columns: auto minmax(0, 1fr); gap: 28px; align-items: start; }
    .sm-tabla-head {
        display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
        margin-bottom: 8px;
    }
    .sm-tabla-head .ml-chart-title { margin: 0; text-align: left; }
    /* ── Tablas compactas (diagnóstico y localidad): ancho fijo, primera columna angosta
          que pasa a dos o más líneas parejas, números centrados en columnas de 70px ── */
    .sm-tabla-compacta { table-layout: fixed; font-size: 12.5px; }
    /* Ocupan el espacio disponible sin pasarse de su ancho ideal (nunca aparece desplazamiento lateral):
       la columna del nombre se queda con lo que dejan las columnas numéricas de 70px */
    #tablaDiagnostico { width: 100%; max-width: 590px; } /* 240 + 5 × 70 (pacientes, %, riesgo alto, adultos, niños) */
    #tablaLocalidad   { width: 100%; max-width: 410px; } /* 200 + 3 × 70 */
    @media (max-width: 992px) { #tablaDiagnostico, #tablaLocalidad { max-width: none; } }
    .sm-tabla-compacta col.col-num { width: 70px; }
    @media (max-width: 420px) { .sm-tabla-compacta col.col-num { width: 58px; } }
    .sm-tabla-compacta thead th { font-size: 9.5px; padding: 8px; vertical-align: middle; line-height: 1.25; white-space: normal; }
    .sm-tabla-compacta tbody td,
    .sm-tabla-compacta tfoot td { padding: 7px 8px; }
    /* Valores y cabeceras centrados (menos la primera columna) */
    /* (.ml-stats-table.sm-tabla-compacta: gana a ".ml-stats-table thead th.num", que alinea a la derecha) */
    .ml-stats-table.sm-tabla-compacta th:not(:first-child),
    .ml-stats-table.sm-tabla-compacta td:not(:first-child) { text-align: center; padding-left: 2px; padding-right: 2px; }
    .sm-tabla-compacta tbody td:first-child,
    .sm-tabla-compacta tfoot td:first-child {
        font-size: 12px; line-height: 1.3; overflow-wrap: break-word; word-break: normal; hyphens: none;
        text-wrap: balance; /* reparte el texto en líneas de largo parecido */
    }
    .sm-pag-size { font-size: 11.5px; color: var(--text-muted); display: flex; align-items: center; gap: 6px; }
    .sm-pag-size select {
        border: 1px solid var(--border); border-radius: 6px; height: 28px; padding: 0 6px;
        font-size: 12px; color: var(--text-main); background: var(--white); outline: none;
    }
    .sm-pag-size select:focus { border-color: var(--teal); }
    .sm-paginador {
        display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
        margin-top: 10px; font-size: 11.5px; color: var(--text-muted);
    }
    .sm-paginador[hidden] { display: none; }
    .sm-pag-botones { display: flex; gap: 4px; flex-wrap: wrap; }
    .sm-pag-btn {
        min-width: 30px; height: 30px; padding: 0 8px;
        border: 1px solid var(--border); border-radius: 7px; background: var(--white);
        font-size: 12px; font-weight: 600; color: var(--text-main); cursor: pointer;
        transition: background .15s, border-color .15s;
    }
    .sm-pag-btn:hover:not(:disabled) { background: #f0f5f9; }
    .sm-pag-btn.is-active { background: var(--navy); border-color: var(--navy); color: #fff; }
    .sm-pag-btn:disabled { opacity: .4; cursor: default; }

    .sm-carrusel-nav { display: flex; align-items: center; gap: 6px; margin-bottom: 14px; }
    .sm-carrusel-tabs {
        flex: 1; display: flex; gap: 4px; padding: 4px;
        background: #f4f6f9; border: 0.5px solid var(--border); border-radius: 10px;
    }
    .sm-carrusel-tab {
        flex: 1; border: 0; border-radius: 7px; background: transparent; cursor: pointer;
        padding: 7px 6px; font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .3px;
        color: var(--text-muted); transition: background .15s, color .15s;
    }
    .sm-carrusel-tab:hover { background: #e9edf2; color: var(--text-main); }
    .sm-carrusel-tab.is-active { background: var(--navy); color: #fff; }
    .sm-carrusel-flecha {
        width: 32px; height: 32px; flex-shrink: 0;
        border: 1px solid var(--border); border-radius: 50%; background: var(--white);
        color: var(--text-muted); cursor: pointer; display: grid; place-items: center;
    }
    .sm-carrusel-flecha:hover { background: #f0f5f9; color: var(--text-main); }
    .sm-slide { display: none; }
    .sm-slide.is-active { display: block; }

    @media (max-width: 1200px) {
        .ml-stats-body.perfil-col { grid-template-columns: 1fr; }
    }
    @media (max-width: 992px) {
        .ml-stats-body { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .ml-panel-body { padding: 14px 12px; }
        .ml-stats-body { padding: 12px; }
        .ml-filtro-group { flex: 1 1 100%; }
        .ml-filtro-select { width: 100%; }
        .ml-kpi-card { flex: 1 1 100%; max-width: none; }
        .ml-chart-canvas { height: 280px; }
        .ml-tab { flex: 1 1 45%; font-size: 11.5px; padding: 10px 8px; }
    }
</style>

<!-- Leaflet (mapa) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<!-- Período, calendario y chips de filtros con el mismo diseño que EJESA y Electrodependientes (clases ej-*) -->
<link rel="stylesheet" href="/css/ejesa.css?v=<?= @filemtime(FCPATH . 'css/ejesa.css') ?: '1' ?>">
<style>
    /* ── MAPA (mismo diseño que el mapa de Bases) ── */
    .sm-mapa-wrap { padding: 18px 18px 0; }

    /* Lista de pacientes a la izquierda, mapa a la derecha */
    .sm-view-grid {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 15px;
        align-items: start;
    }

    /* Leyendas */
    .sm-legend-group { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: center; margin-bottom: 10px; }
    .sm-legend-item  { display: flex; align-items: center; gap: 6px; font-size: 11px; }
    .sm-legend-color { width: 12px; height: 12px; border-radius: 3px; }

    /* Leyenda de riesgo como filtro */
    .sm-legend-btn {
        font: inherit; font-size: 11px; font-weight: 600; color: var(--text-main);
        background: transparent; border: 1px solid transparent; border-radius: 999px;
        padding: 3px 9px; cursor: pointer;
        transition: background .15s, border-color .15s, opacity .15s;
    }
    .sm-legend-btn:hover { background: #f0f5f9; border-color: #d0d7e0; }
    .sm-legend-btn.is-active { background: #eefaf8; border-color: var(--teal); }
    .sm-legend-group.has-filter .sm-legend-btn:not(.is-active) { opacity: .45; }
    .sm-legend-btn:focus-visible { outline: 2px solid var(--teal); outline-offset: 2px; }

    /* Búsqueda de pacientes por nombre y por DNI */
    .sm-busquedas { display: grid; grid-template-columns: 1fr; gap: 8px; margin-bottom: 6px; }
    .sm-busqueda {
        position: relative; display: flex; align-items: center; min-width: 0;
    }
    .sm-busqueda > .fa-search,
    .sm-busqueda > .fa-id-card {
        position: absolute; left: 12px; color: var(--text-muted); font-size: 13px; pointer-events: none;
    }
    .sm-busqueda input {
        width: 100%; height: 38px;
        padding: 0 36px 0 34px;
        border: 1px solid #d0d7e0; border-radius: 10px;
        font-size: 13px; color: var(--text-main); background: #fff;
        outline: none; transition: border-color .15s, box-shadow .15s;
    }
    .sm-busqueda input:focus { border-color: var(--teal); box-shadow: 0 0 0 3px rgba(42, 183, 166, 0.15); }
    .sm-busqueda input::-webkit-search-cancel-button { display: none; }
    .sm-busqueda button {
        position: absolute; right: 6px;
        width: 26px; height: 26px; border: 0; border-radius: 50%;
        background: #eef0f3; color: var(--text-muted); cursor: pointer;
        display: grid; place-items: center; font-size: 11px;
    }
    .sm-busqueda button:hover { background: #e2e6ec; color: var(--text-main); }
    .sm-busqueda-info { font-size: 11px; color: var(--text-muted); margin: 0 2px 8px; min-height: 14px; }
    .sm-paciente-nombre mark,
    .sm-paciente-dni mark { background: #fff3bf; color: inherit; padding: 0 1px; border-radius: 2px; }
    .sm-paciente-dni { font-size: 12px; color: var(--text-muted); font-variant-numeric: tabular-nums; }
    .sm-paciente-dni i { font-size: 11px; margin-right: 2px; }

    /* Lista de pacientes */
    .sm-list-container {
        display: flex; flex-direction: column; gap: 10px;
        max-height: 800px; overflow-y: auto; padding-right: 5px;
    }
    .sm-paciente-item {
        background: #f9f9f9; border: 1px solid var(--border);
        border-radius: 8px; padding: 12px;
        display: flex; flex-direction: column; gap: 4px;
        cursor: pointer; transition: background 0.15s, border-color 0.15s;
    }
    .sm-paciente-item:hover     { background: #f0f5f9; }
    .sm-paciente-item.is-active { border-color: var(--teal); background: #eefaf8; }
    .sm-paciente-nombre { font-weight: 700; color: var(--text-main); font-size: 14px; }
    .sm-paciente-info   { font-size: 12px; color: var(--text-muted); }
    .sm-paciente-tags   { display: flex; gap: 6px; margin-top: 4px; flex-wrap: wrap; }
    .sm-paciente-tag    { font-size: 10px; padding: 2px 6px; border-radius: 4px; font-weight: 600; background: #e0e0e0; }
    /* Pacientes sin coordenadas (aparecen con el filtro S/D): no se ubican en el mapa */
    .sm-paciente-item.is-sin-geo { cursor: default; border-style: dashed; }
    .sm-paciente-item.is-sin-geo:hover { background: #f9f9f9; }
    .sm-paciente-tag.sm-tag-sin-geo { background: #708090; color: #fff; }
    /* Botón "Equipo" de la tarjeta y su detalle */
    .sm-btn-equipo {
        align-self: flex-start; display: inline-flex; align-items: center; gap: 6px; margin-top: 6px;
        padding: 5px 10px; border-radius: 7px; border: 1px solid #1a2b45; background: #fff; color: #1a2b45;
        font-family: inherit; font-size: 11.5px; font-weight: 700; cursor: pointer; transition: background .15s, color .15s;
    }
    .sm-btn-equipo:hover:not(:disabled), .sm-btn-equipo[aria-expanded="true"] { background: #1a2b45; color: #fff; }
    .sm-btn-equipo:disabled { border-color: #d0d7e0; background: #f1f3f6; color: #9aa5b5; cursor: not-allowed; }
    .sm-btn-equipo-flecha { font-size: 9px; transition: transform .15s; }
    .sm-btn-equipo[aria-expanded="true"] .sm-btn-equipo-flecha { transform: rotate(180deg); }
    .sm-equipos { margin-top: 6px; padding: 8px 10px; border-radius: 8px; background: #fff; border: 1px solid #e2e8f0; cursor: default; }
    .sm-equipo { padding: 3px 0 3px 8px; border-left: 3px solid #cfe0f3; font-size: 12px; line-height: 1.45; color: var(--text-main); }
    .sm-equipo + .sm-equipo { margin-top: 6px; }
    .sm-equipo strong { color: #13304d; }
    .sm-equipo small { display: block; color: var(--text-muted); font-size: 11px; }
    /* Leyenda como filtro: riesgo y estado con cantidades (como el mapa del listado de electrodependientes) */
    .sm-leyenda-filtros { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 14px; margin-bottom: 12px; }
    .sm-leyenda-sep { width: 1px; height: 22px; background: var(--border); }
    @media (max-width: 768px) { .sm-leyenda-sep { display: none; } }
    .sm-legend-filtro { justify-content: flex-start; gap: 6px; margin-bottom: 0; }
    .sm-legend-rotulo { font-size: 11px; font-weight: 700; color: var(--text-main); margin-right: 2px; }
    .sm-legend-filtro .sm-legend-btn { border-color: var(--border); background: #fff; }
    .sm-legend-btn small { color: var(--text-muted); font-weight: 600; }
    .sm-legend-btn:disabled { opacity: .35; cursor: default; }
    .sm-legend-btn[aria-pressed="true"] { background: #eefaf8; border-color: var(--teal); box-shadow: inset 0 0 0 1px var(--teal); }
    .sm-legend-filtro.has-filter .sm-legend-btn[aria-pressed="false"] { opacity: .45; }
    .sm-legend-filtro.has-filter .sm-legend-btn[aria-pressed="true"] { opacity: 1; }
    .sm-ver-todos { border: 0; background: none; font: inherit; font-size: 11px; font-weight: 700; color: var(--teal); cursor: pointer; text-decoration: underline; padding: 3px 4px; }
    /* Tarjeta: mismos datos que la ficha del pin */
    .sm-paciente-datos { font-size: 12px; color: var(--text-main); border-collapse: collapse; margin-top: 2px; }
    .sm-paciente-datos td { padding: 1px 4px 1px 0; vertical-align: top; }
    .sm-paciente-datos td:first-child { color: var(--text-muted); white-space: nowrap; padding-right: 10px; }
    .sm-paciente-item.is-baja { opacity: .8; }
    .sm-paciente-tag.sm-tag-baja { background: #4a5568; color: #fff; }
    .sm-paciente-tag.sm-tag-desactivado { background: #a0aec0; color: #fff; }
    .sm-paciente-acciones { display: flex; flex-wrap: wrap; gap: 6px; align-items: flex-start; }
    .sm-paciente-acciones .sm-equipos { flex-basis: 100%; margin-top: 0; }
    .sm-list-vacia      { padding: 30px 12px; text-align: center; color: var(--text-muted); font-size: 13px; font-style: italic; }

    /* Panel del mapa */
    .sm-map-panel { background: var(--white); border: 0.5px solid var(--border); border-radius: 12px; }
    .sm-map-panel.is-collapsed .sm-map-header { border-radius: 12px; border-bottom: none; }
    .sm-map-header {
        padding: 10px 16px;
        font-size: 12px; font-weight: 700; color: var(--text-muted);
        display: flex; align-items: center; justify-content: space-between; gap: 8px;
        background: #f4f6f9;
        border-bottom: 0.5px solid var(--border);
        border-radius: 12px 12px 0 0;
    }
    .sm-map-header i { color: var(--teal); }
    .sm-map-wrap { height: 800px; border-radius: 0 0 10px 10px; overflow: hidden; }
    .sm-map-wrap.is-hidden { display: none; }
    #mapa-electro { width: 100%; height: 100%; z-index: 1; }
    #mapa-electro .leaflet-tile-pane { filter: grayscale(100%); }
    .sm-map-nota { margin-top: 8px; font-size: 11px; color: var(--text-muted); text-align: right; }
    .leaflet-popup-content strong { color: #13304d; font-size: 13px; }
    .leaflet-popup-content table  { font-size: 12px; margin-top: 4px; }
    .leaflet-popup-content td     { padding: 1px 4px; vertical-align: top; }
    /* Equipos dentro del popup del mapa */
    .sm-pop-equipos { margin-top: 8px; padding-top: 8px; border-top: 1px solid #e2e8f0; max-height: 170px; overflow-y: auto; }
    .sm-pop-equipos-tit { font-size: 10.5px; font-weight: 700; letter-spacing: .6px; text-transform: uppercase; color: #1a2b45; margin-bottom: 5px; }
    .sm-pop-equipos-tit i { margin-right: 3px; }
    .sm-pop-equipos.sin { font-size: 12px; color: #9aa5b5; font-weight: 600; }
    .leaflet-popup-content .sm-equipo strong { font-size: 12px; }
    .ml-stats-body.dos-col { grid-template-columns: auto minmax(0, 1fr); gap: 28px; align-items: start; }
    .ml-stats-panel.is-collapsed .ml-stats-content { display: none; }
    @media (max-width: 992px) { .ml-stats-body.dos-col { grid-template-columns: 1fr; } }
    @media (max-width: 992px) {
        .sm-view-grid { grid-template-columns: 1fr; }
        .sm-list-container { max-height: 320px; }
    }
    @media (max-width: 600px) { .sm-map-wrap { height: 420px; } .sm-mapa-wrap { padding: 12px 12px 0; } }
</style>

<?php
    $fmt = function ($n) { return number_format((int) $n, 0, ',', '.'); };
    $pct = function ($parte, $total) { return $total > 0 ? number_format($parte * 100 / $total, 1, ',', '.') . '%' : '0%'; };

    // Link de Excel con los filtros que acepta ElectrodependienteController. Estado y período van
    // siempre (vacíos = todos / todo el padrón): sin ellos el Excel usaría "activo" y el año en curso.
    $q = http_build_query(array_filter([
        'efector'       => $filtro_efector,
        'localidad'     => $filtro_localidad,
        'tipo'          => $filtro_tipo,
        'factor_riesgo' => $filtro_factor,
        'diagnostico'   => $filtro_diagnostico,
    ], 'strlen') + [
        'estado'        => $filtro_estado === 'todos' ? '' : $filtro_estado,
        'desde'         => $filtro_desde,
        'hasta'         => $filtro_hasta,
    ]);
    $urlExcel = base_url(route_to('electrodependiente_export')) . '?' . $q;

    // Filtros vigentes de este panel (para los chips y los enlaces que cambian un solo filtro)
    $urlPanel = base_url(route_to('saludmental_views'));
    $filtrosPanel = array_filter([
        'efector'       => $filtro_efector,
        'localidad'     => $filtro_localidad,
        'tipo'          => $filtro_tipo,
        'factor_riesgo' => $filtro_factor,
        'diagnostico'   => $filtro_diagnostico,
    ], 'strlen') + ['estado' => $filtro_estado, 'desde' => $filtro_desde, 'hasta' => $filtro_hasta, 'tab' => $tab];
    $conFiltro = static function (array $cambios) use ($filtrosPanel, $urlPanel) {
        $q = array_filter($cambios + $filtrosPanel, static fn ($v) => $v !== null);

        return $urlPanel . '?' . http_build_query($q);
    };

    // Período de alta: año en curso por defecto y atajos (igual que el listado de electrodependientes)
    $anio = (int) date('Y');
    $periodos = [
        'Este año'         => [$anio . '-01-01', $anio . '-12-31'],
        'Año anterior'     => [($anio - 1) . '-01-01', ($anio - 1) . '-12-31'],
        'Últimos 12 meses' => [date('Y-m-d', strtotime('-12 months +1 day')), date('Y-m-d')],
        'Todo el padrón'   => ['', ''],
    ];
    $esPeriodoDefecto = $filtro_desde === $periodos['Este año'][0] && $filtro_hasta === $periodos['Este año'][1];
    $fechaTxt = static fn ($iso) => $iso ? date('d/m/Y', strtotime($iso)) : '';

    // Chips de "Filtros aplicados": [texto, enlace para quitarlo]. Quitar estado = todos; quitar período = todo el padrón.
    $nombreDe = static function (array $lista, $id, string $campoId) {
        foreach ($lista as $x) {
            if ((string) $x[$campoId] === (string) $id) return $x['nombre'];
        }

        return '#' . $id;
    };
    $textoEstado = ['activo' => 'Activos', 'desactivado' => 'Dados de baja', 'fallecido' => 'Fallecidos'];
    $chips = [];
    if ($filtro_desde !== '' || $filtro_hasta !== '') {
        $chips[] = ['Alta: ' . ($filtro_desde !== '' && $filtro_hasta !== '' ? $fechaTxt($filtro_desde) . ' al ' . $fechaTxt($filtro_hasta)
            : ($filtro_desde !== '' ? 'desde el ' . $fechaTxt($filtro_desde) : 'hasta el ' . $fechaTxt($filtro_hasta))), $conFiltro(['desde' => '', 'hasta' => ''])];
    }
    if ($filtro_estado !== 'todos') $chips[] = ['Estado: ' . $textoEstado[$filtro_estado], $conFiltro(['estado' => 'todos'])];
    if ($filtro_efector !== '')     $chips[] = ['Hospital: ' . $nombreDe($efectores, $filtro_efector, 'efector_id'), $conFiltro(['efector' => null])];
    if ($filtro_localidad !== '')   $chips[] = ['Localidad: ' . $nombreDe($localidades, $filtro_localidad, 'localidad_id'), $conFiltro(['localidad' => null])];
    if ($filtro_tipo !== '')        $chips[] = ['Tipo: ' . ($filtro_tipo === 'ADULTO' ? 'Adulto' : 'Niño'), $conFiltro(['tipo' => null])];
    if ($filtro_factor !== '')      $chips[] = ['Riesgo: ' . $filtro_factor, $conFiltro(['factor_riesgo' => null])];
    // Diagnóstico: nombre del elegido ("Sin diagnóstico" = sin diagnóstico cargado)
    $nombreDiagnostico = $filtro_diagnostico === 'SIN' ? 'Sin diagnóstico'
        : ($filtro_diagnostico !== '' ? $nombreDe($diagnosticosOpciones, $filtro_diagnostico, 'id') : '');
    if ($filtro_diagnostico !== '') $chips[] = ['Diagnóstico: ' . $nombreDiagnostico, $conFiltro(['diagnostico' => null])];
    // Enlace de cada diagnóstico (tabla y gráfico): aplica ese filtro; si ya está elegido, lo quita
    $urlDiagnostico = static function ($id) use ($conFiltro, $filtro_diagnostico) {
        $valor = ($id === null || $id === '') ? 'SIN' : (string) $id;

        return $conFiltro(['diagnostico' => $valor === $filtro_diagnostico ? null : $valor, 'tab' => 'perfil']);
    };
    $diagnosticoElegido = static fn ($id) => $filtro_diagnostico !== '' && (($id === null || $id === '') ? 'SIN' : (string) $id) === $filtro_diagnostico;

    $coloresRiesgo = ['ALTO' => '#D96C6C', 'MEDIANO' => '#F2A272', 'BAJO' => '#5BB8A6', 'S/D' => '#708090']; // danger / warning / success / slate (public/js/dashboard-colors.js)

    $headerStats = function ($titulo) {
        return '<div class="ml-stats-header">
                    <span><i class="fas fa-chart-pie"></i> ' . esc($titulo) . '</span>
                    <button type="button" class="bl-btn ghost sm" data-stats-toggle title="Mostrar/ocultar estadísticas">
                        <i class="fas fa-eye-slash"></i> <span>Ocultar estadísticas</span>
                    </button>
                </div>';
    };

    $alto = function ($cantidad) { return max(330, $cantidad * 26 + 40); };
    $sinGeo = $kpi['pacientes'] - $kpi['geo_validos'];
?>

<!-- BREADCRUMB -->
<div class="ml-breadcrumb">
    <a href="<?= base_url(route_to('home')); ?>" class="fas fa-home"></a>
    <a href="<?= base_url(route_to('inicio_views')); ?>">Inicio</a> ›
    <strong>Salud mental — Electrodependientes</strong>
</div>

<!-- PANEL PRINCIPAL -->
<div class="ml-panel">
    <div class="ml-panel-header">
        <span class="ml-panel-title">
            <i class="fas fa-plug"></i> SALUD MENTAL · ELECTRODEPENDIENTES
        </span>
    </div>

    <div class="ml-panel-body">

        <!-- ── TOOLBAR ── -->
        <div class="ml-toolbar">
            <a href="<?= base_url(route_to('inicio_views')); ?>" class="bl-btn ghost">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
            <a href="<?= $urlExcel ?>" class="bl-btn green">
                <i class="fas fa-file-excel"></i> Descargar Excel
            </a>
        </div>

        <!-- ── FILTROS ── -->
        <form method="GET" action="<?= base_url(route_to('saludmental_views')); ?>" id="searchForm">
            <input type="hidden" name="tab" id="inputTab" value="<?= esc($tab) ?>">
            <!-- Una sola barra: los atajos del período de alta (año en curso por defecto), debajo Desde y
                 Hasta (con el rótulo a la izquierda del campo), la línea punteada y los demás filtros -->
            <div class="ml-filtro-bar">
                <div class="ej-periodos sm-periodos">
                    <span class="ml-filtro-label">Período de alta</span>
                    <?php foreach ($periodos as $nombre => [$d, $h]): ?>
                        <button type="button" class="ej-periodo <?= $filtro_desde === $d && $filtro_hasta === $h ? 'is-active' : '' ?>"
                                data-desde="<?= $d ?>" data-hasta="<?= $h ?>"><?= esc($nombre) ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="ml-filtro-group sm-periodo-campo">
                    <label class="ml-filtro-label" for="sm-desde">Desde</label>
                    <div class="sm-fecha">
                        <input type="text" id="sm-desde" class="ml-filtro-select" value="<?= esc($fechaTxt($filtro_desde)) ?>" placeholder="dd/mm/aaaa" autocomplete="off" inputmode="numeric">
                        <i class="far fa-calendar-alt" aria-hidden="true"></i>
                    </div>
                    <input type="hidden" name="desde" value="<?= esc($filtro_desde) ?>">
                </div>
                <div class="ml-filtro-group sm-periodo-campo">
                    <label class="ml-filtro-label" for="sm-hasta">Hasta</label>
                    <div class="sm-fecha">
                        <input type="text" id="sm-hasta" class="ml-filtro-select" value="<?= esc($fechaTxt($filtro_hasta)) ?>" placeholder="dd/mm/aaaa" autocomplete="off" inputmode="numeric">
                        <i class="far fa-calendar-alt" aria-hidden="true"></i>
                    </div>
                    <input type="hidden" name="hasta" value="<?= esc($filtro_hasta) ?>">
                </div>
                <span class="sm-filtro-sep" aria-hidden="true"></span>
                <div class="ml-filtro-group">
                    <span class="ml-filtro-label">Hospital</span>
                    <select name="efector" class="ml-filtro-select">
                        <option value="">Todos</option>
                        <?php foreach ($efectores as $e): ?>
                            <option value="<?= esc($e['efector_id']) ?>" <?= $filtro_efector == $e['efector_id'] ? 'selected' : '' ?>><?= esc($e['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="ml-filtro-group">
                    <span class="ml-filtro-label">Localidad</span>
                    <select name="localidad" class="ml-filtro-select">
                        <option value="">Todas</option>
                        <?php foreach ($localidades as $l): ?>
                            <option value="<?= esc($l['localidad_id']) ?>" <?= $filtro_localidad == $l['localidad_id'] ? 'selected' : '' ?>><?= esc($l['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="ml-filtro-group">
                    <span class="ml-filtro-label">Tipo</span>
                    <select name="tipo" class="ml-filtro-select">
                        <option value="">Todos</option>
                        <?php foreach (['ADULTO' => 'Adulto', 'NIÑO' => 'Niño'] as $v => $t): ?>
                            <option value="<?= esc($v) ?>" <?= $filtro_tipo == $v ? 'selected' : '' ?>><?= $t ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="ml-filtro-group">
                    <span class="ml-filtro-label">Factor de riesgo</span>
                    <select name="factor_riesgo" class="ml-filtro-select">
                        <option value="">Todos</option>
                        <?php foreach (['ALTO', 'MEDIANO', 'BAJO'] as $r): ?>
                            <option value="<?= $r ?>" <?= $filtro_factor == $r ? 'selected' : '' ?>><?= ucfirst(strtolower($r)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- Diagnóstico: principal o cualquiera de los del paciente; ordenados por cantidad de pacientes -->
                <div class="ml-filtro-group">
                    <span class="ml-filtro-label">Diagnóstico</span>
                    <select name="diagnostico" class="ml-filtro-select sm-filtro-dx" title="Pacientes que tienen ese diagnóstico (principal o secundario)" data-buscador="Buscar diagnóstico…">
                        <option value="">Todos</option>
                        <option value="SIN" <?= $filtro_diagnostico === 'SIN' ? 'selected' : '' ?>>Sin diagnóstico</option>
                        <?php foreach ($diagnosticosOpciones as $o): ?>
                            <option value="<?= (int) $o['id'] ?>" <?= $filtro_diagnostico === (string) $o['id'] ? 'selected' : '' ?>><?= esc($o['nombre']) ?> (<?= (int) $o['pacientes'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="ml-filtro-group">
                    <span class="ml-filtro-label">Estado</span>
                    <select name="estado" class="ml-filtro-select">
                        <?php foreach (['activo' => 'Activos', 'desactivado' => 'Dados de baja', 'fallecido' => 'Fallecidos', 'todos' => 'Todos'] as $v => $t): ?>
                            <option value="<?= $v ?>" <?= $filtro_estado === $v ? 'selected' : '' ?>><?= $t ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="ml-filtro-group">
                    <span class="ml-filtro-label">&nbsp;</span>
                    <div style="display:flex; gap:6px;">
                        <button type="submit" class="bl-btn teal" style="height:36px; padding:0 16px;" title="Filtrar">
                            <i class="fas fa-filter"></i>
                        </button>
                        <a href="<?= base_url(route_to('saludmental_views')) . '?tab=' . esc($tab, 'url'); ?>" class="bl-btn ghost" id="btnLimpiar"
                           style="height:36px; padding:0 14px;" title="Limpiar filtros">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>

        <!-- ── FILTROS APLICADOS: cada chip se quita con su × ── -->
        <?php if ($chips): ?>
            <div class="ej-activos sm-activos" aria-label="Filtros aplicados">
                <span><i class="fas fa-filter"></i> Filtros aplicados:</span>
                <?php foreach ($chips as [$texto, $urlQuitar]): ?>
                    <a class="ej-activo" href="<?= esc($urlQuitar, 'attr') ?>" title="Quitar este filtro"><?= esc($texto) ?> <span><i class="fas fa-times"></i></span></a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- ── PESTAÑAS ── -->
        <div class="ml-tabs" role="tablist">
            <button type="button" class="ml-tab <?= $tab === 'perfil' ? 'is-active' : '' ?>" data-tab="perfil" role="tab">
                <i class="fas fa-user-injured"></i> Perfil de pacientes
            </button>
            <button type="button" class="ml-tab <?= $tab === 'mapa' ? 'is-active' : '' ?>" data-tab="mapa" role="tab">
                <i class="fas fa-map-marked-alt"></i> Territorio y mapa
            </button>
            <!-- EJESA tiene su propio panel (sub-pestañas y filtros de período propios) -->
            <a href="<?= base_url(route_to('ejesa_views')); ?>" class="ml-tab" style="text-decoration:none;" title="Cortes programados, afectados y auditoría de EJESA">
                <i class="fas fa-bolt"></i> EJESA · Cortes
            </a>
        </div>

        <!-- ══════════════ PERFIL DE PACIENTES ══════════════ -->
        <div class="ml-tab-pane <?= $tab === 'perfil' ? 'is-active' : '' ?>" data-pane="perfil">
            <!-- Una sola fila; activos, bajas y fallecidos por separado (un fallecido cuenta solo como fallecido) -->
            <div class="ml-kpi-cards ml-kpi-una-fila">
                <div class="ml-kpi-card kpi-amber">
                    <div class="ml-kpi-icon"><i class="fas fa-user-slash"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Bajas</div>
                        <div class="ml-kpi-value"><?= $fmt($kpi['bajas']) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-navy">
                    <div class="ml-kpi-icon"><i class="fas fa-cross"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Fallecidos</div>
                        <div class="ml-kpi-value"><?= $fmt($kpi['fallecidos']) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-blue">
                    <div class="ml-kpi-icon"><i class="fas fa-child"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Adultos / niños</div>
                        <div class="ml-kpi-value"><?= $fmt($kpi['adultos']) ?> / <?= $fmt($kpi['ninos']) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-red">
                    <div class="ml-kpi-icon"><i class="fas fa-exclamation-triangle"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Riesgo alto</div>
                        <div class="ml-kpi-value"><?= $fmt($kpi['riesgo_alto']) ?> <small style="font-size:13px; color:#718096;">(<?= $pct($kpi['riesgo_alto'], $kpi['pacientes']) ?>)</small></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-teal">
                    <div class="ml-kpi-icon"><i class="fas fa-id-card"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Con CUD</div>
                        <div class="ml-kpi-value"><?= $fmt($kpi['con_cud']) ?> <small style="font-size:13px; color:#718096;">(<?= $pct($kpi['con_cud'], $kpi['pacientes']) ?>)</small></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-green">
                    <div class="ml-kpi-icon"><i class="fas fa-users"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Activos</div>
                        <div class="ml-kpi-value"><?= $fmt($kpi['activos']) ?></div>
                    </div>
                </div>
            </div>

            <div class="ml-panel ml-stats-panel" data-stats-panel>
                <?= $headerStats('ESTADÍSTICAS DE PACIENTES') ?>
                <div class="ml-stats-body perfil-col">
                    <!-- Tabla completa, paginada de a 10 o 15 filas -->
                    <div class="ml-stats-table-wrap">
                        <div class="sm-tabla-head">
                            <div class="ml-chart-title">Pacientes por diagnóstico</div>
                            <?php if (count($porDiagnostico) > 10): ?>
                                <label class="sm-pag-size">
                                    Mostrar
                                    <select id="diagPorPagina" aria-label="Filas por página">
                                        <option value="10">10</option>
                                        <option value="15">15</option>
                                    </select>
                                    por página
                                </label>
                            <?php endif; ?>
                        </div>
                        <table class="ml-stats-table sm-tabla-compacta" id="tablaDiagnostico">
                            <colgroup><col class="col-nombre"><col class="col-num"><col class="col-num"><col class="col-num"><col class="col-num"><col class="col-num"></colgroup>
                            <thead>
                                <tr><th>Diagnóstico</th><th class="num">Pacientes</th><th class="num">%</th><th class="num">Riesgo<br>alto</th><th class="num">Adultos</th><th class="num">Niños</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($porDiagnostico)): ?>
                                    <tr><td colspan="6" class="ml-stats-vacio">Sin pacientes por diagnóstico para los filtros elegidos</td></tr>
                                <?php endif; ?>
                                <?php
                                // La tabla no se filtra por diagnóstico (muestra todos): totales y % salen de sus filas
                                $totalDx = array_sum(array_column($porDiagnostico, 'pacientes'));
                                foreach ($porDiagnostico as $f):
                                    $elegido = $diagnosticoElegido($f['id']);
                                ?>
                                <tr class="sm-dx-fila <?= $elegido ? 'is-elegido' : '' ?>">
                                    <td><a class="sm-dx-enlace" href="<?= esc($urlDiagnostico($f['id']), 'attr') ?>"
                                           title="<?= $elegido ? 'Quitar el filtro de diagnóstico' : 'Ver solo los pacientes con este diagnóstico' ?>"><?= esc($f['diagnostico']) ?><?= $elegido ? ' <span aria-hidden="true">×</span>' : '' ?></a></td>
                                    <td class="num"><?= $fmt($f['pacientes']) ?></td>
                                    <td class="num"><?= $pct($f['pacientes'], $totalDx) ?></td>
                                    <td class="num"><?= $fmt($f['alto']) ?></td>
                                    <td class="num"><?= $fmt($f['adultos']) ?></td>
                                    <td class="num"><?= $fmt($f['ninos']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <?php if (!empty($porDiagnostico)): ?>
                            <tfoot>
                                <tr>
                                    <td>Total</td>
                                    <td class="num"><?= $fmt($totalDx) ?></td>
                                    <td class="num">100%</td>
                                    <td class="num"><?= $fmt(array_sum(array_column($porDiagnostico, 'alto'))) ?></td>
                                    <td class="num"><?= $fmt(array_sum(array_column($porDiagnostico, 'adultos'))) ?></td>
                                    <td class="num"><?= $fmt(array_sum(array_column($porDiagnostico, 'ninos'))) ?></td>
                                </tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                        <div class="sm-paginador" id="diagPaginador" hidden>
                            <span id="diagPagInfo"></span>
                            <div class="sm-pag-botones" id="diagPagBotones"></div>
                        </div>
                    </div>

                    <!-- Gráficos de a uno: pestañas y flechas para pasar de uno a otro -->
                    <div class="ml-chart-box" id="carruselPerfil">
                        <div class="sm-carrusel-nav">
                            <button type="button" class="sm-carrusel-flecha" data-carrusel="-1" title="Gráfico anterior" aria-label="Gráfico anterior">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <div class="sm-carrusel-tabs" role="tablist">
                                <button type="button" class="sm-carrusel-tab is-active" data-slide="diagnostico" role="tab">Principales diagnósticos</button>
                                <button type="button" class="sm-carrusel-tab" data-slide="riesgo" role="tab">Factor de riesgo</button>
                                <button type="button" class="sm-carrusel-tab" data-slide="tipo" role="tab">Riesgo por tipo</button>
                            </div>
                            <button type="button" class="sm-carrusel-flecha" data-carrusel="1" title="Gráfico siguiente" aria-label="Gráfico siguiente">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>

                        <div class="sm-slide is-active" data-slide="diagnostico">
                            <div class="ml-chart-title">Principales diagnósticos</div>
                            <div class="ml-chart-canvas" style="height:<?= max(360, min(10, count($porDiagnostico)) * 40 + 40) ?>px;"><canvas id="chartDiagnostico"></canvas></div>
                        </div>
                        <div class="sm-slide" data-slide="riesgo">
                            <div class="ml-chart-title">Factor de riesgo</div>
                            <div class="ml-chart-canvas" style="height:360px;"><canvas id="chartRiesgo"></canvas></div>
                        </div>
                        <div class="sm-slide" data-slide="tipo">
                            <div class="ml-chart-title">Riesgo según tipo de paciente</div>
                            <div class="ml-chart-canvas" style="height:300px;"><canvas id="chartRiesgoTipo"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estado del padrón: activos, dados de baja y fallecidos; por tipo y por riesgo.
                 Todo el padrón (respeta hospital, localidad, tipo y riesgo, pero no el filtro de estado) -->
            <div class="ml-panel ml-stats-panel" data-stats-panel>
                <?= $headerStats('ESTADO DEL PADRÓN') ?>
                <div class="ml-stats-body sm-estado-graficos">
                    <div class="ml-chart-box">
                        <div class="ml-chart-title">Pacientes por estado</div>
                        <div class="ml-chart-canvas" style="height:300px;"><canvas id="chartEstado"></canvas></div>
                    </div>
                    <div class="ml-chart-box">
                        <div class="ml-chart-title">Estado por tipo de paciente</div>
                        <div class="ml-chart-canvas" style="height:300px;"><canvas id="chartEstadoTipo"></canvas></div>
                    </div>
                    <div class="ml-chart-box">
                        <div class="ml-chart-title">Riesgo según estado</div>
                        <div class="ml-chart-canvas" style="height:300px;"><canvas id="chartEstadoRiesgo"></canvas></div>
                    </div>
                </div>
                <div class="sm-estado-nota">Incluye a todo el padrón: no depende del filtro "Estado". Un fallecido cuenta solo como fallecido.</div>
            </div>
        </div>

        <!-- ══════════════ TERRITORIO Y MAPA ══════════════ -->
        <div class="ml-tab-pane <?= $tab === 'mapa' ? 'is-active' : '' ?>" data-pane="mapa">
            <div class="ml-kpi-cards">
                <div class="ml-kpi-card kpi-teal">
                    <div class="ml-kpi-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">En el mapa</div>
                        <div class="ml-kpi-value"><?= $fmt($kpi['geo_validos']) ?> <small style="font-size:13px; color:#718096;">(<?= $pct($kpi['geo_validos'], $kpi['pacientes']) ?>)</small></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-red">
                    <div class="ml-kpi-icon"><i class="fas fa-map-signs"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Sin coordenadas</div>
                        <div class="ml-kpi-value"><?= $fmt($sinGeo) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-blue">
                    <div class="ml-kpi-icon"><i class="fas fa-hospital"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Hospitales</div>
                        <div class="ml-kpi-value"><?= $fmt($kpi['hospitales']) ?></div>
                    </div>
                </div>
                <div class="ml-kpi-card kpi-purple">
                    <div class="ml-kpi-icon"><i class="fas fa-city"></i></div>
                    <div class="ml-kpi-content">
                        <div class="ml-kpi-label">Localidades</div>
                        <div class="ml-kpi-value"><?= $fmt($kpi['localidades']) ?></div>
                    </div>
                </div>
            </div>

            <div class="ml-panel ml-stats-panel" data-stats-panel>
                <?= $headerStats('DISTRIBUCIÓN TERRITORIAL') ?>
                <div class="ml-stats-content">
                    <div class="sm-mapa-wrap">
                        <!-- Leyenda como filtro (igual que el mapa del listado de electrodependientes): sin nada
                             elegido se ven todos; dentro de un grupo vale cualquiera de los elegidos y entre
                             grupos tienen que cumplirse los dos. "S/D" = los que no están en el mapa (sin
                             coordenadas o sin riesgo); S/D + ALTO = todos los ALTO (en el mapa y sin coordenadas). -->
                        <div class="sm-leyenda-filtros" id="filtroLeyenda">
                            <div class="sm-legend-group sm-legend-filtro" id="filtroRiesgo" data-grupo="riesgo">
                                <span class="sm-legend-rotulo">Riesgo:</span>
                                <?php foreach ($coloresRiesgo as $r => $c): ?>
                                    <button type="button" class="sm-legend-item sm-legend-btn" data-riesgo="<?= esc($r, 'attr') ?>" aria-pressed="false"
                                            title="<?= $r === 'S/D' ? 'Pacientes que no están en el mapa (sin coordenadas o sin riesgo cargado). Con un nivel elegido: agrega los de ese nivel sin coordenadas (ALTO + S/D = todos los ALTO)' : 'Ver solo riesgo ' . esc($r, 'attr') . ' (se puede combinar)' ?>">
                                        <span class="sm-legend-color" style="background:<?= $c ?>;"></span>
                                        <?= esc($r) ?> <small>0</small>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                            <!-- Estado: es el mismo filtro "Estado" de arriba. Cada botón recarga el panel con ese
                                 estado (en la pestaña del mapa); el marcado lo quita (todos). Las cantidades
                                 son de todo el padrón con los demás filtros, como las tarjetas. -->
                            <div class="sm-legend-group sm-legend-filtro <?= $filtro_estado !== 'todos' ? 'has-filter' : '' ?>" id="filtroEstado" data-grupo="estado">
                                <span class="sm-legend-rotulo">Estado:</span>
                                <?php foreach ([
                                    'activo'      => ['Activos',      'fa-user-check', '#2f855a', $kpi['activos'] ?? 0],
                                    'fallecido'   => ['Fallecidos',   'fa-cross',      '#4a5568', $kpi['fallecidos'] ?? 0],
                                    'desactivado' => ['Desactivados', 'fa-user-slash', '#718096', $kpi['bajas'] ?? 0],
                                ] as $valorEstado => [$txtEstado, $icono, $color, $cant]):
                                    $marcado = $filtro_estado === $valorEstado; ?>
                                    <a class="sm-legend-item sm-legend-btn sm-estado-btn" aria-pressed="<?= $marcado ? 'true' : 'false' ?>"
                                       href="<?= esc($conFiltro(['estado' => $marcado ? 'todos' : $valorEstado, 'tab' => 'mapa']), 'attr') ?>"
                                       title="<?= $marcado ? 'Quitar el filtro de estado (ver todos)' : 'Filtrar el panel: solo ' . strtolower($txtEstado) ?>">
                                        <i class="fas <?= $icono ?>" style="color:<?= $color ?>;"></i> <?= $txtEstado ?> <small><?= $fmt($cant) ?></small>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" class="sm-ver-todos" id="btnVerTodos" hidden><i class="fas fa-undo"></i> Ver todos</button>
                        </div>

                        <div class="sm-view-grid">

                            <!-- COLUMNA IZQUIERDA: LISTA DE PACIENTES -->
                            <div>
                                <!-- Buscador único por nombre o DNI (igual al del mapa de EJESA): filtra la lista y el mapa mientras se escribe -->
                                <div class="sm-busquedas">
                                    <div class="sm-busqueda">
                                        <i class="fas fa-search"></i>
                                        <input type="search" id="buscarPaciente" placeholder="Buscar por nombre o DNI…"
                                               autocomplete="off" aria-label="Buscar paciente por nombre o DNI">
                                        <button type="button" id="limpiarBusqueda" title="Limpiar búsqueda" aria-label="Limpiar búsqueda" hidden>
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="sm-busqueda-info" id="busquedaInfo" aria-live="polite"></div>

                                <?php
                                    // Botón "Equipo" de la tarjeta: muestra los equipos activos; sin equipo queda deshabilitado
                                    $botonEquipo = function (array $p): string {
                                        $eqs = $p['equipos'] ?? [];
                                        if (!$eqs) {
                                            return '<button type="button" class="sm-btn-equipo" disabled title="Sin equipo asignado"><i class="fas fa-plug-circle-xmark"></i> Sin equipo</button>';
                                        }
                                        $h = '<button type="button" class="sm-btn-equipo" aria-expanded="false" title="Ver el equipo asignado"><i class="fas fa-plug"></i> Equipo' . (count($eqs) > 1 ? 's (' . count($eqs) . ')' : '') . ' <i class="fas fa-chevron-down sm-btn-equipo-flecha"></i></button>';
                                        $d = '';
                                        foreach ($eqs as $eq) {
                                            $det = array_filter([
                                                trim(($eq['marca'] ?? '') . ' ' . ($eq['modelo'] ?? '')),
                                                !empty($eq['serie']) ? 'Serie ' . $eq['serie'] : '',
                                                !empty($eq['fecha_entrega']) ? 'Entrega ' . date('d/m/Y', strtotime($eq['fecha_entrega'])) : '',
                                                !empty($eq['medico_tratante']) ? 'Médico: ' . $eq['medico_tratante'] : '',
                                            ]);
                                            $d .= '<div class="sm-equipo"><strong>' . esc($eq['equipamiento'] ?: '—') . '</strong>'
                                                . (!empty($eq['tiempo_uso']) ? ' · ' . esc($eq['tiempo_uso']) : '')
                                                . ($det ? '<small>' . esc(implode(' · ', $det)) . '</small>' : '') . '</div>';
                                        }
                                        return $h . '<div class="sm-equipos" hidden>' . $d . '</div>';
                                    };

                                    // Tarjeta del paciente: los mismos datos que la ficha del pin (como el mapa de electrodependientes)
                                    $tarjetaPaciente = function (array $p, string $atributos, bool $sinGeo) use ($coloresRiesgo, $botonEquipo): string {
                                        $r = strtoupper($p['riesgo'] ?? '');
                                        $r = isset($coloresRiesgo[$r]) ? $r : 'S/D';
                                        $fallecido = ($p['estado_vital'] ?? '') === 'fallecido';
                                        $baja = !$fallecido && ($p['estado'] ?? '') !== 'activo';
                                        $edad = ($p['edad'] !== null && $p['edad'] !== '' ? esc($p['edad']) : '—') . (!empty($p['tipo']) ? ' (' . esc($p['tipo']) . ')' : '');
                                        $etiquetas = ($sinGeo ? '<span class="sm-paciente-tag sm-tag-sin-geo"><i class="fas fa-location-crosshairs"></i> Sin coordenadas</span>' : '')
                                            . ($fallecido ? '<span class="sm-paciente-tag sm-tag-baja"><i class="fas fa-cross"></i> Fallecido</span>' : '')
                                            . ($baja ? '<span class="sm-paciente-tag sm-tag-desactivado"><i class="fas fa-user-slash"></i> Desactivado</span>' : '');
                                        return '<div class="sm-paciente-item' . ($sinGeo ? ' is-sin-geo' : '') . ($fallecido || $baja ? ' is-baja' : '') . '" ' . $atributos
                                            . ' title="' . ($sinGeo ? 'Sin coordenadas: no figura en el mapa' : 'Ver en el mapa') . '"' . ($sinGeo ? ' style="display:none;"' : '') . '>'
                                            . '<div class="sm-paciente-nombre">' . esc($p['paciente']) . '</div>'
                                            . '<table class="sm-paciente-datos">'
                                            . '<tr><td>DNI:</td><td class="sm-paciente-dni"><span>' . esc($p['dni'] ?: '—') . '</span></td></tr>'
                                            . '<tr><td>Edad:</td><td>' . $edad . '</td></tr>'
                                            . '<tr><td>Localidad:</td><td>' . esc($p['localidad'] ?: '—') . '</td></tr>'
                                            . '<tr><td>Hospital:</td><td>' . esc($p['efector'] ?: '—') . '</td></tr>'
                                            . '<tr><td>Diagnóstico:</td><td>' . esc($p['diagnostico'] ?: '—') . '</td></tr>'
                                            . '<tr><td>Riesgo:</td><td><strong style="color:' . $coloresRiesgo[$r] . '">' . esc($p['riesgo'] ?: 'S/D') . '</strong></td></tr>'
                                            . '</table>'
                                            . ($etiquetas ? '<div class="sm-paciente-tags">' . $etiquetas . '</div>' : '')
                                            . '<div class="sm-paciente-acciones">' . $botonEquipo($p)
                                            . '</div></div>';
                                    };
                                ?>
                                <div class="sm-list-container" id="listaPacientes">
                                    <?php foreach ($puntos as $i => $p): ?>
                                        <?= $tarjetaPaciente($p, 'data-punto="' . $i . '"', false) ?>
                                    <?php endforeach; ?>
                                    <!-- Pacientes sin coordenadas: no están en el mapa; aparecen con "S/D", al buscar o con un filtro de arriba -->
                                    <?php foreach ($sinUbicacion ?? [] as $j => $p): ?>
                                        <?= $tarjetaPaciente($p, 'data-sin="' . $j . '"', true) ?>
                                    <?php endforeach; ?>

                                    <div class="sm-list-vacia" id="listaSinRiesgo" style="display:none;">Sin pacientes con lo elegido</div>
                                </div>
                            </div>

                            <!-- COLUMNA DERECHA: MAPA -->
                            <div>
                                <!-- Leyenda de regiones (sobre el mapa) -->
                                <div class="sm-legend-group">
                                    <?php foreach (['CENTRO' => '#90CAF9', 'VALLE' => '#A5D6A7', 'RAMAL I' => '#F48FB1', 'RAMAL II' => '#CE93D8', 'QUEBRADA' => '#FFAB91', 'PUNA' => '#f1e571'] as $nombre => $color): ?>
                                        <div class="sm-legend-item">
                                            <div class="sm-legend-color" style="background:<?= $color ?>;"></div>
                                            <?= $nombre ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="sm-map-panel" id="mapaPanel">
                                    <div class="sm-map-header">
                                        <span><i class="fas fa-map-marked-alt"></i> UBICACIÓN DE PACIENTES</span>
                                        <button type="button" class="bl-btn ghost sm" id="btnToggleMapa" title="Mostrar/ocultar mapa">
                                            <i class="fas fa-eye-slash" id="iconoToggleMapa"></i>
                                            <span id="textoToggleMapa">Ocultar mapa</span>
                                        </button>
                                    </div>
                                    <div class="sm-map-wrap" id="mapaWrap">
                                        <div id="mapa-electro"></div>
                                    </div>
                                </div>
                                <div class="sm-map-nota">Solo pacientes con coordenadas cargadas (<?= $fmt($kpi['geo_validos']) ?> de <?= $fmt($kpi['pacientes']) ?>).</div>
                            </div>
                        </div>
                    </div>

                    <div class="ml-stats-body dos-col">
                        <div class="ml-stats-table-wrap">
                            <div class="sm-tabla-head">
                                <div class="ml-chart-title">Pacientes por localidad</div>
                                <?php if (count($porLocalidad) > 10): ?>
                                    <label class="sm-pag-size">
                                        Mostrar
                                        <select id="locPorPagina" aria-label="Filas por página">
                                            <option value="10">10</option>
                                            <option value="15">15</option>
                                        </select>
                                        por página
                                    </label>
                                <?php endif; ?>
                            </div>
                            <table class="ml-stats-table sm-tabla-compacta" id="tablaLocalidad">
                                <colgroup><col class="col-nombre"><col class="col-num"><col class="col-num"><col class="col-num"></colgroup>
                                <thead>
                                    <tr><th>Localidad</th><th class="num">Pacientes</th><th class="num">Riesgo<br>alto</th><th class="num">En<br>mapa</th></tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($porLocalidad)): ?>
                                        <tr><td colspan="4" class="ml-stats-vacio">Sin pacientes por localidad para los filtros elegidos</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($porLocalidad as $f): ?>
                                    <tr>
                                        <td><?= esc($f['localidad']) ?></td>
                                        <td class="num"><?= $fmt($f['pacientes']) ?></td>
                                        <td class="num"><?= $fmt($f['alto']) ?></td>
                                        <td class="num"><?= $fmt($f['geo']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <?php if (!empty($porLocalidad)): ?>
                                <tfoot>
                                    <tr>
                                        <td>Total</td>
                                        <td class="num"><?= $fmt($kpi['pacientes']) ?></td>
                                        <td class="num"><?= $fmt($kpi['riesgo_alto']) ?></td>
                                        <td class="num"><?= $fmt($kpi['geolocalizados']) ?></td>
                                    </tr>
                                </tfoot>
                                <?php endif; ?>
                            </table>
                            <div class="sm-paginador" id="locPaginador" hidden>
                                <span id="locPagInfo"></span>
                                <div class="sm-pag-botones" id="locPagBotones"></div>
                            </div>
                        </div>

                        <div class="ml-chart-box">
                            <div class="ml-chart-title">Pacientes por hospital de referencia</div>
                            <div class="ml-chart-canvas" style="height:<?= $alto(count($porHospital)) ?>px;"><canvas id="chartHospital"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
// Botón "Equipo" de las tarjetas de pacientes: muestra u oculta el detalle.
// Se atiende en la fase de captura para que el clic no llegue a la tarjeta (que centra el mapa).
document.addEventListener('click', function (e) {
    var b = e.target.closest ? e.target.closest('#listaPacientes .sm-btn-equipo') : null;
    if (b) {
        e.stopPropagation();
        if (b.disabled) return;
        var det = b.nextElementSibling;
        var abrir = det.hidden;
        det.hidden = !abrir;
        b.setAttribute('aria-expanded', String(abrir));
        return;
    }
    // Clic dentro del detalle: tampoco mueve el mapa
    if (e.target.closest && e.target.closest('#listaPacientes .sm-equipos')) e.stopPropagation();
}, true);
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>

    if (typeof ChartDataLabels !== 'undefined') {
        Chart.register(ChartDataLabels);
    }

    // Cada barra lleva su enlace (aplica / quita el filtro de diagnóstico) y si es la elegida
    var porDiagnostico = <?= json_encode(array_map(static fn ($f) => $f + ['url' => $urlDiagnostico($f['id']), 'elegido' => $diagnosticoElegido($f['id'])], array_slice($porDiagnostico, 0, 10)), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    var porRiesgo      = <?= json_encode($porRiesgo) ?>;
    var estadoPadron   = <?= json_encode($estadoPadron ?? [], JSON_UNESCAPED_UNICODE) ?>; // [{estado, tipo, riesgo, pacientes}]
    var riesgoPorTipo  = <?= json_encode($riesgoPorTipo) ?>;
    var porHospital    = <?= json_encode($porHospital) ?>;
    var puntos         = <?= json_encode($puntos) ?>;
    var sinUbicacion   = <?= json_encode($sinUbicacion ?? []) ?>; // sin coordenadas: solo en el listado, con el filtro S/D
    var coloresRiesgo  = <?= json_encode($coloresRiesgo) ?>;

    // Paleta común de los gráficos (public/js/dashboard-colors.js)
    var paleta = chartPalette;

    function esMovil() {
        return window.matchMedia('(max-width: 600px)').matches;
    }

    function formatoNumero(n) {
        return Number(n).toLocaleString('es-AR');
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

    function acortar(texto, max) {
        texto = String(texto || '');
        return texto.length > max ? texto.slice(0, max - 1) + '…' : texto;
    }

    function escapar(texto) {
        return String(texto == null ? '' : texto).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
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
            if (!colapsado && mapa) setTimeout(function () { mapa.invalidateSize(); }, 150);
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

    // Parte un texto largo en varias líneas de largo parecido (sin cortar palabras).
    // Chart.js dibuja cada elemento del array como una línea de la etiqueta.
    function partirEnLineas(texto, maxPorLinea) {
        texto = String(texto || '').trim();
        if (texto.length <= maxPorLinea) return texto;
        var palabras = texto.split(/\s+/);
        var cantLineas = Math.ceil(texto.length / maxPorLinea);
        var objetivo = Math.ceil(texto.length / cantLineas); // largo parejo por línea
        var lineas = [], actual = '';
        palabras.forEach(function (p) {
            var prueba = actual ? actual + ' ' + p : p;
            if (actual && prueba.length > objetivo && lineas.length < cantLineas - 1) {
                lineas.push(actual);
                actual = p;
            } else {
                actual = prueba;
            }
        });
        if (actual) lineas.push(actual);
        return lineas;
    }

    // urls (opcional): un enlace por barra; al hacer clic en la barra (o su etiqueta) se abre
    function crearBarrasH(id, etiquetas, valores, color, mensajeSinDatos, urls) {
        if (sinDatos(valores)) { mostrarSinDatos(id, mensajeSinDatos); return; }
        var extra = !urls ? {} : {
            onClick: function (e, elementos, chart) {
                var i = elementos.length ? elementos[0].index : null;
                // Clic sobre la etiqueta del eje Y (no sobre la barra)
                if (i === null) {
                    var y = chart.scales.y;
                    if (e.x <= y.right) i = y.getValueForPixel(e.y);
                }
                if (i !== null && i >= 0 && urls[Math.round(i)]) window.location.href = urls[Math.round(i)];
            },
            onHover: function (e, elementos, chart) {
                var sobreEtiqueta = e.x <= chart.scales.y.right && e.y >= chart.chartArea.top && e.y <= chart.chartArea.bottom;
                chart.canvas.style.cursor = elementos.length || sobreEtiqueta ? 'pointer' : 'default';
            }
        };
        new Chart(document.getElementById(id), {
            type: 'bar',
            data: {
                labels: etiquetas.map(function (e) { return partirEnLineas(e, 26); }),
                datasets: [{ data: valores, backgroundColor: color, borderRadius: 4, maxBarThickness: 22 }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { title: function (items) { return etiquetas[items[0].dataIndex]; } } },
                    datalabels: { anchor: 'end', align: 'end', color: '#333333', font: { weight: 'bold', size: 10 } }
                },
                scales: {
                    x: { beginAtZero: true, grace: '15%', ticks: { precision: 0 } },
                    y: { ticks: { autoSkip: false, font: { size: 10 } } }
                },
                layout: { padding: { right: 20 } },
                onClick: extra.onClick,
                onHover: extra.onHover
            }
        });
    }

    // ══ Gráficos: PERFIL ══
    // Cada gráfico se dibuja la primera vez que se muestra en el visor (Chart.js no mide contenedores ocultos)
    function graficoDiagnostico() {
        // Con un diagnóstico elegido: esa barra en el color fuerte y las demás más claras. Clic = filtrar.
        var hayElegido = porDiagnostico.some(function (d) { return d.elegido; });
        crearBarrasH(
            'chartDiagnostico',
            porDiagnostico.map(function (d) { return d.diagnostico; }),
            porDiagnostico.map(function (d) { return parseInt(d.pacientes, 10); }),
            hayElegido ? porDiagnostico.map(function (d) { return d.elegido ? dashboardColors.secondary : (window.colorAlfa ? window.colorAlfa(dashboardColors.primary, 0.45) : '#b9dfe9'); }) : dashboardColors.primary,
            'Sin pacientes de salud mental por diagnóstico para los filtros elegidos',
            porDiagnostico.map(function (d) { return d.url; })
        );
    }

    function graficoRiesgo() {
        var seccionesConDatos = porRiesgo.filter(function (r) { return Number(r.pacientes) > 0; }).length;
        if (seccionesConDatos === 0) {
            mostrarSinDatos('chartRiesgo', 'Sin pacientes de salud mental por nivel de riesgo para los filtros elegidos');
        } else
        new Chart(document.getElementById('chartRiesgo'), {
            type: 'doughnut',
            data: {
                labels: porRiesgo.map(function (r) { return r.riesgo; }),
                datasets: [{
                    data: porRiesgo.map(function (r) { return parseInt(r.pacientes, 10); }),
                    backgroundColor: porRiesgo.map(function (r) { return coloresRiesgo[r.riesgo] || dashboardColors.slate; }),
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
                    legend: { position: esMovil() ? 'bottom' : 'right', labels: { boxWidth: 12, padding: 8 } },
                    datalabels: {
                        color: window.colorEtiqueta || '#1d2b3c', // blanco u oscuro según el segmento (dashboard-colors.js)
                        font: { weight: 'bold', size: 12 },
                        formatter: function (value, ctx) {
                            var total = totalVisible(ctx.chart); // solo las secciones visibles: con una sola, 100%
                            var p = total ? Math.round(value * 100 / total) : 0;
                            return p > 4 ? p + '%' : '';
                        }
                    }
                }
            }
        });
    }

    // Riesgo según tipo: barras apiladas horizontales (ADULTO / NIÑO)
    function graficoRiesgoTipo() {
        var tipos = [];
        Object.keys(riesgoPorTipo).forEach(function (r) {
            Object.keys(riesgoPorTipo[r]).forEach(function (t) { if (tipos.indexOf(t) === -1) tipos.push(t); });
        });
        var riesgos = ['ALTO', 'MEDIANO', 'BAJO', 'S/D'].filter(function (r) { return riesgoPorTipo[r]; });
        var valoresRiesgoTipo = [];
        riesgos.forEach(function (r) { tipos.forEach(function (t) { valoresRiesgoTipo.push(riesgoPorTipo[r][t] || 0); }); });
        if (sinDatos(valoresRiesgoTipo)) {
            mostrarSinDatos('chartRiesgoTipo', 'Sin pacientes de salud mental por riesgo y tipo para los filtros elegidos');
            return;
        }
        // Total de pacientes por tipo (para porcentajes y para ocultar etiquetas en segmentos muy finos)
        var totalPorTipo = tipos.map(function (t) {
            return riesgos.reduce(function (s, r) { return s + (riesgoPorTipo[r][t] || 0); }, 0);
        });

        new Chart(document.getElementById('chartRiesgoTipo'), {
            type: 'bar',
            data: {
                labels: tipos,
                datasets: riesgos.map(function (r) {
                    return {
                        label: r,
                        backgroundColor: coloresRiesgo[r],
                        borderColor: '#ffffff',
                        borderWidth: { right: 2 },
                        borderSkipped: false,
                        borderRadius: 6,
                        data: tipos.map(function (t) { return riesgoPorTipo[r][t] || 0; }),
                        barPercentage: 0.85,
                        categoryPercentage: 0.8,
                        maxBarThickness: 42
                    };
                })
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { right: 6 } },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, padding: 14, font: { size: 11, weight: 'bold' } }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                var total = totalPorTipo[ctx.dataIndex] || 0;
                                var p = total ? (ctx.parsed.x * 100 / total).toFixed(1).replace('.', ',') : 0;
                                return ' ' + ctx.dataset.label + ': ' + ctx.parsed.x + ' (' + p + '%)';
                            }
                        }
                    },
                    datalabels: {
                        color: window.colorEtiqueta || '#1d2b3c', // blanco u oscuro según el segmento (dashboard-colors.js)
                        font: { weight: 'bold', size: 11 },
                        // Solo se muestra el número si el segmento tiene lugar (≥ 8% de su barra)
                        display: function (ctx) {
                            var v = ctx.dataset.data[ctx.dataIndex];
                            var total = totalPorTipo[ctx.dataIndex] || 0;
                            return v > 0 && total > 0 && v / total >= 0.08;
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: true, beginAtZero: true,
                        grid: { color: '#eef0f3' },
                        border: { display: false },
                        ticks: { precision: 0, maxTicksLimit: 5, color: '#8a94a6', font: { size: 10 } }
                    },
                    y: {
                        stacked: true,
                        grid: { display: false },
                        border: { display: false },
                        ticks: { color: '#2d3748', font: { size: 12, weight: 'bold' } }
                    }
                }
            }
        });
    }

    // ── Visor de gráficos del perfil: uno a la vez ──
    var slidesPerfil = ['diagnostico', 'riesgo', 'tipo'];
    var dibujarSlide = { diagnostico: graficoDiagnostico, riesgo: graficoRiesgo, tipo: graficoRiesgoTipo };
    var slidesDibujados = {};
    var slideActual = 0;

    function mostrarSlide(indice) {
        var carrusel = document.getElementById('carruselPerfil');
        if (!carrusel) return;
        slideActual = (indice + slidesPerfil.length) % slidesPerfil.length;
        var nombre = slidesPerfil[slideActual];
        carrusel.querySelectorAll('.sm-slide').forEach(function (s) {
            s.classList.toggle('is-active', s.dataset.slide === nombre);
        });
        carrusel.querySelectorAll('.sm-carrusel-tab').forEach(function (t) {
            var activo = t.dataset.slide === nombre;
            t.classList.toggle('is-active', activo);
            t.setAttribute('aria-selected', activo ? 'true' : 'false');
        });
        if (!slidesDibujados[nombre]) {
            slidesDibujados[nombre] = true;
            dibujarSlide[nombre]();
        }
    }

    (function () {
        var carrusel = document.getElementById('carruselPerfil');
        if (!carrusel) return;
        carrusel.querySelectorAll('.sm-carrusel-tab').forEach(function (t) {
            t.addEventListener('click', function () { mostrarSlide(slidesPerfil.indexOf(t.dataset.slide)); });
        });
        carrusel.querySelectorAll('[data-carrusel]').forEach(function (b) {
            b.addEventListener('click', function () { mostrarSlide(slideActual + Number(b.dataset.carrusel)); });
        });
    })();

    // ══ Gráficos: ESTADO DEL PADRÓN ══
    // Colores propios (no los del riesgo, que aparecen en el gráfico de al lado)
    var ESTADOS_PADRON = [
        { clave: 'ACTIVOS',    texto: 'Activos',       color: '#2f855a' },
        { clave: 'BAJAS',      texto: 'Dados de baja', color: '#d4a72c' },
        { clave: 'FALLECIDOS', texto: 'Fallecidos',    color: '#4a5568' }
    ];
    // Relleno rayado en diagonal para "Sin dato": se distingue como dato faltante y no como una categoría más
    function rayado(fondo, linea) {
        var c = document.createElement('canvas');
        c.width = c.height = 8;
        var x = c.getContext('2d');
        x.fillStyle = fondo;
        x.fillRect(0, 0, 8, 8);
        x.strokeStyle = linea;
        x.lineWidth = 1.5;
        x.beginPath();
        x.moveTo(0, 8); x.lineTo(8, 0);
        x.moveTo(-2, 2); x.lineTo(2, -2);
        x.moveTo(6, 10); x.lineTo(10, 6);
        x.stroke();
        return x.createPattern(c, 'repeat');
    }
    // Suma de pacientes de estadoPadron que cumplen el filtro (por ejemplo { estado: 'ACTIVOS', tipo: 'NIÑOS' })
    function sumaPadron(filtro) {
        return estadoPadron.reduce(function (s, f) {
            for (var k in filtro) { if (f[k] !== filtro[k]) return s; }
            return s + (parseInt(f.pacientes, 10) || 0);
        }, 0);
    }

    // 1. Dona: activos, dados de baja y fallecidos
    function graficoEstado() {
        var valores = ESTADOS_PADRON.map(function (e) { return sumaPadron({ estado: e.clave }); });
        if (sinDatos(valores)) { mostrarSinDatos('chartEstado', 'Sin pacientes para los filtros elegidos'); return; }
        var secciones = valores.filter(function (v) { return v > 0; }).length;
        new Chart(document.getElementById('chartEstado'), {
            type: 'doughnut',
            data: {
                labels: ESTADOS_PADRON.map(function (e) { return e.texto; }),
                datasets: [{
                    data: valores,
                    backgroundColor: ESTADOS_PADRON.map(function (e) { return e.color; }),
                    borderWidth: 0,
                    spacing: secciones > 1 ? 6 : 0,
                    offset: secciones > 1 ? 10 : 0,
                    borderRadius: 5
                }]
            },
            plugins: [centerTextPlugin, donaVisible],
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, padding: 14, font: { size: 11, weight: 'bold' } } },
                    tooltip: {
                        callbacks: {
                            title: function () { return ''; },   // el nombre ya va en la línea
                            label: function (ctx) {
                                var total = totalVisible(ctx.chart);
                                var p = total ? (ctx.parsed * 100 / total).toFixed(1).replace('.', ',') : 0;
                                return ' ' + ctx.label + ': ' + ctx.parsed.toLocaleString('es-AR') + ' (' + p + '%)';
                            }
                        }
                    },
                    datalabels: {
                        color: window.colorEtiqueta || '#1d2b3c',
                        font: { weight: 'bold', size: 12 },
                        formatter: function (value, ctx) {
                            var total = totalVisible(ctx.chart);
                            var p = total ? Math.round(value * 100 / total) : 0;
                            return p > 4 ? p + '%' : '';
                        }
                    }
                }
            }
        });
    }

    // Barras horizontales apiladas: una barra por estado, un segmento por serie (tipo o riesgo)
    function barrasEstado(id, series, campo, mensajeSinDatos) {
        var datos = series.map(function (s) {
            return ESTADOS_PADRON.map(function (e) { var f = { estado: e.clave }; f[campo] = s.clave; return sumaPadron(f); });
        });
        var todos = [].concat.apply([], datos);
        if (sinDatos(todos)) { mostrarSinDatos(id, mensajeSinDatos); return; }
        var totalPorEstado = ESTADOS_PADRON.map(function (e, i) {
            return datos.reduce(function (s, d) { return s + d[i]; }, 0);
        });
        // Solo las series con pacientes (por ejemplo, sin "S/D" si no hay)
        var visibles = series.map(function (s, i) { return { s: s, d: datos[i] }; })
            .filter(function (x) { return x.d.some(function (v) { return v > 0; }); });

        new Chart(document.getElementById(id), {
            type: 'bar',
            data: {
                labels: ESTADOS_PADRON.map(function (e, i) { return e.texto + ' (' + totalPorEstado[i].toLocaleString('es-AR') + ')'; }),
                datasets: visibles.map(function (x) {
                    return {
                        label: x.s.texto, data: x.d, backgroundColor: x.s.color,
                        borderColor: '#ffffff', borderWidth: { right: 2 }, borderSkipped: false, borderRadius: 6,
                        barPercentage: 0.85, categoryPercentage: 0.8, maxBarThickness: 42
                    };
                })
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { right: 6 } },
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, padding: 14, font: { size: 11, weight: 'bold' } } },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                var total = totalPorEstado[ctx.dataIndex] || 0;
                                var p = total ? (ctx.parsed.x * 100 / total).toFixed(1).replace('.', ',') : 0;
                                return ' ' + ctx.dataset.label + ': ' + ctx.parsed.x.toLocaleString('es-AR') + ' (' + p + '% de ' + ESTADOS_PADRON[ctx.dataIndex].texto.toLowerCase() + ')';
                            }
                        }
                    },
                    datalabels: {
                        color: window.colorEtiqueta || '#1d2b3c',
                        font: { weight: 'bold', size: 11 },
                        // El número solo si el segmento tiene lugar (≥ 8% de su barra)
                        display: function (ctx) {
                            var v = ctx.dataset.data[ctx.dataIndex], total = totalPorEstado[ctx.dataIndex] || 0;
                            return v > 0 && total > 0 && v / total >= 0.08;
                        }
                    }
                },
                scales: {
                    x: { stacked: true, beginAtZero: true, grid: { color: '#eef0f3' }, border: { display: false }, ticks: { precision: 0, maxTicksLimit: 5, color: '#8a94a6', font: { size: 10 } } },
                    y: { stacked: true, grid: { display: false }, border: { display: false }, ticks: { color: '#2d3748', font: { size: 11, weight: 'bold' } } }
                }
            }
        });
    }

    // 2. Estado por tipo de paciente (adultos y niños)
    function graficoEstadoTipo() {
        barrasEstado('chartEstadoTipo', [
            { clave: 'ADULTOS', texto: 'Adultos',  color: '#2f5fb3' },
            { clave: 'NIÑOS',   texto: 'Niños',    color: '#7cb8f2' },
            { clave: 'S/D',     texto: 'Sin dato', color: rayado('#e9edf2', '#b8c2cf') }
        ], 'tipo', 'Sin pacientes por estado y tipo para los filtros elegidos');
    }

    // 3. Riesgo según estado
    function graficoEstadoRiesgo() {
        barrasEstado('chartEstadoRiesgo', ['ALTO', 'MEDIANO', 'BAJO', 'S/D'].map(function (r) {
            return { clave: r, texto: r, color: coloresRiesgo[r] };
        }), 'riesgo', 'Sin pacientes por estado y riesgo para los filtros elegidos');
    }

    // Se llama al mostrar la pestaña "Perfil de pacientes"
    var estadoDibujado = false;
    function graficosPerfil() {
        mostrarSlide(slideActual);
        if (!estadoDibujado) {
            estadoDibujado = true;
            graficoEstado();
            graficoEstadoTipo();
            graficoEstadoRiesgo();
        }
    }

    // ── Paginación de tablas (10 o 15 filas): "Pacientes por diagnóstico" y "Pacientes por localidad" ──
    // prefijo: ids <prefijo>PorPagina, <prefijo>Paginador, <prefijo>PagInfo, <prefijo>PagBotones
    function paginarTabla(idTabla, prefijo, nombreItems) {
        var tabla = document.getElementById(idTabla);
        var paginador = document.getElementById(prefijo + 'Paginador');
        if (!tabla || !paginador) return;

        var filas = Array.prototype.slice.call(tabla.tBodies[0].rows).filter(function (f) {
            return !f.querySelector('.ml-stats-vacio');
        });
        var selector = document.getElementById(prefijo + 'PorPagina');
        var info     = document.getElementById(prefijo + 'PagInfo');
        var botones  = document.getElementById(prefijo + 'PagBotones');
        var pagina   = 1;

        function boton(texto, destino, opciones) {
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'sm-pag-btn' + (opciones.activo ? ' is-active' : '');
            b.innerHTML = texto;
            b.disabled = !!opciones.deshabilitado;
            if (opciones.titulo) b.title = opciones.titulo;
            b.addEventListener('click', function () { pagina = destino; render(); });
            return b;
        }

        function render() {
            var porPagina = selector ? Number(selector.value) : 10;
            var totalPaginas = Math.max(1, Math.ceil(filas.length / porPagina));
            pagina = Math.min(Math.max(1, pagina), totalPaginas);
            var desde = (pagina - 1) * porPagina;
            var hasta = Math.min(desde + porPagina, filas.length);

            filas.forEach(function (f, i) { f.style.display = (i >= desde && i < hasta) ? '' : 'none'; });

            paginador.hidden = filas.length <= porPagina;
            info.textContent = 'Mostrando ' + (desde + 1) + '–' + hasta + ' de ' + filas.length + ' ' + nombreItems;

            botones.innerHTML = '';
            botones.appendChild(boton('<i class="fas fa-chevron-left"></i>', pagina - 1, { deshabilitado: pagina === 1, titulo: 'Página anterior' }));
            for (var p = 1; p <= totalPaginas; p++) {
                botones.appendChild(boton(String(p), p, { activo: p === pagina }));
            }
            botones.appendChild(boton('<i class="fas fa-chevron-right"></i>', pagina + 1, { deshabilitado: pagina === totalPaginas, titulo: 'Página siguiente' }));
        }

        if (selector) selector.addEventListener('change', function () { pagina = 1; render(); });
        render();
    }

    paginarTabla('tablaDiagnostico', 'diag', 'diagnósticos');
    paginarTabla('tablaLocalidad', 'loc', 'localidades');

    // ══ Gráficos y mapa: TERRITORIO ══
    var mapa = null;

    function colorRiesgo(r) {
        return coloresRiesgo[(r || '').toUpperCase()] || coloresRiesgo['S/D'];
    }

    // Pin en forma de gota, igual al del mapa de Bases; el color indica el riesgo
    function crearIcono(r, apagado) {
        var c = colorRiesgo(r);
        return L.divIcon({
            className: '',
            html: '<div style="width:24px; height:24px; background:' + c + '; border-radius:50% 50% 50% 0; border:2px solid #fff; transform:rotate(-45deg); box-shadow:0 0 4px rgba(0,0,0,0.4);' + (apagado ? ' opacity:.55;' : '') + '"></div>',
            iconSize: [24, 24], iconAnchor: [12, 24], popupAnchor: [0, -22]
        });
    }

    // Regiones sanitarias sobre los departamentos de Jujuy (mismos colores que el mapa de Bases)
    var regionColores = {
        'CENTRO': '#90CAF9', 'VALLE': '#A5D6A7', 'RAMAL I': '#F48FB1',
        'RAMAL II': '#CE93D8', 'QUEBRADA': '#FFAB91', 'PUNA': '#FFF59D'
    };
    var regionBordes = {
        'CENTRO': '#4c6bb8', 'VALLE': '#4c8f74', 'RAMAL I': '#b36693',
        'RAMAL II': '#976cc2', 'QUEBRADA': '#d88e6b', 'PUNA': '#e2b464'
    };
    var deptoRegion = {
        'Dr. Manuel Belgrano': 'CENTRO',
        'Palpala': 'VALLE', 'El Carmen': 'VALLE', 'San Antonio': 'VALLE',
        'Ledesma': 'RAMAL II', 'Valle Grande': 'RAMAL II',
        'San Pedro': 'RAMAL I', 'Santa Barbara': 'RAMAL I',
        'Humahuaca': 'QUEBRADA', 'Tilcara': 'QUEBRADA', 'Tumbaya': 'QUEBRADA', 'Susques': 'QUEBRADA',
        'Yavi': 'PUNA', 'Cochinoca': 'PUNA', 'Rinconada': 'PUNA', 'Santa Catalina': 'PUNA'
    };

    var deptoSeleccionado = null;
    var estiloNormal      = { fillOpacity: 0.5, weight: 2 };
    var estiloSeleccion   = { fillOpacity: 0.25, weight: 4 };

    function cargarDepartamentos() {
        fetch('<?= base_url('geojson/jujuy_departamentos.json') ?>')
            .then(function (r) { return r.json(); })
            .then(function (geojson) {
                var capa = L.geoJSON(geojson, {
                    style: function (feature) {
                        var region = deptoRegion[feature.properties.nam] || 'CENTRO';
                        return {
                            color: regionBordes[region] || '#000000',
                            weight: 2,
                            opacity: 1,
                            fillColor: regionColores[region] || '#008080',
                            fillOpacity: 0.5
                        };
                    },
                    onEachFeature: function (feature, layer) {
                        var nombre = feature.properties.nam || feature.properties.fna || 'Departamento';
                        layer.bindTooltip('<b>' + escapar(nombre) + '</b>', { sticky: true });
                        layer.on({
                            mouseover: function (e) {
                                if (e.target !== deptoSeleccionado) e.target.setStyle({ fillOpacity: 0.2, weight: 1 });
                            },
                            mouseout: function (e) {
                                if (e.target !== deptoSeleccionado) e.target.setStyle(estiloNormal);
                            },
                            // Clic: acerca el mapa al departamento y lo resalta con un borde grueso de su color
                            // (el recuadro negro de foco del navegador se quita por CSS en layout/main.php)
                            click: function (e) {
                                if (deptoSeleccionado && deptoSeleccionado !== e.target) {
                                    deptoSeleccionado.setStyle(estiloNormal);
                                }
                                deptoSeleccionado = e.target;
                                deptoSeleccionado.setStyle(estiloSeleccion);
                                mapa.flyToBounds(e.target.getBounds(), { padding: [30, 30], duration: 0.6 });
                            }
                        });
                    }
                }).addTo(mapa);
                capa.bringToBack();   // los pines quedan siempre por encima
            })
            .catch(function (error) { console.error('Error al cargar la capa de departamentos:', error); });
    }

    var marcadores = [];
    var grupoPacientes = null;   // capa con los pines de pacientes (se crea en graficosMapa)
    var textoBusqueda      = '';
    var textoDni           = '';

    function riesgoDe(p) {
        var r = (p.riesgo || '').toUpperCase();
        return coloresRiesgo[r] ? r : 'S/D';
    }

    // Minúsculas y sin acentos: "Pérez" encuentra "PEREZ" y viceversa
    function normalizar(t) {
        return String(t || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
    }

    // Todas las palabras buscadas deben aparecer en el nombre, en cualquier orden ("maria perez" = "PEREZ MARIA")
    function coincideNombre(nombre, busqueda) {
        if (!busqueda) return true;
        var n = normalizar(nombre);
        return busqueda.split(/\s+/).every(function (palabra) { return n.indexOf(palabra) !== -1; });
    }

    // Resalta en amarillo las palabras buscadas dentro del nombre
    function resaltar(nombre, busqueda) {
        var seguro = escapar(nombre);
        if (!busqueda) return seguro;
        var n = normalizar(nombre);
        var marcas = new Array(nombre.length).fill(false);
        busqueda.split(/\s+/).forEach(function (palabra) {
            var desde = 0, pos;
            while (palabra && (pos = n.indexOf(palabra, desde)) !== -1) {
                for (var k = pos; k < pos + palabra.length; k++) marcas[k] = true;
                desde = pos + palabra.length;
            }
        });
        // Solo se resalta si el nombre no cambió de largo al normalizar (caso normal en mayúsculas)
        if (n.length !== nombre.length) return seguro;
        var html = '', abierto = false;
        for (var i = 0; i < nombre.length; i++) {
            if (marcas[i] && !abierto) { html += '<mark>'; abierto = true; }
            if (!marcas[i] && abierto) { html += '</mark>'; abierto = false; }
            html += escapar(nombre[i]);
        }
        return html + (abierto ? '</mark>' : '');
    }

    // DNI: solo los dígitos ("12.345.678" = "12345678"); la búsqueda es parcial ("3456" encuentra "12345678")
    function soloDigitos(t) {
        return String(t || '').replace(/\D/g, '');
    }

    function coincideDni(dni, busquedaDni) {
        if (!busquedaDni) return true;
        return soloDigitos(dni).indexOf(busquedaDni) !== -1;
    }

    // Resalta los dígitos buscados dentro del DNI tal como está cargado (con o sin puntos)
    function resaltarDni(dni, busquedaDni) {
        var texto = String(dni || '');
        if (!busquedaDni) return escapar(texto);
        var digitos = soloDigitos(texto);
        var pos = digitos.indexOf(busquedaDni);
        if (pos === -1) return escapar(texto);

        var html = '', d = 0, abierto = false;
        for (var i = 0; i < texto.length; i++) {
            var esDigito = /\d/.test(texto[i]);
            var marcar = esDigito && d >= pos && d < pos + busquedaDni.length;
            if (marcar && !abierto) { html += '<mark>'; abierto = true; }
            if (!marcar && abierto && esDigito) { html += '</mark>'; abierto = false; }
            html += escapar(texto[i]);
            if (esDigito) d++;
        }
        return html + (abierto ? '</mark>' : '');
    }

    // ¿Hay algún filtro de la barra de arriba (además del estado "Activos" que viene por defecto)?
    // Entonces la lista muestra a todos los que cumplen el filtro, también los que no tienen coordenadas.
    // (El año en curso también es un valor por defecto: no cuenta como filtro elegido)
    var FILTRO_ARRIBA = <?= ($filtro_efector !== '' || $filtro_localidad !== '' || $filtro_tipo !== '' || $filtro_factor !== '' || $filtro_diagnostico !== '' || in_array($filtro_estado, ['desactivado', 'fallecido'], true) || !$esPeriodoDefecto) ? 'true' : 'false' ?>;

    // Un fallecido cuenta solo como fallecido (igual que las tarjetas de arriba)
    function estadoDe(p) {
        if (p.estado_vital === 'fallecido') return 'fallecido';
        return p.estado === 'activo' ? 'activo' : 'desactivado';
    }
    function seleccion(attr) {
        var sel = {}, hay = false;
        document.querySelectorAll('#filtroLeyenda .sm-legend-btn[data-' + attr + ']').forEach(function (b) {
            if (b.getAttribute('aria-pressed') === 'true') { sel[b.dataset[attr]] = true; hay = true; }
        });
        return hay ? sel : null;
    }
    // ¿El paciente pasa la selección de riesgo de la leyenda?
    // · Nada elegido: los del mapa; los que no tienen coordenadas también al buscar o con un filtro de arriba.
    // · Igual que en Electrodependientes:
    //   - solo niveles (ALTO, MEDIANO, BAJO): los de esos riesgos que están en el mapa;
    //   - solo "S/D": los que no están en el mapa (sin coordenadas) y los del mapa sin riesgo cargado;
    //   - niveles + "S/D": TODOS los de esos niveles, estén en el mapa o no (S/D agrega los que no tienen
    //     coordenadas). Ej.: ALTO + S/D = todos los ALTO.
    function riesgoVisible(p, conPin, selR, hayBusqueda) {
        if (!selR) return conPin || hayBusqueda || FILTRO_ARRIBA;
        var r = riesgoDe(p);
        var hayNiveles = Object.keys(selR).some(function (k) { return k !== 'S/D'; });
        if (selR['S/D'] && hayNiveles) return r !== 'S/D' && !!selR[r];
        if (selR['S/D']) return !conPin || r === 'S/D';
        return conPin && r !== 'S/D' && !!selR[r];
    }

    // Filtra lista y pines por la leyenda (riesgo y estado), el nombre y el DNI (se combinan)
    function aplicarFiltros() {
        var busqueda    = normalizar(textoBusqueda);
        var busquedaDni = soloDigitos(textoDni);
        var hayBusqueda = !!busqueda || !!busquedaDni;
        var selR = seleccion('riesgo'), selE = seleccion('estado');
        var conSD = !!(selR && selR['S/D']);
        function buscado(p) { return coincideNombre(p.paciente, busqueda) && coincideDni(p.dni, busquedaDni); }
        function ver(p, conPin) { return buscado(p) && riesgoVisible(p, conPin, selR, hayBusqueda) && (!selE || selE[estadoDe(p)]); }

        // Cantidades de la leyenda: cada botón dice cuántos se verían al elegirlo. Los de riesgo no cambian
        // al elegir otros botones, así ALTO + S/D suman lo que se ve.
        var c = { 'ALTO': 0, 'MEDIANO': 0, 'BAJO': 0, 'S/D': 0, activo: 0, fallecido: 0, desactivado: 0 };
        puntos.forEach(function (p) {
            if (!buscado(p)) return;
            c[riesgoDe(p)]++;
            if (riesgoVisible(p, true, selR, hayBusqueda)) c[estadoDe(p)]++;
        });
        sinUbicacion.forEach(function (p) {
            if (!buscado(p)) return;
            c['S/D']++;
            if (riesgoVisible(p, false, selR, hayBusqueda)) c[estadoDe(p)]++;
        });
        // Solo los botones de riesgo: los de estado son enlaces al filtro de arriba y traen su número del servidor
        document.querySelectorAll('#filtroLeyenda .sm-legend-btn[data-riesgo]').forEach(function (b) {
            var sm = b.querySelector('small');
            if (sm) sm.textContent = c[b.dataset.riesgo].toLocaleString('es-AR');
            b.disabled = !c[b.dataset.riesgo] && b.getAttribute('aria-pressed') !== 'true';
        });
        document.getElementById('filtroRiesgo').classList.toggle('has-filter', !!selR);
        document.getElementById('btnVerTodos').hidden = !selR;

        var visibles = 0;
        document.querySelectorAll('#listaPacientes .sm-paciente-item').forEach(function (item) {
            var sinGeo = item.dataset.sin !== undefined;
            var p = sinGeo
                ? (sinUbicacion[parseInt(item.dataset.sin, 10)] || {})
                : (puntos[parseInt(item.dataset.punto, 10)] || {});
            var mostrar = ver(p, !sinGeo);
            item.style.display = mostrar ? '' : 'none';
            if (mostrar) visibles++;
            if (!mostrar) item.classList.remove('is-active');

            var nombreEl = item.querySelector('.sm-paciente-nombre');
            if (nombreEl && p.paciente) nombreEl.innerHTML = resaltar(p.paciente, mostrar ? busqueda : '');
            var dniEl = item.querySelector('.sm-paciente-dni span');
            if (dniEl && p.dni) dniEl.innerHTML = resaltarDni(p.dni, mostrar ? busquedaDni : '');
        });

        var hayFiltro = !!selR || !!selE || hayBusqueda || FILTRO_ARRIBA;
        var vacio = document.getElementById('listaSinRiesgo');
        if (vacio) {
            vacio.style.display = visibles === 0 ? '' : 'none';
            vacio.textContent = !puntos.length && !sinUbicacion.length ? 'Sin pacientes para los filtros elegidos'
                : hayBusqueda ? 'Ningún paciente coincide con ' + (busquedaDni ? 'el DNI "' + textoDni.trim() + '"' : 'el nombre "' + textoBusqueda.trim() + '"')
                : 'Sin pacientes con lo elegido en la leyenda';
        }
        var info = document.getElementById('busquedaInfo');
        var incluyeSinGeo = selR ? conSD : (hayBusqueda || FILTRO_ARRIBA);
        var total = puntos.length + (incluyeSinGeo ? sinUbicacion.length : 0);
        if (info) info.textContent = hayFiltro && visibles > 0
            ? visibles.toLocaleString('es-AR') + ' de ' + total.toLocaleString('es-AR') + ' pacientes' + (incluyeSinGeo ? ' (incluye los que no están en el mapa)' : '')
            : '';

        if (grupoPacientes) {
            var visiblesMapa = [];
            puntos.forEach(function (p, i) {
                var m = marcadores[i];
                if (!m) return;
                var mostrar = ver(p, true);
                if (mostrar && !grupoPacientes.hasLayer(m)) grupoPacientes.addLayer(m);
                if (!mostrar && grupoPacientes.hasLayer(m)) grupoPacientes.removeLayer(m);
                if (mostrar) visiblesMapa.push(m);
            });

            // Con búsqueda: si queda un solo paciente se centra y abre su ficha; si son pocos, se encuadran
            if (hayBusqueda && visiblesMapa.length === 1) {
                mapa.setView(visiblesMapa[0].getLatLng(), Math.max(mapa.getZoom(), 13));
                visiblesMapa[0].openPopup();
            } else if (hayBusqueda && visiblesMapa.length > 1 && visiblesMapa.length <= 30) {
                mapa.closePopup();
                mapa.fitBounds(L.featureGroup(visiblesMapa).getBounds(), { padding: [30, 30], maxZoom: 14 });
            } else {
                mapa.closePopup();
            }
        }
    }

    // Botones de riesgo de la leyenda: cada clic agrega o quita ese valor; "Ver todos" limpia la selección.
    // (Los de estado son enlaces: aplican el filtro Estado de arriba y recargan el panel.)
    document.querySelectorAll('#filtroLeyenda .sm-legend-btn[data-riesgo]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            btn.setAttribute('aria-pressed', btn.getAttribute('aria-pressed') === 'true' ? 'false' : 'true');
            aplicarFiltros();
        });
    });
    document.getElementById('btnVerTodos').addEventListener('click', function () {
        document.querySelectorAll('#filtroLeyenda .sm-legend-btn[data-riesgo]').forEach(function (b) { b.setAttribute('aria-pressed', 'false'); });
        aplicarFiltros();
    });

    // ── Período de alta: se ve y se escribe dd/mm/aaaa; viaja como aaaa-mm-dd en los ocultos desde / hasta ──
    (function () {
        var form = document.getElementById('searchForm');
        var fechas = [['sm-desde', 'desde'], ['sm-hasta', 'hasta']];
        // aaaa-mm-dd, '' si está vacío o null si no es una fecha válida
        var aIso = function (texto) {
            texto = String(texto || '').trim();
            if (texto === '') return '';
            var m = /^(\d{1,2})\/(\d{1,2})\/(\d{4})$/.exec(texto);
            if (!m) return null;
            var dt = new Date(+m[3], m[2] - 1, +m[1]);
            if (dt.getDate() !== +m[1] || dt.getMonth() !== m[2] - 1) return null;
            return m[3] + '-' + m[2].padStart(2, '0') + '-' + m[1].padStart(2, '0');
        };
        var sincronizar = function () {
            for (var i = 0; i < fechas.length; i++) {
                var vis = document.getElementById(fechas[i][0]);
                if (!vis) continue;
                var iso = aIso(vis.value);
                if (iso === null) {
                    vis.setCustomValidity('Fecha inválida: usá el formato dd/mm/aaaa.');
                    vis.reportValidity();
                    return false;
                }
                vis.setCustomValidity('');
                form.elements[fechas[i][1]].value = iso;
            }
            var d = form.elements.desde, h = form.elements.hasta;
            if (d.value && h.value && d.value > h.value) { var t = d.value; d.value = h.value; h.value = t; }
            return true;
        };
        var enviar = function () { if (sincronizar()) form.submit(); };

        // Atajos: Este año, Año anterior, Últimos 12 meses, Todo el padrón (vacío = sin límite)
        document.querySelectorAll('#searchForm .ej-periodo').forEach(function (b) {
            b.addEventListener('click', function () {
                form.elements.desde.value = b.dataset.desde;
                form.elements.hasta.value = b.dataset.hasta;
                form.submit();
            });
        });
        // Calendario de jQuery UI (igual al de EJESA y Electrodependientes)
        if (window.jQuery && jQuery.datepicker) {
            var nombresMes = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
            fechas.forEach(function (par) {
                jQuery('#' + par[0]).datepicker({
                    dateFormat: 'dd/mm/yy', firstDay: 1, changeMonth: true, changeYear: true, yearRange: 'c-10:c+1',
                    showOtherMonths: true, selectOtherMonths: true, showButtonPanel: true,
                    currentText: 'Hoy', closeText: 'Cerrar', prevText: 'Anterior', nextText: 'Siguiente',
                    monthNames: nombresMes, monthNamesShort: nombresMes.map(function (m) { return m.slice(0, 3); }),
                    dayNames: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
                    dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sá'],
                    beforeShow: function (_, inst) { inst.dpDiv.addClass('ej-calendario'); },
                    onSelect: function () { this.setCustomValidity(''); enviar(); }
                });
            });
        }
        // Escrita a mano: se aplica al salir del campo
        fechas.forEach(function (par) {
            var el = document.getElementById(par[0]);
            if (!el) return;
            el.addEventListener('input', function () { el.setCustomValidity(''); });
            el.addEventListener('change', function () { if (aIso(el.value) !== (form.elements[par[1]].value || '')) enviar(); });
        });
        form.addEventListener('submit', function (e) { if (!sincronizar()) e.preventDefault(); });
    })();
    aplicarFiltros();   // conteos de la leyenda al cargar

    // Búsquedas dinámicas por nombre y por DNI (se combinan entre sí y con el filtro de riesgo)
    function conectarBusqueda(idInput, idLimpiar, guardar) {
        var input   = document.getElementById(idInput);
        var limpiar = document.getElementById(idLimpiar);
        if (!input || !limpiar) return;

        var espera = null;
        input.addEventListener('input', function () {
            limpiar.hidden = input.value === '';
            clearTimeout(espera);
            espera = setTimeout(function () {
                guardar(input.value);
                aplicarFiltros();
            }, 150);
        });

        // Enter: abre en el mapa el primer paciente que coincide · Esc: limpia
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                var primero = Array.prototype.find.call(
                    document.querySelectorAll('#listaPacientes .sm-paciente-item'),
                    function (item) { return item.style.display !== 'none'; }
                );
                if (primero) primero.click();
            }
            if (e.key === 'Escape') limpiar.click();
        });

        limpiar.addEventListener('click', function () {
            input.value = '';
            limpiar.hidden = true;
            guardar('');
            aplicarFiltros();
            input.focus();
        });
    }

    // Un solo buscador: si se escriben solo números (con puntos o espacios) busca por DNI; si no, por nombre
    // (mismo criterio que MapaPacientes en public/js/mapa-pacientes.js, usado en el mapa de EJESA)
    conectarBusqueda('buscarPaciente', 'limpiarBusqueda', function (v) {
        var esDni = /^[\d.\s-]+$/.test(v.trim()) && soloDigitos(v) !== '';
        textoBusqueda = esDni ? '' : v;
        textoDni      = esDni ? v : '';
    });

    function graficosMapa() {
        var mapaWrap = document.getElementById('mapaWrap');
        var btnMapa  = document.getElementById('btnToggleMapa');

        mapa = L.map('mapa-electro', { zoomControl: true });
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap',
            maxZoom: 18
        }).addTo(mapa);

        cargarDepartamentos();

        // Equipos activos del paciente para el popup (mismo formato que la tarjeta de la lista)
        function equiposPopup(p) {
            var eqs = p.equipos || [];
            if (!eqs.length) return '<div class="sm-pop-equipos sin"><i class="fas fa-plug-circle-xmark"></i> Sin equipo asignado</div>';
            return '<div class="sm-pop-equipos"><div class="sm-pop-equipos-tit"><i class="fas fa-plug"></i> ' + (eqs.length > 1 ? 'Equipos (' + eqs.length + ')' : 'Equipo') + '</div>' +
                eqs.map(function (eq) {
                    var det = [
                        ((eq.marca || '') + ' ' + (eq.modelo || '')).trim(),
                        eq.serie ? 'Serie ' + eq.serie : '',
                        eq.fecha_entrega ? 'Entrega ' + eq.fecha_entrega.slice(0, 10).split('-').reverse().join('/') : '',
                        eq.medico_tratante ? 'Médico: ' + eq.medico_tratante : ''
                    ].filter(Boolean).join(' · ');
                    return '<div class="sm-equipo"><strong>' + escapar(eq.equipamiento || '—') + '</strong>' +
                        (eq.tiempo_uso ? ' · ' + escapar(eq.tiempo_uso) : '') +
                        (det ? '<small>' + escapar(det) + '</small>' : '') + '</div>';
                }).join('') + '</div>';
        }

        var grupo = L.featureGroup();
        puntos.forEach(function (p, i) {
            marcadores[i] = L.marker([p.lat, p.lng], { icon: crearIcono(p.riesgo, estadoDe(p) !== 'activo') })
                .bindPopup(
                    '<strong>' + escapar(p.paciente) + '</strong><table>' +
                    (p.dni ? '<tr><td>DNI:</td><td>' + escapar(p.dni) + '</td></tr>' : '') +
                    '<tr><td>Edad:</td><td>' + escapar(p.edad || '—') + ' (' + escapar(p.tipo || '—') + ')</td></tr>' +
                    '<tr><td>Localidad:</td><td>' + escapar(p.localidad || '—') + '</td></tr>' +
                    '<tr><td>Hospital:</td><td>' + escapar(p.efector || '—') + '</td></tr>' +
                    '<tr><td>Diagnóstico:</td><td>' + escapar(p.diagnostico || '—') + '</td></tr>' +
                    '<tr><td>Riesgo:</td><td><strong style="color:' + colorRiesgo(p.riesgo) + '">' + escapar(p.riesgo || 'S/D') + '</strong></td></tr>' +
                    '</table>' + (estadoDe(p) !== 'activo' ? '<div style="margin-top:4px;color:#718096;font-size:12px;"><em>' + (estadoDe(p) === 'fallecido' ? 'Fallecido' : 'Desactivado') + '</em></div>' : '') + equiposPopup(p),
                    { maxWidth: 300, minWidth: 240 }
                )
                .addTo(grupo);
        });
        grupo.addTo(mapa);
        grupoPacientes = grupo;
        aplicarFiltros();   // pines y conteos según la leyenda, el buscador y los filtros de arriba

        if (puntos.length > 0) mapa.fitBounds(grupo.getBounds(), { padding: [30, 30] });
        else mapa.setView([-23.3128, -65.3097], 7);   // Centro de Jujuy (igual que el mapa de Bases)

        // Clic en un paciente de la lista: centra el mapa en su pin y abre el popup.
        // Otro clic en el mismo paciente: cierra el popup y vuelve a la vista general del mapa.
        document.querySelectorAll('.sm-paciente-item').forEach(function (item) {
            item.addEventListener('click', function () {
                var m = marcadores[parseInt(item.dataset.punto, 10)];
                if (!m) return;
                if (item.classList.contains('is-active') && m.isPopupOpen()) {
                    item.classList.remove('is-active');
                    mapa.closePopup();
                    var visibles = [];
                    grupoPacientes.eachLayer(function (x) { visibles.push(x.getLatLng()); });
                    if (visibles.length) mapa.fitBounds(L.latLngBounds(visibles), { padding: [30, 30] });
                    else mapa.setView([-23.3128, -65.3097], 7);
                    return;
                }
                document.querySelectorAll('.sm-paciente-item.is-active').forEach(function (a) { a.classList.remove('is-active'); });
                item.classList.add('is-active');
                if (mapaWrap.classList.contains('is-hidden')) btnMapa.click();
                mapa.setView(m.getLatLng(), Math.max(mapa.getZoom(), 13));
                m.openPopup();
            });
        });

        // Mostrar / ocultar el mapa (como en Bases)
        btnMapa.addEventListener('click', function () {
            var oculto = mapaWrap.classList.toggle('is-hidden');
            document.getElementById('mapaPanel').classList.toggle('is-collapsed', oculto);
            document.getElementById('iconoToggleMapa').className = oculto ? 'fas fa-eye' : 'fas fa-eye-slash';
            document.getElementById('textoToggleMapa').textContent = oculto ? 'Mostrar mapa' : 'Ocultar mapa';
            if (!oculto) setTimeout(function () { mapa.invalidateSize(); }, 150);
        });

        crearBarrasH(
            'chartHospital',
            porHospital.map(function (h) { return h.hospital; }),
            porHospital.map(function (h) { return parseInt(h.pacientes, 10); }),
            dashboardColors.secondary,
            'Sin pacientes de salud mental por hospital para los filtros elegidos'
        );
    }

    // ══ Pestañas ══
    // Los gráficos y el mapa se dibujan la primera vez que se muestra su pestaña
    // (Chart.js y Leaflet no pueden medir un contenedor oculto).
    (function () {
        var dibujar    = { perfil: graficosPerfil, mapa: graficosMapa };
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

            // Mantener la pestaña al filtrar, limpiar o recargar
            inputTab.value = tab;
            btnLimpiar.href = btnLimpiar.href.split('?')[0] + '?tab=' + tab;
            var params = new URLSearchParams(window.location.search);
            params.set('tab', tab);
            history.replaceState(null, '', window.location.pathname + '?' + params.toString());

            if (!dibujados[tab]) {
                dibujar[tab]();
                dibujados[tab] = true;
            } else if (tab === 'mapa' && mapa) {
                setTimeout(function () { mapa.invalidateSize(); }, 50);
            }
        }

        // Solo las pestañas internas: "EJESA · Cortes" es un enlace a su propio panel
        document.querySelectorAll('.ml-tab[data-tab]').forEach(function (b) {
            b.addEventListener('click', function () { mostrar(b.dataset.tab); });
        });

        mostrar(inputTab.value === 'mapa' ? 'mapa' : 'perfil');
    })();
</script>
<?= $this->endSection() ?>
