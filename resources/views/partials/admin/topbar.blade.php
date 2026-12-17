<header class="bg-white border-b border-slate-200 sticky top-0 z-30 px-5 md:px-8 h-16 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
        <button
            id="admin-sidebar-toggle"
            type="button"
            aria-label="Toggle Sidebar"
            aria-expanded="true"
            title="Toggle Sidebar"
            class="w-9 h-9 inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:text-navy hover:bg-slate-50 hover:border-slate-300 transition shrink-0"
        >
            <span id="sidebar-icon-close">
                <x-ui.icon name="panel-left-close" class="w-[18px] h-[18px]" />
            </span>
            <span id="sidebar-icon-open" class="hidden">
                <x-ui.icon name="panel-left-open" class="w-[18px] h-[18px]" />
            </span>
        </button>
        <h1 class="text-base md:text-lg font-bold text-navy truncate">@yield('page-title', 'CMS Panel')</h1>
    </div>

    <div class="flex items-center gap-3 shrink-0">
        <span class="hidden sm:inline-flex items-center gap-2 text-xs font-semibold text-slate-700 bg-slate-100 border border-slate-200/70 px-3 py-1.5 rounded-full">
            <x-ui.icon name="user-shield" class="w-4 h-4 text-navy" />
            <span>{{ auth()->user()->name ?? 'Admin' }}</span>
        </span>
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button
                type="submit"
                title="Sign Out"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-red-700 hover:bg-red-50 hover:border-red-200 px-3 py-1.5 rounded-full border border-slate-200 bg-white transition"
            >
                <x-ui.icon name="logout" class="w-4 h-4" />
                <span class="hidden sm:inline">Logout</span>
            </button>
        </form>
    </div>
</header>
