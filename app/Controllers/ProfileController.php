<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Controllers;

use App\Core\Session;
use App\Functions\Validator;
use App\Models\UserModel;

/** Gestiona l'edició del perfil de l'usuari autenticat. */
class ProfileController
{
    public function __construct(
        private UserModel $userModel,
        private Session $session,
    ) {}

    /** Mostra el formulari d'edició del perfil. */
    public function showEdit(): void
    {
        if (!$this->session->isLoggedIn()) {
            header('Location: /login');

            return;
        }

        $user = $this->userModel->findById($this->session->getUserId());
        if (!$user) {
            $this->session->destroy();
            header('Location: /login');

            return;
        }

        $error = $_SESSION['error'] ?? null;
        $notice = $_SESSION['notice'] ?? null;
        $old = $_SESSION['old'] ?? [];
        unset($_SESSION['error'], $_SESSION['notice'], $_SESSION['old']);

        require __DIR__ . '/../../views/profile.php';
    }

    /** Valida i desa els canvis del perfil. */
    public function update(): void
    {
        if (!$this->session->isLoggedIn()) {
            header('Location: /login');

            return;
        }

        $userId = $this->session->getUserId();
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $_SESSION['old'] = ['username' => $username, 'email' => $email];

        if (!Validator::requiredFields([$username, $email])) {
            $this->setError('El nom d’usuari i el correu són obligatoris.');

            return;
        }

        if (!Validator::username($username)) {
            $this->setError('El nom d’usuari no pot superar els 100 caràcters.');

            return;
        }

        if (!Validator::email($email)) {
            $this->setError('L’adreça electrònica no és vàlida.');

            return;
        }

        if ($this->userModel->existsForAnotherUser($userId, $username, $email)) {
            $this->setError('Aquest nom d’usuari o correu ja està en ús.');

            return;
        }

        if (!$this->userModel->updateProfile($userId, $username, $email)) {
            $this->setError('No s’han pogut desar els canvis.');

            return;
        }

        unset($_SESSION['old']);
        $this->session->updateUserName($username);
        $_SESSION['notice'] = 'El perfil s’ha actualitzat correctament.';
        header('Location: /profile/edit');
    }

    private function setError(string $message): void
    {
        $_SESSION['error'] = $message;
        header('Location: /profile/edit');
    }
}
