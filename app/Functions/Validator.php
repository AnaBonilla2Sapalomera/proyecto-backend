<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Functions;

/**
 * Valida les dades dels formularis.
 */
class Validator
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
            return 'La contrasenya ha de tenir com a mínim 10 caràcters, lletres majúscules i minúscules, números i símbols.';
        }

        return null;
    }

    /** @return string|null missatge d'error o null si les dades són vàlides */
    public static function loginError(string $email, string $password): ?string
    {
        if (!self::requiredFields([$email, $password])) {
            return 'Tots els camps són obligatoris.';
        }

        return self::email($email) ? null : "L'adreça electrònica no és vàlida.";
    }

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
            : 'La contrasenya ha de tenir com a mínim 10 caràcters, lletres majúscules i minúscules, números i símbols.';
    }

    /** @return string|null missatge d'error o null si les dades són vàlides */
    public static function articleError(string $title, string $content): ?string
    {
        return self::requiredFields([$title, $content])
            ? null
            : 'El títol i el contingut són obligatoris.';
    }

    /**
     * Comprova que els camps obligatoris no estiguin buits ni continguin espais.
     *
     * @param array<string> $fields valors dels camps obligatoris
     *
     * @return bool indica si tots els camps contenen informació
     */
    public static function requiredFields(array $fields): bool
    {
        foreach ($fields as $field) {
            if (trim($field) === '') {
                return false;
            }
        }

        return true;
    }

    /**
     * Comprova que el correu electrònic tingui un format vàlid.
     *
     * @param string $email adreça electrònica que es vol validar
     *
     * @return bool indica si el format és vàlid
     */
    public static function email(string $email): bool
    {
        $length = preg_match_all('/./u', $email);

        return $length !== false
            && $length <= 255
            && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /** Comprova que el nom d'usuari no superi els 100 caràcters. */
    public static function username(string $username): bool
    {
        $length = preg_match_all('/./u', $username);

        return $length !== false && $length <= 100;
    }

    /**
     * Comprova que les dues contrasenyes coincideixin.
     *
     * @param string $password        contrasenya introduïda
     * @param string $confirmPassword confirmació de la contrasenya
     *
     * @return bool indica si les dues contrasenyes coincideixen
     */
    public static function passwordConfirmation(
        string $password,
        string $confirmPassword,
    ): bool {
        return $password === $confirmPassword;
    }

    /**
     * Comprova que la contrasenya compleixi els requisits de seguretat.
     *
     * @param string $password contrasenya que es vol validar
     *
     * @return bool indica si compleix els requisits de seguretat
     */
    public static function passwordStrength(string $password): bool
    {
        return strlen($password) >= 10
            && preg_match('/[A-Z]/', $password) === 1
            && preg_match('/[a-z]/', $password) === 1
            && preg_match('/[0-9]/', $password) === 1
            && preg_match('/[^a-zA-Z0-9]/', $password) === 1;
    }
}
