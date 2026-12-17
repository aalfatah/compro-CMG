<?php

namespace App\Features\CompanyProfile\Models;

use App\Core\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    use HasTranslations;

    protected $guarded = ['id'];

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'company_name' => 'PT Citra Media Group',
            'legal_name' => 'PT. CITRA MEDIA TECHNOLOGY GROUPS',
        ]);
    }
}
