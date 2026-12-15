<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Services;

interface CaptchaInterface
{
    public function getToken(): string;

    public function verify(string $token): bool;
}
