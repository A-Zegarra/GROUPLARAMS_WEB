<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Agrega las secciones editables nuevas del rediseño.
 * Solo inserta lo que falta: nunca sobrescribe contenido existente.
 */
return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $sections = [
            ['home', 'intro', 'Brindamos soluciones de transporte de carga pesada', 'Compañía de transporte', "Movemos la carga de tu empresa por carretera, dentro del Perú y hacia Chile, con unidades preparadas para carga pesada, personal capacitado y seguimiento en cada etapa del viaje.\n\nTambién atendemos el reparto y la distribución local, para que tu mercadería llegue a tiempo a su destino final.", 1],
            ['home', 'why_us', '¿Por qué elegir Group Larams?', 'Nuestra diferencia', "Unidades para carga pesada|Equipos preparados para cargas sobredimensionadas, maquinaria e insumos industriales.\nCorredor Perú – Chile|Experiencia en operaciones de transporte terrestre internacional y su documentación.\nSeguimiento constante|Te mantenemos informado del estado de tu carga en cada etapa del viaje.\nAtención personalizada|Un equipo que planifica contigo cada servicio según tus requerimientos.", 2],
            ['home', 'process', 'Así trabajamos', 'Proceso', "Cotiza|Cuéntanos qué necesitas transportar, el origen y el destino.\nPlanificamos|Definimos la unidad, la ruta, los tiempos y la documentación.\nTransportamos|Cargamos y movemos tu mercadería con seguimiento en ruta.\nEntregamos|Tu carga llega a destino y cerramos el servicio contigo.", 3],
            ['home', 'cta', '¿Listo para mover tu carga?', 'Solicita tu cotización', 'Cuéntanos qué necesitas y te responderemos con una propuesta a la medida de tu operación.', 4],
            ['home', 'coverage', 'Cobertura nacional e internacional', 'Rutas', "Operamos en el corredor Perú – Chile y en rutas nacionales, con base en Tacna.\n\nTacna|Arica|Iquique|Antofagasta|Santiago|Moquegua|Arequipa|Lima", 5],
            ['about', 'company', 'Quiénes somos', 'Nuestra empresa', 'Group Larams es un operador logístico con base en Tacna, especializado en transporte de carga pesada nacional e internacional entre Perú y Chile, reparto local y gestión logística y documental.', 1],
        ];

        foreach ($sections as [$page, $key, $title, $subtitle, $content, $order]) {
            $exists = DB::table('page_sections')->where('page', $page)->where('section_key', $key)->exists();

            if (!$exists) {
                DB::table('page_sections')->insert([
                    'page' => $page,
                    'section_key' => $key,
                    'title' => $title,
                    'subtitle' => $subtitle,
                    'content' => $content,
                    'is_active' => true,
                    'sort_order' => $order,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        foreach ([['fleet', 'Nuestra flota', 'Flota', 'Unidades preparadas para carga pesada, carga general y reparto.'], ['quote', 'Solicita tu cotización', 'Cotizador', 'Completa los datos de tu carga y te enviaremos una propuesta.']] as [$page, $title, $subtitle, $description]) {
            if (!DB::table('banners')->where('page', $page)->exists()) {
                DB::table('banners')->insert([
                    'page' => $page,
                    'title' => $title,
                    'subtitle' => $subtitle,
                    'description' => $description,
                    'overlay_opacity' => 60,
                    'is_active' => true,
                    'sort_order' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        //
    }
};
