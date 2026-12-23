@extends('layouts.public')

@php
    use App\Support\Site;
    $services = config('site.quote_services');
    $requested = old('service', request('service'));
    // Permite llegar desde un servicio (slug) o desde la cotización rápida (clave).
    if ($requested && !isset($services[$requested])) {
        $slug = (string) $requested;
        $requested = match (true) {
            str_contains($slug, 'internacional') => 'internacional',
            str_contains($slug, 'document') || str_contains($slug, 'gestion') => 'logistica',
            str_contains($slug, 'reparto') || str_contains($slug, 'distribu') => 'reparto',
            default => 'nacional',
        };
    }
    $initial = [
        'step' => $errors->any() ? ($errors->hasAny(['name', 'email', 'phone']) ? 3 : ($errors->hasAny(['origin', 'destination', 'pickup_date']) ? 2 : 1)) : 1,
        'form' => [
            'service' => $requested ?: '',
            'origin' => old('origin', request('origin', '')),
            'destination' => old('destination', request('destination', '')),
            'cargo_type' => old('cargo_type', ''),
            'weight' => old('weight', ''),
            'volume' => old('volume', ''),
            'pickup_date' => old('pickup_date', ''),
            'name' => old('name', ''),
            'company' => old('company', ''),
            'email' => old('email', ''),
            'phone' => old('phone', ''),
            'message' => old('message', ''),
        ],
    ];
    $serviceIcons = ['internacional' => 'globe', 'nacional' => 'crane', 'reparto' => 'box', 'logistica' => 'document', 'otro' => 'chat'];
@endphp

@section('title', 'Cotizar transporte de carga')

@section('content')
@include('partials.page-hero', ['title' => 'Solicita tu cotización', 'eyebrow' => 'Cotizador', 'text' => 'Completa los datos de tu carga en 3 pasos y te enviaremos una propuesta.', 'crumb' => 'Cotizar'])

