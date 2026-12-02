<?php

/**
 * Piezas de vista compartidas por los paneles de estadísticas (estilos en public/css/panel-graficos.css).
 */

if (! function_exists('select_lista')) {
    /**
     * Desplegable de selección múltiple de un filtro de lista (public/js/panel-graficos.js lo convierte en casillas).
     * Se envía como nombre[]; con todas o ninguna marcada no se envía (equivale a "Todos").
     *
     * @param array       $opciones  [['valor' => ..., 'texto' => ...], ...] (texto opcional)
     * @param array       $elegidos  valores elegidos
     * @param string      $clase     clase CSS del botón (la del select de cada vista)
     * @param bool        $conVacio  true si el filtro tiene un valor por defecto cuando no viene en la URL
     *                               (p. ej. el último ejercicio): "Todos" se envía como nombre= vacío
     */
    function select_lista(string $nombre, array $opciones, array $elegidos, string $clase = 'ml-filtro-select', string $todos = 'Todos', bool $conVacio = false): string
    {
        $elegidos = array_map('strval', $elegidos);
        // El campo vacío va antes: si el desplegable envía valores, nombre[] reemplaza a nombre= en PHP
        $html = $conVacio ? '<input type="hidden" name="' . esc($nombre, 'attr') . '" value="">' : '';
        $html .= '<select name="' . esc($nombre, 'attr') . '[]" class="' . esc($clase, 'attr') . '" multiple data-pg-multi data-pg-todos="' . esc($todos, 'attr') . '"'
              . ($conVacio ? ' data-pg-vacio' : '') . '>';
        foreach ($opciones as $o) {
            $valor = (string) $o['valor'];
            $html .= '<option value="' . esc($valor, 'attr') . '"' . (in_array($valor, $elegidos, true) ? ' selected' : '') . '>'
                   . esc((string) ($o['texto'] ?? $valor)) . '</option>';
        }

        return $html . '</select>';
    }
}
