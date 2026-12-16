<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Core;

class Authorization
{
    private const ROLE_PERMISSIONS = [
        'admin' => ['users.manage', 'articles.delete.any'],
        'user' => ['articles.create', 'articles.edit.own', 'articles.delete.own'],
    ];

    public function __construct(private Session $session) {}

    public function allows(string $permission): bool
    {
        if (!$this->session->isLoggedIn()) {
            return false;
        }

        $role = $this->session->isAdmin() ? 'admin' : 'user';

        return in_array(
            $permission,
            self::ROLE_PERMISSIONS[$role] ?? [],
            true
        );
    }

    public function canEditArticle(object $article): bool
    {
        if (!$article || !$this->session->isLoggedIn()) {
            return false;
        }

        return $this->session->isAdmin() || $article->user_id === $this->session->getUserId();
    }
}
