<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Controllers;

use App\Core\Flash;
use App\Core\Session;
use App\Models\UserModel;
use App\Services\CaptchaInterface;
use App\Services\RememberMeService;
use App\Validators\LoginValidator;
use App\Validators\RegisterValidator;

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
        private RememberMeService $rememberMe,
        private Session $session,
        private Flash $flash,
        private CaptchaInterface $captcha,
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
        $confirmPassword = $_POST['password-confirmation'] ?? '';
        $rememberMe = $_POST['rememberme'] ?? '';

        $old = [
            'username' => $username,
            'email' => $email,
            'rememberme' => $rememberMe,
        ];

        $validationError = RegisterValidator::registrationError(
            $username,
            $email,
            $password,
            $confirmPassword,
        );
        if ($validationError !== null) {
            $this->setRegisterError($validationError, $old);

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

        if (!$this->userModel->create($username, $email, $hashedPassword, false)) {
            $this->setRegisterError("No s'ha pogut completar el registre.", $old);

            return;
        }

        $user = $this->userModel->findByEmail($email);
        $this->session->login($user->id, $user->username, $user->is_admin);

        if ($rememberMe === 'on') {
            $this->rememberMe->create($user->id);
        } else {
            $this->rememberMe->destroy();
        }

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
        $showCaptcha = $this->getLoginAttempts() >= 3;

        require __DIR__ . '/../../views/login.php';
    }

    /**
     * Valida les credencials i inicia la sessió.
     */
    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $rememberMe = $_POST['rememberme'] ?? '';

        $old = [
            'email' => $email,
            'rememberme' => $rememberMe,
        ];

        $validationError = LoginValidator::loginError($email, $password);
        if ($validationError !== null) {
            $this->setLoginError($validationError, $old);

            return;
        }

        if ($this->getLoginAttempts() >= 3) {
            $captchaToken = $this->captcha->getToken();

            if (!$this->captcha->verify($captchaToken)) {
                $this->setLoginError('La verificació CAPTCHA no és correcta.', $old);

                return;
            }
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user->password)) {
            $this->setLoginError(
                "L'adreça electrònica o la contrasenya són incorrectes.",
                $old,
            );

            return;
        }

        $this->session->login($user->id, $user->username, $user->is_admin);

        if ($rememberMe === 'on') {
            $this->rememberMe->create($user->id);
        } else {
            $this->rememberMe->destroy();
        }

        header('Location: /');
    }

    /**
     * Tanca la sessió de l'usuari.
     */
    public function logout(): void
    {
        $this->session->destroy();
        $this->rememberMe->destroy();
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
        $this->incrementLoginAttempts();
        $this->flash->set('old', $old);
        $this->flash->set('error', $message);
        header('Location: /login');
    }

    private function incrementLoginAttempts(): void
    {
        $_SESSION['login_attempts'] = $this->getLoginAttempts() + 1;
    }

    private function getLoginAttempts(): int
    {
        return $_SESSION['login_attempts'] ?? 0;
    }
}
