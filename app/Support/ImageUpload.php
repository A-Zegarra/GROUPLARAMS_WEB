<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Manejo común de la imagen de un registro: subir una nueva, reemplazar o quitar.
 */
class ImageUpload
{
    public static function apply(Request $request, ?Model $model, string $folder, array &$data, string $input = 'image', string $column = 'image_path'): void
    {
        $current = $model?->{$column};

        if ($request->boolean("remove_{$input}") && $current) {
            static::delete($current);
            $data[$column] = null;
            $current = null;
        }

        if ($request->hasFile($input)) {
            if ($current) {
                static::delete($current);
            }

            $data[$column] = $request->file($input)->store($folder, 'public');
        }
    }

    public static function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
