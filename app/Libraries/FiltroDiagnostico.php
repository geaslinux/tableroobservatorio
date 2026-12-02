<?php

namespace App\Libraries;

/**
 * Filtro por diagnóstico de electrodependientes (listado y panel de Salud mental).
 *
 * Valor del filtro (?diagnostico=):
 *  - ''     → sin filtro
 *  - 'SIN'  → sin diagnóstico cargado (vacío o con un id que no está en la tabla diagnostico)
 *  - número → el paciente tiene ese diagnóstico, como principal (electrodependiente.diagnostico_id)
 *             o entre sus diagnósticos (tabla electrodependiente_diagnostico, si existe)
 */
class FiltroDiagnostico
{
    public const SIN = 'SIN';

    /** Valor normalizado: '', 'SIN' o el id como texto. */
    public static function valor($valor): string
    {
        $valor = strtoupper(trim((string) $valor));

        return $valor === self::SIN || ctype_digit($valor) ? $valor : '';
    }

    /** Condición SQL sobre la tabla `electrodependiente`, o null si no hay filtro. */
    public static function condicion(string $valor, $db): ?string
    {
        $valor = self::valor($valor);
        if ($valor === '') {
            return null;
        }
        if ($valor === self::SIN) {
            return '(electrodependiente.diagnostico_id IS NULL OR NOT EXISTS (SELECT 1 FROM diagnostico dsin'
                 . ' WHERE dsin.diagnostico_id = electrodependiente.diagnostico_id))';
        }
        $id = (int) $valor;
        // Varios diagnósticos por paciente (migración DiagnosticosMultiples de sistemabasec)
        if ($db->tableExists('electrodependiente_diagnostico')) {
            return "(electrodependiente.diagnostico_id = {$id} OR EXISTS (SELECT 1 FROM electrodependiente_diagnostico edx"
                 . " WHERE edx.electrodependiente_id = electrodependiente.electrodependiente_id AND edx.diagnostico_id = {$id}))";
        }

        return "electrodependiente.diagnostico_id = {$id}";
    }

    /**
     * Diagnósticos con pacientes (para el desplegable), ordenados por cantidad: [id, nombre, pacientes].
     * Cuenta todo el padrón (activos, desactivados y fallecidos) por diagnóstico principal.
     */
    public static function opciones($db): array
    {
        return $db->table('electrodependiente')
            ->select('d.diagnostico_id AS id, d.nombre, COUNT(*) AS pacientes')
            ->join('diagnostico d', 'd.diagnostico_id = electrodependiente.diagnostico_id')
            ->whereIn('electrodependiente.estado', ['activo', 'desactivado'])
            ->groupBy('d.diagnostico_id, d.nombre')
            ->orderBy('pacientes', 'DESC')->orderBy('d.nombre', 'ASC')
            ->get()->getResultArray();
    }
}