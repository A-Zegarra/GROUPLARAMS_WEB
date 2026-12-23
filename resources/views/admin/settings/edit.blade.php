@extends('layouts.admin')

@section('title', 'Configuración')

@section('content')
@include('admin.partials.header', ['title' => 'Configuración del sitio', 'subtitle' => 'Datos de la empresa que se muestran en toda la web.'])

@php $groupIcons = ['general' => 'star', 'contact' => 'phone', 'social' => 'users', 'stats' => 'trending', 'texts' => 'edit', 'about' => 'target']; @endphp

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" x-data="{ tab: '{{ array_key_first($groups) }}' }">
    @csrf
    @method('PUT')

    <div class="grid gap-6 lg:grid-cols-[240px_1fr]">
        <nav class="flex gap-2 overflow-x-auto lg:sticky lg:top-24 lg:flex-col lg:self-start">
            @foreach($groups as $key => $group)
                <button type="button" @click="tab = '{{ $key }}'" class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-left text-sm font-semibold transition"
                        :class="tab === '{{ $key }}' ? 'bg-white text-brand-700 shadow-sm ring-1 ring-slate-200' : 'text-slate-500 hover:bg-white/60'">
                    <x-icon :name="$groupIcons[$key] ?? 'settings'" class="h-5 w-5" />{{ $group['title'] }}
                </button>
            @endforeach
        </nav>

        <div>
            @foreach($groups as $key => $group)
                <section x-show="tab === '{{ $key }}'" @if(!$loop->first) x-cloak @endif class="admin-card p-6 sm:p-8">
                    <h2 class="font-display text-xl font-bold">{{ $group['title'] }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $group['description'] }}</p>

                    <div class="mt-8 grid gap-6 md:grid-cols-2">
                        @foreach($group['fields'] as $field => $def)
                            @php $value = old($field, $values[$field] ?? $def['default'] ?? ''); @endphp
                            <div class="{{ in_array($def['type'], ['textarea', 'image']) ? 'md:col-span-2' : '' }}">
                                @if($def['type'] === 'image')
                                    @include('admin.partials.image-field', ['name' => $field, 'label' => $def['label'], 'current' => $values[$field] ?? null, 'help' => $def['help'] ?? null, 'removable' => true])
                                @elseif($def['type'] === 'textarea')
                                    <label class="admin-label" for="{{ $field }}">{{ $def['label'] }}</label>
                                    <textarea id="{{ $field }}" name="{{ $field }}" rows="4" class="admin-input">{{ $value }}</textarea>
                                @else
                                    <label class="admin-label" for="{{ $field }}">{{ $def['label'] }}</label>
                                    <input id="{{ $field }}" name="{{ $field }}" type="{{ $def['type'] === 'url' ? 'url' : ($def['type'] === 'email' ? 'email' : 'text') }}" value="{{ $value }}" class="admin-input" @if($def['type'] === 'url') placeholder="https://" @endif>
                                @endif
                                @if(!empty($def['help']) && $def['type'] !== 'image')<p class="admin-help">{{ $def['help'] }}</p>@endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach

            <div class="sticky bottom-4 mt-6 flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white/90 p-4 shadow-lg backdrop-blur">
                <p class="hidden text-sm text-slate-500 sm:block">Los cambios se aplican en todas las pestañas.</p>
                <button type="submit" class="admin-btn-primary"><x-icon name="check" class="h-4 w-4" />Guardar cambios</button>
            </div>
        </div>
    </div>
</form>
@endsection
