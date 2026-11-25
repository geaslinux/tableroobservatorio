<?php

use App\Libraries\HistorialPaciente;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Motivo de los cambios de domicilio, contacto y ubicación. Se carga en sistemabasec; acá solo se muestra
 * en el historial, así que las etiquetas tienen que coincidir con los valores del CHECK chk_histpac_motivo.
 */
final class HistorialPacienteTest extends CIUnitTestCase
{
    public function testLosMotivosSonLosDeLaBase(): void
    {
        $this->assertSame(['MUDANZA', 'CORRECCION', 'DATO_FAMILIA', 'OTRO'], array_keys(HistorialPaciente::MOTIVOS));
    }

    public function testEtiquetaDelMotivo(): void
    {
        $this->assertSame('Se mudó', HistorialPaciente::etiquetaMotivo('MUDANZA'));
        $this->assertSame('Corrección de un error de carga', HistorialPaciente::etiquetaMotivo('CORRECCION'));
        $this->assertSame('', HistorialPaciente::etiquetaMotivo(null));
        $this->assertSame('', HistorialPaciente::etiquetaMotivo('INVENTADO'));
    }

    public function testUbicacionAConfirmarCuandoSeMudaYNoSeMueveElPunto(): void
    {
        $antes = ['domicilio' => 'Belgrano 100', 'coordenadas' => '-24.18, -65.30', 'ubicacion_a_confirmar' => 0];

        $this->assertSame(1, HistorialPaciente::ubicacionAConfirmar($antes, ['domicilio' => 'San Martín 50', 'coordenadas' => '-24.18, -65.30'], false));
        $this->assertSame(0, HistorialPaciente::ubicacionAConfirmar($antes, ['domicilio' => 'San Martín 50', 'coordenadas' => '-24.20, -65.28'], false), 'Movió el punto');
        $this->assertSame(0, HistorialPaciente::ubicacionAConfirmar($antes, ['domicilio' => 'San Martín 50', 'coordenadas' => '-24.18, -65.30'], true), 'Confirmó que es correcto');
    }
}