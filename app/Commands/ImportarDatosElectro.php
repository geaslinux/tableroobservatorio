<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * TEMPORAL: carga los datos completados a mano en el reporte "electrodependientes_sin_diagnostico"
 * (hospital, riesgo, obra social y localidad; NO el diagnóstico).
 *
 * - Solo las celdas que cambiaron respecto del reporte original.
 * - Solo si en la base ese dato sigue vacío (no pisa datos cargados después).
 * - Graba con ElectrodependienteModel::update(): cada cambio queda en el historial del paciente.
 * - Sin --aplicar solo simula y muestra el resumen.
 *
 * Uso: php spark electro:importar-datos "<original.xlsx>" "<completado.xlsx>" [--aplicar] [--respaldo=<archivo.csv>]
 */
class ImportarDatosElectro extends BaseCommand
{
    protected $group       = 'Electrodependientes';
    protected $name        = 'electro:importar-datos';
    protected $description = 'Carga hospital, riesgo, obra social y localidad completados en el Excel (sin diagnóstico).';

    // Columna del Excel => campo de la base
    private const CAMPOS = [
        'Hospital'    => 'efector_id',
        'Obra social' => 'obra_social_id',
        'Localidad'   => 'localidad_id',
        'Riesgo'      => 'factor_riesgo',
    ];

    // Hospital como figura en el Excel => efector_id (nombres distintos en la tabla efector).
    // Fuera a propósito: "Centro de Especialidades Norte" (no está en la tabla) y "Hospital Manuel Belgrano"
    // (dudoso: ¿GRAL BELGRANO de Humahuaca?).
    private const HOSPITALES = [
        'HOSPITAL NSTRA SRA DEL ROSARIO'                => 15, // NTRA SRA DEL ROSARIO (Abra Pampa)
        'HOSPITAL DE CALILEGUA'                         => 17, // CALILEGUA
        'HOSPITAL DR GUILLERMO C PATERSON'              => 8,  // DR GUILLERMO C. PATERSON
        'HOSPITAL DR ARTURO ZABALA'                     => 7,  // DR ARTURO ZABALA
        'HOSPITAL CARLOS SNOPEK'                        => 4,  // CES "CARLOS SNOPEK"
        'HOSPITAL WENCESLAO GALLARDO'                   => 5,  // WENCESLAO GALLARDO
        'HOSPITAL DR JORGE URO'                         => 14, // DR JORGE URO
        'HOSPITAL NSTRA SRA DEL CARMEN'                 => 6,  // NTRA SRA CARMEN
        'HOSPITAL DR OSCAR ORIAS'                       => 9,  // DR OSCAR ORIAS
        'HOSPITAL PRESBITERO ESCOLASTICO ZEGADA'        => 18, // ESCOLASTICO ZEGADA
        'HOSPITAL MATERNO INFANTIL DR HECTOR QUINTANA'  => 3,  // MATERNO INFANTIL "DR. HECTOR QUINTANA"
    ];

