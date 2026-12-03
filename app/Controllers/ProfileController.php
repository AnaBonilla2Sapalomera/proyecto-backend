<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Controllers;

use App\Core\Flash;
use App\Core\Session;
use App\Functions\Validator;
use App\Models\UserModel;

/** Gestiona l'edició del perfil de l'usuari autenticat. */
class ProfileController
{
    /**
     * Inicialitza les dependències del perfil.
     *
     * @param UserModel $userModel model que consulta i modifica els usuaris
     * @param Session   $session   servei que gestiona l'estat de la sessió
     * @param Flash     $flash     servei que desa missatges temporals per als formularis
     */
    public function __construct(
        private UserModel $userModel,
        private Session $session,
        private Flash $flash,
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

        $error = $this->flash->get('error');
        $notice = $this->flash->get('notice');
        $old = $this->flash->get('old', []);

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
        $old = ['username' => $username, 'email' => $email];

        if (!Validator::requiredFields([$username, $email])) {
            $this->setError('El nom d’usuari i el correu són obligatoris.', $old);

            return;
        }

        if (!Validator::username($username)) {
            $this->setError('El nom d’usuari no pot superar els 100 caràcters.', $old);

            return;
        }

        if (!Validator::email($email)) {
            $this->setError('L’adreça electrònica no és vàlida.', $old);

            return;
        }

        if ($this->userModel->existsForAnotherUser($userId, $username, $email)) {
            $this->setError('Aquest nom d’usuari o correu ja està en ús.', $old);

            return;
        }

        if (!$this->userModel->updateProfile($userId, $username, $email)) {
            $this->setError('No s’han pogut desar els canvis.', $old);

            return;
        }

        $this->session->updateUserName($username);
        $this->flash->set('notice', 'El perfil s’ha actualitzat correctament.');
        header('Location: /profile/edit');
    }

    /**
     * Desa l'error i els valors del formulari abans de tornar-hi.
     *
     * @param string $message missatge d'error que es desa temporalment
     * @param array  $old     valors no sensibles del formulari per tornar a mostrar
     */
    private function setError(string $message, array $old): void
    {
        $this->flash->set('error', $message);
        $this->flash->set('old', $old);
        header('Location: /profile/edit');
    }
}
