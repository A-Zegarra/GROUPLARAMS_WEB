<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\GalleryImage;
use App\Models\PageSection;
use App\Models\ServiceItem;
use App\Support\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryImageController extends Controller
{
    public function index()
    {
        $images = GalleryImage::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.gallery.index', compact('images'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'images' => ['required', 'array', 'max:20'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'images.required' => 'Selecciona al menos una imagen.',
            'images.max' => 'Puedes subir hasta 20 imágenes a la vez.',
        ], ['images.*' => 'imagen']);

        $order = (int) GalleryImage::max('sort_order');

        foreach ($request->file('images') as $file) {
            GalleryImage::create([
                'image_path' => $file->store('gallery', 'public'),
                'sort_order' => ++$order,
                'is_active' => true,
            ]);
        }

        return redirect()->route('admin.gallery.index')->with('success', count($request->file('images')) . ' imagen(es) agregada(s) a la galería.');
    }

    public function update(Request $request, GalleryImage $gallery)
    {
        $validated = $request->validate([
            'caption' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $gallery->update([
            'caption' => $validated['caption'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $gallery->sort_order,
            'show_in_hero' => $request->boolean('show_in_hero'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Imagen actualizada.');
    }

    public function destroy(GalleryImage $gallery)
    {
        ImageUpload::delete($gallery->image_path);
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Imagen eliminada.');
    }

    /**
     * Copia a la galería las fotos que ya usan servicios, secciones y portadas.
     * Se copian los archivos, así borrar de la galería no afecta a esos contenidos.
     */
    public function import()
    {
        $disk = Storage::disk('public');
        // Huellas de las fotos que ya están en la galería, para no duplicarlas.
        $existing = GalleryImage::pluck('image_path')
            ->filter(fn ($p) => $disk->exists($p))
            ->map(fn ($p) => md5($disk->get($p)))
            ->all();
        $paths = collect()
            ->merge(Banner::whereNotNull('image_path')->pluck('image_path'))
            ->merge(PageSection::whereNotNull('image_path')->pluck('image_path'))
            ->merge(ServiceItem::whereNotNull('image_path')->pluck('image_path'))
            ->filter()
            ->unique();

        $order = (int) GalleryImage::max('sort_order');
        $count = 0;

        foreach ($paths as $path) {
            if (!$disk->exists($path)) {
                continue;
            }

            $hash = md5($disk->get($path));

            if (in_array($hash, $existing, true)) {
                continue;
            }

            $existing[] = $hash;

            $copy = 'gallery/' . Str::random(24) . '.' . pathinfo($path, PATHINFO_EXTENSION);
            $disk->copy($path, $copy);

            GalleryImage::create(['image_path' => $copy, 'caption' => null, 'sort_order' => ++$order, 'is_active' => true]);
            $count++;
        }

        return redirect()->route('admin.gallery.index')->with('success', $count ? "Se importaron {$count} fotos del sitio." : 'No había fotos nuevas para importar.');
    }
}
