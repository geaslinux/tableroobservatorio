<?php
/**
 * Tarjetas KPI con ícono: el diseño único de todos los módulos (estilos en public/css/tarjetas.css).
 *
 * Uso:
 *   <?= view('partials/kpi_cards', ['tarjetas' => [
 *       ['label' => 'Bases', 'valor' => $totalBases, 'icono' => 'fa-hospital', 'color' => 'teal'],
 *       ['label' => '% ocupacional', 'valor' => $promedio, 'decimales' => 2, 'sufijo' => '%', 'icono' => 'fa-bed', 'color' => 'amber'],
 *   ]]) ?>
 *
 * Claves de cada tarjeta:
 *   label      texto de la etiqueta (se muestra en mayúsculas)
 *   valor      número (se formatea 1.234,56) o texto (un nombre: se muestra más chico, hasta 2 líneas)
 *   icono      clase Font Awesome sin el prefijo "fas " (ej. fa-hospital)
 *   color      teal | blue | purple | navy | green | red | amber
 *   colorHex   opcional, color propio (#rrggbb) en lugar de "color" (ej. el de la serie en el gráfico)
 *   decimales  opcional, cantidad de decimales para valores numéricos (0 por defecto)
 *   sufijo     opcional, texto pegado al valor (ej. "%")
 *   sub        opcional, línea chica debajo del valor (hasta 2 líneas; el texto completo queda en el title)
 *   title      opcional, ayuda al pasar el mouse por la tarjeta
 */
$colores = ['teal', 'blue', 'purple', 'navy', 'green', 'red', 'amber'];
?>
<div class="ml-kpi-cards">
    <?php foreach ($tarjetas as $t):
        $hex   = (isset($t['colorHex']) && preg_match('/^#[0-9a-fA-F]{3,8}$/', (string) $t['colorHex'])) ? $t['colorHex'] : '';
        $color = $hex !== '' ? 'propio' : (in_array($t['color'] ?? '', $colores, true) ? $t['color'] : 'teal');
        $valor = $t['valor'] ?? 0;
        $esNumero = is_numeric($valor);
        $texto = $esNumero
            ? number_format((float) $valor, (int) ($t['decimales'] ?? 0), ',', '.')
            : esc((string) $valor);
    ?>
        <div class="ml-kpi-card kpi-<?= $color ?>"<?= $hex !== '' ? ' style="--kpi-color: ' . esc($hex, 'attr') . ';"' : '' ?><?= !empty($t['title']) ? ' title="' . esc($t['title'], 'attr') . '"' : '' ?>>
            <div class="ml-kpi-icon"><i class="fas <?= esc($t['icono'] ?? 'fa-chart-bar', 'attr') ?>" aria-hidden="true"></i></div>
            <div class="ml-kpi-content">
                <div class="ml-kpi-label"><?= esc($t['label']) ?></div>
                <div class="ml-kpi-value<?= $esNumero ? '' : ' is-texto' ?>"<?= $esNumero ? '' : ' title="' . esc((string) $valor, 'attr') . '"' ?>><?= $texto ?><?= esc($t['sufijo'] ?? '') ?></div>
                <?php if (isset($t['sub']) && $t['sub'] !== ''): ?>
                    <div class="ml-kpi-sub" title="<?= esc($t['sub'], 'attr') ?>"><?= esc($t['sub']) ?></div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
