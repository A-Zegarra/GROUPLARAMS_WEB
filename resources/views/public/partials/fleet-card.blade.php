<article class="group reveal card overflow-hidden transition duration-500 hover:-translate-y-2 hover:shadow-2xl" style="--delay: {{ ($i % 4) * 90 }}ms">
    <div class="relative h-52 overflow-hidden bg-gradient-to-br from-brand-700 to-brand-950">
        @if($unit->image_path)
            <img src="{{ \App\Support\Site::image($unit->image_path) }}" alt="{{ $unit->name }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-110" loading="lazy" decoding="async">
        @else
            <div class="grid h-full place-items-center text-white/30"><x-icon :name="$unit->icon ?: 'truck'" class="h-20 w-20" /></div>
        @endif
        @if($unit->type)
            <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-xs font-bold text-brand-700 backdrop-blur">{{ $unit->type }}</span>
        @endif
    </div>
    <div class="p-6">
        <h3 class="font-display text-lg font-bold text-ink">{{ $unit->name }}</h3>
        @if($unit->capacity)
            <p class="mt-2 flex items-center gap-2 text-sm font-semibold text-accent-600"><x-icon name="weight" class="h-4 w-4" />{{ $unit->capacity }}</p>
        @endif
        @if($unit->description)
            <p class="mt-3 text-sm leading-7 text-slate-500">{{ $unit->description }}</p>
        @endif
    </div>
</article>
