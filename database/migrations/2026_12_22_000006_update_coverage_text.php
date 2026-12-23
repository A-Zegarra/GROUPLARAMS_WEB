<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Actualiza el texto de cobertura al nuevo mapa (todo Perú, todo Chile y conexiones
 * a Bolivia y Argentina), solo si nadie lo había editado todavía.
 */
return new class extends Migration
{
    public function up(): void
    {
        $original = "Operamos en el corredor Perú – Chile y en rutas nacionales, con base en Tacna.\n\nTacna|Arica|Iquique|Antofagasta|Santiago|Moquegua|Arequipa|Lima";

        DB::table('page_sections')
            ->where('page', 'home')
            ->where('section_key', 'coverage')
            ->where('content', $original)
            ->update([
                'title' => 'Cobertura en todo Perú y Chile',
                'content' => "Recorremos el Perú de norte a sur por la Panamericana y todo Chile por la Ruta 5, desde nuestra base en Tacna.\n\nAdemás conectamos tu carga con Bolivia y Argentina a través de los principales pasos de frontera.\n\nPerú|Chile|Bolivia|Argentina",
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        //
    }
};
