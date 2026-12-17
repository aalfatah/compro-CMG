<?php

namespace App\Features\Projects\Models;

use App\Core\Traits\HasOrderingAndVisibility;
use App\Core\Traits\HasTranslations;
use App\Features\Solutions\Models\SolutionCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    use HasOrderingAndVisibility, HasTranslations;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'gallery_images_json' => 'array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(SolutionCategory::class, 'category_id');
    }
}