<section class="bg-slate-50 py-14 sm:py-20">
    <div class="container-x grid gap-10 lg:grid-cols-[1fr_340px]">
        <div x-data="quoteWizard(@js($initial))" x-ref="wizard" class="card scroll-mt-28 overflow-hidden">
            @if(session('success'))
                <div class="p-10 text-center sm:p-16">
                    <span class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-green-100 text-green-600"><x-icon name="check-circle" class="h-10 w-10" /></span>
                    <h2 class="mt-6 font-display text-3xl font-extrabold">¡Solicitud enviada!</h2>
                    <p class="mx-auto mt-3 max-w-md text-slate-500">{{ session('success') }}</p>
                    <div class="mt-8 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('home') }}" class="btn-brand">Volver al inicio</a>
                        <a href="{{ route('quote') }}" class="btn-outline">Nueva cotización</a>
                    </div>
                </div>
            @else
            {{-- Progreso --}}
            <div class="border-b border-slate-100 bg-white p-6 sm:px-10">
                <ol class="flex items-center gap-2">
                    @foreach(['Servicio', 'Ruta y carga', 'Tus datos'] as $i => $label)
                        <li class="flex flex-1 items-center gap-3">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full font-display text-sm font-extrabold transition"
                                  :class="step > {{ $i + 1 }} ? 'bg-green-500 text-white' : (step === {{ $i + 1 }} ? 'bg-accent-500 text-white shadow-glow' : 'bg-slate-100 text-slate-400')">
                                <span x-show="step <= {{ $i + 1 }}">{{ $i + 1 }}</span>
                                <x-icon name="check" class="h-5 w-5" x-show="step > {{ $i + 1 }}" x-cloak />
                            </span>
                            <span class="hidden text-sm font-bold sm:block" :class="step >= {{ $i + 1 }} ? 'text-ink' : 'text-slate-400'">{{ $label }}</span>
                            @if($i < 2)<span class="h-0.5 flex-1 rounded-full transition" :class="step > {{ $i + 1 }} ? 'bg-green-500' : 'bg-slate-100'"></span>@endif
                        </li>
                    @endforeach
                </ol>
            </div>

            <form action="{{ route('quote.store') }}" method="POST" class="p-6 sm:p-10" @submit="submit($event)" novalidate>
                @csrf
                <input type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

                @if($errors->any())
                    <div class="mb-6 rounded-2xl bg-red-50 p-4 text-sm text-red-700">
                        <p class="font-bold">Revisa los siguientes datos:</p>
                        <ul class="mt-1 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                {{-- Paso 1 --}}
                <div x-show="step === 1" x-transition.opacity>
                    <h2 class="font-display text-2xl font-bold">¿Qué servicio necesitas?</h2>
                    <p class="mt-1 text-sm text-slate-500">Elige la opción que mejor describe tu requerimiento.</p>
                    <div class="mt-8 grid gap-4 sm:grid-cols-2">
                        @foreach($services as $value => $label)
                            <label class="group relative flex cursor-pointer items-center gap-4 rounded-2xl border-2 p-5 transition"
                                   :class="form.service === '{{ $value }}' ? 'border-accent-500 bg-accent-50' : 'border-slate-200 hover:border-brand-300'">
                                <input type="radio" name="service" value="{{ $value }}" x-model="form.service" class="sr-only">
                                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl transition" :class="form.service === '{{ $value }}' ? 'bg-accent-500 text-white' : 'bg-brand-50 text-brand-700'"><x-icon :name="$serviceIcons[$value] ?? 'truck'" class="h-6 w-6" /></span>
                                <span class="font-semibold text-ink">{{ $label }}</span>
                                <x-icon name="check-circle" class="absolute right-4 top-4 h-5 w-5 text-accent-500" x-show="form.service === '{{ $value }}'" x-cloak />
                            </label>
                        @endforeach
                    </div>
                    <p x-show="errors.service" x-text="errors.service" class="mt-3 text-sm text-red-600" x-cloak></p>
                </div>

                {{-- Paso 2 --}}
                <div x-show="step === 2" x-cloak x-transition.opacity>
                    <h2 class="font-display text-2xl font-bold">Ruta y detalles de la carga</h2>
                    <p class="mt-1 text-sm text-slate-500">Mientras más detalles nos des, más precisa será la cotización.</p>
                    <div class="mt-8 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="field-label" for="origin">Origen *</label>
                            <input id="origin" name="origin" type="text" x-model="form.origin" placeholder="Ciudad o dirección de recojo" class="field">
                            <p x-show="errors.origin" x-text="errors.origin" class="mt-1 text-xs text-red-600"></p>
                        </div>
                        <div>
                            <label class="field-label" for="destination">Destino *</label>
                            <input id="destination" name="destination" type="text" x-model="form.destination" placeholder="Ciudad o dirección de entrega" class="field">
                            <p x-show="errors.destination" x-text="errors.destination" class="mt-1 text-xs text-red-600"></p>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="field-label" for="cargo_type">Tipo de carga</label>
                            <input id="cargo_type" name="cargo_type" type="text" x-model="form.cargo_type" placeholder="Ej. maquinaria, bobinas, estructuras metálicas, mercadería paletizada" class="field">
                        </div>
                        <div>
                            <label class="field-label" for="weight">Peso aproximado</label>
                            <input id="weight" name="weight" type="text" x-model="form.weight" placeholder="Ej. 25 toneladas" class="field">
                        </div>
                        <div>
                            <label class="field-label" for="volume">Medidas / volumen</label>
                            <input id="volume" name="volume" type="text" x-model="form.volume" placeholder="Ej. 12 x 2.5 x 3 m" class="field">
                        </div>
                        <div>
                            <label class="field-label" for="pickup_date">Fecha estimada de recojo</label>
                            <input id="pickup_date" name="pickup_date" type="date" min="{{ now()->toDateString() }}" x-model="form.pickup_date" class="field">
                        </div>
                    </div>
                </div>

                {{-- Paso 3 --}}
                <div x-show="step === 3" x-cloak x-transition.opacity>
                    <h2 class="font-display text-2xl font-bold">¿A quién enviamos la cotización?</h2>
                    <p class="mt-1 text-sm text-slate-500">Usaremos estos datos solo para responder tu solicitud.</p>
                    <div class="mt-8 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="field-label" for="name">Nombre completo *</label>
                            <input id="name" name="name" type="text" x-model="form.name" class="field" autocomplete="name">
                            <p x-show="errors.name" x-text="errors.name" class="mt-1 text-xs text-red-600"></p>
                        </div>
                        <div>
                            <label class="field-label" for="company">Empresa</label>
                            <input id="company" name="company" type="text" x-model="form.company" class="field" autocomplete="organization">
                        </div>
                        <div>
                            <label class="field-label" for="email">Correo *</label>
                            <input id="email" name="email" type="email" x-model="form.email" class="field" autocomplete="email">
                            <p x-show="errors.email" x-text="errors.email" class="mt-1 text-xs text-red-600"></p>
                        </div>
                        <div>
                            <label class="field-label" for="phone">Teléfono / WhatsApp *</label>
                            <input id="phone" name="phone" type="tel" x-model="form.phone" class="field" autocomplete="tel">
                            <p x-show="errors.phone" x-text="errors.phone" class="mt-1 text-xs text-red-600"></p>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="field-label" for="q-message">Comentarios adicionales</label>
                            <textarea id="q-message" name="message" rows="4" x-model="form.message" class="field" placeholder="Requerimientos especiales, permisos, horarios, etc."></textarea>
                        </div>
                    </div>

                    <div class="mt-8 rounded-2xl bg-slate-50 p-5 text-sm">
                        <p class="font-bold text-ink">Resumen</p>
                        <dl class="mt-3 grid gap-2 sm:grid-cols-2">
                            <div><dt class="text-slate-400">Servicio</dt><dd class="font-semibold text-ink" x-text="({{ \Illuminate\Support\Js::from($services) }})[form.service] || '—'"></dd></div>
                            <div><dt class="text-slate-400">Ruta</dt><dd class="font-semibold text-ink" x-text="(form.origin || '—') + ' → ' + (form.destination || '—')"></dd></div>
                            <div x-show="form.cargo_type"><dt class="text-slate-400">Carga</dt><dd class="font-semibold text-ink" x-text="form.cargo_type"></dd></div>
                            <div x-show="form.weight"><dt class="text-slate-400">Peso</dt><dd class="font-semibold text-ink" x-text="form.weight"></dd></div>
                        </dl>
                    </div>
                </div>

                <div class="mt-10 flex items-center justify-between gap-3 border-t border-slate-100 pt-6">
                    <button type="button" @click="prev()" x-show="step > 1" x-cloak class="btn-outline !py-3"><x-icon name="arrow-left" class="h-4 w-4" />Atrás</button>
                    <span x-show="step === 1"></span>
                    <button type="button" @click="next()" x-show="step < total" class="btn-accent">Continuar <x-icon name="arrow-right" class="h-4 w-4" /></button>
                    <button type="submit" x-show="step === total" x-cloak class="btn-accent"><x-icon name="send" class="h-4 w-4" />Enviar solicitud</button>
                </div>
            </form>
            @endif
        </div>

        <aside class="space-y-6">
            <div class="reveal card p-7">
                <h3 class="font-display text-lg font-bold">¿Por qué cotizar con nosotros?</h3>
                <ul class="mt-5 space-y-4 text-sm">
                    @foreach(Site::lines($site['quote_benefits']) as $item)
                        <li class="flex items-start gap-3"><span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-accent-500 text-white"><x-icon name="check" class="h-3.5 w-3.5" /></span><span class="text-slate-600">{{ $item }}</span></li>
                    @endforeach
                </ul>
            </div>
            <div class="reveal rounded-3xl bg-ink p-7 text-white">
                <p class="text-sm text-slate-400">¿Prefieres hablar con alguien?</p>
                <a href="{{ Site::phoneUrl() }}" class="mt-2 block font-display text-2xl font-extrabold text-white hover:text-accent-400">{{ $site['phone'] }}</a>
                @if($wa = Site::whatsappUrl('Hola, quisiera una cotización de transporte de carga.'))
                    <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn mt-5 w-full bg-[#25D366] text-white hover:brightness-95">Cotizar por WhatsApp</a>
                @endif
            </div>
        </aside>
    </div>
</section>
@endsection
