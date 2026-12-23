@extends('layouts.admin')

@section('title', 'Cotizaciones')

@section('content')
@include('admin.partials.header', ['title' => 'Solicitudes de cotización', 'subtitle' => 'Lo que tus clientes envían desde el cotizador de la web.'])

<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.quotes.index', array_filter(['q' => $search])) }}" class="rounded-full px-4 py-2 text-sm font-semibold {{ !$status ? 'bg-ink text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">Todas <span class="opacity-60">{{ $counts->sum() }}</span></a>
        @foreach(config('site.quote_statuses') as $key => $label)
            <a href="{{ route('admin.quotes.index', array_filter(['estado' => $key, 'q' => $search])) }}" class="rounded-full px-4 py-2 text-sm font-semibold {{ $status === $key ? 'bg-ink text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">{{ $label }} <span class="opacity-60">{{ $counts[$key] ?? 0 }}</span></a>
        @endforeach
    </div>
    <form method="GET" class="relative">
        @if($status)<input type="hidden" name="estado" value="{{ $status }}">@endif
        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
        <input type="search" name="q" value="{{ $search }}" placeholder="Buscar cliente, ruta..." class="admin-input w-full pl-9 lg:w-72">
    </form>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table w-full">
            <thead class="border-b border-slate-100 bg-slate-50/60">
                <tr><th>Cliente</th><th>Servicio</th><th>Ruta</th><th>Fecha</th><th>Estado</th><th></th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($quotes as $quote)
                    <tr class="hover:bg-slate-50/60">
                        <td>
                            <p class="font-semibold text-ink">{{ $quote->name }}</p>
                            <p class="text-xs text-slate-400">{{ $quote->company ?: $quote->email }}</p>
                        </td>
                        <td class="max-w-[200px] truncate">{{ $quote->serviceLabel() }}</td>
                        <td><span class="whitespace-nowrap">{{ $quote->origin }} <span class="text-accent-500">→</span> {{ $quote->destination }}</span></td>
                        <td class="whitespace-nowrap text-slate-500">{{ $quote->created_at->format('d/m/Y H:i') }}</td>
                        <td>@include('admin.quotes.status', ['status' => $quote->status])</td>
                        <td class="text-right"><a href="{{ route('admin.quotes.show', $quote) }}" class="admin-btn-light !py-1.5">Abrir</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-16 text-center text-slate-400"><x-icon name="calculator" class="mx-auto mb-3 h-10 w-10 text-slate-300" />No hay solicitudes {{ $status || $search ? 'con estos filtros' : 'todavía' }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-6">{{ $quotes->links() }}</div>
@endsection
