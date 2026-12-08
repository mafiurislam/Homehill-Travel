<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\GalleryImage;
use App\Models\Testimonial;
use App\Models\TourPackage;
use App\Models\User;
use App\Services\SiteContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardCmsTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int, string> */
    private array $uploadedTestFiles = [];

    protected function setUp(): void
    {
        parent::setUp();
        Cache::forget(SiteContent::CACHE_KEY);
    }

    protected function tearDown(): void
    {
        foreach ($this->uploadedTestFiles as $relativePath) {
            $full = public_path($relativePath);
            if (is_file($full)) {
                @unlink($full);
            }
        }
        parent::tearDown();
    }

    private function createAdminUser(): User
    {
        return User::create([
            'name' => 'Hills Home Admin',
            'username' => 'admin12345',
            'email' => 'admin@hillshome.com',
            'password' => Hash::make('admin123'),
        ]);
    }

    private function fakePng(string $name = 'sample.png'): UploadedFile
    {
        $pngBinary = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='
        );

        return UploadedFile::fake()->createWithContent($name, $pngBinary);
    }

    public function test_admin_can_login_with_admin12345_username_and_admin123_password(): void
    {
        $admin = $this->createAdminUser();

        $response = $this->post(route('login.post'), [
            'username' => 'admin12345',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_login_rejects_wrong_password(): void
    {
        $this->createAdminUser();

        $response = $this->post(route('login.post'), [
            'username' => 'admin12345',
            'password' => 'wrongpass',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_all_admin_pages_and_crud_screens_render_successfully(): void
    {
        $admin = $this->createAdminUser();

        $routes = [
            'admin.dashboard',
            'admin.pages.global',
            'admin.pages.home',
            'admin.pages.about',
            'admin.pages.services',
            'admin.pages.packages-page',
            'admin.pages.gallery-page',
            'admin.pages.contact',
            'admin.pages.specialty-tours',
            'admin.pages.legal',
            'admin.account',
            'admin.inquiries',
            'admin.packages.index',
            'admin.packages.create',
            'admin.categories.index',
            'admin.gallery.index',
            'admin.testimonials.index',
        ];

        foreach ($routes as $routeName) {
            $this->actingAs($admin)
                ->get(route($routeName))
                ->assertOk();
        }
    }

    public function test_global_settings_and_direct_logo_upload_reflect_on_public_website(): void
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->post(route('admin.pages.global.update'), [
            'site_name' => 'Himalayan Bliss Tours',
            'site_tagline' => 'Custom Journeys',
            'phone' => '9876543210',
            'whatsapp' => '919876543210',
            'whatsapp_display' => '9876543210',
            'email' => 'hello@himalayanbliss.test',
            'site_logo_file' => $this->fakePng('brand-logo.png'),
        ]);

        $response->assertRedirect();
        $logoPath = (string) SiteContent::get('site_logo');
        $this->assertStringStartsWith('images/uploads/', $logoPath);
        $this->assertFileExists(public_path($logoPath));
        $this->uploadedTestFiles[] = $logoPath;

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('9876543210')
            ->assertSee('hello@himalayanbliss.test')
            ->assertSee($logoPath);
    }

    public function test_home_page_sections_and_banner_upload_update_live(): void
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->post(route('admin.pages.home.update'), [
            'home_hero_badge' => 'Top Rated Agency',
            'home_hero_title_line1' => 'Discover Majestic Peaks,',
            'home_hero_title_highlight' => 'Live Every Moment',
            'home_hero_title_line2' => 'With Us',
            'new_hero_slides' => [$this->fakePng('banner-slide.png')],
        ]);

        $response->assertRedirect();
        $slides = SiteContent::heroSlides();
        $lastSlide = end($slides);
        $this->assertIsString($lastSlide);
        $this->assertStringStartsWith('images/uploads/', $lastSlide);
        $this->uploadedTestFiles[] = $lastSlide;

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Discover Majestic Peaks,')
            ->assertSee('Live Every Moment');
    }

    public function test_category_crud_with_direct_image_upload(): void
    {
        $admin = $this->createAdminUser();

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'title' => 'Ladakh Peaks',
            'short' => 'High mountain passes',
            'order' => 1,
            'image_file' => $this->fakePng('ladakh.png'),
        ])->assertRedirect();

        $cat = Category::where('title', 'Ladakh Peaks')->firstOrFail();
        $this->assertStringStartsWith('images/uploads/', $cat->image);
        $this->uploadedTestFiles[] = $cat->image;

        $this->actingAs($admin)->put(route('admin.categories.update', $cat->id), [
            'title' => 'Leh Ladakh Explorer',
            'short' => 'Updated tagline',
            'order' => 2,
            'image_file' => $this->fakePng('ladakh-new.png'),
        ])->assertRedirect();

        $cat->refresh();
        $this->assertSame('Leh Ladakh Explorer', $cat->title);
        $this->uploadedTestFiles[] = $cat->image;

        $this->actingAs($admin)->delete(route('admin.categories.delete', $cat->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);
    }

    public function test_package_gallery_and_testimonial_crud_with_direct_uploads(): void
    {
        $admin = $this->createAdminUser();

        Category::create(['slug' => 'kashmir', 'title' => 'Kashmir', 'order' => 1]);

        $this->actingAs($admin)->post(route('admin.packages.store'), [
            'name' => 'Royal Kashmir Retreat',
            'category_slug' => 'kashmir',
            'destination' => 'Srinagar & Gulmarg',
            'duration' => '5N / 6D',
            'price' => 24000,
            'type' => 'regular',
            'featured' => '1',
            'highlights_text' => "Dal Lake Shikara\nGulmarg Gondola",
            'image_file' => $this->fakePng('kashmir-cover.png'),
        ])->assertRedirect(route('admin.packages.index'));

        $pkg = TourPackage::where('name', 'Royal Kashmir Retreat')->firstOrFail();
        $this->assertStringStartsWith('images/uploads/', $pkg->image);
        $this->uploadedTestFiles[] = $pkg->image;

        $this->actingAs($admin)->post(route('admin.gallery.store'), [
            'title' => 'Dal Lake Sunset',
            'category' => 'destinations',
            'image_file' => $this->fakePng('dal-lake.png'),
        ])->assertRedirect();

        $gallery = GalleryImage::where('title', 'Dal Lake Sunset')->firstOrFail();
        $this->assertStringStartsWith('images/uploads/', $gallery->image);
        $this->uploadedTestFiles[] = $gallery->image;

        $this->actingAs($admin)->post(route('admin.testimonials.store'), [
            'customer_name' => 'Amit Roy',
            'destination' => 'Kashmir',
            'rating' => 5,
            'review' => 'Unforgettable trip!',
            'photo_file' => $this->fakePng('amit.png'),
        ])->assertRedirect();

        $review = Testimonial::where('customer_name', 'Amit Roy')->firstOrFail();
        $this->assertStringStartsWith('images/uploads/', (string) $review->photo);
        $this->uploadedTestFiles[] = (string) $review->photo;
    }
}
