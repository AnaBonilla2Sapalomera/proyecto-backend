<?php
/**
 * @author Ana Bonilla Vilà
 *
 * @var array<string, mixed>  $user
 * @var ?string               $error
 * @var ?string               $notice
 * @var array<string, string> $old
 */
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrjF1 Ana - Editar perfil</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <?php require 'nav.php'; ?>
    <h1>Editar perfil</h1>

    <?php if ($notice) { ?>
        <p class="form-notice"><?= htmlspecialchars($notice); ?></p>
    <?php } ?>

    <form action="/profile/edit" method="post" class="form">
        <label class="textinput">
            Nom d'usuari
            <input
                type="text"
                name="username"
                maxlength="100"
                autocomplete="username"
                value="<?= htmlspecialchars($old['username'] ?? $user['username']); ?>"
                required
            >
        </label>

        <label class="textinput">
            Correu electrònic
            <input
                type="email"
                name="email"
                maxlength="255"
                autocomplete="email"
                value="<?= htmlspecialchars($old['email'] ?? $user['email']); ?>"
                required
            >
        </label>

        <?php if ($error) { ?>
            <p class="form-error"><?= htmlspecialchars($error); ?></p>
        <?php } ?>

        <button type="submit" class="form-button">Desar els canvis</button>
    </form>
</body>
</html>
