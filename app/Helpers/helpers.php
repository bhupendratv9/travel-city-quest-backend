<?php

if (!function_exists('translate_field')) {

    /**
     * Translate JSON field safely
     *
     * @param mixed $value
     * @param string|null $locale
     * @param string $fallback
     * @return string
     */
    function translate_field(
        $value,
        ?string $locale = null,
        string $fallback = 'en'
    ): string {

        /*
        |--------------------------------------------------------------------------
        | Current Locale
        |--------------------------------------------------------------------------
        */

        $locale = $locale ?? app()->getLocale();

        /*
        |--------------------------------------------------------------------------
        | If Value Is Empty
        |--------------------------------------------------------------------------
        */

        if (empty($value)) {
            return '';
        }

        /*
        |--------------------------------------------------------------------------
        | Decode JSON String
        |--------------------------------------------------------------------------
        */

        if (is_string($value)) {

            $decoded = json_decode($value, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                $value = $decoded;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Non Array
        |--------------------------------------------------------------------------
        */

        if (!is_array($value)) {
            return (string) $value;
        }

        /*
        |--------------------------------------------------------------------------
        | Exact Locale
        |--------------------------------------------------------------------------
        */

        if (!empty($value[$locale])) {
            return $value[$locale];
        }

        /*
        |--------------------------------------------------------------------------
        | Fallback Locale
        |--------------------------------------------------------------------------
        */

        if (!empty($value[$fallback])) {
            return $value[$fallback];
        }

        /*
        |--------------------------------------------------------------------------
        | First Available Translation
        |--------------------------------------------------------------------------
        */

        foreach ($value as $translation) {

            if (!empty($translation)) {
                return $translation;
            }
        }

        return '';
    }
}
