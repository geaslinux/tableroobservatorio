<?php

namespace App\Libraries;

/**
 * Reglas del historial de domicilio, contacto y ubicación de electrodependientes.
 * El registro campo a campo lo hace ElectrodependienteModel::update(); acá están las decisiones.
 */
final class HistorialPaciente
{
    /** Motivo de un cambio de domicilio, teléfono o ubicación (opcional). */
    public const MOTIVOS = [
        'MUDANZA'      => 'Se mudó',
        'CORRECCION'   => 'Corrección de un error de carga',
        'DATO_FAMILIA' => 'Dato nuevo de la familia o del paciente',
        'OTRO'         => 'Otro',
    ];

    /** Campos cuyo cambio lleva el motivo en el historial. */
    public const CAMPOS_CON_MOTIVO = ['domicilio', 'domicilio_referencia', 'contacto', 'coordenadas', 'localidad_id'];

    public static function motivoValido($motivo): ?string
    {
        return is_string($motivo) && isset(self::MOTIVOS[$motivo]) ? $motivo : null;
    }

    public static function notaValida($nota): ?string
    {
        $nota = is_string($nota) ? trim(preg_replace('/[\x00-\x1F\x7F]/u', ' ', $nota)) : '';
        return $nota === '' ? null : mb_substr($nota, 0, 255);
    }

    public static function etiquetaMotivo(?string $motivo): string
    {
        return self::MOTIVOS[$motivo] ?? '';
    }

    /**
     * ¿Queda la ubicación "a confirmar"?
     *  - Se movió el punto del mapa: no (las coordenadas son nuevas).
     *  - El operador confirmó que el punto sigue siendo correcto: no.
     *  - Cambió el domicilio y había un punto cargado que no se movió: sí (el punto es el de la casa anterior).
     *  - Ninguna de las anteriores: se conserva lo que había.
     */
    public static function ubicacionAConfirmar(?array $anterior, array $nuevo, bool $confirmada): int
    {
        if (!$anterior) return 0;
        $texto = static fn ($v) => preg_replace('/\s+/u', ' ', mb_strtoupper(trim((string) $v)));
        $coordAntes = trim((string) ($anterior['coordenadas'] ?? ''));
        $coordAhora = trim((string) ($nuevo['coordenadas'] ?? $coordAntes));
        $domAntes   = $texto($anterior['domicilio'] ?? '');
        $domAhora   = array_key_exists('domicilio', $nuevo) ? $texto($nuevo['domicilio']) : $domAntes;

        if ($coordAhora !== $coordAntes) return 0;
        if ($confirmada) return 0;
        if ($domAhora !== $domAntes && $coordAntes !== '') return 1;

        return (int) ($anterior['ubicacion_a_confirmar'] ?? 0);
    }
}