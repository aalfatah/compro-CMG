<?php

namespace App\Core\Traits;

trait HasTranslations
{
    /**
     * Retrieve the translated attribute value for the active or requested locale.
     */
    public function translated(string $field, ?string $locale = null): mixed
    {
        $locale = $locale ?: app()->getLocale();
        $locale = in_array($locale, ['en', 'id'], true) ? $locale : 'en';

        $localizedKey = "{$field}_{$locale}";
        $fallbackKey = $locale === 'en' ? "{$field}_id" : "{$field}_en";

        $value = $this->getAttribute($localizedKey);
        if ($this->isNonEmptyTranslation($value)) {
            return $value;
        }

        $fallback = $this->getAttribute($fallbackKey);
        if ($this->isNonEmptyTranslation($fallback)) {
            return $fallback;
        }

        return $this->getAttribute($field);
    }

    private function isNonEmptyTranslation(mixed $value): bool
    {
        if (is_array($value)) {
            return count($value) > 0;
        }

        return $value !== null && trim((string) $value) !== '';
    }
}
