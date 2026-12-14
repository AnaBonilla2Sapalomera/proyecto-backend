<?php
/**
 * @author Ana Bonilla Vilà
 *
 * @var array<int, mixed> $users
 * @var ?string           $error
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
<body>
    <?php require 'nav.php'; ?>
    <h1>Gestió d'usuaris</h1>

    <?php if ($error !== null) {?>
        <p class="form-error"><?= htmlspecialchars($error); ?></p>
    <?php } ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user) { ?>
                <tr>
                    <td><?= htmlspecialchars($user['id']); ?></td>
                    <td><?= htmlspecialchars($user['username']); ?></td>
                    <td><?= htmlspecialchars($user['email']); ?></td>
                    <td>
                        <?php if (!$user['is_admin']) { ?>
                            <form action="/users/delete" method="post">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']); ?>">
                                <button class="link">Esborrar</button>
                            </form>
                        <?php }?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
