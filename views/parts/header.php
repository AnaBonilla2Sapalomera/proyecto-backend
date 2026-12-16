<?php
/**
 * @author Ana Bonilla Vilà
 */
?>

<header class="flex h-25 w-full justify-center border-b border-slate-700 bg-gray-dark pr-4 pl-2">
	<div class="flex w-full max-w-280 items-center justify-between gap-12">
    	<a href="/" class="block size-25 p-2.5">
            <img src="/assets/logo.webp" alt="Yo-kai Watch Wiki" />
        </a>

        <nav class="flex flex-1 gap-8">
            <?php if ($GLOBALS['session']->isLoggedIn()) { ?>
                <a href="/article/create" class="cursor-pointer text-xl hover:underline">Crear medalla</a>
                <a href="/profile/edit" class="cursor-pointer text-xl hover:underline">Editar perfil</a>
            <?php } ?>

            <?php if ($GLOBALS['session']->isAdmin()) { ?>
                <a href="/users/manage" class="cursor-pointer text-xl hover:underline">Gestionar usuaris</a>
            <?php } ?>
        </nav>

        <?php if ($GLOBALS['session']->isLoggedIn()) { ?>
            <div class="flex items-center gap-4">
                <span class="text-slate-300">
                    Usuari:
                    <strong class="text-white">
                        <?= htmlspecialchars($GLOBALS['session']->getUserName()); ?>
                    </strong>
                </span>
                <form action="/logout" method="post">
                    <button class="button-danger text-xl" type="submit">Tancar sessió</button>
                </form>
            </div>
        <?php } else { ?>
            <a href="/login" class="button text-2xl">Iniciar sessió</a>
        <?php } ?>
	</div>
</header>
