<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Validators;

class ProfileValidator extends BaseValidator
{
    /** @return string|null missatge d'error o null si les dades són vàlides */
    public static function profileError(string $username, string $email): ?string
    {
        if (!self::requiredFields([$username, $email])) {
            return 'El nom d’usuari i el correu són obligatoris.';
        }
        if (!self::username($username)) {
            return 'El nom d’usuari no pot superar els 100 caràcters.';
        }

        return self::email($email) ? null : 'L’adreça electrònica no és vàlida.';
    }
}
