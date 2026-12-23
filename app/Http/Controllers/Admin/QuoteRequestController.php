<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuoteRequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('estado');
        $search = trim((string) $request->query('q'));

        $quotes = QuoteRequest::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('origin', 'like', "%{$search}%")
                        ->orWhere('destination', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = QuoteRequest::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.quotes.index', compact('quotes', 'counts', 'status', 'search'));
    }

    public function show(QuoteRequest $quote)
    {
        return view('admin.quotes.show', compact('quote'));
    }

    public function update(Request $request, QuoteRequest $quote)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(config('site.quote_statuses')))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $quote->update($validated);

        return redirect()->route('admin.quotes.show', $quote)->with('success', 'Cotización actualizada.');
    }

    public function destroy(QuoteRequest $quote)
    {
        $quote->delete();

        return redirect()->route('admin.quotes.index')->with('success', 'Solicitud eliminada.');
    }
}
