<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Validators;

class RegisterValidator extends BaseValidator
{
    /** @return string|null missatge d'error o null si les dades són vàlides */
    public static function registrationError(
        string $username,
        string $email,
        string $password,
        string $confirmPassword,
    ): ?string {
        if (!self::requiredFields([$username, $email, $password, $confirmPassword])) {
            return 'Tots els camps són obligatoris.';
        }
        if (!self::username($username)) {
            return 'El nom d’usuari no pot superar els 100 caràcters.';
        }
        if (!self::email($email)) {
            return "L'adreça electrònica no és vàlida.";
        }
        if (!self::passwordConfirmation($password, $confirmPassword)) {
            return 'Les contrasenyes no coincideixen.';
        }
        if (!self::passwordStrength($password)) {
            return 'La contrasenya ha de tenir com a mínim 8 caràcters, lletres majúscules i minúscules, números i símbols.';
        }

        return null;
    }
}
