<div id="cmg-lightbox-modal" aria-hidden="true" class="fixed inset-0 bg-navy/85 backdrop-blur-sm flex items-center justify-center z-[999] transition-opacity duration-300 opacity-0 pointer-events-none px-4">
    <div class="relative bg-white rounded-2xl max-w-4xl w-full p-3 shadow-2xl">
        <button id="cmg-lightbox-close" type="button" aria-label="Close Preview" class="absolute -top-4 -right-4 text-white bg-navy hover:bg-gold hover:text-navy w-10 h-10 rounded-full flex items-center justify-center shadow-lg transition">
            <x-ui.icon name="x" class="w-5 h-5" />
        </button>
        <img id="cmg-lightbox-img" src="" alt="Preview" class="w-full max-h-[78vh] object-contain rounded-xl bg-slate-50">
        <p id="cmg-lightbox-title" class="text-sm font-semibold text-navy text-center py-2.5 px-4"></p>
    </div>
</div>
