<?php

namespace App\Support;

class Localized
{
    /**
     * Pick the English text when the interface is in English and a translation
     * exists, otherwise the Serbian one.
     */
    public static function pick(?string $serbian, ?string $english): string
    {
        if (app()->getLocale() === 'en' && filled($english)) {
            return $english;
        }

        return (string) $serbian;
    }
}
