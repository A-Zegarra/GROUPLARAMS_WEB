<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <h1 class="font-display text-2xl font-extrabold text-ink sm:text-3xl">{{ $title }}</h1>
        @isset($subtitle)<p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>@endisset
    </div>
    @isset($actions)<div class="flex flex-wrap gap-2">{!! $actions !!}</div>@endisset
</div>
