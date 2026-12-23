{{-- Interruptor. Variables: $name, $label, $checked, $help --}}
<label class="flex cursor-pointer items-start gap-3" x-data="{ on: @js((bool) $checked) }">
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" class="sr-only" x-model="on">
    <span class="relative mt-0.5 inline-flex h-6 w-11 shrink-0 rounded-full transition" :class="on ? 'bg-brand-700' : 'bg-slate-300'">
        <span class="absolute top-0.5 h-5 w-5 rounded-full bg-white shadow transition" :class="on ? 'left-[22px]' : 'left-0.5'"></span>
    </span>
    <span>
        <span class="block text-sm font-semibold text-slate-700">{{ $label }}</span>
        @isset($help)<span class="block text-xs text-slate-500">{{ $help }}</span>@endisset
    </span>
</label>
