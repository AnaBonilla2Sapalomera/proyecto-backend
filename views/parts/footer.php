<footer class="border-t border-slate-700 bg-gray-dark px-4 py-6 text-sm text-slate-300">
    <div class="mx-auto flex w-full max-w-280 flex-col items-center gap-5 sm:flex-row sm:justify-between">
        <p>© <?= date('Y'); ?> Ana Bonilla · Yo-kai Watch Wiki</p>
        <nav aria-label="Navegació del footer" class="flex flex-wrap justify-center gap-x-6 gap-y-2">
            <a href="/" class="hover:text-white hover:underline">Inici</a>

            <?php if ($GLOBALS['session']->isLoggedIn()) { ?>
                <a href="/article/create" class="hover:text-white hover:underline">Crear medalla</a>
                <a href="/profile/edit" class="hover:text-white hover:underline">Editar perfil</a>
            <?php } ?>

            <?php if ($GLOBALS['session']->isAdmin()) { ?>
                <a href="/users/manage" class="hover:text-white hover:underline">Gestionar usuaris</a>
            <?php } ?>
        </nav>
    </div>
</footer>
