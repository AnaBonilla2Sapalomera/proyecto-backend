<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Services;

class ImageService
{
    private const MAX_SIZE = 5 * 1024 * 1024;

    private const ALLOWED_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Valida i desa una imatge.
     *
     * @param array<string, mixed> $image imatge del formulari
     *
     * @throws \RuntimeException si es produeix un error en pujar la imatge
     */
    public function upload(array $image): string
    {
        if (!isset($image['error']) || $image['error'] !== UPLOAD_ERR_OK) {
            $error = $image['error'] ?? UPLOAD_ERR_NO_FILE;

            $message = match ($error) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'La imatge és massa gran (màxim 5 MB)',
                UPLOAD_ERR_NO_FILE => 'Cal seleccionar una imatge',
                default => "S'ha produït un error en pujar la imatge",
            };

            throw new \RuntimeException($message);
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($image['tmp_name']);

        if (!isset(self::ALLOWED_TYPES[$mime])) {
            throw new \RuntimeException('El format de la imatge no és vàlid');
        }

        if ($image['size'] > self::MAX_SIZE) {
            throw new \RuntimeException('La imatge és massa gran (màxim 5 MB)');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . self::ALLOWED_TYPES[$mime];

        $uploadDir = __DIR__ . '/../../public/uploads/';

        if (!is_writable($uploadDir)) {
            throw new \RuntimeException("No s'ha pogut desar la imatge");
        }

        $imagePath = $uploadDir . $filename;

        if (!move_uploaded_file($image['tmp_name'], $imagePath)) {
            throw new \RuntimeException("No s'ha pogut desar la imatge");
        }

        return $filename;
    }
}
