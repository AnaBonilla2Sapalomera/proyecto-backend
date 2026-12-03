<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Core;

class Flash
{
    public function set(string $key, mixed $value): void
    {
        $_SESSION['_flash'][$key] = $value;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $value = $_SESSION['_flash'][$key] ?? $default;
        unset($_SESSION['_flash'][$key]);

        return $value;
    }
}
