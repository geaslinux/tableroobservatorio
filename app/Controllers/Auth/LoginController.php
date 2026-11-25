<?php

namespace App\Controllers\Auth;

use App\Libraries\Captcha;
use Myth\Auth\Controllers\AuthController;

/**
 * Login con verificación de seguridad (captcha propio, igual que sistemabasec).
 * El resto (validación, intentos, recordarme, cambio forzado de contraseña) lo sigue haciendo Myth\Auth.
 * Rutas: GET / y GET/POST login (app/Config/Routes.php).
 */
class LoginController extends AuthController
{
    public function attemptLogin()
    {
        // El código vale una sola vez y 10 minutos: si falla, se vuelve al login con un código nuevo
        if (!(new Captcha())->validar('login', $this->request->getPost('captcha_id'), $this->request->getPost('captcha_respuesta'))) {
            return redirect()->to(url_to('login'))
                ->with('error', 'El código de seguridad es incorrecto o venció. Copiá el código nuevo.');
        }

        return parent::attemptLogin();
    }
}