<?php use App\Libraries\Semaforo; ?>
<?= $this->extend('layout/main'); ?>
<?= $this->section('title') ?> ELECTRODEPENDIENTES <?= $this->endSection() ?>
<?= $this->section('menu') ?> <?= $this->include('admin/menu'); ?> <?= $this->endSection() ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="/css/ejesa.css?v=<?= @filemtime(FCPATH . 'css/ejesa.css') ?: '1' ?>">
<!-- Tarjetas, buscador y leyendas del mapa (mismo diseño que el mapa de territorio de Salud mental) -->
<link rel="stylesheet" href="/css/mapa-pacientes.css?v=<?= @filemtime(FCPATH . 'css/mapa-pacientes.css') ?: '1' ?>">

<style>
    /* Listado de pacientes electrodependientes, SOLO CONSULTA (sin alta, edición ni baja).
       Usa la base visual de ejesa.css (panel EJESA). */
    .ep-filtros .ej-filtro-fila { grid-template-columns: 1fr 1fr; }
    .ep-filtros .ep-buscar { grid-column: 1 / -1; }
    .ep-buscar-input { position: relative; }
    .ep-buscar-input i { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 12px; }
    .ep-buscar-input input { padding-left: 30px !important; }
    /* Tablet: 4 columnas (Buscar ocupa dos) y los botones en su propia fila, a la derecha */
    @media (min-width: 768px) and (max-width: 1199px) {
        .ep-filtros .ej-filtro-fila { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .ep-filtros .ep-buscar { grid-column: span 2; }
        .ep-filtros .ej-filtro-acciones { grid-column: 1 / -1; justify-content: flex-end; }
    }
    /* Escritorio ancho: todos los filtros en una fila */
    @media (min-width: 1200px) {
        /* Buscar · Tipo · Localidad · Hospital · Riesgo · CUD · Estado · botones */
        /* Buscar · Tipo · Localidad · Hospital · Riesgo · Diagnóstico (más ancho) · CUD · Estado · botones */
        .ep-filtros .ej-filtro-fila { grid-template-columns: 2fr repeat(4, minmax(0, 1fr)) minmax(0, 1.5fr) repeat(2, minmax(0, 1fr)) auto; }
        .ep-filtros .ep-buscar { grid-column: auto; }
    }
    @media (min-width: 768px) {
        .ep-tabla td.ep-paciente { min-width: 230px; }
        .ep-tabla td.ep-servicio { min-width: 150px; }
        .ep-tabla .ep-acciones { flex-wrap: nowrap; }
    }

    /* Aviso de novedades desde la última visita */
    .ep-novedades {
        display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
        background: #fffaf0; border: 1px solid #f6d9a8; border-left: 5px solid #F2A272; border-radius: 10px;
        padding: 10px 12px; margin-bottom: 14px; font-size: 13px; color: #5b3a12;
    }
    .ep-novedades .chips { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; }
    /* Nuevo / modificado: etiqueta azul o violeta junto al nombre, para no confundirse con el color del riesgo */
    .ep-chip-nuevo      { background: #e3efff; color: #1f5fbf; }
    .ep-chip-modificado { background: #ece8ff; color: #5b3fbf; }

    /* Tabla */
    .ep-paciente strong { display: block; color: #13304d; font-size: 13px; }
    .ep-paciente small { display: block; color: var(--text-muted); font-size: 11.5px; line-height: 1.5; }
    .ep-marca-fila { display: inline-block; margin-top: 3px; }
    /* Fila con el color suave de su riesgo y franja a la izquierda (semáforo: alto rojo, mediano naranja, bajo amarillo, sin evaluar gris) */
    .ep-tabla tr.riesgo-fila td { background: var(--fila); }
    .ep-tabla tr.riesgo-fila td:first-child { box-shadow: inset 4px 0 0 var(--franja); }
    .ep-ref-riesgo { display: flex; flex-wrap: wrap; gap: 6px 14px; align-items: center; font-size: 12px; color: var(--text-muted); padding: 10px 14px 0; }
    .ep-ref-riesgo .cuadro { display: inline-block; width: 14px; height: 14px; border-radius: 3px; vertical-align: -2px; margin-right: 4px; }
    /* Leyenda interactiva: cada nivel filtra el listado por ese riesgo; un segundo clic lo quita */
    .ep-ref-btn { display: inline-flex; align-items: center; gap: 2px; padding: 4px 10px; border: 1px solid transparent; border-radius: 999px; color: var(--text-muted); text-decoration: none; transition: background .15s, border-color .15s, color .15s; }
    .ep-ref-btn:hover { background: #f1f4f8; border-color: #d5dde8; color: #13304d; }
    .ep-ref-btn:focus-visible { outline: 2px solid var(--ej-secundario, #13304d); outline-offset: 2px; }
    .ep-ref-btn.activo { background: var(--ref-suave); border-color: var(--ref-fuerte); color: #13304d; font-weight: 700; }
    .ep-ref-btn.activo::after { content: '\00d7'; margin-left: 6px; font-weight: 700; opacity: .7; }
    .ep-ref-btn small { margin-left: 5px; padding: 0 6px; border-radius: 999px; background: rgba(19,48,77,.07); color: var(--text-muted); font-size: 11px; font-weight: 700; font-variant-numeric: tabular-nums; }
    .ep-ref-btn.activo small { background: rgba(255,255,255,.75); color: #13304d; }
    .ep-ref-grupo { display: inline-flex; flex-wrap: wrap; align-items: center; gap: 6px 8px; }
    .ep-ref-grupo strong { margin-right: 2px; }
    .ep-ref-sep { width: 1px; height: 22px; background: var(--border); }
    .ep-ref-grupo.con-filtro .ep-ref-btn:not(.activo) { opacity: .6; }
    .ep-ref-grupo.con-filtro .ep-ref-btn:not(.activo):hover { opacity: 1; }
    @media (max-width: 767px) { .ep-ref-sep { display: none; } .ep-ref-riesgo { flex-direction: column; align-items: flex-start; } }
    /* Fila del período: atajos y fechas (mismo calendario que EJESA) */
    /* Bloque del período (arriba de la línea punteada): los atajos en una línea y debajo Desde y Hasta.
       Celular: las dos fechas comparten el ancho. */
    .ep-filtros .ej-filtro-fila.ep-fila-fechas { grid-template-columns: 1fr 1fr; row-gap: 8px; }
    .ep-filtros .ep-fila-fechas + .ej-filtro-fila { margin-top: 10px; padding-top: 10px; border-top: 1px dashed #d5dce5; }
    /* Desde / Hasta: mismo alto que los desplegables y ancho justo para dd/mm/aaaa */
    .ep-filtros .ep-fecha-filtro .ej-fecha { max-width: none; flex: 1 1 auto; min-width: 0; }
    .ep-filtros .ep-fecha-filtro input { font-variant-numeric: tabular-nums; }
    /* Desde / Hasta: el rótulo a la izquierda del campo, en la misma línea (igual que Salud mental) */
    .ep-filtros .ep-fecha-filtro { flex-direction: row; align-items: center; gap: 8px; }
    .ep-filtros .ep-fecha-filtro label { min-width: 44px; margin: 0; }
    /* Tablet y escritorio: atajos en la primera línea (ancho completo) y debajo las dos fechas, compactas */
    @media (min-width: 768px) {
        /* La tercera columna (flexible) da a los atajos todo el ancho, así entran en una sola línea */
        .ep-filtros .ej-filtro-fila.ep-fila-fechas { grid-template-columns: 192px 192px minmax(0, 1fr); column-gap: 18px; }
        .ep-filtros .ep-fila-fechas .ej-periodos { grid-column: 1 / -1; }
    }
    .ep-tabla tr.desactivado td { color: #9aa5b5; background: #f7f8fa; }
    .ep-tabla tr.desactivado .ep-paciente strong { color: #9aa5b5; }
    .ep-tabla tr.fila-highlight td { background: #fff8cc !important; }
    .ep-equipo { padding: 3px 0 3px 8px; border-left: 3px solid #cfe0f3; margin-bottom: 4px; font-size: 12px; line-height: 1.45; text-align: left; }
    .ep-equipo strong { color: #13304d; font-weight: 700; }
    .ep-equipo small { display: block; color: var(--text-muted); font-size: 11px; }
    .ep-servicio { font-size: 12px; line-height: 1.5; }
    .ep-servicio .nro { font-weight: 700; font-variant-numeric: tabular-nums; }
    .ep-celda { min-width: 0; }
    .ep-celda small { display: block; color: var(--text-muted); font-size: 11.5px; line-height: 1.45; }
    .ep-acciones { display: flex; gap: 4px; flex-wrap: wrap; justify-content: flex-end; }
    @media (max-width: 767px) {
        .ep-tabla.tarjetas td .ep-celda { text-align: right; max-width: 60%; }
        .ep-tabla.tarjetas td .ep-equipo { text-align: left; }
        .ep-tabla.tarjetas td[data-label=""] { justify-content: flex-start; }
        .ep-acciones { justify-content: flex-start; }
    }
    .ep-acciones a, .ep-acciones button {
        display: inline-flex; align-items: center; gap: 4px; height: 28px; padding: 0 9px; border-radius: 7px;
        font-size: 11.5px; font-weight: 700; border: 1px solid var(--border); background: #fff; color: var(--text-main);
        cursor: pointer; text-decoration: none; white-space: nowrap; font-family: inherit;
    }
    .ep-acciones a:hover, .ep-acciones button:hover { border-color: var(--ej-secundario); color: var(--ej-secundario); }

    /* Mapa */
    #mapa-electro { height: 420px; width: 100%; border-radius: 10px; z-index: 1; }
    @media (min-width: 768px) { #mapa-electro { height: 560px; } }
    /* Tarjetas al costado del mapa: el mismo alto que el mapa */
    #col-mapa .mp-lista { max-height: 560px; }
    #col-mapa .mp-item.is-baja { opacity: .75; }
    #col-mapa .mp-tag.baja { background: #4a5568; }
    #col-mapa .mp-tag.desactivado { background: #a0aec0; }
    @media (max-width: 767px) { #col-mapa .mp-lista { max-height: 320px; } }
    /* Fondo en blanco y negro (como el mapa de Bases): solo las teselas; departamentos y pines conservan su color */
    #mapa-electro .leaflet-tile-pane { filter: grayscale(100%); }
    .ep-leyenda { display: flex; gap: 14px; flex-wrap: wrap; align-items: center; font-size: 12px; color: var(--text-muted); margin-bottom: 10px; }
    .ep-leyenda span { display: inline-flex; align-items: center; gap: 5px; font-weight: 600; }
    .ep-leyenda i.punto { width: 11px; height: 11px; border-radius: 50%; display: inline-block; }
    .ep-capa { display: inline-flex; align-items: center; gap: 5px; border: 1px solid var(--border); background: #fff; border-radius: 999px; padding: 3px 10px; font: inherit; font-size: 12px; font-weight: 700; color: var(--text-main); cursor: pointer; }
    .ep-capa small { color: var(--text-muted); font-weight: 600; }
    .ep-grupo { display: inline-flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .ep-capa[aria-pressed="true"] { background: #e8f0fb; border-color: var(--ej-secundario); box-shadow: inset 0 0 0 1px var(--ej-secundario); }
    .ep-grupo.con-seleccion .ep-capa[aria-pressed="false"] { opacity: .45; }
    a.ep-capa-estado { text-decoration: none; }
    a.ep-capa-estado:hover { border-color: var(--ej-secundario); }
    #col-mapa.ep-cargando .ep-leyenda { opacity: .6; pointer-events: none; cursor: progress; }
    #epListado, #epKpis { transition: opacity .15s; }
    #epListado.ep-buscando, #epKpis.ep-buscando { opacity: .5; }
    .ep-buscar-input i.ep-spinner { left: auto; right: 30px; display: none; }
    .ep-buscar-input.buscando i.ep-spinner { display: inline-block; }
    .ep-limpiar { border: 0; background: none; font: inherit; font-size: 12px; font-weight: 700; color: var(--ej-secundario); cursor: pointer; text-decoration: underline; padding: 3px 4px; }
    .ep-capa:disabled { opacity: .35; cursor: default; }
    .ep-leyenda-sep { width: 1px; height: 20px; background: var(--border); }
    .ep-leyenda-nota { margin-left: auto; font-size: 11.5px; }
    .ep-leyenda .ep-rotulo { color: var(--text-main); font-weight: 700; }
    .ep-leyenda .ep-grupo-botones { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    /* Pantallas angostas: Riesgo en una fila y Estado en otra (cada una entera, sin partirse), con los
       rótulos del mismo ancho para que los botones queden alineados; si una fila no entra, los botones
       que sobran pasan abajo, alineados debajo del primero (nunca se recortan). La nota de "sin coordenadas" va debajo, a la izquierda */
    @media (max-width: 991px) {
        .ep-leyenda { flex-direction: column; align-items: stretch; gap: 8px; }
        .ep-leyenda .ep-leyenda-sep { display: none; }
        .ep-leyenda .ep-grupo { flex-wrap: nowrap; align-items: flex-start; }
        .ep-leyenda .ep-grupo-botones { flex-wrap: wrap; flex: 1 1 auto; min-width: 0; }
        .ep-leyenda .ep-grupo { gap: 6px; }
        .ep-leyenda .ep-grupo .ep-rotulo { flex: 0 0 auto; min-width: 3.6em; padding-top: 4px; }
        .ep-leyenda .ep-grupo-botones { gap: 6px; }
        .ep-leyenda .ep-capa { padding: 3px 9px; font-size: 11.5px; gap: 4px; }
        .ep-leyenda .ep-capa { white-space: nowrap; flex-shrink: 0; }
        #btnVerTodos { align-self: flex-start; }
        .ep-leyenda-nota { margin-left: 0; }
    }
    .leaflet-popup-content strong { color: #13304d; font-size: 0.92rem; }
    .leaflet-popup-content table  { font-size: 0.80rem; margin-top: 4px; }
    .leaflet-popup-content td     { padding: 1px 4px; }

    /* Paginador compacto (mismo estilo que el resto del sistema) */
    .ep-pager { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; padding: 12px 14px; border-top: 1px solid var(--border); }
    .ep-pager-info { font-size: 12.5px; color: var(--text-muted); }
    .ep-pager-info strong { color: var(--text-main); }
    .ep-pager nav { margin-left: auto; }
    .ep-pager .pagination { display: flex; flex-wrap: wrap; gap: 4px; justify-content: flex-end; list-style: none; margin: 0; padding: 0; }
    .ep-pager .pagination li { margin: 0; }
    .ep-pager .pagination a, .ep-pager .pagination span { display: inline-flex; align-items: center; justify-content: center; min-width: 34px; height: 34px; padding: 0 10px; border-radius: 8px; border: 1px solid var(--border); background: #fff; color: var(--text-main); font-size: 13px; font-weight: 600; text-decoration: none; }
    .ep-pager .pagination li a span { border: 0; padding: 0; min-width: 0; height: auto; background: none; color: inherit; }
    .ep-pager .pagination a:hover { border-color: var(--ej-secundario); color: var(--ej-secundario); }
    .ep-pager .pagination li.active a { background: #1a2b45; border-color: #1a2b45; color: #fff; }
    @media (max-width: 600px) { .ep-pager { justify-content: center; } .ep-pager nav { margin: 0; } .ep-pager .pagination { justify-content: center; } }
</style>

<?php
$num = static fn ($n) => number_format((float) $n, 0, ',', '.');
$k   = $kpis ?? [];
$pct = static fn ($n, $t) => $t > 0 ? round($n * 100 / $t) . '%' : '—';

// Filtros vigentes (para el Excel, los chips y el enlace de cada chip)
$filtros = array_filter([
    'buscar'        => $filtro_buscar,
    'tipo'          => $filtro_tipo,
    'localidad'     => $filtro_localidad,
    'efector'       => $filtro_efector,
    'factor_riesgo' => $filtro_factor,
    'cud'           => $filtro_cud,
    'obra_social'   => $filtro_obra_social,
    'diagnostico'   => $filtro_diagnostico,
    'seguimiento'   => $filtro_seguimiento,
    'm_riesgo'      => implode(',', $mapaSel['riesgo'] ?? []),
    'm_estado'      => implode(',', $mapaSel['estado'] ?? []),
], static fn ($v) => $v !== null && $v !== '');
// Estado y período viajan siempre, aunque estén vacíos: vacío = "todos" / "todo el padrón";
// sin el parámetro el servidor usa los valores por defecto (activo y año en curso)
$filtros += ['estado' => $filtro_estado, 'desde' => $filtro_desde, 'hasta' => $filtro_hasta];
$urlLista  = base_url(route_to('electrodependiente_list'));
$sinFiltro = static function (string $clave) use ($filtros, $urlLista) {
    $q = http_build_query(array_diff_key($filtros, [$clave => 1]));

    return $urlLista . ($q ? '?' . $q : '');
};
// Mismos filtros con algunos valores cambiados (ej.: ['estado' => ''] = todos los estados)
$conFiltro = static function (array $cambios) use ($filtros, $urlLista) {
    return $urlLista . '?' . http_build_query($cambios + $filtros);
};

// Período: año en curso por defecto y atajos (fecha de alta en el registro)
$anio = (int) date('Y');
$periodos = [
    'Este año'         => [$anio . '-01-01', $anio . '-12-31'],
    'Año anterior'     => [($anio - 1) . '-01-01', ($anio - 1) . '-12-31'],
    'Últimos 12 meses' => [date('Y-m-d', strtotime('-12 months +1 day')), date('Y-m-d')],
    'Todo el padrón'   => ['', ''],
];
$esPeriodoDefecto = $filtro_desde === $periodos['Este año'][0] && $filtro_hasta === $periodos['Este año'][1];
$fechaTxt = static fn ($iso) => $iso ? date('d/m/Y', strtotime($iso)) : '';

$nombreDe = static function ($lista, $id, $campoId, $campoNombre) {
    foreach ($lista as $x) {
        $x = (array) $x;
        if ((string) ($x[$campoId] ?? '') === (string) $id) return $x[$campoNombre];
    }

    return '#' . $id;
};
$chips = [];
// Período de alta: quitarlo muestra todo el padrón
if ($filtro_desde !== '' || $filtro_hasta !== '') {
    $txtPeriodo = $filtro_desde !== '' && $filtro_hasta !== '' ? $fechaTxt($filtro_desde) . ' al ' . $fechaTxt($filtro_hasta)
        : ($filtro_desde !== '' ? 'desde el ' . $fechaTxt($filtro_desde) : 'hasta el ' . $fechaTxt($filtro_hasta));
    $chips[] = ['Alta: ' . $txtPeriodo, $conFiltro(['desde' => '', 'hasta' => ''])];
}
// Estado: quitarlo muestra todos los estados
if ($filtro_estado)      $chips[] = ['Estado: ' . ucfirst($filtro_estado), $conFiltro(['estado' => ''])];
if ($filtro_buscar)      $chips[] = ['Buscar: “' . $filtro_buscar . '”', 'buscar'];
if ($filtro_tipo)        $chips[] = ['Tipo: ' . $filtro_tipo, 'tipo'];
if ($filtro_localidad)   $chips[] = ['Localidad: ' . $nombreDe($localidades, $filtro_localidad, 'localidad_id', 'nombre'), 'localidad'];
if ($filtro_efector)     $chips[] = ['Hospital: ' . $nombreDe($efectores, $filtro_efector, 'efector_id', 'nombre'), 'efector'];
if ($filtro_factor)      $chips[] = ['Riesgo: ' . ($filtro_factor === 'SIN_DATO' ? 'Sin dato' : $filtro_factor), 'factor_riesgo'];
if ($filtro_cud)         $chips[] = ['CUD: ' . $filtro_cud, 'cud'];
if ($filtro_obra_social) $chips[] = ['Obra social: ' . $nombreDe($obras_sociales, $filtro_obra_social, 'obra_social_id', 'nombre'), 'obra_social'];
if ($filtro_diagnostico !== '') $chips[] = ['Diagnóstico: ' . ($filtro_diagnostico === 'SIN' ? 'Sin diagnóstico' : $nombreDe($diagnosticos, $filtro_diagnostico, 'diagnostico_id', 'nombre')), 'diagnostico'];
if ($filtro_seguimiento) $chips[] = ['Seguimiento: ' . $filtro_seguimiento, 'seguimiento'];
// Selección hecha en la leyenda del mapa
$selR = $mapaSel['riesgo'] ?? [];
$selE = $mapaSel['estado'] ?? [];
$txtR = ['ALTO' => 'ALTO', 'MEDIANO' => 'MEDIANO', 'BAJO' => 'BAJO', 'SD' => 'Sin dato'];
$txtE = ['activo' => 'Activos', 'fallecido' => 'Fallecidos', 'desactivado' => 'Desactivados'];
// Los botones elegidos se suman: ALTO + Sin dato = los ALTO del mapa y los que no están en el mapa
if ($selR) {
    // Niveles + Sin dato = todos los de esos niveles (con o sin coordenadas)
    $nivelesSel = array_values(array_diff($selR, ['SD']));
    $chips[] = [in_array('SD', $selR, true) && $nivelesSel
        ? 'Mapa · riesgo: ' . implode(' o ', $nivelesSel) . ' (en el mapa y sin coordenadas)'
        : 'Mapa · riesgo: ' . implode(' o ', array_map(static fn ($v) => $txtR[$v], $selR)), 'm_riesgo'];
}
if ($selE) $chips[] = ['Mapa · estado: ' . implode(' o ', array_map(static fn ($v) => $txtE[$v], $selE)), 'm_estado'];

// Riesgo con el semáforo común (App\Libraries\Semaforo): ALTO rojo, MEDIANO naranja, BAJO amarillo, sin dato gris
$chipRiesgo = static function ($r) {
    $r = strtoupper((string) $r);

    return in_array($r, ['ALTO', 'MEDIANO', 'BAJO'], true)
        ? '<span class="ej-chip ' . $r . '">' . $r . '</span>'
        : '<span class="ej-chip PENDIENTE">Sin dato</span>';
};
$total = $k['total'] ?? 0;
?>

<div class="ej-breadcrumb">
    <a href="<?= base_url(route_to('home')); ?>" class="fas fa-home" aria-label="Inicio"></a>
    <a href="<?= base_url(route_to('inicio_views')); ?>">Inicio</a> ›
    <a href="<?= base_url(route_to('saludmental_views')); ?>">Salud mental</a> ›
    <a href="<?= base_url(route_to('ejesa_views')); ?>">EJESA</a> ›
    <strong>Electrodependientes</strong>
    <span hidden data-topbar-padre="Salud mental" data-topbar-vista="EJESA"></span>
</div>

<div class="ej-panel">
    <div class="ej-panel-header">
        <span class="ej-panel-title"><i class="fas fa-plug"></i> ELECTRODEPENDIENTES · PACIENTES</span>
        <span class="ej-datos-al" id="epTotalCab"><i class="fas fa-users"></i> <?= $num($total) ?> paciente<?= $total == 1 ? '' : 's' ?><?= $chips ? ' con los filtros' : '' ?></span>
    </div>

    <div class="ej-panel-body">

        <?php if (session()->has('msg')): $msg = session('msg'); ?>
            <div class="notification is-<?= esc($msg['type'], 'attr') ?> is-light"><?= $msg['body'] ?></div>
        <?php endif; ?>

        <div class="ej-toolbar">
            <a class="bl-btn ghost" href="<?= base_url(route_to('saludmental_views')) ?>"><i class="fas fa-arrow-left"></i> Volver</a>
            <a class="bl-btn green" id="epExcel" href="<?= base_url(route_to('electrodependiente_export')) . ($filtros ? '?' . http_build_query($filtros) : '') ?>"><i class="fas fa-file-excel"></i> Excel</a>
            <a class="bl-btn navy" href="<?= base_url(route_to('ejesa_views')) ?>" title="Cortes programados, afectados y auditoría de EJESA"><i class="fas fa-bolt"></i> EJESA · Cortes</a>
            <button type="button" class="bl-btn ghost" id="btnToggleMapa"><i class="fas fa-map-marked-alt"></i> <span id="lblToggleMapa">Mostrar mapa</span></button>
        </div>

        <?php if ($nuevas > 0 || $modificadas > 0): ?>
            <div class="ep-novedades">
                <div class="chips">
                    <i class="fas fa-bell"></i>
                    <strong>Desde tu última visita</strong>
                    <span>(<?= $ultimaVista == '2000-01-01 00:00:00' ? 'primera vez' : date('d/m/Y H:i', strtotime($ultimaVista)) ?>):</span>
                    <?php if ($nuevas > 0): ?><span class="ej-chip ep-chip-nuevo"><?= $num($nuevas) ?> nuevo<?= $nuevas > 1 ? 's' : '' ?></span><?php endif; ?>
                    <?php if ($modificadas > 0): ?><span class="ej-chip ep-chip-modificado"><?= $num($modificadas) ?> modificado<?= $modificadas > 1 ? 's' : '' ?></span><?php endif; ?>
                    <small style="color:#8a6a3c;">En la tabla llevan la etiqueta azul «Nuevo» o violeta «Modificado» junto al nombre.</small>
                </div>
                <a href="<?= base_url(route_to('electrodependiente_visto')) ?>" class="bl-btn sm navy"><i class="fas fa-check"></i> Marcar como visto</a>
            </div>
        <?php endif; ?>

        <!-- ── Indicadores (con los filtros aplicados) ── -->
        <div class="ej-kpi-cards de-3" id="epKpis">
            <!-- Activos, bajas y fallecidos por separado (suman el total del padrón, sin el filtro de estado);
                 cada uno aplica ese estado al listado -->
            <?php $totalEstados = array_sum($conteoEstado ?? []); ?>
            <a class="ej-kpi-card verde" href="<?= esc($conFiltro(['estado' => 'activo']), 'attr') ?>" title="Ver solo los activos">
                <div class="ej-kpi-icono"><i class="fas fa-users"></i></div>
                <div class="ej-kpi-contenido">
                    <div class="ej-kpi-lbl">Activos</div>
                    <div class="ej-kpi-val"><?= $num($conteoEstado['activo'] ?? 0) ?></div>
                    <div class="ej-kpi-sub">de <?= $num($totalEstados) ?> en el padrón</div>
                </div>
            </a>
            <a class="ej-kpi-card ambar" href="<?= esc($conFiltro(['estado' => 'desactivado']), 'attr') ?>" title="Ver solo las bajas">
                <div class="ej-kpi-icono"><i class="fas fa-user-slash"></i></div>
                <div class="ej-kpi-contenido">
                    <div class="ej-kpi-lbl">Bajas</div>
                    <div class="ej-kpi-val"><?= $num($conteoEstado['desactivado'] ?? 0) ?></div>
                    <div class="ej-kpi-sub">desactivados del registro</div>
                </div>
            </a>
            <a class="ej-kpi-card gris" href="<?= esc($conFiltro(['estado' => 'fallecido']), 'attr') ?>" title="Ver solo los fallecidos">
                <div class="ej-kpi-icono"><i class="fas fa-cross"></i></div>
                <div class="ej-kpi-contenido">
                    <div class="ej-kpi-lbl">Fallecidos</div>
                    <div class="ej-kpi-val"><?= $num($conteoEstado['fallecido'] ?? 0) ?></div>
                    <div class="ej-kpi-sub">con fallecimiento registrado</div>
                </div>
            </a>
            <a class="ej-kpi-card rojo" href="<?= $urlLista . '?' . http_build_query(['factor_riesgo' => 'ALTO'] + $filtros) ?>" title="Ver solo los de riesgo ALTO">
                <div class="ej-kpi-icono"><i class="fas fa-heartbeat"></i></div>
                <div class="ej-kpi-contenido">
                    <div class="ej-kpi-lbl">Riesgo alto</div>
                    <div class="ej-kpi-val"><?= $num($k['alto'] ?? 0) ?> <small>(<?= $pct($k['alto'] ?? 0, $total) ?>)</small></div>
                    <div class="ej-kpi-sub"><?= $num($k['sin_riesgo'] ?? 0) ?> sin riesgo cargado</div>
                </div>
            </a>
            <div class="ej-kpi-card teal">
                <div class="ej-kpi-icono"><i class="fas fa-bolt"></i></div>
                <div class="ej-kpi-contenido">
                    <div class="ej-kpi-lbl">Servicio eléctrico verificado</div>
                    <div class="ej-kpi-val"><?= $num($k['verificados'] ?? 0) ?> <small>(<?= $pct($k['verificados'] ?? 0, $total) ?>)</small></div>
                    <div class="ej-kpi-sub"><?= $num($k['con_servicio'] ?? 0) ?> con Nº cargado · EJESA solo encuentra los verificados</div>
                </div>
            </div>
            <div class="ej-kpi-card azul">
                <div class="ej-kpi-icono"><i class="fas fa-map-marker-alt"></i></div>
                <div class="ej-kpi-contenido">
                    <div class="ej-kpi-lbl">Con ubicación</div>
                    <div class="ej-kpi-val"><?= $num($k['con_ubicacion'] ?? 0) ?> <small>(<?= $pct($k['con_ubicacion'] ?? 0, $total) ?>)</small></div>
                    <div class="ej-kpi-sub">sin coordenadas quedan "a revisar" en los cortes</div>
                </div>
            </div>
        </div>

        <!-- ── Filtros ── -->
        <form method="GET" action="<?= $urlLista ?>" class="ej-filtro-bar ep-filtros" id="epFiltros">
            <!-- Período (fecha de alta en el registro): atajos, Desde y Hasta en la fila de arriba, separada
                 de los demás filtros por la línea punteada. Año en curso por defecto. -->
            <div class="ej-filtro-fila ep-fila-fechas">
                <div class="ej-periodos">
                    <span class="ej-filtro-label">Período de alta</span>
                    <?php foreach ($periodos as $nombre => [$d, $h]): ?>
                        <button type="button" class="ej-periodo <?= $filtro_desde === $d && $filtro_hasta === $h ? 'is-active' : '' ?>"
                                data-desde="<?= $d ?>" data-hasta="<?= $h ?>"><?= esc($nombre) ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="ej-filtro ep-fecha-filtro <?= $esPeriodoDefecto ? '' : 'activo' ?>">
                    <label for="ep-desde">Desde</label>
                    <div class="ej-fecha">
                        <input type="text" id="ep-desde" value="<?= esc($fechaTxt($filtro_desde)) ?>" placeholder="dd/mm/aaaa" autocomplete="off" inputmode="numeric">
                        <i class="far fa-calendar-alt" aria-hidden="true"></i>
                    </div>
                    <input type="hidden" name="desde" value="<?= esc($filtro_desde) ?>">
                </div>
                <div class="ej-filtro ep-fecha-filtro <?= $esPeriodoDefecto ? '' : 'activo' ?>">
                    <label for="ep-hasta">Hasta</label>
                    <div class="ej-fecha">
                        <input type="text" id="ep-hasta" value="<?= esc($fechaTxt($filtro_hasta)) ?>" placeholder="dd/mm/aaaa" autocomplete="off" inputmode="numeric">
                        <i class="far fa-calendar-alt" aria-hidden="true"></i>
                    </div>
                    <input type="hidden" name="hasta" value="<?= esc($filtro_hasta) ?>">
                </div>
            </div>
            <div class="ej-filtro-fila">
                <div class="ej-filtro ep-buscar <?= $filtro_buscar ? 'activo' : '' ?>">
                    <label for="f-buscar">Buscar</label>
                    <div class="ep-buscar-input"><i class="fas fa-search"></i>
                        <input type="search" id="f-buscar" name="buscar" placeholder="Nombre, DNI o Nº de servicio…" value="<?= esc($filtro_buscar) ?>" autocomplete="off">
                        <i class="fas fa-circle-notch fa-spin ep-spinner" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="ej-filtro <?= $filtro_tipo ? 'activo' : '' ?>">
                    <label for="f-tipo">Tipo</label>
                    <select id="f-tipo" name="tipo"><option value="">Todos</option><?php foreach ($tipos as $t): ?><option value="<?= esc($t, 'attr') ?>" <?= $filtro_tipo == $t ? 'selected' : '' ?>><?= esc($t) ?></option><?php endforeach; ?></select>
                </div>
                <div class="ej-filtro <?= $filtro_localidad ? 'activo' : '' ?>">
                    <label for="f-loc">Localidad</label>
                    <select id="f-loc" name="localidad"><option value="">Todas</option><?php foreach ($localidades as $l): ?><option value="<?= $l['localidad_id'] ?>" <?= $filtro_localidad == $l['localidad_id'] ? 'selected' : '' ?>><?= esc($l['nombre']) ?></option><?php endforeach; ?></select>
                </div>
                <div class="ej-filtro <?= $filtro_efector ? 'activo' : '' ?>">
                    <label for="f-efector">Hospital</label>
                    <select id="f-efector" name="efector"><option value="">Todos</option><?php foreach ($efectores as $ef): ?><option value="<?= $ef->efector_id ?>" <?= $filtro_efector == $ef->efector_id ? 'selected' : '' ?>><?= esc($ef->nombre) ?></option><?php endforeach; ?></select>
                </div>
                <div class="ej-filtro <?= $filtro_factor ? 'activo' : '' ?>">
                    <label for="f-riesgo">Riesgo</label>
                    <select id="f-riesgo" name="factor_riesgo"><option value="">Todos</option><?php foreach ($factores as $fr): ?><option value="<?= esc($fr, 'attr') ?>" <?= $filtro_factor == $fr ? 'selected' : '' ?>><?= esc($fr) ?></option><?php endforeach; ?><option value="SIN_DATO" <?= $filtro_factor === 'SIN_DATO' ? 'selected' : '' ?>>Sin dato</option></select>
                </div>
                <!-- Diagnóstico: principal o cualquiera de los del paciente; ordenados por cantidad de pacientes -->
                <div class="ej-filtro <?= $filtro_diagnostico !== '' ? 'activo' : '' ?>">
                    <label for="f-dx">Diagnóstico</label>
                    <select id="f-dx" name="diagnostico" title="Pacientes que tienen ese diagnóstico (principal o secundario)" data-buscador="Buscar diagnóstico…">
                        <option value="">Todos</option>
                        <option value="SIN" <?= $filtro_diagnostico === 'SIN' ? 'selected' : '' ?>>Sin diagnóstico</option>
                        <?php foreach ($diagnosticosOpciones as $o): ?>
                            <option value="<?= (int) $o['id'] ?>" <?= $filtro_diagnostico === (string) $o['id'] ? 'selected' : '' ?>><?= esc($o['nombre']) ?> (<?= (int) $o['pacientes'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="ej-filtro <?= $filtro_cud ? 'activo' : '' ?>">
                    <label for="f-cud">CUD</label>
                    <select id="f-cud" name="cud"><option value="">Todos</option><option value="SI" <?= $filtro_cud == 'SI' ? 'selected' : '' ?>>Sí</option><option value="NO" <?= $filtro_cud == 'NO' ? 'selected' : '' ?>>No</option></select>
                </div>
                <div class="ej-filtro <?= $filtro_estado !== 'activo' ? 'activo' : '' ?>">
                    <label for="f-estado">Estado</label>
                    <select id="f-estado" name="estado"><option value="">Todos</option><option value="activo" <?= $filtro_estado == 'activo' ? 'selected' : '' ?>>Activo</option><option value="desactivado" <?= $filtro_estado == 'desactivado' ? 'selected' : '' ?>>Desactivado</option><option value="fallecido" <?= $filtro_estado == 'fallecido' ? 'selected' : '' ?>>Fallecido</option></select>
                </div>
                <div class="ej-filtro-acciones">
                    <button type="submit" class="bl-btn teal" title="Filtrar"><i class="fas fa-filter"></i> Filtrar</button>
                    <a href="<?= $urlLista ?>" class="bl-btn ghost" id="btnLimpiar" title="Limpiar filtros"><i class="fas fa-times"></i> Limpiar</a>
                </div>
            </div>
            <?php if ($selR): ?><input type="hidden" name="m_riesgo" value="<?= esc(implode(',', $selR)) ?>"><?php endif; ?>
            <?php if ($selE): ?><input type="hidden" name="m_estado" value="<?= esc(implode(',', $selE)) ?>"><?php endif; ?>
        </form>

        <div id="epChips">
        <?php if ($chips): ?>
            <div class="ej-activos" aria-label="Filtros aplicados">
                <span><i class="fas fa-filter"></i> Filtros aplicados:</span>
                <?php foreach ($chips as [$texto, $clave]):
                    // $clave es el nombre del filtro a quitar, o ya la URL completa (estado y período)
                    $urlQuitar = str_starts_with($clave, 'http') ? $clave : $sinFiltro($clave);
                ?>
                    <a class="ej-activo" href="<?= esc($urlQuitar, 'attr') ?>" title="Quitar este filtro"><?= esc($texto) ?> <span><i class="fas fa-times"></i></span></a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        </div>

        <?php
        // Pacientes georreferenciados (todos los que cumplen los filtros). Coordenadas "lat, lng";
        // las que no son válidas (por ejemplo, cargadas sin punto decimal) no se dibujan y se avisa.
        // Los que no tienen coordenadas (o las tienen mal cargadas) van a $sinUbicacionMapa: no tienen pin,
        // pero aparecen como tarjeta al elegir "Sin dato" en la leyenda (como S/D en Salud mental).
        $puntosMapa = [];
        $sinUbicacionMapa = [];
        $coordInvalidas = 0;
        $cuentaMapa = ['ALTO' => 0, 'MEDIANO' => 0, 'BAJO' => 0, 'SD' => 0];
        $cuentaBaja = ['fallecido' => 0, 'desactivado' => 0];
        foreach ($pacientesMapa ?? [] as $p) {
            $c = array_map('trim', explode(',', (string) $p['coordenadas']));
            $lat = isset($c[0]) && is_numeric($c[0]) ? (float) $c[0] : null;
            $lng = isset($c[1]) && is_numeric($c[1]) ? (float) $c[1] : null;
            $sinCoordenadas = trim((string) $p['coordenadas']) === '';
            $valida = !$sinCoordenadas && $lat !== null && $lng !== null && abs($lat) <= 90 && abs($lng) <= 180 && !($lat == 0 && $lng == 0);
            if (!$sinCoordenadas && !$valida) {
                $coordInvalidas++;
            }
            $r = strtoupper((string) $p['riesgo']);
            $r = in_array($r, ['ALTO', 'MEDIANO', 'BAJO'], true) ? $r : 'SD';
            // Un fallecido cuenta solo como fallecido aunque también esté desactivado
            $baja = ($p['estado_vital'] ?? '') === 'fallecido' ? 'fallecido' : ($p['estado'] !== 'activo' ? 'desactivado' : null);
            if (!$valida) {
                $cuentaMapa['SD']++;
                $sinUbicacionMapa[] = [
                    'id' => (int) $p['id'], 'paciente' => $p['paciente'], 'dni' => $p['dni'] ?? '', 'edad' => $p['edad'] ?? '',
                    'localidad' => $p['localidad_nombre'] ?? '', 'efector' => $p['efector_nombre'] ?? '', 'diagnostico' => $p['diagnostico_nombre'] ?? '',
                    'riesgo' => $r, 'fallecido' => ($p['estado_vital'] ?? '') === 'fallecido', 'activo' => $p['estado'] === 'activo', 'baja' => $baja,
                    'servicio' => (string) ($p['nro_servicio'] ?? ''),
                    'lat' => null, 'lng' => null, 'coordInvalida' => !$sinCoordenadas,
                    'historial' => base_url(route_to('electrodependiente_historial', (int) $p['id'])),
                ];
                continue;
            }
            $cuentaMapa[$r]++;
            if ($baja) {
                $cuentaBaja[$baja]++;
            }
            $puntosMapa[] = [
                'id' => (int) $p['id'], 'paciente' => $p['paciente'], 'dni' => $p['dni'] ?? '', 'edad' => $p['edad'] ?? '',
                'localidad' => $p['localidad_nombre'] ?? '', 'efector' => $p['efector_nombre'] ?? '', 'diagnostico' => $p['diagnostico_nombre'] ?? '',
                'riesgo' => $r, 'fallecido' => ($p['estado_vital'] ?? '') === 'fallecido', 'activo' => $p['estado'] === 'activo', 'baja' => $baja,
                'servicio' => (string) ($p['nro_servicio'] ?? ''),
                'lat' => $lat, 'lng' => $lng,
                'historial' => base_url(route_to('electrodependiente_historial', (int) $p['id'])),
            ];
        }
        $cuentaActivos = count($puntosMapa) - $cuentaBaja['fallecido'] - $cuentaBaja['desactivado'];
        ?>
        <!-- ── Mapa (se abre a pedido) ── -->
        <div class="ej-bloque" id="col-mapa" hidden>
            <div class="ej-bloque-titulo">
                <span><i class="fas fa-map-marked-alt"></i> <em id="epCuentaMapa" style="font-style:normal;">Pacientes georreferenciados (<?= $num(count($puntosMapa)) ?>)</em></span>
                <span class="ej-chip neutro"><?= $chips ? 'con los filtros aplicados' : 'todos los pacientes' ?> · departamentos por región sanitaria</span>
            </div>
            <div class="ej-bloque-body">
                <div class="ep-leyenda">
                    <span class="ep-grupo" data-grupo="riesgo">
                    <span class="ep-rotulo">Riesgo:</span>
                    <span class="ep-grupo-botones">
                    <?php foreach (['ALTO' => [Semaforo::color('ALTO'), 'ALTO'], 'MEDIANO' => [Semaforo::color('MEDIANO'), 'MEDIANO'], 'BAJO' => [Semaforo::color('BAJO'), 'BAJO'], 'SD' => [Semaforo::color('PENDIENTE'), 'Sin dato']] as $r => [$color, $txt]): ?>
                        <button type="button" class="ep-capa" data-riesgo="<?= $r ?>" aria-pressed="<?= in_array($r, $selR, true) ? 'true' : 'false' ?>" title="<?= $r === 'SD' ? 'Pacientes sin riesgo cargado o sin coordenadas (los que no están en el mapa). Con un nivel elegido: agrega los de ese nivel sin coordenadas (ALTO + Sin dato = todos los ALTO)' : 'Ver solo este nivel (se puede combinar)' ?>" <?= $cuentaMapa[$r] ? '' : 'disabled' ?>>
                            <i class="punto" style="background:<?= $color ?>;"></i><?= $txt ?> <small><?= $cuentaMapa[$r] ?></small>
                        </button>
                    <?php endforeach; ?>
                    </span>
                    </span>
                    <span class="ep-leyenda-sep" aria-hidden="true"></span>
                    <!-- Estado: es el mismo filtro "Estado" de arriba (marcado según ese filtro, Activo por defecto).
                         Cada botón recarga con ese estado y vuelve al mapa; el marcado lo quita (todos).
                         Las cantidades son las de la leyenda de la tabla (todos los pacientes, con los demás filtros). -->
                    <span class="ep-grupo <?= $filtro_estado !== '' ? 'con-seleccion' : '' ?>" data-grupo="estado">
                    <span class="ep-rotulo">Estado:</span>
                    <span class="ep-grupo-botones">
                    <?php foreach ([
                        'activo'      => ['Activos',      'fa-user-check', '#2f855a'],
                        'fallecido'   => ['Fallecidos',   'fa-cross',      '#4a5568'],
                        'desactivado' => ['Desactivados', 'fa-user-slash', '#718096'],
                    ] as $valorEstado => [$txtEstado, $icono, $color]):
                        $marcado = $filtro_estado === $valorEstado; ?>
                        <a class="ep-capa ep-capa-estado" aria-pressed="<?= $marcado ? 'true' : 'false' ?>"
                           href="<?= esc($conFiltro(['estado' => $marcado ? '' : $valorEstado, 'mapa' => '1']), 'attr') ?>"
                           title="<?= $marcado ? 'Quitar el filtro de estado (ver todos)' : 'Filtrar: solo ' . strtolower($txtEstado) ?>">
                            <i class="fas <?= $icono ?>" style="color:<?= $color ?>;"></i><?= $txtEstado ?> <small><?= $num($conteoEstado[$valorEstado] ?? 0) ?></small>
                        </a>
                    <?php endforeach; ?>
                    </span>
                    </span>
                    <button type="button" class="ep-limpiar" id="btnVerTodos" hidden><i class="fas fa-undo"></i> Ver todos</button>
                    <span class="ep-leyenda-nota">
                        <?= $num(count($sinUbicacionMapa) - $coordInvalidas) ?> sin coordenadas cargadas (en "Sin dato")<?= $coordInvalidas ? ' · <strong style="color:#c05621;">' . $coordInvalidas . ' con coordenadas inválidas</strong> (por ejemplo, sin punto decimal): no se dibujan' : '' ?>
                    </span>
                </div>
                <div class="mp-grid">
                    <!-- Izquierda: buscador por nombre o DNI y tarjetas de los pacientes del mapa -->
                    <div>
                        <div class="mp-busqueda">
                            <i class="fas fa-search"></i>
                            <input type="search" id="mpBuscar" placeholder="Buscar por nombre o DNI…" autocomplete="off"
                                   value="<?= esc($filtro_buscar) ?>" aria-label="Buscar paciente por nombre o DNI">
                            <button type="button" id="mpLimpiar" title="Limpiar búsqueda" aria-label="Limpiar búsqueda" <?= $filtro_buscar === '' ? 'hidden' : '' ?>><i class="fas fa-times"></i></button>
                        </div>
                        <div class="mp-busqueda-info" id="mpInfo" aria-live="polite"></div>
                        <div class="mp-lista" id="mpLista"></div>
                    </div>
                    <!-- Derecha: leyenda de regiones y mapa -->
                    <div>
                        <div class="mp-leyenda">
                            <?php foreach (['CENTRO' => '#90CAF9', 'VALLE' => '#A5D6A7', 'RAMAL I' => '#F48FB1', 'RAMAL II' => '#CE93D8', 'QUEBRADA' => '#FFAB91', 'PUNA' => '#f1e571'] as $nombre => $color): ?>
                                <div class="mp-leyenda-item"><span class="mp-leyenda-color" style="background:<?= $color ?>;"></span> <?= $nombre ?></div>
                            <?php endforeach; ?>
                        </div>
                        <div id="mapa-electro"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Listado ── -->
        <div class="ej-bloque" id="epListado">
            <div class="ej-bloque-titulo">
                <span><i class="fas fa-user-injured"></i> Pacientes (<?= $num($total) ?>)</span>
                <span class="ej-chip neutro">ordenado por nombre · página <?= $pager->getCurrentPage() ?> de <?= max(1, $pager->getPageCount()) ?></span>
            </div>
            <?php
            // Leyenda interactiva (todas las páginas, conserva los demás filtros). Cada botón muestra cuántos
            // pacientes hay con los demás filtros; si ya está activo, el enlace lo quita.
            // Riesgo: "Sin evaluar" usa el valor SIN_DATO del filtro.
            $refRiesgo = ['ALTO' => 'ALTO', 'MEDIANO' => 'MEDIANO', 'BAJO' => 'BAJO', 'PENDIENTE' => 'SIN_DATO'];
            // Estado: Activo viene marcado por defecto; quitarlo muestra todos los estados
            $refEstado = [
                'activo'      => ['Activo',      'fa-user-check', '#e3f6ec', '#2f855a'],
                'desactivado' => ['Desactivado', 'fa-user-slash', '#eceff3', '#718096'],
                'fallecido'   => ['Fallecido',   'fa-cross',      '#e2e8f0', '#4a5568'],
            ];
            ?>
            <div class="ep-ref-riesgo" aria-label="Leyenda del listado">
                <span class="ep-ref-grupo <?= in_array($filtro_factor, $refRiesgo, true) ? 'con-filtro' : '' ?>" role="group" aria-label="Filtrar por riesgo (color de la fila)">
                    <strong title="El color de cada fila indica su riesgo">Riesgo:</strong>
                    <?php foreach ($refRiesgo as $nivelRef => $valorFiltro):
                        $refActivo = $filtro_factor === $valorFiltro;
                        $refUrl    = $refActivo ? $sinFiltro('factor_riesgo') : $conFiltro(['factor_riesgo' => $valorFiltro]);
                        $refTxt    = Semaforo::etiqueta($nivelRef);
                    ?>
                        <a class="ep-ref-btn <?= $refActivo ? 'activo' : '' ?>" href="<?= esc($refUrl . '#epListado', 'attr') ?>"
                           style="--ref-suave:<?= Semaforo::color($nivelRef, 'suave') ?>;--ref-fuerte:<?= Semaforo::color($nivelRef) ?>;"
                           aria-pressed="<?= $refActivo ? 'true' : 'false' ?>"
                           title="<?= esc($refActivo ? 'Quitar el filtro de riesgo ' . $refTxt : 'Ver solo los pacientes de riesgo ' . $refTxt, 'attr') ?>">
                            <span class="cuadro" style="background:<?= Semaforo::color($nivelRef, 'suave') ?>;box-shadow:inset 3px 0 0 <?= Semaforo::color($nivelRef) ?>"></span><?= esc($refTxt) ?>
                            <small><?= $num($conteoRiesgo[$valorFiltro] ?? 0) ?></small>
                        </a>
                    <?php endforeach ?>
                </span>
                <span class="ep-ref-sep" aria-hidden="true"></span>
                <span class="ep-ref-grupo <?= $filtro_estado !== '' ? 'con-filtro' : '' ?>" role="group" aria-label="Filtrar por estado">
                    <strong>Estado:</strong>
                    <?php foreach ($refEstado as $valorEstado => [$txtEstado, $icono, $suave, $fuerte]):
                        $refActivo = $filtro_estado === $valorEstado;
                        $refUrl    = $conFiltro(['estado' => $refActivo ? '' : $valorEstado]);
                    ?>
                        <a class="ep-ref-btn <?= $refActivo ? 'activo' : '' ?>" href="<?= esc($refUrl . '#epListado', 'attr') ?>"
                           style="--ref-suave:<?= $suave ?>;--ref-fuerte:<?= $fuerte ?>;"
                           aria-pressed="<?= $refActivo ? 'true' : 'false' ?>"
                           title="<?= esc($refActivo ? 'Quitar el filtro de estado (ver todos)' : 'Ver solo los pacientes en estado ' . $txtEstado, 'attr') ?>">
                            <i class="fas <?= $icono ?>" style="color:<?= $fuerte ?>;margin-right:4px;"></i><?= $txtEstado ?>
                            <small><?= $num($conteoEstado[$valorEstado] ?? 0) ?></small>
                        </a>
                    <?php endforeach ?>
                </span>
            </div>
            <div class="ej-tabla-wrap">
            <table class="ej-tabla tarjetas ep-tabla">
                <thead><tr>
                    <th>Paciente</th><th>Localidad / hospital</th><th>Diagnóstico</th><th>CUD</th><th>Riesgo</th>
                    <th>Servicio eléctrico</th><th>Equipos</th><th>Estado</th><th></th>
                </tr></thead>
                <tbody>
                <?php foreach ($registros as $r):
                    $esNuevo      = $r->created_at > $ultimaVista;
                    $esModificado = !$esNuevo && ($r->updated_at > $ultimaVista) && ($r->updated_at != $r->created_at);
                    $tieneGeo     = !empty($r->coordenadas);
                    $equipos      = $r->equipos ?? [];
                    $clase        = $r->estado === 'desactivado' ? 'desactivado' : 'riesgo-fila';
                    $colorFila    = '--fila:' . Semaforo::color($r->factor_riesgo, 'suave') . ';--franja:' . Semaforo::color($r->factor_riesgo) . ';';
                ?>
                    <tr id="fila-<?= $r->electrodependiente_id ?>" class="<?= $clase ?>" style="<?= $colorFila ?>" title="Riesgo: <?= esc(Semaforo::etiqueta($r->factor_riesgo), 'attr') ?>">
                        <td class="ej-td-titulo ep-paciente" data-label="Paciente">
                            <strong><?= esc($r->paciente) ?></strong>
                            <small>DNI <?= esc($r->dni ?: '—') ?> · <?= $r->edad !== null && $r->edad !== '' ? (int) $r->edad . ' años' : 'edad s/d' ?> · <?= esc($r->tipo ?: '—') ?> · #<?= $r->electrodependiente_id ?></small>
                            <?php if ($esNuevo): ?><span class="ej-chip ep-chip-nuevo ep-marca-fila">Nuevo</span><?php elseif ($esModificado): ?><span class="ej-chip ep-chip-modificado ep-marca-fila">Modificado</span><?php endif; ?>
                        </td>
                        <td data-label="Localidad / hospital"><div class="ep-celda"><?= esc($r->localidad_nombre ?? '—') ?><small><?= esc($r->efector_nombre ?? 'Sin hospital') ?></small></div></td>
                        <td data-label="Diagnóstico"><div class="ep-celda"><?= esc($r->diagnostico_nombre ?? '—') ?><small><?= esc($r->obra_social_nombre ?? 'Sin obra social') ?><?= $r->seguimiento ? ' · ' . esc($r->seguimiento) : '' ?></small></div></td>
                        <td data-label="CUD"><?= $r->cud === 'SI' ? '<span class="ej-chip ok">Sí</span>' : '<span class="ej-chip neutro">' . esc($r->cud ?: '—') . '</span>' ?></td>
                        <td data-label="Riesgo"><?= $chipRiesgo($r->factor_riesgo) ?></td>
                        <td data-label="Servicio eléctrico" class="ep-servicio"><div class="ep-celda">
                            <?php if (!empty($r->nro_servicio)): ?>
                                <span class="nro"><?= esc($r->nro_servicio) ?></span>
                                <?= !empty($r->servicio_verificado) ? '<span class="ej-chip ok" title="EJESA lo encuentra por número">verificado</span>' : '<span class="ej-chip VENCIDO" title="Sin verificar: EJESA no lo encuentra por número">sin verificar</span>' ?>
                                <?php if (!empty($r->titular_servicio)): ?><small>Titular: <?= esc($r->titular_servicio) ?></small><?php endif; ?>
                            <?php else: ?><span class="ej-sin-dato">Sin Nº cargado</span><?php endif; ?>
                        </div></td>
                        <td data-label="Equipos"><div class="ep-celda">
                            <?php if ($equipos): foreach ($equipos as $eq): ?>
                                <?php
                                $det = array_filter([
                                    trim(($eq['marca'] ?? '') . ' ' . ($eq['modelo'] ?? '')),
                                    !empty($eq['serie']) ? 'Serie ' . $eq['serie'] : '',
                                    !empty($eq['fecha_entrega']) ? 'Entrega ' . date('d/m/Y', strtotime($eq['fecha_entrega'])) : '',
                                    !empty($eq['medico_tratante']) ? 'Médico: ' . $eq['medico_tratante'] : '',
                                ]);
                                ?>
                                <div class="ep-equipo">
                                    <strong><?= esc($eq['equipamiento'] ?? '—') ?></strong><?= !empty($eq['tiempo_uso']) ? ' · ' . esc($eq['tiempo_uso']) : '' ?>
                                    <?php if ($det): ?><small><?= esc(implode(' · ', $det)) ?></small><?php endif; ?>
                                </div>
                            <?php endforeach; else: ?><span class="ej-sin-dato">Sin equipos</span><?php endif; ?>
                        </div></td>
                        <td data-label="Estado"><?php
                            if (($r->estado_vital ?? '') === 'fallecido') echo '<span class="ej-chip CANCELADO">Fallecido</span>';
                            elseif ($r->estado === 'activo') echo '<span class="ej-chip ok">Activo</span>';
                            else echo '<span class="ej-chip neutro">Desactivado</span>';
                        ?></td>
                        <td data-label="">
                            <div class="ep-acciones">
                                <?php if ($tieneGeo): ?><button type="button" class="btn-ir-mapa" data-id="<?= $r->electrodependiente_id ?>" title="Ver en el mapa"><i class="fas fa-map-pin"></i></button><?php endif; ?>
                                <a href="<?= base_url(route_to('electrodependiente_historial', $r->electrodependiente_id)) ?>" title="Historial de cambios"><i class="fas fa-history"></i> Historial</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($registros)): ?><tr><td colspan="9" class="ej-vacio">Sin pacientes electrodependientes para los filtros elegidos.</td></tr><?php endif; ?>
                </tbody>
            </table>
            </div>
            <?php
            // Paginador en español con "Mostrando X–Y de N"
            $enlaces = str_replace(
                ['aria-label="First"', 'aria-label="Previous"', 'aria-label="Next"', 'aria-label="Last"', '>First<', '>Previous<', '>Next<', '>Last<', 'aria-label="Page navigation"'],
                ['aria-label="Primera página"', 'aria-label="Anterior"', 'aria-label="Siguiente"', 'aria-label="Última página"', '>« Primera<', '>‹ Anterior<', '>Siguiente ›<', '>Última »<', 'aria-label="Páginas"'],
                $pager->links()
            );
            $porPagina = $pager->getPerPage();
            $desde = $total ? ($pager->getCurrentPage() - 1) * $porPagina + 1 : 0;
            $hasta = min($total, $desde + count($registros) - 1);
            ?>
            <div class="ep-pager">
                <span class="ep-pager-info">Mostrando <strong><?= $num($desde) ?>–<?= $num(max($desde, $hasta)) ?></strong> de <strong><?= $num($total) ?></strong></span>
                <?= $enlaces ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    'use strict';

    // Pacientes georreferenciados que cumplen los filtros (todas las páginas)
    var pacientesGeo = <?= json_encode($puntosMapa, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    // Pacientes sin coordenadas (o mal cargadas): sin pin; aparecen como tarjeta al elegir "Sin dato"
    var pacientesSinGeo = <?= json_encode($sinUbicacionMapa, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    // ¿Hay algún filtro de la barra de arriba (o de una tarjeta de indicadores)? Entonces las tarjetas
    // del mapa muestran a todos los que cumplen el filtro, como la tabla, aunque no tengan coordenadas
    // (Estado "Activo" y el año en curso son los valores por defecto: no cuentan como filtro elegido)
    var FILTRO_ARRIBA = <?= ($filtro_tipo || $filtro_localidad || $filtro_efector || $filtro_factor || $filtro_cud || $filtro_estado !== 'activo' || !$esPeriodoDefecto || $filtro_obra_social || $filtro_diagnostico || $filtro_seguimiento) ? 'true' : 'false' ?>;

    var mapa = null, marcadores = {}, registros = [], capaVisible = null;
    var bloqueMapa = document.getElementById('col-mapa');
    var lblMapa = document.getElementById('lblToggleMapa');
    var COLOR_RIESGO = <?= json_encode(['ALTO' => Semaforo::color('ALTO'), 'MEDIANO' => Semaforo::color('MEDIANO'), 'BAJO' => Semaforo::color('BAJO'), 'SD' => Semaforo::color('PENDIENTE')]) ?>;

    // Regiones sanitarias sobre los departamentos de Jujuy (mismos colores que Salud mental y Bases)
    var regionColores = { 'CENTRO': '#90CAF9', 'VALLE': '#A5D6A7', 'RAMAL I': '#F48FB1', 'RAMAL II': '#CE93D8', 'QUEBRADA': '#FFAB91', 'PUNA': '#FFF59D' };
    var regionBordes  = { 'CENTRO': '#4c6bb8', 'VALLE': '#4c8f74', 'RAMAL I': '#b36693', 'RAMAL II': '#976cc2', 'QUEBRADA': '#d88e6b', 'PUNA': '#e2b464' };
    var deptoRegion = {
        'Dr. Manuel Belgrano': 'CENTRO',
        'Palpala': 'VALLE', 'El Carmen': 'VALLE', 'San Antonio': 'VALLE',
        'Ledesma': 'RAMAL II', 'Valle Grande': 'RAMAL II',
        'San Pedro': 'RAMAL I', 'Santa Barbara': 'RAMAL I',
        'Humahuaca': 'QUEBRADA', 'Tilcara': 'QUEBRADA', 'Tumbaya': 'QUEBRADA', 'Susques': 'QUEBRADA',
        'Yavi': 'PUNA', 'Cochinoca': 'PUNA', 'Rinconada': 'PUNA', 'Santa Catalina': 'PUNA'
    };

    function escapar(t) { var d = document.createElement('div'); d.textContent = t == null ? '' : String(t); return d.innerHTML; }
    function crearIcono(r, apagado) {
        var c = COLOR_RIESGO[r] || COLOR_RIESGO.SD;
        return L.divIcon({ html: '<svg xmlns="http://www.w3.org/2000/svg" width="26" height="36" viewBox="0 0 28 38" style="opacity:' + (apagado ? .55 : 1) + '"><path d="M14 0C6.27 0 0 6.27 0 14c0 9.75 14 24 14 24S28 23.75 28 14C28 6.27 21.73 0 14 0z" fill="' + c + '" stroke="#fff" stroke-width="2"/><circle cx="14" cy="14" r="6" fill="white" opacity="0.9"/></svg>', className: '', iconSize: [26, 36], iconAnchor: [13, 36], popupAnchor: [0, -34] });
    }
    function resaltar(id, si) {
        var el = document.getElementById('fila-' + id);
        if (!el) return;
        el.classList.toggle('fila-highlight', si);
    }

    function cargarDepartamentos() {
        fetch('<?= base_url('geojson/jujuy_departamentos.json') ?>')
            .then(function (r) { return r.json(); })
            .then(function (geojson) {
                var capa = L.geoJSON(geojson, {
                    style: function (f) {
                        var region = deptoRegion[f.properties.nam] || 'CENTRO';
                        return { color: regionBordes[region], weight: 1.5, opacity: .9, fillColor: regionColores[region], fillOpacity: .28 };
                    },
                    onEachFeature: function (f, layer) {
                        var nombre = f.properties.nam || f.properties.fna || 'Departamento';
                        var region = deptoRegion[f.properties.nam] || 'CENTRO';
                        layer.bindTooltip('<b>' + escapar(nombre) + '</b><br>Región ' + escapar(region), { sticky: true });
                        layer.on({
                            mouseover: function (e) { e.target.setStyle({ fillOpacity: .12 }); },
                            mouseout: function (e) { e.target.setStyle({ fillOpacity: .28 }); },
                            click: function (e) { mapa.flyToBounds(e.target.getBounds(), { padding: [30, 30], duration: .6 }); }
                        });
                    }
                }).addTo(mapa);
                capa.bringToBack();
                if (!pacientesGeo.length) mapa.fitBounds(capa.getBounds());
            })
            .catch(function (error) { console.error('Error al cargar los departamentos:', error); });
    }

    // ── Tarjetas a la izquierda del mapa (mismos datos que la ficha del pin) ──
    var listaTarjetas = document.getElementById('mpLista');
    var vacioTarjetas = document.createElement('div');
    vacioTarjetas.className = 'mp-vacia';
    vacioTarjetas.hidden = true;
    function crearTarjeta(p, m) {
        var el = document.createElement('div');
        el.className = 'mp-item' + (p.baja ? ' is-baja' : '') + (m ? '' : ' is-sin-geo');
        el.title = m ? 'Ver en el mapa' : (p.coordInvalida ? 'Coordenadas mal cargadas: no figura en el mapa' : 'Sin coordenadas: no figura en el mapa');
        el.innerHTML = '<div class="mp-nombre">' + escapar(p.paciente) + '</div>'
            + '<table class="mp-datos">'
            + '<tr><td>DNI:</td><td>' + escapar(p.dni || '—') + '</td></tr>'
            + '<tr><td>Edad:</td><td>' + escapar(p.edad || '—') + '</td></tr>'
            + '<tr><td>Localidad:</td><td>' + escapar(p.localidad || '—') + '</td></tr>'
            + '<tr><td>Hospital:</td><td>' + escapar(p.efector || '—') + '</td></tr>'
            + '<tr><td>Diagnóstico:</td><td>' + escapar(p.diagnostico || '—') + '</td></tr>'
            + '<tr><td>Riesgo:</td><td><strong style="color:' + COLOR_RIESGO[p.riesgo] + '">' + (p.riesgo === 'SD' ? 'Sin dato' : p.riesgo) + '</strong></td></tr>'
            + '</table>'
            + '<div class="mp-acciones" style="margin-top:2px;">'
            + (m ? '' : '<span class="mp-tag"><i class="fas fa-location-crosshairs"></i> ' + (p.coordInvalida ? 'Coordenadas mal cargadas' : 'Sin coordenadas') + '</span>')
            + (p.fallecido ? '<span class="mp-tag baja"><i class="fas fa-cross"></i> Fallecido</span>' : (!p.activo ? '<span class="mp-tag desactivado"><i class="fas fa-user-slash"></i> Desactivado</span>' : ''))
            + '</div>'
            + '<div class="mp-acciones"><a class="mp-btn-historial" href="' + escapar(p.historial) + '" title="Ver el historial del paciente (solo lectura)"><i class="fas fa-history"></i> Ver historial</a></div>';
        listaTarjetas.appendChild(el);
        if (!m) return el;   // sin pin: la tarjeta no lleva al mapa
        // Clic en la tarjeta: centra el mapa en el pin y abre su ficha.
        // Otro clic en la misma tarjeta: cierra la ficha y vuelve a la vista general del mapa.
        el.addEventListener('click', function (e) {
            if (e.target.closest('a')) return;
            if (el.classList.contains('is-active')) {
                m.closePopup();
                el.classList.remove('is-active');
                vistaGeneral();
                return;
            }
            if (!capaVisible.hasLayer(m)) capaVisible.addLayer(m);
            mapa.setView(m.getLatLng(), Math.max(mapa.getZoom(), 14));
            m.openPopup();
        });
        // Al abrir la ficha del pin se marca su tarjeta
        m.on('popupopen', function () {
            listaTarjetas.querySelectorAll('.mp-item.is-active').forEach(function (a) { a.classList.remove('is-active'); });
            el.classList.add('is-active');
            if (el.offsetParent) {
                var arriba = el.offsetTop - listaTarjetas.offsetTop;
                if (arriba < listaTarjetas.scrollTop || arriba > listaTarjetas.scrollTop + listaTarjetas.clientHeight - 40) listaTarjetas.scrollTop = arriba - 8;
            }
        });
        m.on('popupclose', function () { el.classList.remove('is-active'); });
        return el;
    }
    // Vista general: encuadra todos los pines visibles (o Jujuy si no hay ninguno)
    function vistaGeneral() {
        var vis = [];
        capaVisible.eachLayer(function (x) { vis.push(x.getLatLng()); });
        if (vis.length) mapa.fitBounds(L.latLngBounds(vis).pad(0.12), { maxZoom: 14 });
        else mapa.setView([-23.3, -65.6], 7);
    }
    // Muestra solo las tarjetas que cumplen el buscador y la leyenda (x.ver lo calcula aplicarCapas)
    function actualizarTarjetas() {
        var n = 0;
        registros.forEach(function (x) {
            x.tarjeta.hidden = !x.ver;
            if (x.ver) n++;
        });
        if (!vacioTarjetas.parentNode) listaTarjetas.appendChild(vacioTarjetas);
        vacioTarjetas.hidden = n > 0;
        vacioTarjetas.textContent = !registros.length ? 'Sin pacientes para los filtros elegidos'
            : textoBusqueda() ? 'Ningún paciente coincide con "' + inputBuscar.value.trim() + '"' : 'Sin pacientes con lo elegido en la leyenda';
        var selR = seleccion('riesgo');
        var conSD = selR ? !!selR.SD : (!!textoBusqueda() || FILTRO_ARRIBA);
        var total = pacientesGeo.length + (conSD ? pacientesSinGeo.length : 0);
        document.getElementById('mpInfo').textContent = (n < total || conSD) ? n.toLocaleString('es-AR') + ' de ' + total.toLocaleString('es-AR') + ' pacientes' + (conSD ? ' (incluye los que no están en el mapa)' : '') : '';
    }

    // Buscador del mapa: es el mismo buscador del listado (escribir en uno escribe en el otro),
    // así el mapa, las tarjetas, la tabla y el Excel quedan siempre con la misma búsqueda
    (function () {
        var mp = document.getElementById('mpBuscar'), limpiar = document.getElementById('mpLimpiar');
        if (!mp || !inputBuscarGlobal()) return;
        function inputBuscarGlobal() { return document.getElementById('f-buscar'); }
        mp.addEventListener('input', function () {
            var f = inputBuscarGlobal();
            f.value = mp.value;
            limpiar.hidden = mp.value === '';
            f.dispatchEvent(new Event('input', { bubbles: true }));
        });
        mp.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') limpiar.click();
            if (e.key === 'Enter') {
                e.preventDefault();
                var primera = registros.filter(function (x) { return x.m && !x.tarjeta.hidden; })[0];
                if (primera) primera.tarjeta.click();
            }
        });
        limpiar.addEventListener('click', function () {
            mp.value = '';
            mp.dispatchEvent(new Event('input', { bubbles: true }));
            mp.focus();
        });
        inputBuscarGlobal().addEventListener('input', function () {
            var f = inputBuscarGlobal();
            if (mp.value !== f.value) { mp.value = f.value; limpiar.hidden = f.value === ''; }
        });
    })();

    function iniciarMapa() {
        if (mapa || typeof L === 'undefined') return;
        mapa = L.map('mapa-electro', { zoomControl: true });
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© <a href="https://www.openstreetmap.org/">OpenStreetMap</a>', maxZoom: 18 }).addTo(mapa);
        mapa.setView([-23.3, -65.6], 7);
        cargarDepartamentos();

        var todos = L.featureGroup();
        capaVisible = L.layerGroup().addTo(mapa);
        pacientesGeo.forEach(function (p) {
            var apagado = p.fallecido || !p.activo;
            var m = L.marker([p.lat, p.lng], { icon: crearIcono(p.riesgo, apagado), title: p.paciente, riseOnHover: true });
            m.bindPopup('<strong>' + escapar(p.paciente) + '</strong>' + (p.fallecido ? ' <em style="color:#718096;">(fallecido)</em>' : (!p.activo ? ' <em style="color:#718096;">(desactivado)</em>' : '')) + '<table>'
                + '<tr><td>DNI:</td><td>' + escapar(p.dni || '—') + '</td></tr>'
                + '<tr><td>Edad:</td><td>' + escapar(p.edad || '—') + '</td></tr>'
                + '<tr><td>Localidad:</td><td>' + escapar(p.localidad || '—') + '</td></tr>'
                + '<tr><td>Hospital:</td><td>' + escapar(p.efector || '—') + '</td></tr>'
                + '<tr><td>Diagnóstico:</td><td>' + escapar(p.diagnostico || '—') + '</td></tr>'
                + '<tr><td>Riesgo:</td><td><strong style="color:' + COLOR_RIESGO[p.riesgo] + '">' + (p.riesgo === 'SD' ? 'Sin dato' : p.riesgo) + '</strong></td></tr></table>'
                + '<a href="' + escapar(p.historial) + '" style="display:inline-block;margin-top:6px;font-weight:700;"><i class="fas fa-history"></i> Ver historial</a>', { maxWidth: 260 });
            m.on('popupopen', function () {
                document.querySelectorAll('.fila-highlight').forEach(function (el) { el.classList.remove('fila-highlight'); });
                resaltar(p.id, true);
            });
            m.on('popupclose', function () { resaltar(p.id, false); });
            marcadores[p.id] = m;
            registros.push({ m: m, p: p, tarjeta: crearTarjeta(p, m) });
            todos.addLayer(m);
        });
        pacientesSinGeo.forEach(function (p) {
            registros.push({ m: null, p: p, tarjeta: crearTarjeta(p, null) });
        });
        // Tarjetas en orden alfabético por nombre
        registros.slice().sort(function (a, b) { return String(a.p.paciente).localeCompare(String(b.p.paciente), 'es'); })
            .forEach(function (x) { listaTarjetas.appendChild(x.tarjeta); });
        aplicarCapas();
        if (!textoBusqueda() && pacientesGeo.length) mapa.fitBounds(todos.getBounds().pad(0.12), { maxZoom: 14 });
        else encuadrar();
    }
    function mostrarMapa(si) {
        bloqueMapa.hidden = !si;
        lblMapa.textContent = si ? 'Ocultar mapa' : 'Mostrar mapa';
        if (si) {
            iniciarMapa();
            setTimeout(function () { if (mapa) mapa.invalidateSize(); }, 200);
        }
    }

    // Leyenda como filtro: sin nada seleccionado se ven todos. Al seleccionar botones se ven solo
    // los pacientes que cumplen lo elegido: dentro de un grupo vale cualquiera de los seleccionados
    // (ALTO o MEDIANO) y entre grupos tienen que cumplirse los dos (ALTO y Desactivado).
    var btnVerTodos = document.getElementById('btnVerTodos');
    function seleccion(attr) {
        var sel = {}, hay = false;
        document.querySelectorAll('.ep-capa[data-' + attr + ']').forEach(function (b) {
            if (b.getAttribute('aria-pressed') === 'true') { sel[b.dataset[attr]] = true; hay = true; }
        });
        return hay ? sel : null;
    }
    // Buscador: mismo criterio que el servidor (nombre, DNI o Nº de servicio), sin distinguir acentos
    var inputBuscar = document.getElementById('f-buscar');
    var ACENTOS = new RegExp('[' + String.fromCharCode(0x300) + '-' + String.fromCharCode(0x36f) + ']', 'g');
    function normalizar(t) { return String(t == null ? '' : t).normalize('NFD').replace(ACENTOS, '').toLowerCase().trim(); }
    function textoBusqueda() { return normalizar(inputBuscar ? inputBuscar.value : ''); }
    function coincide(p, q) {
        if (!q) return true;
        if (p._txt === undefined) p._txt = normalizar(p.paciente) + '|' + normalizar(p.dni) + '|' + normalizar(p.servicio);
        return p._txt.indexOf(q) !== -1;
    }
    function estadoDe(p) { return p.baja || 'activo'; }
    // ¿El paciente pasa la selección de riesgo de la leyenda? (igual que el filtro del servidor)
    // · Nada elegido: los del mapa; los que no tienen coordenadas también al buscar o con un filtro
    //   de la barra de arriba (así las tarjetas muestran a los mismos pacientes que la tabla).
    // · Solo niveles (ALTO, MEDIANO, BAJO): los de esos riesgos que están en el mapa.
    // · Solo "Sin dato": los que no tienen coordenadas y los del mapa con riesgo sin cargar.
    // · Niveles + "Sin dato": TODOS los de esos niveles, estén en el mapa o no ("Sin dato" agrega los
    //   que no tienen coordenadas). Ej.: ALTO + Sin dato = todos los ALTO. Igual que el filtro del servidor.
    function riesgoVisible(p, conPin, selR, q) {
        if (!selR) return conPin || !!q || FILTRO_ARRIBA;
        var hayNiveles = Object.keys(selR).some(function (k) { return k !== 'SD'; });
        if (selR.SD && hayNiveles) return p.riesgo !== 'SD' && !!selR[p.riesgo];
        if (selR.SD) return !conPin || p.riesgo === 'SD';
        return conPin && p.riesgo !== 'SD' && !!selR[p.riesgo];
    }
    // Conteos de la leyenda y del título según lo que coincide con el buscador.
    // Riesgo: los del mapa por nivel; "Sin dato" suma además a los que no tienen coordenadas.
    // Estado: los del mapa; con un riesgo elegido cuenta solo ese riesgo, y con "Sin dato" elegido
    // suma a los que no tienen coordenadas (así Activos / Fallecidos / Desactivados muestran los que faltan).
    // Los números de riesgo no cambian al elegir botones, así ALTO + Sin dato suman lo que se ve.
    function actualizarCuentas() {
        var q = textoBusqueda(), selR = seleccion('riesgo'), c = { ALTO: 0, MEDIANO: 0, BAJO: 0, SD: 0, activo: 0, fallecido: 0, desactivado: 0 }, n = 0;
        pacientesGeo.forEach(function (p) {
            if (!coincide(p, q)) return;
            n++;
            c[p.riesgo]++;
            if (riesgoVisible(p, true, selR, q)) c[estadoDe(p)]++;
        });
        pacientesSinGeo.forEach(function (p) {
            if (!coincide(p, q)) return;
            c.SD++;
            if (riesgoVisible(p, false, selR, q)) c[estadoDe(p)]++;   // mismo criterio que las tarjetas
        });
        // Solo los botones de riesgo: los de estado son enlaces al filtro de arriba y traen su número del servidor
        document.querySelectorAll('.ep-capa[data-riesgo]').forEach(function (b) {
            var sm = b.querySelector('small');
            if (sm) sm.textContent = c[b.dataset.riesgo];
            b.disabled = !c[b.dataset.riesgo] && b.getAttribute('aria-pressed') !== 'true';
        });
        var t = document.getElementById('epCuentaMapa');
        if (t) t.textContent = 'Pacientes georreferenciados (' + n.toLocaleString('es-AR') + ')';
    }
    // Con texto en el buscador, el mapa se acerca a los pacientes que coinciden
    function encuadrar() {
        if (!mapa || !textoBusqueda()) return;
        var vis = [];
        capaVisible.eachLayer(function (m) { vis.push(m.getLatLng()); });
        mapa.invalidateSize();
        if (vis.length === 1) mapa.setView(vis[0], 14, { animate: false });
        else if (vis.length) mapa.fitBounds(L.latLngBounds(vis).pad(0.2), { maxZoom: 14, animate: false });
    }
    function aplicarCapas() {
        var selR = seleccion('riesgo'), selE = seleccion('estado'), q = textoBusqueda();
        actualizarCuentas();
        document.querySelector('.ep-grupo[data-grupo="riesgo"]').classList.toggle('con-seleccion', !!selR);
        // (El grupo Estado se marca en el servidor según el filtro Estado de arriba)
        btnVerTodos.hidden = !selR && !selE;
        if (!capaVisible) return;
        registros.forEach(function (x) {
            var ver = x.ver = coincide(x.p, q) && riesgoVisible(x.p, !!x.m, selR, q) && (!selE || selE[estadoDe(x.p)]);
            if (!x.m) return;
            if (ver && !capaVisible.hasLayer(x.m)) capaVisible.addLayer(x.m);
            if (!ver && capaVisible.hasLayer(x.m)) capaVisible.removeLayer(x.m);
        });
        actualizarTarjetas();
    }
    // La tabla, los indicadores y el Excel se filtran en el servidor (?m_riesgo=…&m_estado=…),
    // así abarca todas las páginas. Al volver, el mapa se reabre (?mapa=1).
    function lista(attr) {
        var v = [];
        document.querySelectorAll('.ep-capa[data-' + attr + '][aria-pressed="true"]').forEach(function (b) { v.push(b.dataset[attr]); });
        return v.join(',');
    }
    function recargarTabla() {
        var url = new URL(window.location.href);
        [['m_riesgo', lista('riesgo')], ['m_estado', lista('estado')]].forEach(function (x) {
            if (x[1]) url.searchParams.set(x[0], x[1]); else url.searchParams.delete(x[0]);
        });
        url.searchParams.delete('page');
        url.searchParams.set('mapa', '1');
        url.hash = '';
        document.getElementById('col-mapa').classList.add('ep-cargando');
        window.location.href = url.toString();
    }
    // Botones de riesgo del mapa (los de estado son enlaces al filtro Estado de arriba)
    document.querySelectorAll('.ep-capa[data-riesgo]').forEach(function (b) {
        b.addEventListener('click', function () {
            b.setAttribute('aria-pressed', b.getAttribute('aria-pressed') === 'true' ? 'false' : 'true');
            aplicarCapas();
            recargarTabla();
        });
    });
    function verTodos() {
        document.querySelectorAll('.ep-capa[data-riesgo]').forEach(function (b) { b.setAttribute('aria-pressed', 'false'); });
        aplicarCapas();
        recargarTabla();
    }
    btnVerTodos.addEventListener('click', verTodos);

    document.getElementById('btnToggleMapa').addEventListener('click', function () { mostrarMapa(bloqueMapa.hidden); });
    // Vuelve de un clic en la leyenda (o trae una selección): abrir el mapa y llevar la vista hasta él
    if (/[?&]mapa=1(&|$)/.test(window.location.search) || <?= ($selR || $selE) ? 'true' : 'false' ?>) {
        mostrarMapa(true);
        if (/[?&]mapa=1(&|$)/.test(window.location.search)) bloqueMapa.scrollIntoView({ block: 'start' });
    }
    document.addEventListener('click', function (e) {
        var btn = e.target.closest ? e.target.closest('.btn-ir-mapa') : null;
        if (!btn) return;
        (function () {
            var id = parseInt(btn.dataset.id, 10);
            mostrarMapa(true);
            setTimeout(function () {
                var m = marcadores[id];
                if (!m) return;
                if (!capaVisible.hasLayer(m)) capaVisible.addLayer(m);
                mapa.setView(m.getLatLng(), 15, { animate: true });
                m.openPopup();
                bloqueMapa.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 260);
        })();
    });

    // Búsqueda mientras se escribe: el mapa se filtra al instante y la tabla, los indicadores,
    // los chips y el enlace del Excel se piden al servidor (todas las páginas) sin recargar.
    var esperaBusqueda = null, pedido = null;
    function buscarEnServidor() {
        var url = new URL(window.location.href), valor = inputBuscar.value.trim();
        if (valor) url.searchParams.set('buscar', valor); else url.searchParams.delete('buscar');
        url.searchParams.delete('page');
        if (!bloqueMapa.hidden) url.searchParams.set('mapa', '1');
        url.hash = '';
        if (pedido) pedido.abort();
        pedido = typeof AbortController !== 'undefined' ? new AbortController() : null;
        var caja = inputBuscar.parentNode;
        caja.classList.add('buscando');
        ['epListado', 'epKpis'].forEach(function (id) { var el = document.getElementById(id); if (el) el.classList.add('ep-buscando'); });
        fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin', signal: pedido ? pedido.signal : undefined })
            .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.text(); })
            .then(function (html) {
                var doc = new DOMParser().parseFromString(html, 'text/html');
                ['epTotalCab', 'epKpis', 'epChips', 'epListado'].forEach(function (id) {
                    var nuevo = doc.getElementById(id), viejo = document.getElementById(id);
                    if (nuevo && viejo) viejo.replaceWith(nuevo);
                });
                var exN = doc.getElementById('epExcel'), exV = document.getElementById('epExcel');
                if (exN && exV) exV.href = exN.getAttribute('href');
                caja.parentNode.classList.toggle('activo', !!valor);
                try { history.replaceState(null, '', url.toString()); } catch (e) { /* sin historial */ }
            })
            .catch(function (err) { if (!err || err.name !== 'AbortError') { console.error('Error al buscar:', err); } })
            .then(function () {
                caja.classList.remove('buscando');
                ['epListado', 'epKpis'].forEach(function (id) { var el = document.getElementById(id); if (el) el.classList.remove('ep-buscando'); });
            });
    }
    if (inputBuscar) {
        inputBuscar.addEventListener('input', function () {
            aplicarCapas();
            encuadrar();
            clearTimeout(esperaBusqueda);
            esperaBusqueda = setTimeout(buscarEnServidor, 350);
        });
        // Enter busca enseguida, sin recargar la página
        document.getElementById('epFiltros').addEventListener('submit', function (e) {
            if (document.activeElement === inputBuscar) {
                e.preventDefault();
                clearTimeout(esperaBusqueda);
                buscarEnServidor();
            }
        });
    }
    actualizarCuentas();

    // ── Período de alta: se ve y se escribe dd/mm/aaaa; viaja como aaaa-mm-dd en los ocultos desde / hasta ──
    (function () {
        var form = document.getElementById('epFiltros');
        var fechas = [['ep-desde', 'desde'], ['ep-hasta', 'hasta']];
        // Devuelve aaaa-mm-dd, '' si está vacío o null si no es una fecha válida
        var aIso = function (texto) {
            texto = String(texto || '').trim();
            if (texto === '') return '';
            var m = /^(\d{1,2})\/(\d{1,2})\/(\d{4})$/.exec(texto);
            if (!m) return null;
            var dt = new Date(+m[3], m[2] - 1, +m[1]);
            if (dt.getDate() !== +m[1] || dt.getMonth() !== m[2] - 1) return null;
            return m[3] + '-' + m[2].padStart(2, '0') + '-' + m[1].padStart(2, '0');
        };
        // Pasa los visibles a los ocultos; si alguna fecha está mal, la marca y devuelve false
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
        document.querySelectorAll('#epFiltros .ej-periodo').forEach(function (b) {
            b.addEventListener('click', function () {
                form.elements.desde.value = b.dataset.desde;
                form.elements.hasta.value = b.dataset.hasta;
                form.submit();
            });
        });

        // Calendario de jQuery UI (igual al de EJESA y guardia pasiva)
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
        // Escrita a mano: se aplica al salir del campo (o con Enter)
        fechas.forEach(function (par) {
            var el = document.getElementById(par[0]);
            if (!el) return;
            el.addEventListener('input', function () { el.setCustomValidity(''); });
            el.addEventListener('change', function () { if (aIso(el.value) !== (form.elements[par[1]].value || '')) enviar(); });
        });
        form.addEventListener('submit', function (e) { if (!sincronizar()) e.preventDefault(); });
    })();

    // Los desplegables filtran apenas se cambian
    document.querySelectorAll('#epFiltros select').forEach(function (s) {
        s.addEventListener('change', function () { document.getElementById('epFiltros').submit(); });
    });

})();
</script>
<?= $this->endSection() ?>
