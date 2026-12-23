<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    protected $fillable = [
        'service',
        'origin',
        'destination',
        'cargo_type',
        'weight',
        'volume',
        'pickup_date',
        'name',
        'company',
        'email',
        'phone',
        'message',
        'status',
        'admin_notes',
        'ip_address',
    ];

    protected $casts = [
        'pickup_date' => 'date',
    ];

    public function serviceLabel(): string
    {
        return config('site.quote_services.' . $this->service, $this->service ?: '—');
    }

    public function statusLabel(): string
    {
        return config('site.quote_statuses.' . $this->status, $this->status);
    }
}
