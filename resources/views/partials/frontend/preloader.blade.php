<div id="cmg-preloader" class="fixed inset-0 flex flex-col items-center gap-4 justify-center bg-white z-666 transition-opacity duration-300">
    <div class="w-11 h-11 rounded-full border-4 border-slate-200 border-t-gold animate-spin"></div>
    <span class="text-sm text-navy font-semibold tracking-wide">
        {{ app()->getLocale() === 'id' ? 'Memuat...' : 'Loading...' }}
    </span>
</div>
