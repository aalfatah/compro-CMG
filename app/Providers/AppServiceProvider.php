<?php

namespace App\Providers;

use App\Features\Contact\Models\ContactInquiry;
use App\Features\Navigation\Models\NavigationMenu;
use App\Features\Settings\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['layouts.frontend', 'partials.frontend.*', 'frontend.*'], function ($view) {
            if (! Schema::hasTable('site_settings')) {
                return;
            }

            static $cached = null;
            if ($cached === null) {
                $menus = NavigationMenu::query()->active()->ordered()->get();
                $cached = [
                    'siteSettings' => SiteSetting::current(),
                    'headerMenus' => $menus->where('location', 'header')->values(),
                    'footerColumns' => [
                        'col1' => $menus->where('location', 'footer_col_1')->values(),
                        'col2' => $menus->where('location', 'footer_col_2')->values(),
                        'col3' => $menus->where('location', 'footer_col_3')->values(),
                        'col4' => $menus->where('location', 'footer_col_4')->values(),
                    ],
                    'footerLegal' => $menus->where('location', 'footer_legal')->values(),
                ];
            }

            $view->with($cached)->with('activeLocale', app()->getLocale());
        });

        View::composer(['layouts.admin', 'partials.admin.*', 'admin.*', 'layouts.auth'], function ($view) {
            if (! Schema::hasTable('site_settings')) {
                return;
            }

            $view->with([
                'siteSettings' => SiteSetting::current(),
                'unreadInquiriesCount' => Schema::hasTable('contact_inquiries')
                    ? ContactInquiry::query()->where('status', 'unread')->count()
                    : 0,
            ]);
        });
    }
}
