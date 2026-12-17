@php
    $locale = app()->getLocale();
@endphp

<section id="projects" class="py-16 md:py-24 bg-slate-50 border-t border-slate-200">
    <div class="w-full mx-auto max-w-[1080px] xl:max-w-7xl 2xl:max-w-8xl px-6 lg:px-8 xl:px-4">
        <x-ui.section-header
            :eyebrow="$section->translated('eyebrow')"
            :title="$section->translated('title')"
            :subtitle="$section->translated('subtitle')"
            :action-label="$locale === 'id' ? 'Semua Referensi Proyek' : 'All Project References'"
            action-url="/projects"
        />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $idx => $project)
                <x-ui.card-project :project="$project" :delay="($idx % 3) * 80" />
            @endforeach
        </div>
    </div>
</section>
