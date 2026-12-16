<?php
/**
 * @author Ana Bonilla Vilà
 *
 * @var object                $user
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
<body class="flex min-h-screen flex-col bg-background text-white">
    <?php require 'parts/skip-to-main.php'; ?>
    <?php require 'parts/header.php'; ?>
    <main class="flex flex-1 flex-col" id="main-content">
        <div class="m-auto mb-8 w-full max-w-290 flex-1 px-4 flex flex-col items-center">
            <h1 class="mt-16 mb-8 text-4xl font-semibold">Editar perfil</h1>
            <form action="/profile/edit" method="post" class="flex w-full max-w-120 flex-col">
                <label>
                    <span class="sr-only">Nom d'usuari</span>
                    <input
                        type="text"
                        name="username"
                        maxlength="100"
                        autocomplete="username"
                        value="<?= htmlspecialchars($old['username'] ?? $user->username); ?>"
                        placeholder="Nom d'usuari"
                        class="text-input text-2xl w-full"
                        required
                    >
                </label>

                <label class="mt-6">
                    <span class="sr-only">Correu electrònic</span>
                    <input
                        type="email"
                        name="email"
                        maxlength="255"
                        autocomplete="email"
                        value="<?= htmlspecialchars($old['email'] ?? $user->email); ?>"
                        placeholder="Correu electrònic"
                        class="text-input text-2xl w-full"
                        required
                    >
                </label>

                <?php if ($error !== null) { ?>
                    <p class="mt-4 text-red-400" role="alert"><?= htmlspecialchars($error); ?></p>
                <?php } ?>
                <?php if ($notice !== null) { ?>
                    <p class="mt-4 text-green-400" role="status"><?= htmlspecialchars($notice); ?></p>
                <?php } ?>

                <button type="submit" class="button text-2xl mt-10">Desar els canvis</button>
            </form>
        </div>
    </main>

    <?php require 'parts/footer.php'; ?>
</body>
</html>
