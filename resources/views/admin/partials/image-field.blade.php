{{-- Campo de imagen con vista previa. Variables: $name, $label, $current (ruta), $help, $removable --}}
<div x-data="{ preview: @js(\App\Support\Site::image($current ?? null)), removed: false }">
    <label class="admin-label">{{ $label }}</label>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
        <div class="relative grid h-32 w-full shrink-0 place-items-center overflow-hidden rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 sm:w-48">
            <template x-if="preview && !removed"><img :src="preview" alt="Vista previa" class="h-full w-full object-contain"></template>
            <template x-if="!preview || removed"><x-icon name="image" class="h-10 w-10 text-slate-300" /></template>
        </div>
        <div class="flex-1 space-y-2">
            <label class="admin-btn-light cursor-pointer">
                <x-icon name="image" class="h-4 w-4" /> Elegir imagen
                <input type="file" name="{{ $name }}" accept="image/*" class="sr-only" @change="const f = $event.target.files[0]; if (f) { preview = URL.createObjectURL(f); removed = false; }">
            </label>
            @if(!empty($removable) && !empty($current))
                <label class="flex items-center gap-2 text-sm text-slate-500"><input type="checkbox" name="remove_{{ $name }}" value="1" x-model="removed" class="rounded border-slate-300 text-red-600"> Quitar imagen actual</label>
            @endif
            <p class="admin-help">{{ $help ?? 'JPG, PNG o WEBP. Máximo 4 MB.' }}</p>
        </div>
    </div>
</div>
