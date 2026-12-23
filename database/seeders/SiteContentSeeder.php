<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\PageSection;
use App\Models\ServiceItem;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['group' => 'general', 'key' => 'site_name', 'label' => 'Nombre del sitio', 'value' => 'WEB LARAMS', 'type' => 'text', 'sort_order' => 1],
            ['group' => 'general', 'key' => 'site_tagline', 'label' => 'Eslogan', 'value' => 'Logística y transporte', 'type' => 'text', 'sort_order' => 2],
            ['group' => 'contact', 'key' => 'phone', 'label' => 'Teléfono', 'value' => '+51 999 999 999', 'type' => 'text', 'sort_order' => 1],
            ['group' => 'contact', 'key' => 'email', 'label' => 'Correo', 'value' => 'correo@weblarams.com', 'type' => 'email', 'sort_order' => 2],
            ['group' => 'contact', 'key' => 'address', 'label' => 'Dirección', 'value' => 'Ciudad Nueva, Tacna', 'type' => 'text', 'sort_order' => 3],
            ['group' => 'contact', 'key' => 'schedule', 'label' => 'Horario', 'value' => 'Lunes a sábado de 8:00 am a 5:00 pm', 'type' => 'text', 'sort_order' => 4],
            ['group' => 'branding', 'key' => 'logo', 'label' => 'Logo del sitio', 'value' => null, 'type' => 'image', 'sort_order' => 1],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        $banners = [
            [
                'page' => 'home',
                'title' => 'Soluciones logísticas para empresas',
                'subtitle' => 'Logística y transporte',
                'description' => 'Gestión de transporte, distribución y operación logística con una estructura profesional, moderna y lista para crecer contigo.',
                'image_path' => null,
                'primary_button_text' => 'Explorar servicios',
                'primary_button_url' => '/servicios',
                'secondary_button_text' => 'Contáctanos',
                'secondary_button_url' => '/contacto',
                'overlay_opacity' => 50,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'page' => 'about',
                'title' => 'Nuestra empresa',
                'subtitle' => 'Conócenos',
                'description' => 'Experiencia, compromiso y organización para ofrecer servicios logísticos confiables.',
                'image_path' => null,
                'primary_button_text' => null,
                'primary_button_url' => null,
                'secondary_button_text' => null,
                'secondary_button_url' => null,
                'overlay_opacity' => 50,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'page' => 'services',
                'title' => 'Detalles del servicio',
                'subtitle' => 'Servicios',
                'description' => 'Presentación clara de tus líneas de servicio.',
                'image_path' => null,
                'primary_button_text' => null,
                'primary_button_url' => null,
                'secondary_button_text' => null,
                'secondary_button_url' => null,
                'overlay_opacity' => 50,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'page' => 'contact',
                'title' => 'Ponte en contacto con nosotros',
                'subtitle' => 'Contacto',
                'description' => 'Formulario de contacto listo para conectarse a base de datos y correo SMTP.',
                'image_path' => null,
                'primary_button_text' => null,
                'primary_button_url' => null,
                'secondary_button_text' => null,
                'secondary_button_url' => null,
                'overlay_opacity' => 50,
                'is_active' => true,
                'sort_order' => 1,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::updateOrCreate(
                ['page' => $banner['page'], 'sort_order' => $banner['sort_order']],
                $banner
            );
        }

        $sections = [
            [
                'page' => 'home',
                'section_key' => 'intro_image_2',
                'title' => 'Imagen secundaria de inicio',
                'subtitle' => null,
                'content' => null,
                'image_path' => null,
                'extra_json' => null,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'page' => 'services',
                'section_key' => 'main_image',
                'title' => 'Imagen principal de servicios',
                'subtitle' => null,
                'content' => null,
                'image_path' => null,
                'extra_json' => null,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'page' => 'about',
                'section_key' => 'company',
                'title' => 'Quiénes somos',
                'subtitle' => null,
                'content' => 'Aquí irá el texto institucional de tu empresa. Luego se editará desde el panel.',
                'image_path' => null,
                'extra_json' => null,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'page' => 'contact',
                'section_key' => 'intro',
                'title' => 'No dudes en escribirnos',
                'subtitle' => '¿Necesitas ayuda?',
                'content' => 'Esta sección quedará conectada más adelante al sistema de mensajes y al correo corporativo.',
                'image_path' => null,
                'extra_json' => null,
                'is_active' => true,
                'sort_order' => 1,
            ],
        ];

        foreach ($sections as $section) {
            PageSection::updateOrCreate(
                ['page' => $section['page'], 'section_key' => $section['section_key']],
                $section
            );
        }

        $services = [
            [
                'title' => 'Transporte aéreo',
                'slug' => 'transporte-aereo',
                'short_description' => 'Servicio enfocado en rapidez, trazabilidad y seguridad.',
                'description' => 'Servicio enfocado en rapidez, trazabilidad y seguridad para operaciones que requieren tiempos ajustados.',
                'icon' => null,
                'image_path' => null,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Transporte marítimo',
                'slug' => 'transporte-maritimo',
                'short_description' => 'Solución para cargas de mayor volumen.',
                'description' => 'Solución para cargas de mayor volumen con planificación y coordinación logística.',
                'icon' => null,
                'image_path' => null,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Transporte terrestre',
                'slug' => 'transporte-terrestre',
                'short_description' => 'Distribución nacional y local.',
                'description' => 'Distribución nacional y local con enfoque operativo y cumplimiento de plazos.',
                'icon' => null,
                'image_path' => null,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($services as $service) {
            ServiceItem::updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }
    }
}
