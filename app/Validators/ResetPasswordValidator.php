<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Validators;

class ResetPasswordValidator extends BaseValidator
{
    /** @return string|null missatge d'error o null si les dades són vàlides */
    public static function resetPasswordError(
        string $token,
        string $password,
        string $confirmPassword,
    ): ?string {
        if (!self::requiredFields([$token, $password, $confirmPassword])) {
            return 'Tots els camps són obligatoris.';
        }
        if (!self::passwordConfirmation($password, $confirmPassword)) {
            return 'Les contrasenyes no coincideixen.';
        }

        return self::passwordStrength($password)
            ? null
            : 'La contrasenya ha de tenir com a mínim 8 caràcters, lletres majúscules i minúscules, números i símbols.';
    }
}
