{{-- Selector de icono. Variables: $value --}}
<div x-data="{ icon: @js($value ?: 'truck') }">
    <label class="admin-label">Icono</label>
    <input type="hidden" name="icon" :value="icon">
    <div class="grid grid-cols-5 gap-2 sm:grid-cols-9">
        @foreach(config('site.icons') as $key => $label)
            <button type="button" @click="icon = '{{ $key }}'" title="{{ $label }}"
                    class="grid aspect-square place-items-center rounded-xl border-2 transition"
                    :class="icon === '{{ $key }}' ? 'border-accent-500 bg-accent-50 text-accent-600' : 'border-slate-200 text-slate-500 hover:border-brand-300'">
                <x-icon :name="$key" class="h-6 w-6" />
            </button>
        @endforeach
    </div>
</div>
