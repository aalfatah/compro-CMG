<?php

namespace App\Features\Solutions\Models;

use App\Core\Traits\HasOrderingAndVisibility;
use App\Core\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolutionItem extends Model
{
    use HasOrderingAndVisibility, HasTranslations;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'bullets_en_json' => 'array',
            'bullets_id_json' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function solution(): BelongsTo
    {
        return $this->belongsTo(Solution::class, 'solution_id');
    }

    public function translatedBullets(?string $locale = null): array
    {
        $locale = $locale ?: app()->getLocale();
        $key = $locale === 'id' ? 'bullets_id_json' : 'bullets_en_json';
        $fallbackKey = $locale === 'id' ? 'bullets_en_json' : 'bullets_id_json';

        $items = $this->getAttribute($key);
        if (is_array($items) && count($items) > 0) {
            return $items;
        }

        $fallback = $this->getAttribute($fallbackKey);
        return is_array($fallback) ? $fallback : [];
    }
}
