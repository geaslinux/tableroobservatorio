<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Normaliza los nombres de los efectores (hospitales) con la lista oficial (sin el número entre paréntesis)
 * y agrega las obras sociales OSDEPYN y OSPECON, que se usan en el padrón de electrodependientes.
 * Solo cambia `efector.nombre` (no departamento, ubicación ni región) y agrega filas en `obra_social`.
 * down() vuelve a los nombres anteriores y quita las dos obras sociales si ningún paciente las usa.
 */
class NormalizarEfectoresObrasSociales extends Migration
{
    // efector_id => [nombre anterior, nombre normalizado]
    private const EFECTORES = [
        1  => ['PABLO SORIA', 'HOSPITAL PABLO SORIA'],
        2  => ['SAN ROQUE', 'HOSPITAL SAN ROQUE'],
        3  => ['MATERNO INFANTIL "DR. HECTOR QUINTANA"', 'HOSPITAL MATERNO INFANTIL DR HECTOR QUINTANA'],
        4  => ['CES "CARLOS SNOPEK"', 'CES - HOSPITAL ING. CARLOS SNOPEK'],
        6  => ['NTRA SRA CARMEN', 'HOSPITAL NUESTRA SEÑORA DEL CARMEN'],
        7  => ['DR ARTURO ZABALA', 'HOSPITAL DR. ARTURO ZABALA'],
        8  => ['DR GUILLERMO C. PATERSON', 'HOSPITAL DR. GUILLERMO C. PATERSON'],
        9  => ['DR OSCAR ORIAS', 'HOSPITAL DR. OSCAR ORIAS'],
        10 => ['GRAL BELGRANO', 'HOSPITAL GRAL MANUEL BELGRANO'],
        11 => ['MAIMARA', 'HOSPITAL MIGUEL MISKOFF'],
        12 => ['DR SALVADOR MAZZA', 'HOSPITAL DR. SALVADOR MAZZA'],
        13 => ['NTRA SRA DE BELEN', 'HOSPITAL NUESTRA SEÑORA DE BELEN'],
        14 => ['DR JORGE URO', 'HOSPITAL DR. JORGE URO'],
        15 => ['NTRA SRA DEL ROSARIO', 'HOSPITAL NUESTRA SEÑORA DEL ROSARIO'],
        17 => ['CALILEGUA', 'HOSPITAL CALILEGUA'],
        18 => ['ESCOLASTICO ZEGADA', 'HOSPITAL PRESBITERO ESCOLASTICO ZEGADA'],
        19 => ['NTRA SRA DEL VALLE', 'HOSPITAL NUESTRA SEÑORA DEL VALLE'],
        20 => ['NTRO SR DE LA ESPERANZA', 'HOSPITAL NUESTRO SEÑOR DE LA BUENA ESPERANZA'],
        21 => ['SAN MIGUEL', 'HOSPITAL SAN MIGUEL'],
        22 => ['CEN "CARLOS ALVARADO"', 'CENTRO SANITARIO DR. CARLOS ALVARADO - CENTRO DE ESPECIALIDADES NORTE'],
        23 => ['SAN ISIDRO LABRADOR', 'HOSPITAL SAN ISIDRO LABRADOR'],
        24 => ['LA MENDIETA', 'HOSPITAL LA MENDIETA'],
        25 => ['NTRA SEÑORA DEL PILAR', 'HOSPITAL NTRA SRA DEL PILAR'],
        26 => ['HOSPITAL EL AGUILAR', 'HOSPITAL DE EL AGUILAR'],
        // Sin cambios (ya coinciden con la lista): 5 WENCESLAO GALLARDO, 32 DR NESTOR SEQUEIROS, 35 DR VICENTE ARROYABE
    ];

    private const OBRAS_SOCIALES = ['OSDEPYN', 'OSPECON'];

    public function up()
    {
        foreach (self::EFECTORES as $id => [$anterior, $nuevo]) {
            // Solo si todavía tiene el nombre anterior (no pisa un cambio hecho a mano)
            $this->db->table('efector')->where('efector_id', $id)->where('nombre', $anterior)->update(['nombre' => $nuevo]);
        }
        foreach (self::OBRAS_SOCIALES as $nombre) {
            if ($this->db->table('obra_social')->where('nombre', $nombre)->countAllResults() === 0) {
                $this->db->table('obra_social')->insert(['nombre' => $nombre]);
            }
        }
    }

    public function down()
    {
        foreach (self::EFECTORES as $id => [$anterior, $nuevo]) {
            $this->db->table('efector')->where('efector_id', $id)->where('nombre', $nuevo)->update(['nombre' => $anterior]);
        }
        foreach (self::OBRAS_SOCIALES as $nombre) {
            $os = $this->db->table('obra_social')->where('nombre', $nombre)->get()->getRowArray();
            if (!$os) continue;
            $enUso = $this->db->table('electrodependiente')->where('obra_social_id', $os['obra_social_id'])->countAllResults();
            if ($enUso === 0) {
                $this->db->table('obra_social')->where('obra_social_id', $os['obra_social_id'])->delete();
            }
        }
    }
}