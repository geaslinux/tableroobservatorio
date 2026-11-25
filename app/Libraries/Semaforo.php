<?php

namespace App\Libraries;

/**
 * Semáforo de riesgo de electrodependientes: ÚNICA fuente de colores para pantallas, mapas, PDF y correos.
 *
 *   ALTO      rojo
 *   MEDIANO   naranja
 *   BAJO      amarillo (leve)
 *   PENDIENTE gris (sin evaluar)
 *
 * No hay verde: ningún electrodependiente está "sin riesgo" (criterio definido el 24/11/2026).
 * El verde queda solo para estados operativos que no son riesgo (tarea cumplida, llegada a tiempo).
 *
 * Tonos: fuerte = puntos del mapa y bordes; suave = fondos y filas; texto = letra legible sobre el suave.
 */
final class Semaforo
{
    public const NIVELES = [
        'ALTO'      => ['etiqueta' => 'Alto',        'fuerte' => '#d64545', 'suave' => '#fde2e1', 'texto' => '#8a1c24'],
        'MEDIANO'   => ['etiqueta' => 'Mediano',     'fuerte' => '#e8822e', 'suave' => '#fde3c8', 'texto' => '#8a4510'],
        'BAJO'      => ['etiqueta' => 'Bajo (leve)', 'fuerte' => '#e6b800', 'suave' => '#fff4bf', 'texto' => '#6b5300'],
        'PENDIENTE' => ['etiqueta' => 'Sin evaluar', 'fuerte' => '#8a96a3', 'suave' => '#eef0f2', 'texto' => '#5b6875'],
    ];

    /** Nivel normalizado: ALTO, MEDIANO, BAJO o PENDIENTE (vacío, "S/D" o cualquier otro valor). */
    public static function nivel(?string $riesgo): string
    {
        $r = strtoupper(trim((string) $riesgo));
        return isset(self::NIVELES[$r]) ? $r : 'PENDIENTE';
    }

    public static function color(?string $riesgo, string $tono = 'fuerte'): string
    {
        return self::NIVELES[self::nivel($riesgo)][$tono] ?? self::NIVELES['PENDIENTE']['fuerte'];
    }

    public static function etiqueta(?string $riesgo): string
    {
        return self::NIVELES[self::nivel($riesgo)]['etiqueta'];
    }

    /** [nivel => color] de un tono, para pasar a JavaScript (mapas). */
    public static function mapa(string $tono = 'fuerte'): array
    {
        return array_map(static fn (array $n) => $n[$tono], self::NIVELES);
    }

    /** Variables CSS: --riesgo-alto, --riesgo-alto-suave, --riesgo-alto-texto, ... (para <style> de layouts). */
    public static function variablesCss(): string
    {
        $css = '';
        foreach (self::NIVELES as $nivel => $n) {
            $k = strtolower($nivel);
            $css .= "--riesgo-{$k}:{$n['fuerte']};--riesgo-{$k}-suave:{$n['suave']};--riesgo-{$k}-texto:{$n['texto']};";
        }
        return $css;
    }
}
