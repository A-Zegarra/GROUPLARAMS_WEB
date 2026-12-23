@php
    $colors = ['nuevo' => 'bg-accent-100 text-accent-700', 'en_proceso' => 'bg-blue-100 text-blue-700', 'cotizado' => 'bg-purple-100 text-purple-700', 'cerrado' => 'bg-green-100 text-green-700', 'descartado' => 'bg-slate-100 text-slate-500'];
@endphp
<span class="badge {{ $colors[$status] ?? 'bg-slate-100 text-slate-600' }}">{{ config('site.quote_statuses.' . $status, $status) }}</span>
