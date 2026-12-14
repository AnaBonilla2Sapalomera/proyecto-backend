<?php
/**
 * @author Ana Bonilla Vilà
 *
 * @var mixed $article
 */
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrjF1 Ana - Article <?= htmlspecialchars($article['title']); ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <?php require 'nav.php'; ?>
    <h1>Article <?= htmlspecialchars($article['title']); ?></h1>
    <hr>
    <section>
        <h2>Contingut de l'article</h2>

        <blockquote>
            <?= nl2br(htmlspecialchars($article['content'])); ?>
        </blockquote>
    </section>
    <hr>
    <footer>
        <?php if (
            $GLOBALS['session']->isLoggedIn()
            && (
                $GLOBALS['session']->isAdmin()
                || $GLOBALS['session']->getUserId() == $article['user_id'])
        ) { ?>
            <h2>Administrar article</h2>
            <p>
                <a href="/article/edit?id=<?= htmlspecialchars($article['id']); ?>">
                    ✏️ Editar article
                </a>
            </p>
            <form action="/article/delete" method="post">
                <input type="hidden" name="id" value="<?= htmlspecialchars($article['id']); ?>">
                <button type="submit" class="link">🗑️ Eliminar article</button>
            </form>
        <?php } ?>

        <p>
            <a href="/">← Tornar als articles</a>
        </p>
    </footer>
</body>
</html>
