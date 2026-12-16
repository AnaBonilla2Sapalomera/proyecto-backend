<?php
/**
 * @author Ana Bonilla Vilà
 *
 * @var ?string $error
 * @var string  $token
 */
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrjF1 Ana - Canviar contrasenya</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="flex min-h-screen flex-col bg-background text-white">
    <?php require 'parts/skip-to-main.php'; ?>
    <?php require 'parts/header.php'; ?>
    <main class="flex flex-1 flex-col" id="main-content">
        <div class="m-auto mb-8 w-full max-w-290 flex-1 px-4 flex flex-col items-center">
            <h1 class="mt-16 mb-8 text-4xl font-semibold">Canviar la contrasenya</h1>
            <form action="/reset-password" method="post" class="flex w-full max-w-120 flex-col">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token); ?>">
                <label>
                    <span class="sr-only">Nova contrasenya</span>
                    <input type="password" name="password" autocomplete="new-password" required placeholder="Nova contrasenya" class="text-input text-2xl w-full">
                </label>
                <label class="mt-6">
                    <span class="sr-only">Confirmar contrasenya</span>
                    <input type="password" name="confirmPassword" autocomplete="new-password" required placeholder="Confirmar contrasenya" class="text-input text-2xl w-full">
                </label>
                <?php if ($error !== null) { ?>
                    <p class="mt-4 text-red-400" role="alert"><?= htmlspecialchars($error); ?></p>
                <?php } ?>
                <button type="submit" class="button text-2xl mt-10">Guardar contrasenya</button>
            </form>
        </div>
    </main>

    <?php require 'parts/footer.php'; ?>º
</body>
</html>
