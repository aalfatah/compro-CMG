<?php

namespace App\Features\Settings\Models;

use App\Core\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasTranslations;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'social_links_json' => 'array',
            'show_preloader' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'company_name' => 'PT Citra Media Group',
            'legal_name' => 'PT. CITRA MEDIA TECHNOLOGY GROUPS',
        ]);
    }
}
