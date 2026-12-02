<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Deja el nombre de los efectores exactamente como en la lista oficial, con el número entre paréntesis
 * (ej. "WENCESLAO GALLARDO (4)"). Completa la migración NormalizarEfectoresObrasSociales, que los había
 * cargado sin el número. Solo cambia `efector.nombre`.
 * down() vuelve a los nombres sin número.
 */
class EfectoresNombreConNumero extends Migration
{
    // efector_id => [nombre sin número (anterior), nombre como en la lista oficial]
    private const EFECTORES = [
        4  => ['CES - HOSPITAL ING. CARLOS SNOPEK', 'CES - HOSPITAL ING. CARLOS SNOPEK (2)'],
        5  => ['WENCESLAO GALLARDO', 'WENCESLAO GALLARDO (4)'],
        6  => ['HOSPITAL NUESTRA SEÑORA DEL CARMEN', 'HOSPITAL NUESTRA SEÑORA DEL CARMEN (5)'],
        7  => ['HOSPITAL DR. ARTURO ZABALA', 'HOSPITAL DR. ARTURO ZABALA (6)'],
        8  => ['HOSPITAL DR. GUILLERMO C. PATERSON', 'HOSPITAL DR. GUILLERMO C. PATERSON (7)'],
        9  => ['HOSPITAL DR. OSCAR ORIAS', 'HOSPITAL DR. OSCAR ORIAS (11)'],
        10 => ['HOSPITAL GRAL MANUEL BELGRANO', 'HOSPITAL GRAL MANUEL BELGRANO (19)'],
        11 => ['HOSPITAL MIGUEL MISKOFF', 'HOSPITAL MIGUEL MISKOFF (16)'],
        12 => ['HOSPITAL DR. SALVADOR MAZZA', 'HOSPITAL DR. SALVADOR MAZZA (18)'],
        13 => ['HOSPITAL NUESTRA SEÑORA DE BELEN', 'HOSPITAL NUESTRA SEÑORA DE BELEN (17)'],
        14 => ['HOSPITAL DR. JORGE URO', 'HOSPITAL DR. JORGE URO (21)'],
        15 => ['HOSPITAL NUESTRA SEÑORA DEL ROSARIO', 'HOSPITAL NUESTRA SEÑORA DEL ROSARIO (20)'],
        17 => ['HOSPITAL CALILEGUA', 'HOSPITAL CALILEGUA (12)'],
        18 => ['HOSPITAL PRESBITERO ESCOLASTICO ZEGADA', 'HOSPITAL PRESBITERO ESCOLASTICO ZEGADA (10)'],
        19 => ['HOSPITAL NUESTRA SEÑORA DEL VALLE', 'HOSPITAL NUESTRA SEÑORA DEL VALLE (15)'],
        20 => ['HOSPITAL NUESTRO SEÑOR DE LA BUENA ESPERANZA', 'HOSPITAL NUESTRO SEÑOR DE LA BUENA ESPERANZA (8)'],
        21 => ['HOSPITAL SAN MIGUEL', 'HOSPITAL SAN MIGUEL (13)'],
        23 => ['HOSPITAL SAN ISIDRO LABRADOR', 'HOSPITAL SAN ISIDRO LABRADOR (22)'],
        24 => ['HOSPITAL LA MENDIETA', 'HOSPITAL LA MENDIETA (9)'],
        25 => ['HOSPITAL NTRA SRA DEL PILAR', 'HOSPITAL NTRA SRA DEL PILAR (14)'],
        26 => ['HOSPITAL DE EL AGUILAR', 'HOSPITAL DE EL AGUILAR (23)'],
        // Nombre exacto de la lista oficial (así termina, sin número)
        22 => ['CENTRO SANITARIO DR. CARLOS ALVARADO - CENTRO DE ESPECIALIDADES NORTE', 'CENTRO SANITARIO DR. CARLOS ALVARADO - CENTRO DE ESPECIALIDA'],
        // Sin número en la lista oficial (quedan como están): 1 HOSPITAL PABLO SORIA, 2 HOSPITAL SAN ROQUE,
        // 3 HOSPITAL MATERNO INFANTIL DR HECTOR QUINTANA, 32 DR NESTOR SEQUEIROS, 35 DR VICENTE ARROYABE
    ];

    public function up()
    {
        foreach (self::EFECTORES as $id => [$sinNumero, $conNumero]) {
            $this->db->table('efector')->where('efector_id', $id)->where('nombre', $sinNumero)->update(['nombre' => $conNumero]);
        }
    }

    public function down()
    {
        foreach (self::EFECTORES as $id => [$sinNumero, $conNumero]) {
            $this->db->table('efector')->where('efector_id', $id)->where('nombre', $conNumero)->update(['nombre' => $sinNumero]);
        }
    }
}