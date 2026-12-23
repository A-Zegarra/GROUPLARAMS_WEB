@extends('layouts.admin')

@section('title', 'Mensaje')

@section('content')
@include('admin.partials.header', ['title' => $message->subject ?: 'Mensaje sin asunto', 'subtitle' => 'Recibido el ' . $message->created_at->format('d/m/Y \a \l\a\s H:i'), 'actions' => '<a href="' . route('admin.messages.index') . '" class="admin-btn-light">Volver</a>'])

<div class="grid gap-6 lg:grid-cols-[1fr_340px]">
    <div class="admin-card p-6 sm:p-8">
        <p class="whitespace-pre-line text-base leading-8 text-slate-700">{{ $message->message }}</p>
    </div>
    <aside class="space-y-6">
        <div class="admin-card p-6">
            <div class="flex items-center gap-4">
                <span class="grid h-14 w-14 place-items-center rounded-full bg-brand-700 font-display text-xl font-bold text-white">{{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}</span>
                <div class="min-w-0"><p class="truncate font-display text-lg font-bold text-ink">{{ $message->name }}</p><p class="truncate text-sm text-slate-500">{{ $message->email }}</p></div>
            </div>
            <dl class="mt-5 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-400">Teléfono</dt><dd class="font-semibold text-ink">{{ $message->phone ?: '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-400">IP</dt><dd class="font-semibold text-ink">{{ $message->ip_address ?: '—' }}</dd></div>
            </dl>
            <div class="mt-6 grid gap-2">
                <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . ($message->subject ?: 'Tu consulta a ' . $site['site_name'])) }}" class="admin-btn-primary"><x-icon name="mail" class="h-4 w-4" />Responder por correo</a>
                @if($message->phone)
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $message->phone) }}" target="_blank" rel="noopener" class="admin-btn bg-[#25D366] text-white hover:brightness-95"><x-icon name="chat" class="h-4 w-4" />WhatsApp</a>
                @endif
            </div>
        </div>
        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('¿Eliminar este mensaje?')">
            @csrf
            @method('DELETE')
            <button class="admin-btn-danger w-full"><x-icon name="trash" class="h-4 w-4" />Eliminar mensaje</button>
        </form>
    </aside>
</div>
@endsection
