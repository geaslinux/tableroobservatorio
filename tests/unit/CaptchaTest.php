<?php

use App\Libraries\Captcha;
use CodeIgniter\Test\CIUnitTestCase;

final class CaptchaTest extends CIUnitTestCase
{
    private function sembrar(string $contexto = 'login', int $duracion = 600): string
    {
        $id = str_repeat('a', 32);
        session()->set('captcha_desafios', [$id => ['hash' => hash('sha256', 'ABC234'), 'contexto' => $contexto, 'vence' => time() + $duracion]]);
        return $id;
    }

    public function testCodigoValidoSoloPuedeUsarseUnaVez(): void
    {
        $captcha = new Captcha();
        $id = $this->sembrar();
        $this->assertTrue($captcha->validar('login', $id, ' abc234 '));
        $this->assertFalse($captcha->validar('login', $id, 'ABC234'));
    }

    public function testErrorConsumeDesafioYRechazaVencidosYOtroFormulario(): void
    {
        $captcha = new Captcha();
        $id = $this->sembrar();
        $this->assertFalse($captcha->validar('login', $id, 'ERROR'));
        $this->assertFalse($captcha->validar('login', $id, 'ABC234'));
        $this->assertFalse($captcha->validar('login', $this->sembrar('login', -1), 'ABC234'));
        $this->assertFalse($captcha->validar('registro', $this->sembrar(), 'ABC234'));
        $this->assertFalse($captcha->validar('login', [], []));
        $this->assertFalse($captcha->validar('login', $this->sembrar(), ['ABC234']));
    }

    public function testImagenNoRevelaRespuestaYMantieneMultiplesFormularios(): void
    {
        session()->remove('captcha_desafios');
        $captcha = new Captcha();
        $primero = $captcha->crear('login');
        $captcha->crear('registro');
        $this->assertCount(2, session('captcha_desafios'));
        $this->assertArrayHasKey($primero['id'], session('captcha_desafios'));
        $bytes = base64_decode(substr($primero['imagen'], strlen('data:image/png;base64,')));
        $this->assertSame("\x89PNG\r\n\x1a\n", substr($bytes, 0, 8));
        $this->assertArrayNotHasKey('codigo', session('captcha_desafios')[$primero['id']]);
        for ($i = 0; $i < 12; $i++) $captcha->crear('login');
        $this->assertCount(10, session('captcha_desafios'));
    }
}
