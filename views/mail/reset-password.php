<?php
/**
 * @author Ana Bonilla Vilà
 *
 * @var object $user
 * @var string $resetUrl
 */
ob_start();
?>

<p>
    Hola <?= htmlspecialchars($user->username); ?>,
</p>
<p>
    Hem rebut una sol·licitud per canviar la contrasenya del teu compte.
    <a href="<?= htmlspecialchars($resetUrl); ?>">Canvia-la aquí</a>.
</p>
<p>
    L'enllaç caduca d'aquí a una hora. Si no has demanat aquest canvi, ignora aquest correu.
</p>

<?php

return ob_get_clean();
