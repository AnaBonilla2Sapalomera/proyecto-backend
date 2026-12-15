<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Middleware;

use App\Core\Session;
use App\Models\UserModel;
use App\Services\RememberMeService;

class AuthMiddleware
{
    public function __construct(
        private UserModel $userModel,
        private RememberMeService $rememberMe,
        private Session $session,
    ) {}

    public function handle(): void
    {
        $GLOBALS['session'] = $this->session;

        $this->session->start();

        if ($this->session->isLoggedIn()) {
            return;
        }

        $userId = $this->rememberMe->validate();

        if ($userId === null) {
            return;
        }

        $user = $this->userModel->findById($userId);

        if ($user === null) {
            $this->rememberMe->destroy();

            return;
        }

        $this->session->login($user['id'], $user['username'], $user['is_admin']);
    }
}
