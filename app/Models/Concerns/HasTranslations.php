<?php

declare(strict_types=1);

namespace App\Models\Concerns;

/**
 * Per-locale overrides stored in a `translations` JSON column, shaped as
 * `{"bn": {"name": "...", "features": [...]}}`. Blank values fall back to
 * the default-language columns.
 */
trait HasTranslations
{
    /**
     * @return list<string>
     */
    abstract public function translatableAttributes(): array;

    /**
     * Returns an in-memory copy with the locale's text applied. The original
     * model is left untouched so it can never be saved with translated text.
     */
    public function localized(?string $locale = null): static
    {
        $locale ??= app()->getLocale();

        $overrides = array_filter(
            array_intersect_key($this->translations[$locale] ?? [], array_flip($this->translatableAttributes())),
            fn (mixed $value): bool => filled($value),
        );

        if ($overrides === []) {
            return $this;
        }

        $copy = clone $this;

        foreach ($overrides as $attribute => $value) {
            $copy->setAttribute($attribute, $value);
        }

        return $copy;
    }
}
