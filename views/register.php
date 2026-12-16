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
    <title>PrjF1 Ana - Registre</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="flex min-h-screen flex-col bg-background text-white">
    <?php require 'parts/skip-to-main.php'; ?>
    <?php require 'parts/header.php'; ?>

    <main class="flex flex-1" id="main-content">
        <div class="grid flex-1 bg-cover p-10 lg:grid-cols-2" style="background-image: url('/assets/login-bg.webp')">
            <div class="max-lg:hidden"></div>
            <div class="flex flex-col items-center rounded-xl bg-gray-dark p-15">
                <form class="flex flex-col" action="/register" method="post">
                    <h1 class="self-center font-changa-one text-5xl">Registre</h1>
                    <label>
                        <span class="sr-only">Nom d'usuari</span>
                        <input
                            type="text"
                            name="username"
                            autocomplete="username"
                            required
                            placeholder="Nom d'usuari"
                            class="text-input text-2xl mt-10"
                        >
                    </label>
                    <label>
                        <span class="sr-only">Email</span>
                        <input
                            type="email"
                            name="email"
                            autocomplete="email"
                            required
                            placeholder="Email"
                            class="text-input text-2xl mt-10"
                        >
                    </label>
                    <label>
                        <span class="sr-only">Contrasenya</span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="new-password"
                            minlength="8"
                            required
                            placeholder="Contrasenya"
                            class="text-input text-2xl mt-10"
                        />
                    </label>
                    <label>
                        <span class="sr-only">Contrasenya</span>
                        <input
                            type="password"
                            id="password-confirmation"
                            name="password-confirmation"
                            autocomplete="new-password"
                            required
                            placeholder="Confirmar contrasenya"
                            class="text-input text-2xl mt-10"
                        />
                    </label>
                    <label class="mt-6 ml-4 flex gap-1 font-bold">
                        <span class="relative flex size-6 items-center justify-center">
                            <input
                                type="checkbox"
                                name="rememberme"
                                class="peer size-6 cursor-pointer appearance-none rounded-md border border-black bg-linear-to-b from-slate-200 to-slate-400 shadow/100 transition checked:border-accent checked:ring-2 checked:ring-accent hover:brightness-110"
                            />
                            <svg
                                class="pointer-events-none absolute size-4 text-black opacity-0 transition-opacity peer-checked:opacity-100"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="3"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="m5 12 4 4L19 6" />
                            </svg>
                        </span>
                        Recorda'm
                    </label>
                    <?php if ($error !== null) { ?>
                        <p class="mt-4 text-red-400" role="alert">Error: <?= htmlspecialchars($error); ?></p>
                    <?php } ?>
                    <div class="mt-6 self-center">
                        <button
                            type="submit"
                            class="button text-2xl"
                        >
                            Registrar-me
                        </button>
                    </div>
                    <p class="mt-4">
                        Ja tens un compte?
                        <a href="/login" class="cursor-pointer text-accent hover:underline">
                            Inicia sessió aquí.
                        </a>
                    </p>
                </form>
            </div>
        </div>
    </main>

    <?php require 'parts/footer.php'; ?>
</body>
</html>
