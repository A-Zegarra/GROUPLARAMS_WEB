<?php

namespace App\Support;

use App\Models\SiteSetting;
use App\Models\ServiceItem;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Throwable;

/**
 * Acceso centralizado a la configuración editable del sitio.
 * Combina los valores guardados en la base de datos con los valores
 * por defecto definidos en config/site.php.
 */
class Site
{
    protected static ?array $cache = null;

    public static function fields(): array
    {
        $fields = [];

        foreach (config('site.groups', []) as $group => $definition) {
            foreach ($definition['fields'] as $key => $field) {
                $fields[$key] = $field + ['group' => $group];
            }
        }

        return $fields;
    }

    public static function all(): array
    {
        if (static::$cache !== null) {
            return static::$cache;
        }

        $values = [];

        foreach (static::fields() as $key => $field) {
            $values[$key] = $field['default'] ?? null;
        }

        try {
            // Una sola consulta cada hora (o al guardar la configuración).
            $stored = Cache::remember('site.settings', 3600, fn () => SiteSetting::query()->pluck('value', 'key')->all());

            foreach ($stored as $key => $value) {
                // Los datos del modo protegido nunca se envían a las vistas.
                if (str_starts_with($key, 'lock_')) {
                    continue;
                }

                if ($value !== null && $value !== '') {
                    $values[$key] = $value;
                }
            }
        } catch (Throwable) {
            // Sin base de datos se usan los valores por defecto.
        }

        return static::$cache = $values;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::all()[$key] ?? $default;
    }

    public static function flush(): void
    {
        static::$cache = null;
        Cache::forget('site.settings');
        Cache::forget('site.footer_services');
        Cache::forget('site.lock');
    }

    /**
     * Configuración del modo protegido (acceso con usuario y clave del navegador).
     */
    public static function lock(): array
    {
        $default = ['enabled' => false, 'user' => null, 'password' => null];

        try {
            $values = Cache::remember('site.lock', 3600, fn () => SiteSetting::whereIn('key', ['lock_enabled', 'lock_user', 'lock_password'])->pluck('value', 'key')->all());
        } catch (Throwable) {
            return $default;
        }

        return [
            'enabled' => ($values['lock_enabled'] ?? '0') === '1',
            'user' => $values['lock_user'] ?? null,
            'password' => $values['lock_password'] ?? null,
        ];
    }

    public static function saveLock(array $values): void
    {
        foreach ($values as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => 'lock_' . $key],
                ['group' => 'security', 'label' => 'Modo protegido: ' . $key, 'type' => 'hidden', 'value' => $value, 'sort_order' => 999]
            );
        }

        static::flush();
    }

    /**
     * Servicios del pie de página (en caché).
     */
    public static function footerServices()
    {
        try {
            return Cache::remember('site.footer_services', 3600, fn () => ServiceItem::where('is_active', true)
                ->orderBy('sort_order')
                ->limit(5)
                ->get(['title', 'slug'])
                ->map(fn ($s) => ['title' => $s->title, 'slug' => $s->slug])
                ->all());
        } catch (Throwable) {
            return [];
        }
    }

    public static function image(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    public static function logo(bool $light = false): ?string
    {
        if ($light && static::get('logo_light')) {
            return static::image(static::get('logo_light'));
        }

        return static::image(static::get('logo'));
    }

    /**
     * Símbolo del logo (LR) para el menú, el panel y el ícono del navegador.
     */
    public static function logoIcon(): string
    {
        return static::image(static::get('logo_icon')) ?? asset('images/logo-lr.png');
    }

    /**
     * Nombre dividido para mostrarlo en dos líneas: "GROUP" + "LARAMS", y la descripción corta.
     */
    public static function brand(): array
    {
        $name = trim((string) static::get('site_name', 'GROUP LARAMS'));
        $parts = preg_split('/\s+/', $name, 2);
        $tagline = trim((string) static::get('site_tagline'));

        return [
            'top' => count($parts) > 1 ? $parts[0] : null,
            'main' => count($parts) > 1 ? $parts[1] : $parts[0],
            // Si la descripción corta es muy larga, en el logo se muestra la frase por defecto.
            'tagline' => $tagline !== '' && mb_strlen($tagline) <= 32 ? $tagline : 'Operador logístico',
        ];
    }

    public static function whatsappUrl(?string $text = null): ?string
    {
        $number = preg_replace('/\D+/', '', (string) static::get('whatsapp'));

        if (!$number) {
            return null;
        }

        $text ??= 'Hola ' . static::get('site_name') . ', quisiera información sobre sus servicios de transporte.';

        return 'https://wa.me/' . $number . '?text=' . rawurlencode($text);
    }

    public static function phoneUrl(): ?string
    {
        $number = preg_replace('/[^\d+]+/', '', (string) static::get('phone'));

        return $number ? 'tel:' . $number : null;
    }

    public static function stats(): array
    {
        $stats = [];

        foreach (range(1, 4) as $i) {
            $value = static::get("stat_{$i}_value");
            $label = static::get("stat_{$i}_label");

            if ($value || $label) {
                preg_match('/^(\D*)([\d.,]+)(.*)$/u', (string) $value, $m);

                $stats[] = [
                    'value' => $value,
                    'prefix' => $m[1] ?? '',
                    'number' => isset($m[2]) ? (float) str_replace(',', '', $m[2]) : null,
                    'suffix' => $m[3] ?? '',
                    'label' => $label,
                ];
            }
        }

        return $stats;
    }

    public static function lines(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Convierte líneas "Título|Texto" en una lista de items.
     */
    public static function pairs(?string $text): array
    {
        return collect(static::lines($text))
            ->filter(fn ($line) => str_contains($line, '|') && substr_count($line, '|') === 1)
            ->map(function ($line) {
                [$title, $body] = array_map('trim', explode('|', $line, 2));

                return ['title' => $title, 'text' => $body];
            })
            ->values()
            ->all();
    }

    /**
     * Párrafos de texto que no son listas "a|b".
     */
    public static function paragraphs(?string $text): array
    {
        return collect(preg_split('/\R{2,}/', trim((string) $text)))
            ->map(fn ($p) => trim($p))
            ->filter(fn ($p) => $p !== '' && !str_contains($p, '|'))
            ->values()
            ->all();
    }

    /**
     * Elementos separados por "|" en una sola línea con 2 o más separadores (por ejemplo, ciudades).
     */
    public static function chips(?string $text): array
    {
        $line = collect(static::lines($text))->first(fn ($l) => substr_count($l, '|') >= 2);

        return $line ? array_values(array_filter(array_map('trim', explode('|', $line)))) : [];
    }

    public static function socials(): array
    {
        return collect(['facebook', 'instagram', 'linkedin', 'tiktok'])
            ->mapWithKeys(fn ($network) => [$network => static::get($network)])
            ->filter()
            ->all();
    }
}
