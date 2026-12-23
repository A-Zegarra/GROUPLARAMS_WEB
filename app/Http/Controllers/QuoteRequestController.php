<?php

namespace App\Http\Controllers;

use App\Models\QuoteRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuoteRequestController extends Controller
{
    public function store(Request $request)
    {
        // Campo trampa contra bots: los humanos no lo ven.
        if ($request->filled('website')) {
            return redirect()->route('quote')->with('success', 'Recibimos tu solicitud.');
        }

        $validated = $request->validate([
            'service' => ['required', Rule::in(array_keys(config('site.quote_services')))],
            'origin' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255'],
            'cargo_type' => ['nullable', 'string', 'max:255'],
            'weight' => ['nullable', 'string', 'max:100'],
            'volume' => ['nullable', 'string', 'max:100'],
            'pickup_date' => ['nullable', 'date', 'after_or_equal:today'],
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:5000'],
        ], [], [
            'service' => 'tipo de servicio',
            'origin' => 'origen',
            'destination' => 'destino',
            'pickup_date' => 'fecha de recojo',
            'name' => 'nombre',
            'email' => 'correo',
            'phone' => 'teléfono',
        ]);

        QuoteRequest::create($validated + [
            'status' => 'nuevo',
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('quote')
            ->with('success', '¡Gracias! Recibimos tu solicitud de cotización. Te contactaremos muy pronto.');
    }
}
