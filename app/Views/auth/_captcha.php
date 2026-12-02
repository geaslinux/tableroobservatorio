<?php $desafio = (new \App\Libraries\Captcha())->crear($contextoCaptcha); ?>
<?php if (!empty($compacto)): ?>
<div class="captcha-compacto">
    <label class="field-label" for="captcha-respuesta">Verificación de seguridad</label>
    <div class="captcha-fila">
        <img src="<?= esc($desafio['imagen'], 'attr') ?>" alt="Código de verificación de seis caracteres" width="240" height="76">
        <input type="hidden" name="captcha_id" value="<?= esc($desafio['id'], 'attr') ?>">
        <input class="field-input" id="captcha-respuesta" name="captcha_respuesta" type="text" maxlength="6" autocomplete="off" autocapitalize="characters" spellcheck="false" required aria-describedby="captcha-ayuda" placeholder="Código">
    </div>
    <p id="captcha-ayuda">Copiá los 6 caracteres. Si no se leen, recargá la página.</p>
    <?php if (!empty($errorCaptcha)): ?><p class="field-error" role="alert"><?= esc($errorCaptcha) ?></p><?php endif ?>
</div>
<?php else: ?>
<div class="captcha-box" style="margin:18px 0;padding:14px;border:1px solid #aabac8;border-radius:10px;background:#f2f8f7;color:#18354b">
    <label for="captcha-respuesta" style="display:block;color:#18354b;font-size:14px;margin-bottom:10px">Verificación de seguridad</label>
    <img src="<?= esc($desafio['imagen'], 'attr') ?>" alt="Código de verificación de seis caracteres" width="240" height="76" style="display:block;max-width:100%;height:auto;margin-bottom:10px">
    <input type="hidden" name="captcha_id" value="<?= esc($desafio['id'], 'attr') ?>">
    <input id="captcha-respuesta" name="captcha_respuesta" type="text" maxlength="6" autocomplete="off" autocapitalize="characters" spellcheck="false" required aria-describedby="captcha-ayuda" placeholder="Copiá el código" style="width:100%;padding:10px;border:1px solid #aabac8;border-radius:8px;background:white;color:#18354b;font-size:16px">
    <p id="captcha-ayuda" style="font-size:12px;margin:8px 0 0">Escribí los 6 caracteres de la imagen. No distingue mayúsculas. Si no se lee, recargá la página para obtener otro.</p>
    <?php if (!empty($errorCaptcha)): ?><p role="alert" style="color:#813348;margin-top:8px"><?= esc($errorCaptcha) ?></p><?php endif ?>
</div>
<?php endif ?>
