<?php

namespace App\Core\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;

trait HandlesAdminActions
{
    protected function toggleModelVisibility(Model $model, string $label = 'Item'): RedirectResponse
    {
        $model->update(['is_active' => ! (bool) $model->getAttribute('is_active')]);

        return redirect()->back()->with('success', "{$label} visibility updated.");
    }
}
