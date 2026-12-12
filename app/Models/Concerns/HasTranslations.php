<?php

namespace App\Models\Concerns;

trait HasTranslations
{
    /**
     * Resolve a localized value from a JSON/array translatable attribute.
     */
    public function tr(string $attribute, ?string $locale = null, string $fallback = 'en'): mixed
    {
        $locale = $locale ?: app()->getLocale();
        $value = $this->getAttribute($attribute);

        if (is_array($value)) {
            if (array_key_exists($locale, $value) && $value[$locale] !== null && $value[$locale] !== '') {
                return $value[$locale];
            }

            if (array_key_exists($fallback, $value) && $value[$fallback] !== null && $value[$fallback] !== '') {
                return $value[$fallback];
            }

            foreach ($value as $item) {
                if ($item !== null && $item !== '') {
                    return $item;
                }
            }

            return '';
        }

        return $value ?? '';
    }
}
