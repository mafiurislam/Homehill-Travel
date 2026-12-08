<?php

namespace App\Http\Controllers;

use App\Services\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminPageController extends Controller
{
    public function global(): View
    {
        return view('admin.pages.global');
    }

    public function updateGlobal(Request $request): RedirectResponse
    {
        $request->validate([
            'site_logo_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif,svg', 'max:5120'],
            'footer_logo_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif,svg', 'max:5120'],
            'site_name' => ['required', 'string', 'max:150'],
            'site_tagline' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'whatsapp' => ['required', 'string', 'max:40'],
            'whatsapp_display' => ['nullable', 'string', 'max:40'],
            'whatsapp_default_msg' => ['nullable', 'string', 'max:300'],
            'email' => ['required', 'email', 'max:150'],
            'location_text' => ['nullable', 'string', 'max:255'],
            'header_cta_text' => ['nullable', 'string', 'max:60'],
        ]);

        $textKeys = [
            'site_name', 'site_tagline', 'phone', 'whatsapp', 'whatsapp_display',
            'whatsapp_default_msg', 'email', 'location_text', 'header_cta_text',
            'nav_home', 'nav_about', 'nav_packages', 'nav_services', 'nav_gallery', 'nav_contact',
            'footer_description', 'footer_copyright',
            'social_facebook', 'social_instagram', 'social_youtube', 'social_telegram',
        ];

        $data = [];
        foreach ($textKeys as $key) {
            if ($request->has($key)) {
                $data[$key] = (string) $request->input($key, '');
            }
        }
        $data['show_floating_buttons'] = $request->boolean('show_floating_buttons') ? '1' : '0';

        if ($request->hasFile('site_logo_file')) {
            $data['site_logo'] = SiteContent::uploadImage($request->file('site_logo_file'), 'logo');
        }
        if ($request->hasFile('footer_logo_file')) {
            $data['footer_logo'] = SiteContent::uploadImage($request->file('footer_logo_file'), 'footer_logo');
        }

        SiteContent::setMany($data, 'global');

        return back()->with('success', 'Header, Logo, Contact & Footer settings updated live!');
    }

    public function home(): View
    {
        $heroSlides = SiteContent::heroSlides();

        return view('admin.pages.home', compact('heroSlides'));
    }

    public function updateHome(Request $request): RedirectResponse
    {
        $request->validate([
            'new_hero_slides.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'home_style_1_image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'home_style_2_image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'home_style_3_image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'home_style_4_image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ]);

        $textKeys = [
            'home_hero_badge', 'home_hero_title_line1', 'home_hero_title_highlight',
            'home_hero_title_line2', 'home_hero_subtitle', 'home_hero_cta_text', 'home_hero_whatsapp_text',
            'home_stat1_num', 'home_stat1_suffix', 'home_stat1_label',
            'home_stat2_num', 'home_stat2_suffix', 'home_stat2_label',
            'home_stat3_num', 'home_stat3_suffix', 'home_stat3_label',
            'home_stat4_num', 'home_stat4_suffix', 'home_stat4_label',
            'home_categories_eyebrow', 'home_categories_title', 'home_categories_subtitle',
            'home_styles_eyebrow', 'home_styles_title', 'home_styles_subtitle',
            'home_style_1_title', 'home_style_1_badge', 'home_style_1_desc', 'home_style_1_highlights', 'home_style_1_slug',
            'home_style_2_title', 'home_style_2_badge', 'home_style_2_desc', 'home_style_2_highlights', 'home_style_2_slug',
            'home_style_3_title', 'home_style_3_badge', 'home_style_3_desc', 'home_style_3_highlights', 'home_style_3_slug',
            'home_style_4_title', 'home_style_4_badge', 'home_style_4_desc', 'home_style_4_highlights', 'home_style_4_slug',
            'home_featured_eyebrow', 'home_featured_title', 'home_featured_subtitle', 'home_featured_btn',
            'home_steps_eyebrow', 'home_steps_title', 'home_steps_subtitle',
            'home_step_1_title', 'home_step_1_desc',
            'home_step_2_title', 'home_step_2_desc',
            'home_step_3_title', 'home_step_3_desc',
            'home_step_4_title', 'home_step_4_desc',
            'home_gallery_eyebrow', 'home_gallery_title', 'home_gallery_title_highlight', 'home_gallery_btn',
            'home_testimonials_eyebrow', 'home_testimonials_title', 'home_testimonials_subtitle',
            'home_cta_stat1_val', 'home_cta_stat1_label',
            'home_cta_stat2_val', 'home_cta_stat2_label',
            'home_cta_stat3_val', 'home_cta_stat3_label',
            'home_cta_stat4_val', 'home_cta_stat4_label',
            'home_cta_title', 'home_cta_subtitle', 'home_cta_btn', 'home_cta_whatsapp_btn',
        ];

        $data = [];
        foreach ($textKeys as $key) {
            if ($request->has($key)) {
                $data[$key] = (string) $request->input($key, '');
            }
        }

        // Upload additional hero banner slides
        if ($request->hasFile('new_hero_slides')) {
            $slides = SiteContent::heroSlides();
            foreach ($request->file('new_hero_slides') as $file) {
                if ($file && $file->isValid()) {
                    $slides[] = SiteContent::uploadImage($file, 'hero');
                }
            }
            $data['home_hero_slides'] = $slides;
        }

        // Upload Travel Style card images
        for ($i = 1; $i <= 4; $i++) {
            $field = "home_style_{$i}_image_file";
            if ($request->hasFile($field)) {
                $data["home_style_{$i}_image"] = SiteContent::uploadImage($request->file($field), "style{$i}");
            }
        }

        SiteContent::setMany($data, 'home');

        return back()->with('success', 'Home Page sections & images updated live!');
    }

    public function deleteHeroSlide(int $index): RedirectResponse
    {
        $slides = SiteContent::heroSlides();
        if (count($slides) <= 1) {
            return back()->with('error', 'At least 1 hero banner image must remain active.');
        }

        if (isset($slides[$index])) {
            array_splice($slides, $index, 1);
            SiteContent::setMany(['home_hero_slides' => array_values($slides)], 'home', 'json');
        }

        return back()->with('success', 'Hero banner slide removed successfully.');
    }

    public function about(): View
    {
        return view('admin.pages.about');
    }

    public function updateAbout(Request $request): RedirectResponse
    {
        $request->validate([
            'about_hero_image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'about_team_image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ]);

        $textKeys = [
            'about_hero_title', 'about_hero_subtitle',
            'about_story_eyebrow', 'about_story_title', 'about_story_p1', 'about_story_p2',
            'about_mission_title', 'about_mission_text', 'about_vision_title', 'about_vision_text',
            'about_values_eyebrow', 'about_values_title', 'about_values_subtitle',
            'about_value_1_title', 'about_value_1_desc',
            'about_value_2_title', 'about_value_2_desc',
            'about_value_3_title', 'about_value_3_desc',
            'about_value_4_title', 'about_value_4_desc',
            'about_services_eyebrow', 'about_services_title', 'about_services_subtitle',
            'about_cta_title', 'about_cta_subtitle',
        ];

        $data = [];
        foreach ($textKeys as $key) {
            if ($request->has($key)) {
                $data[$key] = (string) $request->input($key, '');
            }
        }

        if ($request->hasFile('about_hero_image_file')) {
            $data['about_hero_image'] = SiteContent::uploadImage($request->file('about_hero_image_file'), 'about_hero');
        }
        if ($request->hasFile('about_team_image_file')) {
            $data['about_team_image'] = SiteContent::uploadImage($request->file('about_team_image_file'), 'about_team');
        }

        SiteContent::setMany($data, 'about');

        return back()->with('success', 'About Us page updated live!');
    }

    public function services(): View
    {
        return view('admin.pages.services');
    }

    public function updateServices(Request $request): RedirectResponse
    {
        $request->validate([
            'services_hero_image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ]);

        $textKeys = [
            'services_hero_title', 'services_hero_subtitle',
            'services_grid_eyebrow', 'services_grid_title', 'services_grid_subtitle',
            'services_item_1_title', 'services_item_1_desc',
            'services_item_2_title', 'services_item_2_desc',
            'services_item_3_title', 'services_item_3_desc',
            'services_item_4_title', 'services_item_4_desc',
            'services_item_5_title', 'services_item_5_desc',
            'services_item_6_title', 'services_item_6_desc',
            'services_dest_eyebrow', 'services_dest_title', 'services_dest_subtitle',
        ];

        $data = [];
        foreach ($textKeys as $key) {
            if ($request->has($key)) {
                $data[$key] = (string) $request->input($key, '');
            }
        }

        if ($request->hasFile('services_hero_image_file')) {
            $data['services_hero_image'] = SiteContent::uploadImage($request->file('services_hero_image_file'), 'services_hero');
        }

        SiteContent::setMany($data, 'services');

        return back()->with('success', 'Services page updated live!');
    }

    public function packagesPage(): View
    {
        return view('admin.pages.packages-page');
    }

    public function updatePackagesPage(Request $request): RedirectResponse
    {
        $request->validate([
            'packages_hero_image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ]);

        $textKeys = [
            'packages_hero_title', 'packages_hero_subtitle',
            'packages_search_placeholder',
            'packages_cta_title', 'packages_cta_subtitle', 'packages_cta_btn',
        ];

        $data = [];
        foreach ($textKeys as $key) {
            if ($request->has($key)) {
                $data[$key] = (string) $request->input($key, '');
            }
        }

        if ($request->hasFile('packages_hero_image_file')) {
            $data['packages_hero_image'] = SiteContent::uploadImage($request->file('packages_hero_image_file'), 'packages_hero');
        }

        SiteContent::setMany($data, 'packages_page');

        return back()->with('success', 'Tour Packages page updated live!');
    }

    public function galleryPage(): View
    {
        return view('admin.pages.gallery-page');
    }

    public function updateGalleryPage(Request $request): RedirectResponse
    {
        $request->validate([
            'gallery_hero_image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ]);

        $data = [
            'gallery_hero_title' => (string) $request->input('gallery_hero_title', ''),
            'gallery_hero_subtitle' => (string) $request->input('gallery_hero_subtitle', ''),
        ];

        if ($request->hasFile('gallery_hero_image_file')) {
            $data['gallery_hero_image'] = SiteContent::uploadImage($request->file('gallery_hero_image_file'), 'gallery_hero');
        }

        SiteContent::setMany($data, 'gallery_page');

        return back()->with('success', 'Gallery page banner & heading updated live!');
    }

    public function contact(): View
    {
        return view('admin.pages.contact');
    }

    public function updateContact(Request $request): RedirectResponse
    {
        $request->validate([
            'contact_hero_image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ]);

        $textKeys = [
            'contact_hero_title', 'contact_hero_subtitle',
            'contact_form1_title', 'contact_form1_subtitle',
            'contact_form2_title', 'contact_form2_subtitle',
            'contact_map_title', 'contact_map_embed',
            'phone', 'whatsapp', 'whatsapp_display', 'email',
        ];

        $data = [];
        foreach ($textKeys as $key) {
            if ($request->has($key)) {
                $data[$key] = (string) $request->input($key, '');
            }
        }

        if ($request->hasFile('contact_hero_image_file')) {
            $data['contact_hero_image'] = SiteContent::uploadImage($request->file('contact_hero_image_file'), 'contact_hero');
        }

        SiteContent::setMany($data, 'contact');

        return back()->with('success', 'Contact Us page & map updated live!');
    }

    public function specialtyTours(): View
    {
        return view('admin.pages.specialty-tours');
    }

    public function updateSpecialtyTours(Request $request): RedirectResponse
    {
        $request->validate([
            'group_hero_image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'corporate_hero_image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'excursion_hero_image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ]);

        $textKeys = [
            'group_hero_title', 'group_hero_subtitle', 'group_eyebrow', 'group_title', 'group_desc', 'group_box_title', 'group_box_desc',
            'corporate_hero_title', 'corporate_hero_subtitle', 'corporate_eyebrow', 'corporate_title', 'corporate_desc', 'corporate_box_title', 'corporate_box_desc',
            'excursion_hero_title', 'excursion_hero_subtitle', 'excursion_eyebrow', 'excursion_title', 'excursion_desc', 'excursion_box_title', 'excursion_box_desc',
        ];

        $data = [];
        foreach ($textKeys as $key) {
            if ($request->has($key)) {
                $data[$key] = (string) $request->input($key, '');
            }
        }

        if ($request->hasFile('group_hero_image_file')) {
            $data['group_hero_image'] = SiteContent::uploadImage($request->file('group_hero_image_file'), 'group_hero');
        }
        if ($request->hasFile('corporate_hero_image_file')) {
            $data['corporate_hero_image'] = SiteContent::uploadImage($request->file('corporate_hero_image_file'), 'corporate_hero');
        }
        if ($request->hasFile('excursion_hero_image_file')) {
            $data['excursion_hero_image'] = SiteContent::uploadImage($request->file('excursion_hero_image_file'), 'excursion_hero');
        }

        SiteContent::setMany($data, 'specialty');

        return back()->with('success', 'Group, Corporate & Excursion pages updated live!');
    }

    public function legal(): View
    {
        return view('admin.pages.legal');
    }

    public function updateLegal(Request $request): RedirectResponse
    {
        $textKeys = [
            'terms_title', 'terms_updated', 'terms_content',
            'privacy_title', 'privacy_updated', 'privacy_content',
        ];

        $data = [];
        foreach ($textKeys as $key) {
            if ($request->has($key)) {
                $data[$key] = (string) $request->input($key, '');
            }
        }

        SiteContent::setMany($data, 'legal');

        return back()->with('success', 'Terms & Conditions and Privacy Policy updated live!');
    }

    public function account(): View
    {
        return view('admin.account', ['user' => Auth::user()]);
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'new_password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->username = $validated['username'];
        $user->email = $validated['email'];

        if (! empty($validated['new_password'])) {
            $user->password = Hash::make($validated['new_password']);
        }

        $user->save();

        return back()->with('success', 'Admin account credentials updated successfully!');
    }
}
