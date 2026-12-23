<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\FleetUnit;
use App\Models\PageSection;
use App\Models\ServiceItem;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Contenido real de Group Larams para probar el sitio en local.
 * Solo usa imágenes que existan en storage/app/public.
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        // Este seeder reemplaza servicios y flota: nunca debe correr en el servidor real.
        if (app()->environment('production')) {
            $this->command?->error('DemoContentSeeder no se ejecuta en producción.');

            return;
        }

        $img = fn (string $path) => Storage::disk('public')->exists($path) ? $path : null;

        SiteSetting::updateOrCreate(['key' => 'site_name'], ['group' => 'general', 'label' => 'Nombre de la empresa', 'value' => 'GROUP LARAMS']);
        SiteSetting::updateOrCreate(['key' => 'site_tagline'], ['group' => 'general', 'label' => 'Descripción corta', 'value' => 'Operador logístico']);
        SiteSetting::updateOrCreate(['key' => 'phone'], ['group' => 'contact', 'label' => 'Teléfono', 'value' => '+51 990 211 357']);
        SiteSetting::updateOrCreate(['key' => 'email'], ['group' => 'contact', 'label' => 'Correo', 'value' => 'administracion@grouplarams.com']);
        SiteSetting::updateOrCreate(['key' => 'address'], ['group' => 'contact', 'label' => 'Dirección', 'value' => 'Tacna, Perú']);
        SiteSetting::updateOrCreate(['key' => 'schedule'], ['group' => 'contact', 'label' => 'Horario', 'value' => 'Lunes a sábado de 8:00 am a 6:00 pm']);
        if ($logo = $img('settings/YzFVdPpRVYSYutSxiiHv3FlKZHetBH1noWOp6FR7.jpg')) {
            SiteSetting::updateOrCreate(['key' => 'logo'], ['group' => 'general', 'label' => 'Logo principal', 'type' => 'image', 'value' => $logo]);
        }

        Banner::where('page', 'home')->update([
            'title' => 'Transporte de carga pesada sin fronteras',
            'subtitle' => 'Logística y transporte',
            'description' => 'Movemos tu carga dentro del Perú y hacia Chile con unidades preparadas, rutas planificadas y seguimiento en cada etapa.',
            'image_path' => $img('banners/tDmEbwIwqDbtQhXDQOCzh8J0YxA6vZqn8CStKX1q.jpg'),
            'primary_button_text' => 'Explorar servicios',
            'primary_button_url' => '/servicios',
            'secondary_button_text' => 'Contáctanos',
            'secondary_button_url' => '/contacto',
        ]);
        Banner::where('page', 'services')->update(['title' => 'Soluciones para cada tipo de carga', 'description' => 'Transporte internacional, carga general, reparto local y gestión logística y documental.', 'image_path' => $img('banners/c7gnPtzQ2WPBu8jSbzkxvMvtgUBkPlkPmd67htcD.jpg')]);
        Banner::where('page', 'about')->update(['image_path' => $img('banners/2MMxXcpaCiHP2S3kVTbKZh4FZIBmQRvgNmg8y3wl.jpg')]);
        Banner::where('page', 'contact')->update(['description' => 'Estamos listos para atender tu consulta.', 'image_path' => $img('banners/RuhmF9ceaVJchb1PJHwGJZftLUATQwsmmRUH08U2.jpg')]);
        Banner::where('page', 'fleet')->update(['image_path' => $img('banners/itTG3FBzougiMCNq6f5REtF5isLaIUmw40kkxiQO.jpg')]);
        Banner::where('page', 'quote')->update(['image_path' => $img('banners/DbrhaCBG7GWOIclox35IoAKvyKpJKcbJlUeL5UzY.jpg')]);

        PageSection::where('page', 'home')->where('section_key', 'intro')->update(['image_path' => $img('sections/f7A6zg21PBAAuCul6cAS9bRk4zunarlNFcsWxKY5.jpg')]);
        PageSection::where('page', 'home')->where('section_key', 'intro_image_2')->update(['image_path' => $img('sections/0LGgNoUQhRZQntYAx5IxyGAo4XqAIyuYjwH3lb3t.jpg')]);
        PageSection::where('page', 'about')->where('section_key', 'company')->update(['image_path' => $img('sections/VKcaA1327pEHM6YiyNKnIzGKZYpQ4Zp69xrEG2H1.jpg')]);

        ServiceItem::query()->delete();
        $services = [
            ['Transporte internacional de carga', 'globe', 'Gestión y ejecución de operaciones de transporte terrestre internacional entre Perú y Chile.', 'services/ehGIKMdy5BjfEeRX1hH9aIbH8fAyhN5QOQQ92mWP.jpg'],
            ['Transporte de carga general', 'truck', 'Soluciones de transporte mediante unidades de carga general, de acuerdo con los requerimientos operativos de cada servicio.', 'services/kb1teiWQnn3ikVqyn5CKFWrAeDNYwOIvhDznLDhj.jpg'],
            ['Gestión logística y documental', 'document', 'Coordinación, planificación y seguimiento de procesos documentarios y operativos vinculados al transporte internacional.', 'services/z0WQvXdbRYEYnWUekuKNtxbBYF2J8dQ22k7ISG6Q.jpg'],
        ];
        foreach ($services as $i => [$title, $icon, $text, $image]) {
            ServiceItem::create([
                'title' => $title,
                'slug' => \Illuminate\Support\Str::slug($title),
                'short_description' => $text,
                'description' => $text,
                'icon' => $icon,
                'image_path' => $img($image),
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => $i + 1,
            ]);
        }

        FleetUnit::query()->delete();
        $fleet = [
            ['Tracto con semirremolque plataforma', 'Carga pesada', 'Hasta 30 toneladas', 'Ideal para estructuras, maquinaria y carga sobredimensionada.', 'banners/itTG3FBzougiMCNq6f5REtF5isLaIUmw40kkxiQO.jpg', 'crane'],
            ['Semirremolque de carga general', 'Carga general', 'Carga paletizada y consolidada', 'Para insumos industriales y mercadería en general.', 'sections/vOGGYwm0z57OM6ewlCa5SfJomuxUYEzbBJ3LFGBh.jpg', 'truck'],
            ['Montacargas para maniobras', 'Equipos de apoyo', 'Carga y descarga en almacén', 'Soporte en maniobras de carga y descarga.', 'sections/NGCjhmDf1TGuKIjtQFNCLsJvdLfMap2oOGTqNsDG.jpg', 'warehouse'],
            ['Unidad de reparto local', 'Reparto', 'Distribución urbana', 'Entregas ágiles dentro de la ciudad.', null, 'box'],
        ];
        foreach ($fleet as $i => [$name, $type, $capacity, $description, $image, $icon]) {
            FleetUnit::create(compact('name', 'type', 'capacity', 'description', 'icon') + ['image_path' => $image ? $img($image) : null, 'is_active' => true, 'sort_order' => $i + 1]);
        }
    }
}
