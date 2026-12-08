<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\GalleryImage;
use App\Models\Testimonial;
use App\Models\TourPackage;
use App\Services\SiteContent;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $site = SiteContent::all();

        $categories = Category::whereNotIn('slug', ['group-tour', 'customised-tour', 'corporate-tour', 'excursion'])
            ->orderBy('order')
            ->get();

        $priorityNames = [
            'Spiti Valley',
            'Magical Kashmir',
            'Kinnaur Kalpa',
            'Hidden Gem of Kashmir',
            'Kashmir & Vaishno Devi',
            'Kashmir & Amritsar',
        ];
        $featuredPackages = TourPackage::where('featured', true)
            ->orderByDesc('updated_at')
            ->take(6)
            ->get();

        if ($featuredPackages->count() < 6) {
            $priorityPackages = TourPackage::whereIn('name', $priorityNames)
                ->whereNotIn('id', $featuredPackages->pluck('id'))
                ->get()
                ->sortBy(static fn ($pkg) => array_search($pkg->name, $priorityNames, true))
                ->values();
            $featuredPackages = $featuredPackages->merge($priorityPackages)->take(6);
        }

        if ($featuredPackages->count() < 6) {
            $fallback = TourPackage::whereNotIn('id', $featuredPackages->pluck('id'))
                ->latest()
                ->take(6 - $featuredPackages->count())
                ->get();
            $featuredPackages = $featuredPackages->merge($fallback);
        }

        $testimonials = Testimonial::all();
        $galleryImages = GalleryImage::orderBy('order')->get();
        $heroSlides = array_map(
            static fn (string $path): string => str_starts_with($path, 'http') ? $path : asset($path),
            SiteContent::heroSlides()
        );

        $travelStyles = [];
        $icons = ['users', 'sliders', 'briefcase', 'compass'];
        for ($i = 1; $i <= 4; $i++) {
            $imgPath = (string) ($site["home_style_{$i}_image"] ?? 'images/groupTour.jpg');
            $highlightsRaw = (string) ($site["home_style_{$i}_highlights"] ?? '');
            $highlights = array_values(array_filter(array_map('trim', preg_split('/\R/', $highlightsRaw) ?: [])));
            $slug = (string) ($site["home_style_{$i}_slug"] ?? 'group-tour');

            $travelStyles[] = [
                'title' => $site["home_style_{$i}_title"] ?? '',
                'description' => $site["home_style_{$i}_desc"] ?? '',
                'image' => str_starts_with($imgPath, 'http') ? $imgPath : asset($imgPath),
                'url' => route('packages.category', $slug),
                'icon' => $icons[$i - 1],
                'badge' => $site["home_style_{$i}_badge"] ?? '',
                'highlights' => $highlights,
            ];
        }

        $steps = [
            ['step' => '01', 'title' => $site['home_step_1_title'], 'desc' => $site['home_step_1_desc']],
            ['step' => '02', 'title' => $site['home_step_2_title'], 'desc' => $site['home_step_2_desc']],
            ['step' => '03', 'title' => $site['home_step_3_title'], 'desc' => $site['home_step_3_desc']],
            ['step' => '04', 'title' => $site['home_step_4_title'], 'desc' => $site['home_step_4_desc']],
        ];

        return view('pages.home', compact(
            'categories',
            'featuredPackages',
            'testimonials',
            'galleryImages',
            'heroSlides',
            'travelStyles',
            'steps'
        ));
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function services(): View
    {
        $site = SiteContent::all();
        $categories = Category::orderBy('order')->get();

        $servicesList = [
            [
                'title' => $site['services_item_1_title'],
                'desc' => $site['services_item_1_desc'],
                'url' => route('group-tours'),
                'icon' => 'users',
            ],
            [
                'title' => $site['services_item_2_title'],
                'desc' => $site['services_item_2_desc'],
                'url' => route('packages.index'),
                'icon' => 'sliders',
            ],
            [
                'title' => $site['services_item_3_title'],
                'desc' => $site['services_item_3_desc'],
                'url' => route('corporate-tours'),
                'icon' => 'briefcase',
            ],
            [
                'title' => $site['services_item_4_title'],
                'desc' => $site['services_item_4_desc'],
                'url' => route('excursions'),
                'icon' => 'compass',
            ],
            [
                'title' => $site['services_item_5_title'],
                'desc' => $site['services_item_5_desc'],
                'url' => route('contact'),
                'icon' => 'hotel',
            ],
            [
                'title' => $site['services_item_6_title'],
                'desc' => $site['services_item_6_desc'],
                'url' => route('contact'),
                'icon' => 'car',
            ],
        ];

        return view('pages.services', compact('categories', 'servicesList'));
    }

    public function groupTours(): View
    {
        $packages = TourPackage::where('type', 'group')
            ->orWhere('featured', true)
            ->take(9)
            ->get();

        return view('pages.group-tours', compact('packages'));
    }

    public function corporateTours(): View
    {
        $packages = TourPackage::where('type', 'corporate')
            ->orWhere('popular', true)
            ->take(6)
            ->get();

        return view('pages.corporate-tours', compact('packages'));
    }

    public function excursions(): View
    {
        $packages = TourPackage::where('type', 'excursion')
            ->orWhere('duration', 'like', '%1D%')
            ->orWhere('duration', 'like', '%2D%')
            ->take(6)
            ->get();

        if ($packages->isEmpty()) {
            $packages = TourPackage::take(6)->get();
        }

        return view('pages.excursions', compact('packages'));
    }

    public function gallery(Request $request): View
    {
        $category = $request->query('category', 'all');

        $query = GalleryImage::orderBy('order');
        if ($category !== 'all') {
            $query->where('category', $category);
        }
        $images = $query->get();

        $categories = [
            ['key' => 'all', 'label' => 'All'],
            ['key' => 'destinations', 'label' => 'Destinations'],
            ['key' => 'hotels', 'label' => 'Hotels'],
            ['key' => 'group_tours', 'label' => 'Group Tours'],
            ['key' => 'transport', 'label' => 'Transport'],
            ['key' => 'nature', 'label' => 'Nature'],
        ];

        return view('pages.gallery', compact('images', 'categories', 'category'));
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function terms(): View
    {
        $sections = SiteContent::parseLegalSections((string) SiteContent::get('terms_content', ''));

        return view('pages.terms', compact('sections'));
    }

    public function privacy(): View
    {
        $sections = SiteContent::parseLegalSections((string) SiteContent::get('privacy_content', ''));

        return view('pages.privacy', compact('sections'));
    }
}
