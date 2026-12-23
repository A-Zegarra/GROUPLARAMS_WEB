<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\FleetUnit;
use App\Models\GalleryImage;
use App\Models\PageSection;
use App\Models\ServiceItem;

class PublicSiteController extends Controller
{
    private function banner(string $page): ?Banner
    {
        return Banner::where('page', $page)->where('is_active', true)->orderBy('sort_order')->first();
    }

    private function sections(string $page)
    {
        return PageSection::where('page', $page)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->keyBy('section_key');
    }

    private function fleet(?int $limit = null)
    {
        return FleetUnit::where('is_active', true)
            ->orderBy('sort_order')
            ->when($limit, fn ($q) => $q->limit($limit))
            ->get();
    }

    /**
     * Fotos disponibles en el sitio para la galería y fondos.
     */
    private function gallery()
    {
        $managed = GalleryImage::where('is_active', true)->orderBy('sort_order')->orderByDesc('id')->pluck('image_path');

        if ($managed->isNotEmpty()) {
            return $managed;
        }

        // Si la galería está vacía se usan las fotos del resto del sitio.
        return collect()
            ->merge(ServiceItem::where('is_active', true)->whereNotNull('image_path')->orderBy('sort_order')->pluck('image_path'))
            ->merge(PageSection::where('is_active', true)->whereNotNull('image_path')->orderBy('sort_order')->pluck('image_path'))
            ->merge(Banner::where('is_active', true)->whereNotNull('image_path')->orderBy('sort_order')->pluck('image_path'))
            ->filter()
            ->unique()
            ->values();
    }

    public function home()
    {
        $banner = $this->banner('home');
        $sections = $this->sections('home');
        $services = ServiceItem::where('is_active', true)->orderByDesc('is_featured')->orderBy('sort_order')->get();
        $fleet = $this->fleet(4);
        $gallery = $this->gallery();
        $heroImages = GalleryImage::where('is_active', true)->where('show_in_hero', true)->orderBy('sort_order')->limit(6)->pluck('image_path');

        return view('public.home', compact('banner', 'sections', 'services', 'fleet', 'gallery', 'heroImages'));
    }

    public function about()
    {
        $banner = $this->banner('about');
        $sections = $this->sections('about');
        $gallery = $this->gallery();

        return view('public.about', compact('banner', 'sections', 'gallery'));
    }

    public function services()
    {
        $banner = $this->banner('services');
        $sections = $this->sections('services');
        $services = ServiceItem::where('is_active', true)->orderBy('sort_order')->get();

        return view('public.services', compact('banner', 'sections', 'services'));
    }

    public function service(ServiceItem $service)
    {
        abort_unless($service->is_active, 404);

        $others = ServiceItem::where('is_active', true)->whereKeyNot($service->id)->orderBy('sort_order')->limit(3)->get();

        return view('public.service-show', compact('service', 'others'));
    }

    public function fleetPage()
    {
        $banner = $this->banner('fleet');
        $fleet = $this->fleet();
        $gallery = $this->gallery();

        return view('public.fleet', compact('banner', 'fleet', 'gallery'));
    }

    public function contact()
    {
        $banner = $this->banner('contact');
        $sections = $this->sections('contact');

        return view('public.contact', compact('banner', 'sections'));
    }

    public function quote()
    {
        $banner = $this->banner('quote');

        return view('public.quote', compact('banner'));
    }
}
