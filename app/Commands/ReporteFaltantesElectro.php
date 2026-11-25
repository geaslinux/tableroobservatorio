<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * TEMPORAL · Reporte de electrodependientes con datos faltantes, con el mismo formato que
 * "electrodependientes_sin_diagnostico.xlsx" (solo lectura: no modifica la base).
 * Marca si cada paciente ya estaba en ese Excel anterior.
 *
 * Uso: php spark electro:faltantes "<salida.xlsx>" "<excel_anterior.xlsx>"
 */
class ReporteFaltantesElectro extends BaseCommand
{
    protected $group       = 'Electrodependientes';
    protected $name        = 'electro:faltantes';
    protected $description = 'Excel de pacientes con datos faltantes (formato del listado sin diagnóstico).';

    private const ROJO     = 'E53E3E';
    private const ESTADOS  = ['Activo', 'Fallecido', 'Desactivado'];
    private const COLOR_ESTADO = ['Activo' => 'E6F4EA', 'Fallecido' => 'E2E8F0', 'Desactivado' => 'EDEFF3'];
    private const COLOR_RIESGO = ['ALTO' => 'FDE2E1', 'MEDIANO' => 'FCE4D2', 'BAJO' => 'D9F0EB'];

    public function run(array $params)
    {
        [$destino, $anterior] = [$params[0] ?? null, $params[1] ?? null];
        if (!$destino) {
            CLI::error('Indicar el archivo .xlsx de salida (y opcionalmente el Excel anterior para comparar).');
            return EXIT_ERROR;
        }
        $db = \Config\Database::connect();
        $col = static fn (string $c) => $db->fieldExists($c, 'electrodependiente');

        // IDs del Excel anterior (para "¿Estaba en el Excel del 19/11?")
        $idsAnteriores = [];
        if ($anterior && is_file($anterior)) {
            $r = IOFactory::createReaderForFile($anterior);
            $r->setReadDataOnly(true);
            foreach ($r->load($anterior)->getSheetByName('Sin diagnóstico')->toArray() as $f) {
                if (is_numeric($f[0] ?? null)) $idsAnteriores[(int) $f[0]] = true;
            }
        }

        $filas = $db->table('electrodependiente p')
            ->select('p.*, l.nombre AS localidad_nombre, e.nombre AS efector_nombre, o.nombre AS obra_social_nombre, d.nombre AS diagnostico_nombre')
            ->join('localidad l', 'l.localidad_id = p.localidad_id', 'left')
            ->join('efector e', 'e.efector_id = p.efector_id', 'left')
            ->join('obra_social o', 'o.obra_social_id = p.obra_social_id', 'left')
            ->join('diagnostico d', 'd.diagnostico_id = p.diagnostico_id', 'left')
            ->whereIn('p.estado', ['activo', 'desactivado'])
            ->get()->getResultArray();

        $vacio = static fn ($v) => $v === null || trim((string) $v) === '' || trim((string) $v) === '0' || str_starts_with((string) $v, '0000');
        $coordValida = static function ($c) {
            $p = array_map('trim', explode(',', (string) $c));
            if (count($p) < 2 || !is_numeric($p[0]) || !is_numeric($p[1])) return false;
            [$lat, $lng] = [(float) $p[0], (float) $p[1]];
            return !($lat == 0 && $lng == 0) && abs($lat) <= 90 && abs($lng) <= 180;
        };
        $digitos = static fn ($dni) => strlen(preg_replace('/\D/', '', (string) $dni));
        $fecha = static fn ($v) => $v && !str_starts_with((string) $v, '0000') ? date('d/m/Y', strtotime((string) $v)) : '';

        // Datos que se revisan (los mismos del Excel anterior) => función que dice si FALTA
        $controles = [
            'Diagnóstico'            => fn ($p, $e) => $vacio($p['diagnostico_id']) || $p['diagnostico_nombre'] === null || strtoupper((string) $p['diagnostico_nombre']) === 'SIN DX',
            'Tipo'                   => fn ($p, $e) => !in_array(strtoupper(trim((string) $p['tipo'])), ['ADULTO', 'NIÑO'], true),
            'Riesgo'                 => fn ($p, $e) => !in_array(strtoupper(trim((string) $p['factor_riesgo'])), ['ALTO', 'MEDIANO', 'BAJO'], true),
            'Edad'                   => fn ($p, $e) => $vacio($p['edad']),
            'DNI'                    => fn ($p, $e) => $digitos($p['dni']) !== 8,
            'Fecha de fallecimiento' => fn ($p, $e) => $e === 'Fallecido' && $col('fecha_fallecimiento') && $vacio($p['fecha_fallecimiento']),
            // La fecha de baja no se guarda: para los fallecidos es la de fallecimiento; los desactivados hay que completarla
            'Fecha de baja'          => fn ($p, $e) => $e === 'Desactivado' || ($e === 'Fallecido' && (!$col('fecha_fallecimiento') || $vacio($p['fecha_fallecimiento']))),
            'Motivo de baja'         => fn ($p, $e) => $e === 'Desactivado' && $col('motivo_baja') && $vacio($p['motivo_baja']),
            'Localidad'              => fn ($p, $e) => $vacio($p['localidad_id']) || $p['localidad_nombre'] === null,
            'Domicilio'              => fn ($p, $e) => $vacio($p['domicilio']),
            'Contacto'               => fn ($p, $e) => $vacio($p['contacto']),
            'Hospital'               => fn ($p, $e) => $vacio($p['efector_id']) || $p['efector_nombre'] === null,
            'Obra social'            => fn ($p, $e) => $vacio($p['obra_social_id']) || $p['obra_social_nombre'] === null,
            'N° de servicio'         => fn ($p, $e) => $vacio($p['nro_servicio']),
            'Coordenadas'            => fn ($p, $e) => !$coordValida($p['coordenadas']),
        ];

        $lista = [];
        $dniMal = [];
        foreach ($filas as $p) {
            $est = ($p['estado_vital'] ?? '') === 'fallecido' ? 'Fallecido' : ($p['estado'] === 'activo' ? 'Activo' : 'Desactivado');
            $faltan = [];
            foreach ($controles as $k => $fn) {
                if ($fn($p, $est)) $faltan[$k] = true;
            }
            if ($digitos($p['dni']) !== 8) $dniMal[] = [$p, $est];
            if ($faltan) $lista[] = [$p, $est, $faltan];
        }
        $orden = static fn ($a, $b) => [array_search($a[1], self::ESTADOS, true), $a[0]['paciente']] <=> [array_search($b[1], self::ESTADOS, true), $b[0]['paciente']];
        usort($lista, $orden);
        usort($dniMal, $orden);

        // ── Excel ──
        $libro = new Spreadsheet();
        $hoy = date('d/m/Y H:i');
        $nuevos = count(array_filter($lista, fn ($x) => !isset($idsAnteriores[(int) $x[0]['electrodependiente_id']])));

        // Hoja 1: Datos faltantes (mismo formato que "Sin diagnóstico")
        $h = $libro->getActiveSheet()->setTitle('Datos faltantes');
        $h->setCellValue('A1', 'Electrodependientes con datos faltantes');
        $h->setCellValue('A2', "Generado el $hoy · " . count($lista) . ' pacientes' . ($idsAnteriores ? " ($nuevos no estaban en el Excel del 19/11)" : '')
            . ' · orden: activos, fallecidos y desactivados · en rojo fuerte, los datos que faltan y los DNI que no tienen 8 dígitos · no modificar la columna ID: identifica al paciente para reimportar');
        $cols = ['ID', 'N°', 'Paciente', 'DNI', 'Estado', 'Tipo de paciente', 'Coordenadas', 'Riesgo', 'Diagnóstico', 'Datos que faltan', 'Edad',
                 'Fecha de fallecimiento', 'Fecha de desactivacion', 'Motivo de baja', 'Localidad', 'Domicilio', 'Contacto', 'Hospital',
                 'Obra social', 'N° de servicio', '¿En el mapa?', '¿Estaba en el Excel del 19/11?'];
        $anchos = [7, 6, 34, 12, 13, 12, 22, 11, 32, 36, 8, 14, 16.5, 30, 20, 34, 22, 28, 20, 14, 10, 14];
        // Columna de cada dato revisado (para pintarla de rojo si falta)
        $celdaDe = ['Diagnóstico' => 'I', 'Tipo' => 'F', 'Riesgo' => 'H', 'Edad' => 'K', 'DNI' => 'D', 'Fecha de fallecimiento' => 'L',
                    'Fecha de baja' => 'M', 'Motivo de baja' => 'N', 'Localidad' => 'O', 'Domicilio' => 'P', 'Contacto' => 'Q',
                    'Hospital' => 'R', 'Obra social' => 'S', 'N° de servicio' => 'T', 'Coordenadas' => 'G'];
        $this->encabezado($h, $cols, $anchos);
        $fila = 5;
        foreach ($lista as $n => [$p, $est, $faltan]) {
            $riesgo = strtoupper(trim((string) $p['factor_riesgo']));
            $tipo = strtoupper(trim((string) $p['tipo']));
            $enMapa = $coordValida($p['coordenadas']);
            $h->fromArray([
                (int) $p['electrodependiente_id'], $n + 1, $p['paciente'], '', $est,
                $tipo === 'ADULTO' ? 'Adulto' : ($tipo === 'NIÑO' ? 'Niño' : ''),
                $enMapa ? trim((string) $p['coordenadas']) : '',
                in_array($riesgo, ['ALTO', 'MEDIANO', 'BAJO'], true) ? $riesgo : 'Sin dato',
                isset($faltan['Diagnóstico']) ? '' : $p['diagnostico_nombre'],
                implode(', ', array_keys($faltan)),
                $vacio($p['edad']) ? '' : (int) $p['edad'],
                $est === 'Fallecido' ? $fecha($p['fecha_fallecimiento'] ?? null) : '',
                $est === 'Fallecido' ? $fecha($p['fecha_fallecimiento'] ?? null) : '',
                $est === 'Desactivado' ? (string) ($p['motivo_baja'] ?? '') : '',
                $p['localidad_nombre'], $p['domicilio'], $p['contacto'], $p['efector_nombre'], $p['obra_social_nombre'], '',
                $enMapa ? 'Sí' : 'No',
                $idsAnteriores ? (isset($idsAnteriores[(int) $p['electrodependiente_id']]) ? 'Sí' : 'No (nuevo)') : '',
            ], null, "A$fila");
            $h->getCell("D$fila")->setValueExplicit((string) $p['dni'], DataType::TYPE_STRING);
            $h->getCell("Q$fila")->setValueExplicit((string) $p['contacto'], DataType::TYPE_STRING);
            $h->getCell("T$fila")->setValueExplicit((string) $p['nro_servicio'], DataType::TYPE_STRING);
            $this->pintar($h, "E$fila", self::COLOR_ESTADO[$est]);
            if (isset(self::COLOR_RIESGO[$riesgo])) $this->pintar($h, "H$fila", self::COLOR_RIESGO[$riesgo]);
            foreach ($faltan as $k => $_) $this->pintar($h, $celdaDe[$k] . $fila, self::ROJO, true);
            if (!$enMapa) $this->pintar($h, "U$fila", self::ROJO, true);
            if ($idsAnteriores && !isset($idsAnteriores[(int) $p['electrodependiente_id']])) $this->pintar($h, "V$fila", 'FFF4BF');
            $fila++;
        }
        $this->cerrar($h, 'V', $fila - 1);

        // Hoja 2: Resumen (misma estructura que el Excel anterior)
        $hr = $libro->createSheet()->setTitle('Resumen');
        $hr->setCellValue('A1', 'Resumen de pacientes con datos faltantes');
        $hr->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $r = 3;
        $tabla = function (string $titulo, array $grupos) use ($hr, &$r) {
            $hr->fromArray([$titulo, 'Activos', 'Fallecidos', 'Desactivados', 'Total'], null, "A$r");
            $hr->getStyle("A$r:E$r")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $hr->getStyle("A$r:E$r")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1A2B45');
            $r++;
            foreach ($grupos as $nombre => $c) {
                $hr->fromArray([$nombre, $c['Activo'] ?? 0, $c['Fallecido'] ?? 0, $c['Desactivado'] ?? 0, array_sum($c)], null, "A$r");
                $r++;
            }
            $r++;
        };
        $cuenta = static function (array $lista, callable $clave) {
            $out = [];
            foreach ($lista as $x) {
                foreach ((array) $clave($x) as $k) $out[$k][$x[1]] = ($out[$k][$x[1]] ?? 0) + 1;
            }
            return $out;
        };
        $tabla('Pacientes del listado', ['Total' => $cuenta($lista, fn () => 'Total')['Total'] ?? []]
            + ($idsAnteriores ? [
                'Ya estaban en el Excel del 19/11' => $cuenta(array_filter($lista, fn ($x) => isset($idsAnteriores[(int) $x[0]['electrodependiente_id']])), fn () => 'x')['x'] ?? [],
                'Nuevos (no estaban)'             => $cuenta(array_filter($lista, fn ($x) => !isset($idsAnteriores[(int) $x[0]['electrodependiente_id']])), fn () => 'x')['x'] ?? [],
            ] : []));
        $porTipo = $cuenta($lista, function ($x) { $t = strtoupper(trim((string) $x[0]['tipo'])); return $t === 'ADULTO' ? 'Adulto' : ($t === 'NIÑO' ? 'Niño' : 'Sin dato'); });
        $tabla('Tipo de paciente', ['Adulto' => $porTipo['Adulto'] ?? [], 'Niño' => $porTipo['Niño'] ?? [], 'Sin dato' => $porTipo['Sin dato'] ?? []]);
        $porRiesgo = $cuenta($lista, function ($x) { $v = strtoupper(trim((string) $x[0]['factor_riesgo'])); return in_array($v, ['ALTO', 'MEDIANO', 'BAJO'], true) ? $v : 'Sin dato'; });
        $tabla('Riesgo', ['ALTO' => $porRiesgo['ALTO'] ?? [], 'MEDIANO' => $porRiesgo['MEDIANO'] ?? [], 'BAJO' => $porRiesgo['BAJO'] ?? [], 'Sin dato' => $porRiesgo['Sin dato'] ?? []]);
        $porDato = $cuenta($lista, fn ($x) => array_keys($x[2]));
        $tabla('Dato que falta (este listado)', array_combine(array_keys($controles), array_map(fn ($k) => $porDato[$k] ?? [], array_keys($controles))));
        $hr->setCellValue("A$r", '"Sin dato" = también falta ese dato. La fecha de baja no se guarda en el sistema: para los fallecidos se toma la fecha de fallecimiento (si está cargada); para los desactivados hay que completarla.');
        $hr->getStyle("A$r")->getFont()->setItalic(true);
        $hr->getColumnDimension('A')->setWidth(38);
        foreach (['B', 'C', 'D', 'E'] as $c) $hr->getColumnDimension($c)->setWidth(14);

        // Hoja 3: DNI incorrectos (todo el padrón)
        $hd = $libro->createSheet()->setTitle('DNI incorrectos');
        $hd->setCellValue('A1', 'Electrodependientes con DNI que no tiene 8 dígitos');
        $hd->setCellValue('A2', count($dniMal) . ' pacientes de todo el padrón · orden: activos, fallecidos y desactivados · en rojo fuerte, los datos que faltan · no modificar la columna ID');
        $colsD = ['ID', 'N°', 'Paciente', 'DNI cargado', 'Dígitos', 'Problema', 'DNI correcto (completar)', 'Estado', 'Tipo de paciente', 'Riesgo', 'Diagnóstico',
                  'Edad', 'Localidad', 'Domicilio', 'Contacto', 'Hospital', 'Obra social', 'N° de servicio', '¿En el mapa?'];
        $this->encabezado($hd, $colsD, [7, 6, 34, 12, 8, 16, 18, 13, 12, 11, 30, 8, 20, 34, 22, 28, 20, 14, 10]);
        $fila = 5;
        foreach ($dniMal as $n => [$p, $est]) {
            $d = $digitos($p['dni']);
            $problema = $d === 0 ? 'DNI vacío' : ($d < 8 ? 'Faltan ' . (8 - $d) . ' dígito' . (8 - $d > 1 ? 's' : '') : 'Sobran ' . ($d - 8) . ' dígito' . ($d - 8 > 1 ? 's' : ''));
            $riesgo = strtoupper(trim((string) $p['factor_riesgo']));
            $hd->fromArray([(int) $p['electrodependiente_id'], $n + 1, $p['paciente'], '', $d, $problema, '', $est, $p['tipo'],
                            in_array($riesgo, ['ALTO', 'MEDIANO', 'BAJO'], true) ? $riesgo : 'Sin dato', $p['diagnostico_nombre'],
                            $vacio($p['edad']) ? '' : (int) $p['edad'], $p['localidad_nombre'], $p['domicilio'], '', $p['efector_nombre'],
                            $p['obra_social_nombre'], '', $coordValida($p['coordenadas']) ? 'Sí' : 'No'], null, "A$fila");
            $hd->getCell("D$fila")->setValueExplicit((string) $p['dni'], DataType::TYPE_STRING);
            $hd->getCell("O$fila")->setValueExplicit((string) $p['contacto'], DataType::TYPE_STRING);
            $hd->getCell("R$fila")->setValueExplicit((string) $p['nro_servicio'], DataType::TYPE_STRING);
            $this->pintar($hd, "D$fila", self::ROJO, true);
            $this->pintar($hd, "G$fila", 'E3F6EC');
            $this->pintar($hd, "H$fila", self::COLOR_ESTADO[$est]);
            $fila++;
        }
        $this->cerrar($hd, 'S', $fila - 1);

        $libro->setActiveSheetIndex(0);
        (new Xlsx($libro))->save($destino);

        CLI::write("Guardado: $destino", 'green');
        $c = array_count_values(array_column($lista, 1));
        CLI::write('Pacientes con datos faltantes: ' . count($lista) . ' (Activos ' . ($c['Activo'] ?? 0) . ' · Fallecidos ' . ($c['Fallecido'] ?? 0) . ' · Desactivados ' . ($c['Desactivado'] ?? 0) . ')');
        if ($idsAnteriores) {
            $ya = count($lista) - $nuevos;
            $nv = array_count_values(array_map(fn ($x) => $x[1], array_filter($lista, fn ($x) => !isset($idsAnteriores[(int) $x[0]['electrodependiente_id']]))));
            CLI::write('Ya estaban en el Excel del 19/11: ' . $ya . ' de ' . count($idsAnteriores));
            CLI::write("NUEVOS: $nuevos (Activos " . ($nv['Activo'] ?? 0) . ' · Fallecidos ' . ($nv['Fallecido'] ?? 0) . ' · Desactivados ' . ($nv['Desactivado'] ?? 0) . ')');
            $nd = $cuenta(array_filter($lista, fn ($x) => !isset($idsAnteriores[(int) $x[0]['electrodependiente_id']])), fn ($x) => array_keys($x[2]));
            CLI::write('Qué les falta a los nuevos:');
            foreach ($nd as $k => $v) CLI::write('  ' . str_pad($k, 26) . array_sum($v) . '  (activos ' . ($v['Activo'] ?? 0) . ')');
        }
        CLI::write('DNI que no tienen 8 dígitos (todo el padrón): ' . count($dniMal));

        return EXIT_SUCCESS;
    }

