<?php

use App\Libraries\Semaforo;
use CodeIgniter\Test\CIUnitTestCase;

final class SemaforoTest extends CIUnitTestCase
{
    public function testAltoRojoMedianoNaranjaBajoAmarillo(): void
    {
        $this->assertSame('#d64545', Semaforo::color('ALTO'));
        $this->assertSame('#e8822e', Semaforo::color('mediano'));
        $this->assertSame('#e6b800', Semaforo::color(' Bajo '));
        $this->assertSame('Bajo (leve)', Semaforo::etiqueta('BAJO'));
    }

    public function testSinEvaluarEsGris(): void
    {
        foreach ([null, '', 'S/D', 'PENDIENTE', 'otro'] as $valor) {
            $this->assertSame('PENDIENTE', Semaforo::nivel($valor));
            $this->assertSame('#8a96a3', Semaforo::color($valor));
        }
    }

    /** Criterio del 24/11/2026: ningún electrodependiente se muestra en verde. */
    public function testNingunNivelDeRiesgoEsVerde(): void
    {
        foreach (Semaforo::NIVELES as $nivel => $tonos) {
            foreach (['fuerte', 'suave', 'texto'] as $tono) {
                [$r, $g, $b] = sscanf($tonos[$tono], '#%02x%02x%02x');
                $esVerde = $g > $r + 20 && $g > $b + 20;
                $this->assertFalse($esVerde, "{$nivel} {$tono} ({$tonos[$tono]}) no debe ser verde");
            }
        }
    }

    public function testVariablesCssParaLasPantallas(): void
    {
        $css = Semaforo::variablesCss();
        $this->assertStringContainsString('--riesgo-alto:#d64545;', $css);
        $this->assertStringContainsString('--riesgo-bajo-suave:#fff4bf;', $css);
        $this->assertStringContainsString('--riesgo-pendiente-texto:#5b6875;', $css);
        $this->assertSame(['ALTO', 'MEDIANO', 'BAJO', 'PENDIENTE'], array_keys(Semaforo::mapa()));
    }
}
