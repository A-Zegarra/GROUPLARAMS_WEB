@extends('layouts.admin')

@section('title', 'Mensajes')

@section('content')
@include('admin.partials.header', ['title' => 'Mensajes de contacto', 'subtitle' => 'Enviados desde el formulario de la página Contacto.'])

<div class="admin-card overflow-hidden">
    <ul class="divide-y divide-slate-100">
        @forelse($messages as $message)
            <li>
                <a href="{{ route('admin.messages.show', $message) }}" class="flex items-center gap-4 px-4 py-4 transition hover:bg-slate-50 sm:px-6 {{ $message->is_read ? '' : 'bg-accent-50/40' }}">
                    <span class="relative grid h-11 w-11 shrink-0 place-items-center rounded-full {{ $message->is_read ? 'bg-slate-100 text-slate-500' : 'bg-accent-500 text-white' }} font-bold">
                        {{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="flex items-center gap-2 {{ $message->is_read ? 'font-semibold text-slate-700' : 'font-bold text-ink' }}">{{ $message->name }} @unless($message->is_read)<span class="badge bg-accent-500 text-white">Nuevo</span>@endunless</p>
                        <p class="truncate text-sm text-slate-500"><span class="font-semibold text-slate-600">{{ $message->subject ?: 'Sin asunto' }}</span> — {{ \Illuminate\Support\Str::limit($message->message, 90) }}</p>
                    </div>
                    <span class="hidden shrink-0 text-xs text-slate-400 sm:block">{{ $message->created_at->format('d/m/Y H:i') }}</span>
                </a>
            </li>
        @empty
            <li class="py-16 text-center text-slate-400"><x-icon name="inbox" class="mx-auto mb-3 h-10 w-10 text-slate-300" />No hay mensajes todavía.</li>
        @endforelse
    </ul>
</div>
<div class="mt-6">{{ $messages->links() }}</div>
@endsection
