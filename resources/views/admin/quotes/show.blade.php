@extends('layouts.admin')

@section('title', 'Cotización #' . $quote->id)

@section('content')
@include('admin.partials.header', [
    'title' => 'Cotización #' . $quote->id,
    'subtitle' => 'Recibida el ' . $quote->created_at->format('d/m/Y \a \l\a\s H:i') . ' (' . $quote->created_at->diffForHumans() . ')',
    'actions' => '<a href="' . route('admin.quotes.index') . '" class="admin-btn-light">Volver</a>',
])

@php
    $wa = $quote->phone ? 'https://wa.me/' . preg_replace('/\D+/', '', $quote->phone) . '?text=' . rawurlencode('Hola ' . $quote->name . ', te escribimos de ' . $site['site_name'] . ' por tu solicitud de cotización (' . $quote->origin . ' → ' . $quote->destination . ').') : null;
@endphp

<div class="grid gap-6 lg:grid-cols-[1fr_360px]">
    <div class="space-y-6">
        <div class="admin-card p-6">
            <h2 class="mb-5 flex items-center gap-2 font-display text-lg font-bold"><x-icon name="route" class="h-5 w-5 text-accent-500" />Detalle del servicio</h2>
            <div class="mb-6 flex items-center gap-4 rounded-2xl bg-slate-50 p-5">
                <div class="flex-1"><p class="text-xs font-semibold uppercase text-slate-400">Origen</p><p class="font-display text-lg font-bold text-ink">{{ $quote->origin }}</p></div>
                <x-icon name="arrow-right" class="h-6 w-6 text-accent-500" />
                <div class="flex-1 text-right"><p class="text-xs font-semibold uppercase text-slate-400">Destino</p><p class="font-display text-lg font-bold text-ink">{{ $quote->destination }}</p></div>
            </div>
            <dl class="grid gap-5 sm:grid-cols-2">
                @foreach(['Servicio' => $quote->serviceLabel(), 'Tipo de carga' => $quote->cargo_type, 'Peso' => $quote->weight, 'Medidas / volumen' => $quote->volume, 'Fecha de recojo' => $quote->pickup_date?->format('d/m/Y')] as $label => $value)
                    <div><dt class="text-xs font-semibold uppercase text-slate-400">{{ $label }}</dt><dd class="mt-1 font-semibold text-ink">{{ $value ?: '—' }}</dd></div>
                @endforeach
            </dl>
            @if($quote->message)
                <div class="mt-6 border-t border-slate-100 pt-6">
                    <p class="text-xs font-semibold uppercase text-slate-400">Comentarios del cliente</p>
                    <p class="mt-2 whitespace-pre-line leading-7 text-slate-700">{{ $quote->message }}</p>
                </div>
            @endif
        </div>

        <form action="{{ route('admin.quotes.update', $quote) }}" method="POST" class="admin-card p-6">
            @csrf
            @method('PUT')
            <h2 class="mb-5 font-display text-lg font-bold">Seguimiento interno</h2>
            <div class="grid gap-5">
                <div>
                    <label class="admin-label">Estado</label>
                    <div class="flex flex-wrap gap-2" x-data="{ s: @js($quote->status) }">
                        <input type="hidden" name="status" :value="s">
                        @foreach(config('site.quote_statuses') as $key => $label)
                            <button type="button" @click="s = '{{ $key }}'" class="rounded-full border-2 px-4 py-1.5 text-sm font-semibold transition" :class="s === '{{ $key }}' ? 'border-brand-700 bg-brand-700 text-white' : 'border-slate-200 text-slate-600 hover:border-brand-300'">{{ $label }}</button>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="admin-label" for="admin_notes">Notas internas (no las ve el cliente)</label>
                    <textarea id="admin_notes" name="admin_notes" rows="4" class="admin-input" placeholder="Precio ofrecido, unidad asignada, acuerdos...">{{ old('admin_notes', $quote->admin_notes) }}</textarea>
                </div>
            </div>
            <div class="mt-5 flex justify-end"><button class="admin-btn-primary"><x-icon name="check" class="h-4 w-4" />Guardar</button></div>
        </form>
    </div>

    <aside class="space-y-6">
        <div class="admin-card p-6">
            <div class="flex items-center gap-4">
                <span class="grid h-14 w-14 place-items-center rounded-full bg-brand-700 font-display text-xl font-bold text-white">{{ mb_strtoupper(mb_substr($quote->name, 0, 1)) }}</span>
                <div class="min-w-0">
                    <p class="truncate font-display text-lg font-bold text-ink">{{ $quote->name }}</p>
                    <p class="truncate text-sm text-slate-500">{{ $quote->company ?: 'Sin empresa' }}</p>
                </div>
            </div>
            <div class="mt-5 space-y-3 text-sm">
                <a href="mailto:{{ $quote->email }}" class="flex items-center gap-3 text-slate-600 hover:text-brand-700"><x-icon name="mail" class="h-4 w-4 text-slate-400" />{{ $quote->email }}</a>
                @if($quote->phone)<a href="tel:{{ $quote->phone }}" class="flex items-center gap-3 text-slate-600 hover:text-brand-700"><x-icon name="phone" class="h-4 w-4 text-slate-400" />{{ $quote->phone }}</a>@endif
            </div>
            <div class="mt-6 grid gap-2">
                <a href="mailto:{{ $quote->email }}?subject={{ rawurlencode('Cotización ' . $site['site_name'] . ' - ' . $quote->origin . ' a ' . $quote->destination) }}" class="admin-btn-primary"><x-icon name="mail" class="h-4 w-4" />Responder por correo</a>
                @if($wa)<a href="{{ $wa }}" target="_blank" rel="noopener" class="admin-btn bg-[#25D366] text-white hover:brightness-95"><x-icon name="chat" class="h-4 w-4" />Responder por WhatsApp</a>@endif
            </div>
        </div>
        <form action="{{ route('admin.quotes.destroy', $quote) }}" method="POST" onsubmit="return confirm('¿Eliminar esta solicitud? Esta acción no se puede deshacer.')">
            @csrf
            @method('DELETE')
            <button class="admin-btn-danger w-full"><x-icon name="trash" class="h-4 w-4" />Eliminar solicitud</button>
        </form>
    </aside>
</div>
@endsection
