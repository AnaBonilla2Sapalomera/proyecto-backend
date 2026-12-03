<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Controllers;

use App\Core\Flash;
use App\Functions\Validator;
use App\Models\UserModel;
use App\Services\EmailService;

/**
 * Gestiona la recuperació i el canvi de contrasenya.
 */
class PasswordRecoveryController
{
    /**
     * Inicialitza les dependències de recuperació de contrasenya.
     *
     * @param UserModel    $userModel    model que consulta i modifica els usuaris
     * @param EmailService $emailService servei que envia els correus de recuperació
     * @param Flash        $flash        servei que desa missatges temporals per als formularis
     */
    public function __construct(
        private UserModel $userModel,
        private EmailService $emailService,
        private Flash $flash,
    ) {}

    /**
     * Mostra el formulari per demanar un enllaç de recuperació.
     */
    public function showRecoverPassword(): void
    {
        $error = $this->flash->get('error');
        $notice = $this->flash->get('notice');
        require __DIR__ . '/../../views/recoverpassword.php';
    }

    /**
     * Envia un enllaç per recuperar la contrasenya.
     */
    public function requestPasswordRecovery(): void
    {
        $email = trim($_POST['email'] ?? '');
        if (!Validator::email($email)) {
            $this->flash->set('error', 'Introdueix una adreça electrònica vàlida.');
            header('Location: /recover-password');

            return;
        }

        $user = $this->userModel->findByEmail($email);
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expiresAt = gmdate('Y-m-d H:i:s', time() + 3600);
            $this->userModel->storePasswordResetToken(
                $user['id'],
                hash('sha256', $token),
                $expiresAt,
            );

            $resetUrl
                = 'http://localhost:8081/reset-password?token='
                . urlencode($token);
            $message
                = '<p>Hola '
                . htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8')
                . ',</p>'
                . '<p>Hem rebut una sol·licitud per canviar la contrasenya del teu compte. '
                . '<a href="'
                . htmlspecialchars($resetUrl, ENT_QUOTES, 'UTF-8')
                . '">Canvia-la aquí</a>.</p>'
                . "<p>L'enllaç caduca d'aquí a una hora. Si no has demanat aquest canvi, ignora aquest correu.</p>";
            if (
                !$this->emailService->sendEmail(
                    $user['email'],
                    'Recuperar la contrasenya',
                    $message,
                )
            ) {
                error_log(
                    "No s'ha pogut enviar el correu de recuperació per a l'usuari "
                        . $user['id'],
                );
            }
        }

        $this->flash->set(
            'notice',
            'Si existeix un compte amb aquesta adreça electrònica, rebràs un enllaç per canviar la contrasenya.',
        );
        header('Location: /recover-password');
    }

    /**
     * Mostra el formulari per establir una contrasenya nova.
     */
    public function showResetPassword(): void
    {
        $error = $this->flash->get('error');
        $token = $_GET['token'] ?? '';
        require __DIR__ . '/../../views/resetpassword.php';
    }

    /**
     * Valida el token i actualitza la contrasenya.
     */
    public function resetPassword(): void
    {
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirmPassword'] ?? '';

        // Validar camps obligatoris.
        if (!Validator::requiredFields([$token, $password, $confirmPassword])) {
            $this->flash->set('error', 'Tots els camps són obligatoris.');
            $this->redirectToResetPassword($token);

            return;
        }

        // Comprovar que les contrasenyes coincideixen.
        if (!Validator::passwordConfirmation($password, $confirmPassword)) {
            $this->flash->set('error', 'Les contrasenyes no coincideixen.');
            $this->redirectToResetPassword($token);

            return;
        }

        // Comprovar la seguretat de la contrasenya.
        if (!Validator::passwordStrength($password)) {
            $this->flash->set(
                'error',
                'La contrasenya ha de tenir com a mínim 10 caràcters, lletres majúscules i minúscules, números i símbols.'
            );

            $this->redirectToResetPassword($token);

            return;
        }

        // Actualitzar la contrasenya.
        $tokenHash = hash('sha256', $token);
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);

        if (!$this->userModel->resetPassword($tokenHash, $passwordHash)) {
            $this->flash->set(
                'error',
                "L'enllaç no és vàlid o ha caducat. Demana'n un de nou."
            );

            $this->redirectToResetPassword($token);

            return;
        }

        // Finalitzar el procés.
        $this->flash->set('notice', 'Contrasenya actualitzada. Ja pots iniciar sessió.');

        header('Location: /login');
    }

    /**
     * Redirigeix a la pàgina de restabliment de contrasenya.
     */
    private function redirectToResetPassword(string $token): void
    {
        header('Location: /reset-password?token=' . urlencode($token));
    }
}
