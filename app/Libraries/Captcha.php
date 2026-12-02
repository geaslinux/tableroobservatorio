<?php

namespace App\Libraries;

/** Desafíos independientes por formulario, válidos diez minutos y un solo intento. */
class Captcha
{
    public function crear(string $contexto): array
    {
        $codigo = '';
        $alfabeto = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        for ($i = 0; $i < 6; $i++) $codigo .= $alfabeto[random_int(0, strlen($alfabeto) - 1)];
        $id = bin2hex(random_bytes(16));
        $items = session()->get('captcha_desafios') ?? [];
        $items = array_filter($items, static fn ($item) => $item['vence'] >= time());
        $items = array_slice($items, -9, null, true);
        $items[$id] = ['hash' => hash('sha256', $codigo), 'contexto' => $contexto, 'vence' => time() + 600];
        session()->set('captcha_desafios', $items);

        $imagen = imagecreatetruecolor(240, 76);
        imagefill($imagen, 0, 0, imagecolorallocate($imagen, 242, 248, 247));
        for ($i = 0; $i < 12; $i++) {
            imageline($imagen, random_int(0, 239), random_int(0, 75), random_int(0, 239), random_int(0, 75), imagecolorallocate($imagen, random_int(150, 210), 200, 205));
        }
        for ($i = 0; $i < 6; $i++) {
            $letra = imagecreatetruecolor(30, 40);
            imagefill($letra, 0, 0, imagecolorallocate($letra, 242, 248, 247));
            imagestring($letra, 5, 10, 10, $codigo[$i], imagecolorallocate($letra, 25, random_int(50, 100), random_int(70, 120)));
            imagecopyresized($imagen, $letra, 12 + $i * 37, random_int(5, 16), 0, 0, 37, 55, 30, 40);
            imagedestroy($letra);
        }
        ob_start();
        imagepng($imagen);
        $png = ob_get_clean();
        imagedestroy($imagen);
        return ['id' => $id, 'imagen' => 'data:image/png;base64,' . base64_encode($png)];
    }

    public function validar(string $contexto, $id, $respuesta): bool
    {
        if (!is_string($id) || !preg_match('/\A[a-f0-9]{32}\z/', $id)) return false;
        $items = session()->get('captcha_desafios') ?? [];
        $item = $items[$id] ?? null;
        unset($items[$id]);
        session()->set('captcha_desafios', $items);
        return $item && $item['contexto'] === $contexto && $item['vence'] >= time()
            && is_string($respuesta) && strlen($respuesta) <= 20
            && hash_equals($item['hash'], hash('sha256', strtoupper(trim($respuesta))));
    }
}
