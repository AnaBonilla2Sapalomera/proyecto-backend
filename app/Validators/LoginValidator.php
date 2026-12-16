<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Validators;

class LoginValidator extends BaseValidator
{
    /** @return string|null missatge d'error o null si les dades són vàlides */
    public static function loginError(string $email, string $password): ?string
    {
        if (!self::requiredFields([$email, $password])) {
            return 'Tots els camps són obligatoris.';
        }

        return self::email($email) ? null : "L'adreça electrònica no és vàlida.";
    }
}
