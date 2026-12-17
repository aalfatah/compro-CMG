<?php

namespace App\Features\Solutions\Models;

use App\Core\Traits\HasOrderingAndVisibility;
use App\Core\Traits\HasTranslations;
use App\Features\Partners\Models\Partner;
use App\Features\Projects\Models\Project;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SolutionCategory extends Model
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

    public function solutions(): HasMany
    {
        return $this->hasMany(Solution::class, 'category_id')->ordered();
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'category_id')->ordered();
    }

    public function partners(): HasMany
    {
        return $this->hasMany(Partner::class, 'solution_category_id')->ordered();
    }
}
