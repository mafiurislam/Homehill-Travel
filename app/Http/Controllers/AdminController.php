<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\GalleryImage;
use App\Models\Inquiry;
use App\Models\Testimonial;
use App\Models\TourPackage;
use App\Services\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'inquiries' => Inquiry::count(),
            'new_inquiries' => Inquiry::where('status', 'new')->count(),
            'packages' => TourPackage::count(),
            'categories' => Category::count(),
            'testimonials' => Testimonial::count(),
            'gallery' => GalleryImage::count(),
        ];

        $recentInquiries = Inquiry::latest()->take(8)->get();
        $recentPackages = TourPackage::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries', 'recentPackages'));
    }

    // Inquiries Management
    public function inquiries(Request $request): View
    {
        $type = $request->query('type');
        $status = $request->query('status');

        $query = Inquiry::latest();

        if ($type) {
            $query->where('type', $type);
        }
        if ($status) {
            $query->where('status', $status);
        }

        $inquiries = $query->paginate(20)->withQueryString();

        return view('admin.inquiries.index', compact('inquiries', 'type', 'status'));
    }

    public function updateInquiryStatus(Request $request, int $id): RedirectResponse
    {
        $inquiry = Inquiry::findOrFail($id);
        $request->validate(['status' => ['required', 'in:new,contacted,completed']]);
        $inquiry->update(['status' => $request->status]);

        return back()->with('success', 'Inquiry status updated successfully.');
    }

    public function deleteInquiry(int $id): RedirectResponse
    {
        $inquiry = Inquiry::findOrFail($id);
        $inquiry->delete();

        return back()->with('success', 'Inquiry deleted successfully.');
    }

    // Packages CRUD
    public function packages(Request $request): View
    {
        $search = $request->query('search');
        $category = $request->query('category');

        $query = TourPackage::latest();

        if ($search) {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('destination', 'like', "%{$search}%");
            });
        }
        if ($category) {
            $query->where('category_slug', $category);
        }

        $packages = $query->paginate(20)->withQueryString();
        $categories = Category::orderBy('order')->get();

        return view('admin.packages.index', compact('packages', 'categories', 'search', 'category'));
    }

    public function createPackage(): View
    {
        $categories = Category::orderBy('order')->get();

        return view('admin.packages.create', compact('categories'));
    }

    public function storePackage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_slug' => ['required', 'string'],
            'destination' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'original_price' => ['nullable', 'numeric', 'min:0'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'gallery_files.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'type' => ['required', 'string', 'in:regular,group,corporate,excursion'],
            'highlights_text' => ['nullable', 'string'],
            'inclusions_text' => ['nullable', 'string'],
            'exclusions_text' => ['nullable', 'string'],
        ]);

        $slug = Str::slug($validated['name']);
        if (TourPackage::where('slug', $slug)->exists()) {
            $slug .= '-'.time();
        }

        $highlights = $this->parseLines($validated['highlights_text'] ?? null);
        $inclusions = $this->parseLines($validated['inclusions_text'] ?? null);
        $exclusions = $this->parseLines($validated['exclusions_text'] ?? null);

        if ($inclusions === []) {
            $inclusions = [
                'Hotel accommodation with breakfast',
                'All transfers & sightseeing by private cab',
                'Toll taxes, parking and driver allowances',
                '24/7 on-trip assistance from team',
            ];
        }
        if ($exclusions === []) {
            $exclusions = [
                'Airfare / train fare',
                'Personal expenses and entry fees',
                'Optional activities and adventure sports',
            ];
        }

        $image = 'images/darjeeling.jpg';
        if ($request->hasFile('image_file')) {
            $image = SiteContent::uploadImage($request->file('image_file'), 'pkg');
        }

        $gallery = [];
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $file) {
                if ($file && $file->isValid()) {
                    $gallery[] = SiteContent::uploadImage($file, 'pkg_gal');
                }
            }
        }

        TourPackage::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'category_slug' => $validated['category_slug'],
            'destination' => $validated['destination'],
            'duration' => $validated['duration'],
            'price' => $validated['price'],
            'original_price' => $validated['original_price'] ?? null,
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => $image,
            'gallery' => $gallery,
            'type' => $validated['type'],
            'featured' => $request->boolean('featured'),
            'popular' => $request->boolean('popular'),
            'highlights' => $highlights,
            'inclusions' => $inclusions,
            'exclusions' => $exclusions,
        ]);

        return redirect()->route('admin.packages.index')->with('success', 'Tour package created successfully!');
    }

    public function editPackage(int $id): View
    {
        $package = TourPackage::findOrFail($id);
        $categories = Category::orderBy('order')->get();

        return view('admin.packages.edit', compact('package', 'categories'));
    }

    public function updatePackage(Request $request, int $id): RedirectResponse
    {
        $package = TourPackage::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_slug' => ['required', 'string'],
            'destination' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'original_price' => ['nullable', 'numeric', 'min:0'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'gallery_files.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'type' => ['required', 'string', 'in:regular,group,corporate,excursion'],
            'highlights_text' => ['nullable', 'string'],
            'inclusions_text' => ['nullable', 'string'],
            'exclusions_text' => ['nullable', 'string'],
        ]);

        $image = $package->image;
        if ($request->hasFile('image_file')) {
            $image = SiteContent::uploadImage($request->file('image_file'), 'pkg');
        }

        $gallery = is_array($package->gallery) ? $package->gallery : [];
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $file) {
                if ($file && $file->isValid()) {
                    $gallery[] = SiteContent::uploadImage($file, 'pkg_gal');
                }
            }
        }

        $package->update([
            'name' => $validated['name'],
            'category_slug' => $validated['category_slug'],
            'destination' => $validated['destination'],
            'duration' => $validated['duration'],
            'price' => $validated['price'],
            'original_price' => $validated['original_price'] ?? null,
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => $image,
            'gallery' => array_values($gallery),
            'type' => $validated['type'],
            'featured' => $request->boolean('featured'),
            'popular' => $request->boolean('popular'),
            'highlights' => $this->parseLines($validated['highlights_text'] ?? null),
            'inclusions' => $this->parseLines($validated['inclusions_text'] ?? null),
            'exclusions' => $this->parseLines($validated['exclusions_text'] ?? null),
        ]);

        return redirect()->route('admin.packages.index')->with('success', 'Tour package updated successfully!');
    }

    public function deletePackageGalleryImage(int $id, int $index): RedirectResponse
    {
        $package = TourPackage::findOrFail($id);
        $gallery = is_array($package->gallery) ? $package->gallery : [];

        if (isset($gallery[$index])) {
            array_splice($gallery, $index, 1);
            $package->update(['gallery' => array_values($gallery)]);
        }

        return back()->with('success', 'Package gallery photo removed.');
    }

    public function deletePackage(int $id): RedirectResponse
    {
        $package = TourPackage::findOrFail($id);
        $package->delete();

        return back()->with('success', 'Package deleted successfully.');
    }

    // Categories CRUD (with Direct Image Upload & Edit!)
    public function categories(): View
    {
        $categories = Category::withCount('packages')->orderBy('order')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'short' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'order' => ['nullable', 'integer'],
        ]);

        $slug = ! empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        if (Category::where('slug', $slug)->exists()) {
            $slug .= '-'.time();
        }

        $imagePath = 'images/darjeeling.jpg';
        if ($request->hasFile('image_file')) {
            $imagePath = SiteContent::uploadImage($request->file('image_file'), 'cat');
        }

        Category::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'short' => $validated['short'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'order' => $validated['order'] ?? 0,
        ]);

        return back()->with('success', 'Category created successfully!');
    }

    public function updateCategory(Request $request, int $id): RedirectResponse
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'short' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'order' => ['nullable', 'integer'],
        ]);

        $imagePath = $category->image;
        if ($request->hasFile('image_file')) {
            $imagePath = SiteContent::uploadImage($request->file('image_file'), 'cat');
        }

        $newSlug = ! empty($validated['slug']) ? Str::slug($validated['slug']) : $category->slug;
        if ($newSlug !== $category->slug && Category::where('slug', $newSlug)->where('id', '!=', $category->id)->exists()) {
            $newSlug .= '-'.time();
        }

        $oldSlug = $category->slug;
        $category->update([
            'title' => $validated['title'],
            'slug' => $newSlug,
            'short' => $validated['short'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'order' => $validated['order'] ?? $category->order,
        ]);

        if ($oldSlug !== $newSlug) {
            TourPackage::where('category_slug', $oldSlug)->update(['category_slug' => $newSlug]);
        }

        return back()->with('success', 'Category updated successfully!');
    }

    public function deleteCategory(int $id): RedirectResponse
    {
        $cat = Category::findOrFail($id);
        $cat->delete();

        return back()->with('success', 'Category deleted successfully.');
    }

    // Testimonials CRUD (with Direct Photo Upload & Edit!)
    public function testimonials(): View
    {
        $testimonials = Testimonial::latest()->paginate(20);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function storeTestimonial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'destination' => ['nullable', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['required', 'string'],
            'photo_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ]);

        $photo = null;
        if ($request->hasFile('photo_file')) {
            $photo = SiteContent::uploadImage($request->file('photo_file'), 'review');
        }

        Testimonial::create([
            'customer_name' => $validated['customer_name'],
            'destination' => $validated['destination'] ?? null,
            'rating' => $validated['rating'],
            'review' => $validated['review'],
            'photo' => $photo,
        ]);

        return back()->with('success', 'Testimonial added successfully!');
    }

    public function updateTestimonial(Request $request, int $id): RedirectResponse
    {
        $testimonial = Testimonial::findOrFail($id);

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'destination' => ['nullable', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['required', 'string'],
            'photo_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ]);

        $photo = $testimonial->photo;
        if ($request->hasFile('photo_file')) {
            $photo = SiteContent::uploadImage($request->file('photo_file'), 'review');
        }

        $testimonial->update([
            'customer_name' => $validated['customer_name'],
            'destination' => $validated['destination'] ?? null,
            'rating' => $validated['rating'],
            'review' => $validated['review'],
            'photo' => $photo,
        ]);

        return back()->with('success', 'Testimonial updated successfully!');
    }

    public function deleteTestimonial(int $id): RedirectResponse
    {
        Testimonial::findOrFail($id)->delete();

        return back()->with('success', 'Testimonial deleted successfully.');
    }

    // Gallery CRUD (Direct Image Upload ONLY + Edit!)
    public function gallery(): View
    {
        $images = GalleryImage::latest()->paginate(24);

        return view('admin.gallery.index', compact('images'));
    }

    public function storeGallery(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'image_file' => ['required', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ]);

        $imagePath = SiteContent::uploadImage($request->file('image_file'), 'gallery');

        GalleryImage::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'image' => $imagePath,
            'order' => 0,
        ]);

        return back()->with('success', 'Gallery photo uploaded successfully!');
    }

    public function updateGallery(Request $request, int $id): RedirectResponse
    {
        $image = GalleryImage::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ]);

        $imagePath = $image->image;
        if ($request->hasFile('image_file')) {
            $imagePath = SiteContent::uploadImage($request->file('image_file'), 'gallery');
        }

        $image->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'image' => $imagePath,
        ]);

        return back()->with('success', 'Gallery photo updated successfully!');
    }

    public function deleteGallery(int $id): RedirectResponse
    {
        GalleryImage::findOrFail($id)->delete();

        return back()->with('success', 'Gallery photo deleted successfully.');
    }

    /**
     * Split newline-separated input into a clean array of strings.
     *
     * @return array<int, string>
     */
    private function parseLines(?string $text): array
    {
        if ($text === null || trim($text) === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\R/', $text) ?: [])));
    }
}
