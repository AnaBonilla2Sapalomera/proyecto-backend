<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Controllers;

use App\Core\Flash;
use App\Models\UserModel;
use App\Services\EmailService;
use App\Validators\BaseValidator;
use App\Validators\ResetPasswordValidator;
use Latte\Engine as Latte;

/**
 * Gestiona la recuperació i el canvi de contrasenya.
 */
class PasswordRecoveryController
{
    public function __construct(
        private UserModel $userModel,
        private EmailService $emailService,
        private Flash $flash,
        private Latte $latte,
    ) {}

    /**
     * Mostra el formulari per demanar un enllaç de recuperació.
     */
    public function showRecoverPassword(): void
    {
        $this->latte->render('recover-password.latte', [
            'error' => $this->flash->get('error'),
            'notice' => $this->flash->get('notice'),
        ]);
    }

    /**
     * Envia un enllaç per recuperar la contrasenya.
     */
    public function requestPasswordRecovery(): void
    {
        $email = trim($_POST['email'] ?? '');
        if (!BaseValidator::email($email)) {
            $this->flash->set('error', 'Introdueix una adreça electrònica vàlida.');
            header('Location: /recover-password');

            return;
        }

        $user = $this->userModel->findByEmail($email);
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expiresAt = gmdate('Y-m-d H:i:s', time() + 3600);
            $this->userModel->storePasswordResetToken(
                $user->id,
                hash('sha256', $token),
                $expiresAt,
            );

            $message = $this->latte->renderToString('mail/reset-password.latte', [
                'user' => $user,
                'resetUrl' => 'http://localhost:8081/reset-password?token=' . urlencode($token),
            ]);
            if (
                !$this->emailService->sendEmail(
                    $user->email,
                    'Recuperar la contrasenya',
                    $message,
                )
            ) {
                error_log(
                    "No s'ha pogut enviar el correu de recuperació per a l'usuari "
                        . $user->id,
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
        $this->latte->render('reset-password.latte', [
            'token' => $_GET['token'] ?? '',
            'error' => $this->flash->get('error'),
        ]);
    }

    /**
     * Valida el token i actualitza la contrasenya.
     */
    public function resetPassword(): void
    {
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirmPassword'] ?? '';

        $validationError = ResetPasswordValidator::resetPasswordError(
            $token,
            $password,
            $confirmPassword,
        );
        if ($validationError !== null) {
            $this->flash->set('error', $validationError);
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
