<?php
/**
 * @author Ana Bonilla Vilà
 *
 * @var ?string $error
 * @var ?string $notice
 */
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrjF1 Ana - Recuperar contrasenya</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="flex min-h-screen flex-col bg-background text-white">
    <?php require 'parts/skip-to-main.php'; ?>
    <?php require 'parts/header.php'; ?>
    <main class="flex flex-1 flex-col" id="main-content">
        <div class="m-auto mb-8 w-full max-w-290 flex-1 px-4 flex flex-col items-center">
            <h1 class="mt-16 mb-4 text-4xl font-semibold">Recuperar la contrasenya</h1>
            <p class="mb-8 max-w-120 text-center">Introdueix el correu del teu compte i t'enviarem un enllaç per canviar-la.</p>
            <form action="/recover-password" method="post" class="flex w-full max-w-120 flex-col">
                <label>
                    <span class="sr-only">Correu electrònic</span>
                    <input type="email" name="email" autocomplete="email" required placeholder="Correu electrònic" class="text-input text-2xl w-full">
                </label>
                <?php if ($error !== null) { ?>
                    <p class="mt-4 text-red-400" role="alert"><?= htmlspecialchars($error); ?></p>
                <?php } ?>
                <?php if ($notice !== null) { ?>
                    <p class="mt-4 text-green-400" role="status"><?= htmlspecialchars($notice); ?></p>
                <?php } ?>
                <button type="submit" class="button text-2xl mt-10">Enviar enllaç</button>
                <a href="/login" class="mt-4 self-center text-accent hover:underline">Tornar a iniciar sessió</a>
            </form>
        </div>
    </main>

    <?php require 'parts/footer.php'; ?>
</body>
</html>
