<?php
/**
 * @author Ana Bonilla Vilà
 *
 * @var object $article
 */
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrjF1 Ana - Medalla <?= htmlspecialchars($article->title); ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="flex min-h-screen flex-col bg-background text-white">
    <?php require 'parts/skip-to-main.php'; ?>
    <?php require 'parts/header.php'; ?>

    <main class="flex flex-1 flex-col" id="main-content">
        <div class="m-auto w-full max-w-290 flex-1 px-4 py-16">
            <div class="flex flex-col gap-10 md:flex-row md:gap-12">
                <div class="flex w-full flex-col items-center gap-6 md:w-80 md:shrink-0">
                    <img
                        src="/uploads/<?= htmlspecialchars($article->image); ?>"
                        alt=""
                        class="w-full max-w-60 aspect-square object-contain"
                    >
                    <div class="flex w-full flex-col gap-3">
                        <?php if (
                            $GLOBALS['session']->isLoggedIn()
                            && ($GLOBALS['session']->isAdmin() || $GLOBALS['session']->getUserId() == $article->user_id)
                        ) { ?>
                            <a
                                href="/article/edit?id=<?= htmlspecialchars($article->id); ?>"
                                class="button text-center"
                            >
                                ✏️ Editar medalla
                            </a>
                            <form action="/article/delete" method="post">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($article->id); ?>">
                                <button type="submit" class="button-danger w-full">🗑️ Eliminar medalla</button>
                            </form>
                        <?php } ?>
                    </div>
                </div>
                <div class="flex flex-1 flex-col gap-6">
                    <header>
                        <h1 class="text-4xl font-semibold">
                            <?= htmlspecialchars($article->title); ?>
                        </h1>
                    </header>
                    <section>
                        <blockquote class="text-lg leading-relaxed text-slate-200">
                            <?= nl2br(htmlspecialchars($article->content)); ?>
                        </blockquote>
                    </section>
                </div>
            </div>
        </div>
    </main>

    <?php require 'parts/footer.php'; ?>
</body>
</html>
