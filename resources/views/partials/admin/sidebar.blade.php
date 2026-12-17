@php
    $navItems = [
        ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard & Sections'],
        ['route' => 'admin.settings.edit', 'pattern' => 'admin.settings.*', 'icon' => 'settings', 'label' => 'General & SEO'],
        ['route' => 'admin.navigation.index', 'pattern' => 'admin.navigation.*', 'icon' => 'menu-2', 'label' => 'Navigation Menus'],
        ['route' => 'admin.hero.index', 'pattern' => 'admin.hero.*', 'icon' => 'slideshow', 'label' => 'Hero Slides'],
        ['route' => 'admin.about.edit', 'pattern' => 'admin.about.*', 'icon' => 'building', 'label' => 'Profile, Vision & Values'],
        ['route' => 'admin.legality.index', 'pattern' => 'admin.legality.*', 'icon' => 'certificate', 'label' => 'Legality & KBLI'],
        ['route' => 'admin.solutions.index', 'pattern' => 'admin.solutions.*', 'icon' => 'bulb', 'label' => 'Solutions & Services'],
        ['route' => 'admin.projects.index', 'pattern' => 'admin.projects.*', 'icon' => 'briefcase', 'label' => 'Project References'],
        ['route' => 'admin.partners.index', 'pattern' => 'admin.partners.*', 'icon' => 'users-group', 'label' => 'Partners & Clients'],
        ['route' => 'admin.inquiries.index', 'pattern' => 'admin.inquiries.*', 'icon' => 'mail', 'label' => 'Contact Inquiries', 'badge' => $unreadInquiriesCount ?? 0],
        ['route' => 'admin.password.edit', 'pattern' => 'admin.password.*', 'icon' => 'lock', 'label' => 'Change Password'],
    ];
@endphp

<aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 bg-navy text-white flex flex-col justify-between transform -translate-x-full lg:translate-x-0 shadow-xl overflow-hidden">
    <div class="overflow-y-auto overflow-x-hidden flex-1">
        <div class="sidebar-header px-5 h-16 border-b border-white/10 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0" title="{{ $siteSettings->company_name ?? 'PT Citra Media Group' }}">
                <img
                    src="{{ asset($siteSettings->logo_white_path ?? 'assets/frontend/images/brand/cmg-logo-white.png') }}"
                    alt="CMG"
                    class="sidebar-brand-full h-8 object-contain"
                >
                <img
                    src="{{ asset($siteSettings->favicon_path ?? 'assets/frontend/images/brand/cmg-favicon.png') }}"
                    alt="CMG"
                    class="sidebar-brand-mini hidden w-8 h-8 rounded-lg object-contain"
                >
            </a>
            <button id="admin-sidebar-close" type="button" aria-label="Close Sidebar" class="lg:hidden text-slate-300 hover:text-white p-1.5 rounded-lg hover:bg-white/10 transition">
                <x-ui.icon name="x" class="w-5 h-5" />
            </button>
        </div>

        <nav class="p-3 space-y-1" aria-label="Admin Navigation">
            @foreach($navItems as $item)
                @php $active = request()->routeIs($item['pattern']); @endphp
                <a
                    href="{{ route($item['route']) }}"
                    title="{{ $item['label'] }}"
                    aria-label="{{ $item['label'] }}"
                    class="sidebar-link relative flex items-center justify-between px-3 py-2.5 rounded-xl text-[13px] transition {{ $active ? 'bg-white/10 text-gold font-semibold border border-white/15' : 'text-slate-300 hover:bg-white/10 hover:text-white font-medium border border-transparent' }}"
                >
                    <span class="flex items-center gap-3 min-w-0">
                        <x-ui.icon :name="$item['icon']" class="w-[18px] h-[18px] {{ $active ? 'text-gold' : 'text-slate-400' }}" />
                        <span class="sidebar-label truncate">{{ $item['label'] }}</span>
                    </span>
                    @if(!empty($item['badge']))
                        <span class="sidebar-badge-full px-2 py-0.5 rounded-full text-[11px] font-bold bg-gold text-navy">
                            {{ $item['badge'] }}
                        </span>
                        <span class="sidebar-badge-dot hidden absolute top-2 right-2 w-2 h-2 rounded-full bg-gold"></span>
                    @endif
                </a>
            @endforeach
        </nav>
    </div>

    <div class="p-3 border-t border-white/10">
        <a
            href="{{ route('home') }}"
            target="_blank"
            title="View Public Website"
            aria-label="View Public Website"
            class="sidebar-footer-link flex items-center justify-between px-3 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-200 text-xs font-medium transition"
        >
            <span class="sidebar-label truncate">View Public Website</span>
            <x-ui.icon name="external-link" class="w-4 h-4 text-slate-300" />
        </a>
    </div>
</aside>
