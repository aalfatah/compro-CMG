<?php

namespace App\Features\Home\Models;

use App\Core\Traits\HasOrderingAndVisibility;
use App\Core\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class SectionConfig extends Model
{
    use HasOrderingAndVisibility, HasTranslations;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
