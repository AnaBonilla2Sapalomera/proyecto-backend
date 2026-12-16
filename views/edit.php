<?php
/**
 * @author Ana Bonilla Vilà
 *
 * @var object                $article
 * @var ?string               $error
 * @var array<string, string> $old
 */
$title = $old['title'] ?? $article->title;
$content = $old['content'] ?? $article->content;
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrjF1 Ana - Editar medalla <?= htmlspecialchars($article->title); ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="flex min-h-screen flex-col bg-background text-white">
    <?php require 'parts/skip-to-main.php'; ?>
    <?php require 'parts/header.php'; ?>
    <main class="flex flex-1 flex-col" id="main-content">
        <div class="m-auto mb-8 w-full max-w-290 flex-1 px-4 flex flex-col items-center">
            <h1 class="mt-16 mb-8 text-4xl font-semibold">Editar medalla <?= htmlspecialchars($article->title); ?></h1>
            <form action="/article/edit" method="post" class="flex flex-col">
                <input type="hidden" name="id" value="<?= htmlspecialchars($article->id); ?>">
                <label>
                    <span class="sr-only">Títol</span>
                    <input name="title" required value="<?= htmlspecialchars($title); ?>" placeholder="Títol" class="text-input w-120">
                </label>
                <label class="mt-10">
                    <span class="sr-only">Descripció</span>
                    <textarea
                        name="content"
                        required
                        class="text-input text-2xl resize-none h-52 w-120"
                        placeholder="Descripció"
                    ><?= htmlspecialchars($content); ?></textarea>
                </label>
                <?php if ($error !== null) { ?>
                    <p class="mt-4 text-red-400" role="alert">Error: <?= htmlspecialchars($error); ?></p>
                <?php } ?>
                <button type="submit" class="button text-2xl mt-10">Desar els canvis</button>
                <a
                    class="mt-4 self-center text-accent hover:underline"
                    href="/article?id=<?= htmlspecialchars($article->id); ?>"
                >
                        ← Cancel·lar
                </a>
            </form>
        </div>
    </main>

    <?php require 'parts/footer.php'; ?>
</body>
</html>
