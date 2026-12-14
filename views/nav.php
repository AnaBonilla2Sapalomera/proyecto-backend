<?php
/**
 * @author Ana Bonilla Vilà
 */
?>

<nav class="nav">
    <a href="/">Inici</a>
    <?php if ($GLOBALS['session']->isLoggedIn()) { ?>
        <a href="/article/create">Crear article</a>
        <a href="/profile/edit">Editar perfil</a>
        <?php if ($GLOBALS['session']->isAdmin()) { ?>
            <a href="/users/manage">Gestionar usuaris</a>
        <?php } ?>
        <form action="/logout" method="post">
            <button type="submit" class="link">Tancar sessió</button>
        </form>
        <div>Usuari: <?= htmlspecialchars($GLOBALS['session']->getUserName()); ?></div>
    <?php } else { ?>
        <a href="/login">Iniciar sessió</a>
        <a href="/register">Registre</a>
    <?php } ?>
</nav>
