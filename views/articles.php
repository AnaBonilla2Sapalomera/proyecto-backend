<?php
/**
 * @author Ana Bonilla Vilà
 *
 * @var int               $page
 * @var int               $pageSize
 * @var string            $sort
 * @var string            $direction
 * @var array<int, mixed> $articles
 * @var bool              $nextPageHasArticles
 * @var string            $search
 */

// Obtenir els paràmetres actuals de la URL
$query = $_GET;

// Crear la URL de la pàgina anterior
$query['page'] = max(1, $page - 1);
$prevUrl = '?' . http_build_query($query);

// Crear la URL de la pàgina següent
$query['page'] = $page + 1;
$nextUrl = '?' . http_build_query($query);

// Comprovar si els enllaços estan habilitats
$prevDisabled = $page <= 1;
$nextDisabled = !$nextPageHasArticles;
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrjF1 Ana - Llista d'articles</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <?php require 'nav.php'; ?>
    <h1>Llista d'articles</h1>

    <form method="get" action="/">
        <input type="hidden" name="page" value="1">
        <label>
            Cerca articles:
            <input
                type="search"
                name="search"
                value="<?= htmlspecialchars($search); ?>"
                placeholder="Títol o contingut"
            >
        </label>
        <button type="submit">Cerca</button>
        <label>
            Articles per pàgina:
            <select name="per_page" onchange="this.form.submit()">
                <?php foreach ([5, 10, 25] as $option) { ?>
                    <option value="<?= $option; ?>" <?= $pageSize === $option ? 'selected' : ''; ?>>
                        <?= $option; ?>
                    </option>
                <?php } ?>
            </select>
        </label>
        <label>
            Ordena per:
            <select name="sort" onchange="this.form.submit()">
                <option value="created_at" <?= $sort === 'created_at' ? 'selected' : ''; ?>>Data</option>
                <option value="title" <?= $sort === 'title' ? 'selected' : ''; ?>>Alfabèticament</option>
            </select>
        </label>
        <label>
            Ordre:
            <select name="direction" onchange="this.form.submit()">
                <option value="desc" <?= $direction === 'desc' ? 'selected' : ''; ?>>Descendent</option>
                <option value="asc" <?= $direction === 'asc' ? 'selected' : ''; ?>>Ascendent</option>
            </select>
        </label>
    </form>

    <nav>
        <?php if ($prevDisabled) { ?>
            <span>Anterior</span>
        <?php } else { ?>
            <a href="<?= htmlspecialchars($prevUrl); ?>">Anterior</a>
        <?php } ?>

        <span> - </span>

        <?php if ($nextDisabled) { ?>
            <span>Següent</span>
        <?php } else { ?>
            <a href="<?= htmlspecialchars($nextUrl); ?>">Següent</a>
        <?php } ?>
    </nav>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Títol</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($articles)) { ?>
                <tr><td colspan="2">No s'han trobat articles.</td></tr>
            <?php } ?>
            <?php foreach ($articles as $article) { ?>
                <tr>
                    <td>
                        <a href="/article?id=<?= htmlspecialchars($article['id']); ?>">
                            <?= htmlspecialchars($article['id']); ?>
                        </a>
                    </td>                    <td>
                        <a href="/article?id=<?= htmlspecialchars($article['id']); ?>">
                            <?= htmlspecialchars($article['title']); ?>
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>
</html>