    private function encabezado($h, array $cols, array $anchos): void
    {
        $h->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $h->getStyle('A2')->getFont()->setItalic(true)->getColor()->setRGB('5B6875');
        foreach ($cols as $i => $c) {
            $letra = Coordinate::stringFromColumnIndex($i + 1);
            $h->setCellValue($letra . '4', $c);
            $h->getColumnDimension($letra)->setWidth($anchos[$i] ?? 14);
        }
        $ult = Coordinate::stringFromColumnIndex(count($cols));
        $h->getStyle("A4:{$ult}4")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $h->getStyle("A4:{$ult}4")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1A2B45');
        $h->getStyle("A4:{$ult}4")->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_CENTER);
        $h->getRowDimension(4)->setRowHeight(32);
    }

    private function pintar($h, string $celda, string $rgb, bool $fuerte = false): void
    {
        $h->getStyle($celda)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($rgb);
        if ($fuerte) $h->getStyle($celda)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
    }

    private function cerrar($h, string $ultCol, int $ultFila): void
    {
        $ultFila = max(5, $ultFila);
        $h->getStyle("A5:{$ultCol}{$ultFila}")->getAlignment()->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);
        $h->getStyle("A4:{$ultCol}{$ultFila}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('D5DCE5');
        $h->freezePane('D5');
        $h->setAutoFilter("A4:{$ultCol}{$ultFila}");
    }
}
