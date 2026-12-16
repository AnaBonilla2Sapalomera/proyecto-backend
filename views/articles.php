<?php
/**
 * @author Ana Bonilla Vilà
 *
 * @var int           $page
 * @var int           $pageSize
 * @var string        $sort
 * @var string        $direction
 * @var array<object> $articles
 * @var bool          $nextPageHasArticles
 * @var string        $search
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
    <title>PrjF1 Ana - Llistat de medalles</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="flex min-h-screen flex-col bg-background text-white">
    <?php require 'parts/skip-to-main.php'; ?>
    <?php require 'parts/header.php'; ?>

    <main class="flex flex-1 flex-col" id="main-content">
        <div class="m-auto mb-12 w-full max-w-290 flex-1 px-4">
            <header class="mt-16 mb-8 text-4xl font-semibold">
                <h1 class="text-4xl font-semibold">Llistat de medalles</h1>
            </header>

            <form method="get" action="/" class="mb-10 flex justify-between">
                <input type="hidden" name="page" value="1">
                <div class="flex flex-wrap gap-2">
                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-semibold text-slate-200">Medalles per pàgina</span>
                        <select name="per_page" onchange="this.form.submit()" class="text-input">
                            <?php foreach ([5, 10, 25] as $option) { ?>
                                <option class="bg-gray-dark text-white" value="<?= $option; ?>" <?= $pageSize === $option ? 'selected' : ''; ?>><?= $option; ?></option>
                            <?php } ?>
                        </select>
                    </label>
                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-semibold text-slate-200">Ordena per</span>
                        <select name="sort" onchange="this.form.submit()" class="text-input">
                            <option class="bg-gray-dark text-white" value="created_at" <?= $sort === 'created_at' ? 'selected' : ''; ?>>Data</option>
                            <option class="bg-gray-dark text-white" value="title" <?= $sort === 'title' ? 'selected' : ''; ?>>Alfabèticament</option>
                        </select>
                    </label>
                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-semibold text-slate-200">Ordre</span>
                        <select name="direction" onchange="this.form.submit()" class="text-input">
                            <option class="bg-gray-dark text-white" value="desc" <?= $direction === 'desc' ? 'selected' : ''; ?>>Descendent</option>
                            <option class="bg-gray-dark text-white" value="asc" <?= $direction === 'asc' ? 'selected' : ''; ?>>Ascendent</option>
                        </select>
                    </label>
                </div>
                <div class="flex flex-wrap gap-2">
                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-semibold text-slate-200">
                            Cerca medalles
                        </span>
                        <input
                            id="search"
                            type="search"
                            name="search"
                            value="<?= htmlspecialchars($search); ?>"
                            placeholder="Títol o contingut..."
                            class="text-input py-1"
                        >
                    </label>
                    <button
                        type="submit"
                        class="button text-lg py-0.5 self-end"
                    >
                        Cercar
                    </button>
                </div>
            </form>

            <div class="grid gap-6 grid-cols-5">
                <?php if (empty($articles)) { ?>
                    <div class="col-span-full px-6 py-14 text-center">
                        <p class="text-3xl" aria-hidden="true">🔎</p>
                        <p class="mt-3 text-xl font-semibold">No s'han trobat medalles</p>
                        <?php if (!empty($search)) {?>
                            <p class="mt-2 text-slate-300">Prova de cercar amb altres paraules.</p>
                        <?php } ?>
                    </div>
                <?php } ?>

                <?php foreach ($articles as $article) { ?>
                    <article class="flex justify-center">
                        <a
                            class="group flex w-35 cursor-pointer flex-col gap-2.5"
                            href="/article?id=<?= htmlspecialchars($article->id); ?>"
                        >
                            <img
                                class="size-40 object-contain transition duration-300 group-hover:scale-105"
                                src="/uploads/<?= htmlspecialchars($article->image); ?>"
                                alt=""
                                loading="lazy"
                                decoding="async"
                            >
                            <h2 class="text-center text-xl group-hover:underline">
                                <?= htmlspecialchars($article->title); ?>
                            </h2>
                        </a>
                    </article>
                <?php } ?>
            </div>

            <nav aria-label="Paginació" class="mt-10 flex items-center justify-center gap-4">
                <?php if ($prevDisabled) { ?>
                    <span aria-disabled="true" class="rounded-lg border border-white/10 px-4 py-2 text-slate-500">← Anterior</span>
                <?php } else { ?>
                    <a class="rounded-lg border border-white/20 px-4 py-2 font-semibold transition hover:border-accent hover:text-accent" href="<?= htmlspecialchars($prevUrl); ?>">← Anterior</a>
                <?php } ?>

                <span class="text-sm text-slate-300">Pàgina <?= $page; ?></span>

                <?php if ($nextDisabled) { ?>
                    <span aria-disabled="true" class="rounded-lg border border-white/10 px-4 py-2 text-slate-500">Següent →</span>
                <?php } else { ?>
                    <a class="rounded-lg border border-white/20 px-4 py-2 font-semibold transition hover:border-accent hover:text-accent" href="<?= htmlspecialchars($nextUrl); ?>">Següent →</a>
                <?php } ?>
            </nav>
        </div>
    </main>

    <?php require 'parts/footer.php'; ?>
</body>
</html>
