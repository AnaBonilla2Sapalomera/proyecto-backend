<?php
/**
 * @author Ana Bonilla Vilà
 *
 * @var ?string               $error
 * @var ?string               $notice
 * @var array<string, string> $old
 * @var bool                  $showCaptcha
 */
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrjF1 Ana - Iniciar sessió</title>
    <link rel="stylesheet" href="/style.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
    <?php require 'nav.php'; ?>
    <h1>Iniciar sessió</h1>

    <form action="/login" method="post" class="form">

        <label class="textinput">
            Correu electrònic
            <input
                type="text"
                name="email"
                value="<?= htmlspecialchars($old['email'] ?? ''); ?>"
                required
            >
        </label>

        <label class="textinput">
            Contrasenya
            <input type="password" name="password" required>
        </label>

        <label>
            Remember me
            <input
                type="checkbox"
                name="rememberme"
                <?= !empty($old['rememberme']) ? 'checked' : ''; ?>
            >
        </label>

        <?php if ($showCaptcha) { ?>
            <div
                class="g-recaptcha"
                data-sitekey="<?= $GLOBALS['cfg']['captcha']['site_key']; ?>"
                data-callback="captchaSolved"
                data-expired-callback="captchaExpired"
            ></div>
        <?php } ?>

        <button
            type="submit"
            class="form-button"
            id="login-button"
            <?= $showCaptcha ? 'disabled' : ''; ?>
        >
            Iniciar sessió
        </button>

        <?php if (isset($error)) { ?>
            <p class="form-error"><?= htmlspecialchars($error); ?></p>
        <?php } ?>
        <?php if (isset($notice)) { ?>
            <p><?= htmlspecialchars($notice); ?></p>
        <?php } ?>

        <a href="/recover-password">Recuperar la contrasenya</a>
        <a href="/register">No tens compte? Registra-t'hi</a>

    </form>
    <script>
        function captchaSolved() {
            document.getElementById('login-button').disabled = false;
        }

        function captchaExpired() {
            document.getElementById('login-button').disabled = true;
        }
    </script>
</body>
</html>