    public function run(array $params)
    {
        [$original, $completado] = [$params[0] ?? null, $params[1] ?? null];
        $aplicar  = CLI::getOption('aplicar') !== null;
        $respaldo = CLI::getOption('respaldo');
        if (!$original || !$completado || !is_file($original) || !is_file($completado)) {
            CLI::error('Indicar el Excel original y el completado.');
            return EXIT_ERROR;
        }

        $db = \Config\Database::connect();
        $norm = static function ($t): string {
            $t = mb_strtoupper(trim((string) $t));
            $t = strtr($t, ['Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ü' => 'U', 'Ñ' => 'N', '“' => '"', '”' => '"']);
            $t = preg_replace('/[^A-Z0-9 ]+/', ' ', $t);

            return trim(preg_replace('/\s+/', ' ', $t));
        };

        // Catálogos: nombre normalizado => id
        $catalogo = [];
        foreach (['efector_id' => ['efector', 'efector_id'], 'obra_social_id' => ['obra_social', 'obra_social_id'], 'localidad_id' => ['localidad', 'localidad_id']] as $campo => [$tabla, $pk]) {
            foreach ($db->table($tabla)->select("$pk AS id, nombre")->get()->getResultArray() as $f) {
                $catalogo[$campo][$norm($f['nombre'])][] = (int) $f['id'];
            }
        }

        // Celdas completadas: comparar el original con el completado
        $antes   = $this->leer($original);
        $despues = $this->leer($completado);
        $cambios = []; // id => [campo => [texto, valor]]
        $sinCoincidencia = [];
        foreach ($despues as $id => $fila) {
            foreach (self::CAMPOS as $col => $campo) {
                $nuevo = trim((string) ($fila[$col] ?? ''));
                $viejo = trim((string) ($antes[$id][$col] ?? ''));
                if ($nuevo === '' || $nuevo === $viejo) continue;
                if ($campo === 'factor_riesgo') {
                    $valor = strtoupper($nuevo);
                    if (!in_array($valor, ['ALTO', 'MEDIANO', 'BAJO'], true)) { $sinCoincidencia[] = [$id, $col, $nuevo]; continue; }
                } else {
                    $ids = $catalogo[$campo][$norm($nuevo)] ?? [];
                    if (!$ids && $campo === 'efector_id' && isset(self::HOSPITALES[$norm($nuevo)])) {
                        $ids = [self::HOSPITALES[$norm($nuevo)]];
                    }
                    if (count($ids) !== 1) { $sinCoincidencia[] = [$id, $col, $nuevo . (count($ids) > 1 ? ' (nombre repetido en la tabla)' : '')]; continue; }
                    $valor = $ids[0];
                }
                $cambios[$id][$campo] = [$nuevo, $valor, $fila['Paciente'] ?? ''];
            }
        }

        // Valores actuales en la base: solo se carga si siguen vacíos
        $actual = [];
        if ($cambios) {
            foreach ($db->table('electrodependiente')->whereIn('electrodependiente_id', array_keys($cambios))
                         ->select('electrodependiente_id, paciente, efector_id, obra_social_id, localidad_id, factor_riesgo')
                         ->get()->getResultArray() as $f) {
                $actual[(int) $f['electrodependiente_id']] = $f;
            }
        }
        $vacio = static fn ($campo, $v) => $campo === 'factor_riesgo'
            ? !in_array(strtoupper(trim((string) $v)), ['ALTO', 'MEDIANO', 'BAJO'], true)
            : ((int) $v === 0);

        $aGrabar = []; $yaIgual = []; $conflictos = []; $noExiste = [];
        foreach ($cambios as $id => $campos) {
            if (!isset($actual[$id])) { $noExiste[] = $id; continue; }
            foreach ($campos as $campo => [$texto, $valor, $pac]) {
                $hoy = $actual[$id][$campo];
                if ((string) $hoy === (string) $valor) { $yaIgual[] = [$id, $campo]; continue; }
                if (!$vacio($campo, $hoy)) { $conflictos[] = [$id, $actual[$id]['paciente'], $campo, $hoy, $texto]; continue; }
                $aGrabar[$id][$campo] = $valor;
            }
        }

        // ── Resumen ──
        CLI::write(($aplicar ? 'APLICANDO' : 'SIMULACIÓN (no se grabó nada)') . ' · ' . count($despues) . ' pacientes en el Excel', 'yellow');
        $porCampo = [];
        foreach ($aGrabar as $campos) foreach ($campos as $c => $_) $porCampo[$c] = ($porCampo[$c] ?? 0) + 1;
        CLI::write('A grabar: ' . count($aGrabar) . ' pacientes · ' . implode(' · ', array_map(fn ($c, $n) => "$c: $n", array_keys($porCampo), $porCampo)), 'green');
        CLI::write('Ya tenían ese mismo valor (se omiten): ' . count($yaIgual));
        CLI::write('Con otro valor ya cargado en la base (NO se pisan): ' . count($conflictos), $conflictos ? 'red' : 'white');
        foreach ($conflictos as [$id, $pac, $campo, $hoy, $texto]) CLI::write("   #{$id} {$pac} · {$campo}: en la base «{$hoy}», en el Excel «{$texto}»");
        CLI::write('Sin coincidencia con la tabla (NO se graban): ' . count($sinCoincidencia), $sinCoincidencia ? 'red' : 'white');
        foreach ($sinCoincidencia as [$id, $col, $txt]) CLI::write("   #{$id} {$col}: «{$txt}»");
        if ($noExiste) CLI::write('IDs que ya no existen en la base: ' . implode(', ', $noExiste), 'red');

        if (!$aplicar || !$aGrabar) {
            return EXIT_SUCCESS;
        }

        // Respaldo de los valores actuales (para poder volver atrás)
        if ($respaldo) {
            $fh = fopen($respaldo, 'w');
            fputcsv($fh, ['electrodependiente_id', 'paciente', 'efector_id', 'obra_social_id', 'localidad_id', 'factor_riesgo']);
            foreach (array_keys($aGrabar) as $id) fputcsv($fh, $actual[$id]);
            fclose($fh);
            CLI::write("Respaldo de los valores anteriores: $respaldo");
        }

        $model = model('ElectrodependienteModel');
        $tieneMotivo = $db->fieldExists('motivo_nota', 'electrodependiente_historial');
        $desde = date('Y-m-d H:i:s');
        $ok = 0;
        $db->transStart();
        foreach ($aGrabar as $id => $datos) {
            if ($model->update($id, $datos)) $ok++;
        }
        // Nota en el historial: de dónde salió el cambio
        if ($tieneMotivo) {
            $db->table('electrodependiente_historial')
               ->whereIn('electrodependiente_id', array_keys($aGrabar))
               ->where('created_at >=', $desde)
               ->where('motivo_nota IS NULL', null, false)
               ->update(['motivo' => 'OTRO', 'motivo_nota' => 'Carga desde el Excel "electrodependientes_sin_diagnostico" completado (' . date('d/m/Y') . ')']);
        }
        $db->transComplete();

        if ($db->transStatus() === false) {
            CLI::error('Error: no se grabó nada (se deshizo la transacción).');
            return EXIT_ERROR;
        }
        CLI::write("Listo: $ok pacientes actualizados. Cada cambio quedó en su historial.", 'green');

        return EXIT_SUCCESS;
    }

    // Hoja "Sin diagnóstico": ID => [columna => valor]
    private function leer(string $archivo): array
    {
        $r = IOFactory::createReaderForFile($archivo);
        $r->setReadDataOnly(true);
        $filas = $r->load($archivo)->getSheetByName('Sin diagnóstico')->toArray(null, true, true, false);
        $enc = null;
        $out = [];
        foreach ($filas as $f) {
            if ($enc === null) {
                if (($f[0] ?? '') === 'ID') $enc = array_map('strval', $f);
                continue;
            }
            if (!is_numeric($f[0] ?? null)) continue;
            $out[(int) $f[0]] = array_combine(array_map(fn ($k, $i) => $k !== '' ? $k : "col$i", $enc, array_keys($enc)), $f);
        }

        return $out;
    }
}