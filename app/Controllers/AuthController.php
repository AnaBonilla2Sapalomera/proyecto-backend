<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Controllers;

use App\Core\Flash;
use App\Core\Session;
use App\Functions\Validator;
use App\Models\UserModel;

/**
 * Gestiona el registre, l'inici de sessió i el tancament de sessió.
 */
class AuthController
{
    /**
     * Inicialitza les dependències del controlador.
     *
     * @param UserModel $userModel model que consulta i desa els usuaris
     * @param Session   $session   servei que gestiona la sessió de l'usuari
     * @param Flash     $flash     servei que desa missatges temporals per als formularis
     */
    public function __construct(
        private UserModel $userModel,
        private Session $session,
        private Flash $flash,
    ) {}

    /**
     * Mostra el formulari de registre.
     */
    public function showRegister(): void
    {
        $error = $this->flash->get('error');
        $old = $this->flash->get('old', []);

        require __DIR__ . '/../../views/register.php';
    }

    /**
     * Valida i registra un usuari.
     */
    public function register(): void
    {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirmPassword'] ?? '';

        $old = [
            'username' => $username,
            'email' => $email,
        ];

        if (
            !Validator::requiredFields([
                $username,
                $email,
                $password,
                $confirmPassword,
            ])
        ) {
            $this->setRegisterError('Tots els camps són obligatoris.', $old);

            return;
        }

        if (!Validator::username($username)) {
            $this->setRegisterError(
                'El nom d’usuari no pot superar els 100 caràcters.',
                $old,
            );

            return;
        }

        if (!Validator::email($email)) {
            $this->setRegisterError("L'adreça electrònica no és vàlida.", $old);

            return;
        }

        if (!Validator::passwordConfirmation($password, $confirmPassword)) {
            $this->setRegisterError('Les contrasenyes no coincideixen.', $old);

            return;
        }

        if (!Validator::passwordStrength($password)) {
            $this->setRegisterError(
                'La contrasenya ha de tenir com a mínim 10 caràcters, lletres majúscules i minúscules, números i símbols.',
                $old,
            );

            return;
        }

        if ($this->userModel->exists($username, $email)) {
            $this->setRegisterError(
                "El nom d'usuari o l'adreça electrònica ja està registrat.",
                $old,
            );

            return;
        }

        $hashedPassword = password_hash($password, PASSWORD_ARGON2ID);

        if (!$this->userModel->create($username, $email, $hashedPassword)) {
            $this->setRegisterError("No s'ha pogut completar el registre.", $old);

            return;
        }

        $user = $this->userModel->findByUsernameOrEmail($email);
        $this->session->login($user['id'], $user['username']);

        header('Location: /');
    }

    /**
     * Mostra el formulari d'inici de sessió.
     */
    public function showLogin(): void
    {
        $error = $this->flash->get('error');
        $notice = $this->flash->get('notice');
        $old = $this->flash->get('old', []);

        require __DIR__ . '/../../views/login.php';
    }

    /**
     * Valida les credencials i inicia la sessió.
     */
    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $old = [
            'email' => $email,
        ];

        if (!Validator::requiredFields([$email, $password])) {
            $this->setLoginError('Tots els camps són obligatoris.', $old);

            return;
        }

        if (!Validator::email($email)) {
            $this->setLoginError("L'adreça electrònica no és vàlida.", $old);

            return;
        }

        $user = $this->userModel->findByUsernameOrEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->setLoginError(
                "L'adreça electrònica o la contrasenya són incorrectes.",
                $old,
            );

            return;
        }

        $this->session->login($user['id'], $user['username']);

        header('Location: /');
    }

    /**
     * Tanca la sessió de l'usuari.
     */
    public function logout(): void
    {
        $this->session->destroy();
        header('Location: /');
    }

    /**
     * Desa l'error de registre i torna al formulari.
     *
     * @param string $message missatge d'error de registre que es desa a la sessió
     * @param array  $old     valors no sensibles del formulari per tornar a mostrar
     */
    private function setRegisterError(string $message, array $old): void
    {
        $this->flash->set('old', $old);
        $this->flash->set('error', $message);
        header('Location: /register');
    }

    /**
     * Desa l'error d'inici de sessió i torna al formulari.
     *
     * @param string $message missatge d'error d'inici de sessió que es desa a la sessió
     * @param array  $old     valors no sensibles del formulari per tornar a mostrar
     */
    private function setLoginError(string $message, array $old): void
    {
        $this->flash->set('old', $old);
        $this->flash->set('error', $message);
        header('Location: /login');
    }
}
