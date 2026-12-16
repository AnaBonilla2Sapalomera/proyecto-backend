<?php
/**
 * @author Ana Bonilla Vilà
 *
 * @var ?string               $error
 * @var array<string, string> $old
 */
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrjF1 Ana - Crear medalla</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="flex min-h-screen flex-col bg-background text-white">
    <?php require 'parts/skip-to-main.php'; ?>
    <?php require 'parts/header.php'; ?>

    <main class="flex flex-1 flex-col" id="main-content">
        <div class="m-auto mb-8 w-full max-w-290 px-4 flex-1 flex flex-col items-center">
            <h1 class="mt-16 mb-8 text-4xl font-semibold">Crear medalla</h1>
            <form
                action="/article/create"
                method="post"
                enctype="multipart/form-data"
                class="flex flex-col"
            >
                <label>
                    <span class="sr-only">Títol</span>
                    <input
                        name="title"
                        required
                        value="<?= htmlspecialchars($old['title'] ?? ''); ?>"
                        placeholder="Títol"
                        class="text-input text-2xl w-120"
                    />
                </label>

                <div class="flex flex-col gap-2 mt-10">
                    <span class="text-lg font-bold">Imatge de la medalla</span>

                    <label
                        for="medal"
                        class="flex cursor-pointer flex-col items-center justify-center gap-2
                            rounded-xl border border-black
                            bg-linear-to-b from-slate-700 to-slate-900 px-8 py-6
                            transition hover:brightness-125
                            has-focus-visible:outline-2
                            has-focus-visible:outline-blue-400
                        "
                    >
                        <span id="medal-placeholder" class="flex flex-col items-center gap-2">
                            <span class="text-4xl">📁</span>

                            <span class="font-bold text-xl">
                                Selecciona una imatge
                            </span>

                            <span class="text-sm text-slate-400">
                                PNG, JPEG, WEBP...
                            </span>
                        </span>

                        <img
                            id="medal-preview"
                            class="hidden w-40 h-40 object-contain rounded-xl"
                            alt="Vista prèvia de la medalla"
                        >

                        <input
                            type="file"
                            id="medal"
                            name="medal"
                            accept="image/*"
                            required
                            class="sr-only"
                        >
                    </label>

                    <p id="medal-error" class="hidden mt-2 text-red-400" role="alert">
                        La imatge és massa gran. El màxim permès és de 5 MB.
                    </p>
                </div>

                <label class="mt-10">
                    <span class="sr-only">Descripció</span>
                    <textarea
                        name="content"
                        class="text-input text-2xl resize-none h-52 w-120"
                        placeholder="Descripció"
                        required
                    ><?= htmlspecialchars($old['content'] ?? ''); ?></textarea>
                </label>

                <?php if ($error !== null) { ?>
                    <p class="text-red-400">Error: <?= htmlspecialchars($error); ?></p>
                <?php } ?>
                <button type="submit" class="button text-2xl mt-10">Enviar</button>
            </form>
        </div>
    </main>

    <script>
        const input = document.getElementById('medal');
        const preview = document.getElementById('medal-preview');
        const placeholder = document.getElementById('medal-placeholder');
        const error = document.getElementById('medal-error');
        const form = input.closest('form');

        const MAX_SIZE = 5 * 1024 * 1024;

        input.addEventListener('change', () => {
            const file = input.files[0];

            error.classList.add('hidden');

            if (file) {
                if (file.size > MAX_SIZE) {
                    error.classList.remove('hidden');

                    input.value = '';

                    preview.classList.add('hidden');
                    placeholder.classList.remove('hidden');
                    preview.src = '';

                    return;
                }

                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } else {
                preview.classList.add('hidden');
                placeholder.classList.remove('hidden');
                preview.src = '';
            }
        });

        form.addEventListener('submit', (event) => {
            const file = input.files[0];

            if (file && file.size > MAX_SIZE) {
                event.preventDefault();
                error.classList.remove('hidden');
            }
        });
    </script>

    <?php require 'parts/footer.php'; ?>
</body>
</html>
