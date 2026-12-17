<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Controllers;

use App\Core\Flash;
use App\Core\Session;
use App\Models\UserModel;
use App\Validators\ProfileValidator;
use Latte\Engine as Latte;

/** Gestiona l'edició del perfil de l'usuari autenticat. */
class ProfileController
{
    public function __construct(
        private UserModel $userModel,
        private Session $session,
        private Flash $flash,
        private Latte $latte,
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

        $this->latte->render('profile.latte', [
            'user' => $user,
            'error' => $this->flash->get('error'),
            'notice' => $this->flash->get('notice'),
            'old' => $this->flash->get('old', []),
        ]);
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

        $validationError = ProfileValidator::profileError($username, $email);
        if ($validationError !== null) {
            $this->setError($validationError, $old);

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
