@if(session('success'))
    <div class="mb-5 rounded-xl bg-white border border-slate-200 border-l-4 border-l-navy text-slate-800 px-4 py-3 text-sm flex items-center gap-2.5 shadow-sm">
        <x-ui.icon name="circle-check-filled" class="w-5 h-5 text-navy" />
        <span>{{ session('success') }}</span>
    </div>
@endif

@if(session('warning'))
    <div class="mb-5 rounded-xl bg-white border border-slate-200 border-l-4 border-l-gold text-slate-800 px-4 py-3 text-sm flex items-center gap-2.5 shadow-sm">
        <x-ui.icon name="alert-triangle" class="w-5 h-5 text-gold-dark" />
        <span>{{ session('warning') }}</span>
    </div>
@endif

@if($errors->any())
    <div class="mb-5 rounded-xl bg-white border border-red-200 border-l-4 border-l-red-600 text-slate-800 px-4 py-3 text-sm shadow-sm">
        <p class="font-bold text-red-700 mb-1 flex items-center gap-1.5">
            <x-ui.icon name="alert-circle" class="w-4 h-4" />
            <span>Please review the following errors:</span>
        </p>
        <ul class="list-disc pl-5 space-y-0.5 text-slate-600">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
