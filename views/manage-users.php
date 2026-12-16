<?php
/**
 * @author Ana Bonilla Vilà
 *
 * @var array<object> $users
 * @var ?string       $error
 */
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrjF1 Ana - Gestió d'usuaris</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="flex min-h-screen flex-col bg-background text-white">
    <?php require 'parts/skip-to-main.php'; ?>
    <?php require 'parts/header.php'; ?>

    <main class="flex flex-1 flex-col" id="main-content">
        <div class="m-auto mb-12 w-full max-w-290 flex-1 px-4">
            <h1 class="mt-16 mb-8 text-4xl font-semibold">Gestió d'usuaris</h1>

            <?php if ($error !== null) {?>
                <p ><?= htmlspecialchars($error); ?></p>
            <?php } ?>

            <table class="w-full border-separate border-spacing-y-2 text-left">
                <thead>
                    <tr>
                        <th class="px-5 py-3 text-left">ID</th>
                        <th class="px-5 py-3 text-left">Nom</th>
                        <th class="px-5 py-3 text-left">Email</th>
                        <th class="px-5 py-3 text-left">Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user) { ?>
                        <tr class="bg-gray-dark">
                            <td class="px-5 py-5"><?= htmlspecialchars($user->id); ?></td>
                            <td class="px-5 py-5"><?= htmlspecialchars($user->username); ?></td>
                            <td class="px-5 py-5"><?= htmlspecialchars($user->email); ?></td>
                            <td class="px-5 py-3">
                                <?php if (!$user->is_admin) { ?>
                                    <form action="/users/delete" method="post">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($user->id); ?>">
                                        <button class="button-danger">Esborrar</button>
                                    </form>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>

    <?php require 'parts/footer.php'; ?>
</body>
</html>
