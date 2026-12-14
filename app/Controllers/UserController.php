<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Controllers;

use App\Core\Flash;
use App\Core\Session;
use App\Models\UserModel;

class UserController
{
    public function __construct(private UserModel $userModel, private Session $session, private Flash $flash) {}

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

        $users = $this->userModel->findAll();
        $error = $this->flash->get('error');
        require __DIR__ . '/../../views/manage-users.php';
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
