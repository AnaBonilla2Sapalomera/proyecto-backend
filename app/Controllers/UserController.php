<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Controllers;

use App\Core\Flash;
use App\Core\Session;
use App\Models\UserModel;
use Latte\Engine as Latte;

/** Gestiona la pàgina de gestió d'usuaris. */
class UserController
{
    public function __construct(
        private UserModel $userModel,
        private Session $session,
        private Flash $flash,
        private Latte $latte,
    ) {}

    /** Mostra la pàgina de gestió d'usuaris. */
    public function showManage(): void
    {
        if (!$this->session->isLoggedIn()) {
            header('Location: /login');

            return;
        }

        if (!$this->session->isAdmin()) {
            header('Location: /');

            return;
        }

        $this->latte->render('manage-users.latte', [
            'users' => $this->userModel->findAll(),
            'error' => $this->flash->get('error'),
        ]);
    }

    public function deleteUser(): void
    {
        if (!$this->session->isAdmin()) {
            http_response_code(401);
            exit('Unauthorized');
        }

        $userId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($userId === false || $userId === null || $userId <= 0) {
            http_response_code(400);
            exit('Bad Request');
        }

        $deleted = $this->userModel->deleteUser($userId);
        if ($deleted) {
            $this->flash->set('error', "No s'ha pogut eliminar l'usuari");
        }

        header('Location: /users/manage');
    }
}
