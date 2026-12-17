<?php

namespace App\Features\Navigation\Controllers;

use App\Core\Traits\HandlesAdminActions;
use App\Features\Navigation\Models\NavigationMenu;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NavigationAdminController extends Controller
{
    use HandlesAdminActions;

    public function index(): View
    {
        return view('admin.navigation.index', [
            'menus' => NavigationMenu::query()->orderBy('location')->ordered()->get(),
            'locations' => [
                'header' => 'Header Main Menu',
                'footer_col_1' => 'Footer Col 1 (Company)',
                'footer_col_2' => 'Footer Col 2 (Smart Solutions)',
                'footer_col_3' => 'Footer Col 3 (Engineering & MEP)',
                'footer_col_4' => 'Footer Col 4 (Quick Links)',
                'footer_legal' => 'Footer Bottom Links',
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMenu($request);
        $validated['is_active'] = $request->boolean('is_active', true);

        NavigationMenu::query()->create($validated);

        return redirect()->route('admin.navigation.index')->with('success', 'Menu item created.');
    }

    public function update(Request $request, NavigationMenu $menu): RedirectResponse
    {
        $validated = $this->validateMenu($request);
        $validated['is_active'] = $request->boolean('is_active');

        $menu->update($validated);

        return redirect()->route('admin.navigation.index')->with('success', 'Menu item updated.');
    }

    public function toggle(NavigationMenu $menu): RedirectResponse
    {
        return $this->toggleModelVisibility($menu, 'Menu item');
    }

    public function destroy(NavigationMenu $menu): RedirectResponse
    {
        $menu->delete();

        return redirect()->route('admin.navigation.index')->with('success', 'Menu item deleted.');
    }

    private function validateMenu(Request $request): array
    {
        return $request->validate([
            'location' => ['required', 'in:header,footer_col_1,footer_col_2,footer_col_3,footer_col_4,footer_legal'],
            'label_en' => ['required', 'string', 'max:120'],
            'label_id' => ['required', 'string', 'max:120'],
            'url' => ['required', 'string', 'max:255'],
            'target' => ['required', 'in:_self,_blank'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);
    }
}
