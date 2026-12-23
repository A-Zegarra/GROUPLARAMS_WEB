<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\FleetUnit;
use App\Models\QuoteRequest;
use App\Models\ServiceItem;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'quotes_new' => QuoteRequest::where('status', 'nuevo')->count(),
            'quotes_month' => QuoteRequest::where('created_at', '>=', now()->startOfMonth())->count(),
            'messages_unread' => ContactMessage::where('is_read', false)->count(),
            'services' => ServiceItem::where('is_active', true)->count(),
            'fleet' => FleetUnit::where('is_active', true)->count(),
        ];

        $latestQuotes = QuoteRequest::latest()->limit(6)->get();
        $latestMessages = ContactMessage::latest()->limit(6)->get();

        // Solicitudes de los últimos 14 días para el gráfico.
        $days = collect(range(13, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
        $byDay = QuoteRequest::where('created_at', '>=', $days->first())
            ->get(['created_at'])
            ->groupBy(fn ($q) => $q->created_at->toDateString())
            ->map->count();

        $chart = $days->map(fn ($day) => [
            'label' => $day->format('d/m'),
            'value' => $byDay[$day->toDateString()] ?? 0,
        ]);

        $lock = \App\Support\Site::lock();

        return view('admin.dashboard', compact('stats', 'latestQuotes', 'latestMessages', 'chart', 'lock'));
    }
}
