<?php

if (!function_exists('translate_field')) {

    function translate_field(
        $value,
        ?string $locale = null,
        string $fallback = 'en'
    ): string {

        $locale = $locale ?? app()->getLocale();

        if (empty($value)) {
            return '';
        }

        if (is_string($value)) {

            $decoded = json_decode($value, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                $value = $decoded;
            }
        }

        if (!is_array($value)) {
            return (string) $value;
        }

        // if (!empty($value[$locale])) {
        //     return $value[$locale];
        // }

        // if (!empty($value[$fallback])) {
        //     return $value[$fallback];
        // }

        if (!empty($value[$locale])) {

            return is_array($value[$locale])
                ? implode(', ', $value[$locale])
                : (string) $value[$locale];
        }

        if (!empty($value[$fallback])) {

            return is_array($value[$fallback])
                ? implode(', ', $value[$fallback])
                : (string) $value[$fallback];
        }

        foreach ($value as $translation) {

            if (!empty($translation)) {
                return $translation;
            }
        }

        return '';
    }
}
