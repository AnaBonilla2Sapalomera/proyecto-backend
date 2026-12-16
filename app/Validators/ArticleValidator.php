<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Validators;

class ArticleValidator extends BaseValidator
{
    /** @return string|null missatge d'error o null si les dades són vàlides */
    public static function articleError(string $title, string $content): ?string
    {
        return self::requiredFields([$title, $content])
            ? null
            : 'El títol i el contingut són obligatoris.';
    }
}
