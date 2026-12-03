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
