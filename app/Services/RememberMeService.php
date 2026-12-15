<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Services;

use App\Models\RememberTokenModel;

class RememberMeService
{
    private const COOKIE_NAME = 'remember_me';
    private const COOKIE_DURATION = 2592000;

    public function __construct(private RememberTokenModel $rememberTokenModel) {}

    /**
     * Crea un token persistent i el desa al navegador.
     */
    public function create(int $userId): void
    {
        $token = bin2hex(random_bytes(32));
        $hash = hash('sha256', $token);

        $expiresAt = time() + self::COOKIE_DURATION;

        $this->rememberTokenModel->create(
            $userId,
            $hash,
            date('Y-m-d H:i:s', $expiresAt),
        );

        setcookie(self::COOKIE_NAME, $token, [
            'expires' => time() + self::COOKIE_DURATION,
            'path' => '/',
            'httponly' => true,
            'secure' => !empty($_SERVER['HTTPS']),
            'samesite' => 'Lax',
        ]);
    }

    /**
     * Comprova si hi ha una galeta remember-me vàlida.
     */
    public function validate(): ?int
    {
        if (!$this->exists()) {
            return null;
        }

        $token = $_COOKIE[self::COOKIE_NAME];
        $hash = hash('sha256', $token);

        $rememberToken = $this->rememberTokenModel->findByHash($hash);

        if (!$rememberToken) {
            $this->destroy();

            return null;
        }

        $userId = $rememberToken['user_id'];
        $this->rotate($userId);

        return $userId;
    }

    /**
     * Renova el token persistent.
     */
    private function rotate(int $userId): void
    {
        $this->create($userId);
        $this->destroy();
    }

    /**
     * Elimina el token persistent.
     */
    public function destroy(): void
    {
        if ($this->exists()) {
            $token = $_COOKIE[self::COOKIE_NAME];
            $hash = hash('sha256', $token);

            $this->rememberTokenModel->deleteByHash($hash);
        }

        setcookie(self::COOKIE_NAME, '', [
            'expires' => time() - 3600,
            'path' => '/',
            'httponly' => true,
            'secure' => !empty($_SERVER['HTTPS']),
            'samesite' => 'Lax',
        ]);

        unset($_COOKIE[self::COOKIE_NAME]);
    }

    /**
     * Comprova si hi ha una galeta remember-me.
     */
    public function exists(): bool
    {
        return isset($_COOKIE[self::COOKIE_NAME]) && $_COOKIE[self::COOKIE_NAME] !== '';
    }
}
