<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SiteContent
{
    public const CACHE_KEY = 'hills_home_site_settings';

    /**
     * All default site settings covering every page and section.
     *
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            // Global / Header / Footer / Contact
            'site_name' => 'Hills Home Travels',
            'site_tagline' => 'Explore the World, Create Unforgettable Memories',
            'site_logo' => 'images/logo.png',
            'footer_logo' => 'images/logo.png',
            'phone' => '9088877795',
            'whatsapp' => '919088877795',
            'whatsapp_display' => '9088877795',
            'whatsapp_default_msg' => 'Hello Hills Home Travels, I would like to plan a trip.',
            'email' => 'hillshome2000@gmail.com',
            'location_text' => 'Serving Darjeeling, Sikkim, North Bengal & all of India',
            'header_cta_text' => 'Book Now',
            'nav_home' => 'Home',
            'nav_about' => 'About Us',
            'nav_packages' => 'Tour Packages',
            'nav_services' => 'Services',
            'nav_gallery' => 'Gallery',
            'nav_contact' => 'Contact Us',
            'footer_description' => 'Hills Home — your trusted travel partner for unforgettable journeys across India and beyond. Travel • Adventure • Comfort • Trust.',
            'footer_copyright' => 'Hills Home Tours & Travels. All rights reserved.',
            'social_facebook' => '#',
            'social_instagram' => '#',
            'social_youtube' => '#',
            'social_telegram' => '#',
            'show_floating_buttons' => '1',

            // Home Page — Hero Section
            'home_hero_badge' => 'Premium Tours & Travels',
            'home_hero_title_line1' => 'Explore the World,',
            'home_hero_title_highlight' => 'Create Unforgettable',
            'home_hero_title_line2' => 'Memories',
            'home_hero_subtitle' => 'From the misty Himalayas to sun-kissed beaches — Hills Home crafts personalized journeys across India and beyond. Travel with comfort, adventure and trust.',
            'home_hero_cta_text' => 'Explore Tour Packages',
            'home_hero_whatsapp_text' => 'WhatsApp Us',
            'home_hero_slides' => json_encode([
                'images/hero.jpg',
                'images/darjeeling.jpg',
                'images/kashmir.jpg',
                'images/goa.jpg',
                'images/sikkim.jpg',
            ]),

            // Home Page — Quick Stats Section
            'home_stat1_num' => '15',
            'home_stat1_suffix' => 'k+',
            'home_stat1_label' => 'Happy travellers',
            'home_stat2_num' => '120',
            'home_stat2_suffix' => '+',
            'home_stat2_label' => 'Curated itineraries',
            'home_stat3_num' => '14',
            'home_stat3_suffix' => '+ yrs',
            'home_stat3_label' => 'Travel experience',
            'home_stat4_num' => '4.9',
            'home_stat4_suffix' => '',
            'home_stat4_label' => 'Average rating',

            // Home Page — Categories Header
            'home_categories_eyebrow' => 'PACKAGE CATEGORIES',
            'home_categories_title' => 'Choose Your Destination',
            'home_categories_subtitle' => 'From the misty Himalayas to sun-kissed beaches — pick the destination that calls you.',

            // Home Page — Travel Style Section
            'home_styles_eyebrow' => 'TRAVEL CATEGORIES',
            'home_styles_title' => 'Choose Your Travel Style',
            'home_styles_subtitle' => 'From group adventures to customized journeys — find the perfect way to explore.',
            'home_style_1_title' => 'Group Tour',
            'home_style_1_badge' => 'Group Departures',
            'home_style_1_desc' => 'Join organized group departures with planned itineraries and shared memories.',
            'home_style_1_highlights' => "Planned itineraries & tour leader\nShared experiences & memories",
            'home_style_1_image' => 'images/groupTour.jpg',
            'home_style_1_slug' => 'group-tour',
            'home_style_2_title' => 'Customised Tour',
            'home_style_2_badge' => '100% Tailored',
            'home_style_2_desc' => 'Fully personalized travel packages tailored to your destination, budget and travel style.',
            'home_style_2_highlights' => "Custom itinerary & hotels\nPrivate cab & personal pace",
            'home_style_2_image' => 'images/customisedTour.jpg',
            'home_style_2_slug' => 'customised-tour',
            'home_style_3_title' => 'Corporate Tour',
            'home_style_3_badge' => 'Corporate & MICE',
            'home_style_3_desc' => 'Professional travel solutions for companies, team outings and business retreats.',
            'home_style_3_highlights' => "Team building & conferences\nEnd-to-end event logistics",
            'home_style_3_image' => 'images/corporateTour.jpg',
            'home_style_3_slug' => 'corporate-tour',
            'home_style_4_title' => 'Excursion',
            'home_style_4_badge' => 'Day Trips & Short Tours',
            'home_style_4_desc' => 'Short trips, day tours, educational tours and quick refreshing getaways.',
            'home_style_4_highlights' => "Sightseeing & local exploration\nEducational & picnic getaways",
            'home_style_4_image' => 'images/excursion.jpg',
            'home_style_4_slug' => 'excursion',

            // Home Page — Featured Tours Header
            'home_featured_eyebrow' => 'FEATURED TOURS',
            'home_featured_title' => 'Plan Your Next Adventure',
            'home_featured_subtitle' => 'Handpicked popular tour packages loved by our travellers.',
            'home_featured_btn' => 'View All Packages',

            // Home Page — 4 Simple Steps
            'home_steps_eyebrow' => 'HOW IT WORKS',
            'home_steps_title' => 'Your Journey in 4 Simple Steps',
            'home_steps_subtitle' => 'From dream to destination — we make booking your perfect trip effortless.',
            'home_step_1_title' => 'Send Your Query',
            'home_step_1_desc' => 'Share your travel dreams through our quick inquiry form or WhatsApp.',
            'home_step_2_title' => 'Choose Your Destination',
            'home_step_2_desc' => 'Browse our curated destinations and pick where you want to go.',
            'home_step_3_title' => 'Customize Your Package',
            'home_step_3_desc' => 'We tailor the itinerary, hotels and transport to fit you perfectly.',
            'home_step_4_title' => 'Enjoy Your Journey',
            'home_step_4_desc' => 'Pack your bags and travel worry-free — we handle the rest.',

            // Home Page — Gallery & Testimonials Headers
            'home_gallery_eyebrow' => 'FROM OUR GALLERY',
            'home_gallery_title' => 'Moments from the',
            'home_gallery_title_highlight' => 'road',
            'home_gallery_btn' => 'Open Gallery',
            'home_testimonials_eyebrow' => 'TESTIMONIALS',
            'home_testimonials_title' => 'What Our Travellers Say',
            'home_testimonials_subtitle' => 'Real stories from real journeys crafted by Hills Home.',

            // Home Page — Adventure CTA Banner
            'home_cta_stat1_val' => '5000+',
            'home_cta_stat1_label' => 'Happy Travellers',
            'home_cta_stat2_val' => '50+',
            'home_cta_stat2_label' => 'Destinations',
            'home_cta_stat3_val' => '15+',
            'home_cta_stat3_label' => 'Years Experience',
            'home_cta_stat4_val' => '4.9',
            'home_cta_stat4_label' => 'Average Rating',
            'home_cta_title' => 'Ready to Start Your Adventure?',
            'home_cta_subtitle' => 'Let Hills Home turn your travel dreams into beautiful memories. Get in touch today.',
            'home_cta_btn' => 'Browse Packages',
            'home_cta_whatsapp_btn' => 'Chat on WhatsApp',

            // About Page
            'about_hero_image' => 'images/darjeeling.jpg',
            'about_hero_title' => 'About Hills Home',
            'about_hero_subtitle' => 'Your trusted travel partner for unforgettable journeys across India.',
            'about_team_image' => 'images/aboutTeam.jpg',
            'about_story_eyebrow' => 'WHO WE ARE',
            'about_story_title' => 'Crafting Journeys, Creating Memories',
            'about_story_p1' => 'Hills Home is a premier tour and travel company born out of a passion for authentic travel experiences. Based in West Bengal, we specialize in curating personalized, immersive, and seamless travel journeys across the most enchanting destinations in India.',
            'about_story_p2' => "From the snow-capped peaks of the Himalayas to the serene backwaters of Kerala, the wild thrills of Dooars to the timeless heritage of Rajasthan, our mission is simple: to make every journey effortless, memorable, and safe. We believe travel isn't just about visiting places—it's about creating stories that stay with you forever.",
            'about_mission_title' => 'Our Mission',
            'about_mission_text' => 'To deliver exceptional, meaningful, and accessible travel experiences that connect people with new horizons while promoting sustainable tourism and preserving local heritage.',
            'about_vision_title' => 'Our Vision',
            'about_vision_text' => 'To become the most loved and trusted travel company in India, recognized for our curated itineraries, impeccable service, and commitment to creating journeys that go beyond the ordinary.',
            'about_values_eyebrow' => 'WHY TRUST US',
            'about_values_title' => 'Our Core Values',
            'about_values_subtitle' => 'The principles that guide every journey we craft.',
            'about_value_1_title' => 'Customer-First',
            'about_value_1_desc' => 'Every itinerary is built around you — your comfort, your safety, your preferences.',
            'about_value_2_title' => 'Trust & Safety',
            'about_value_2_desc' => 'Verified accommodations, vetted drivers, and transparent pricing, always.',
            'about_value_3_title' => 'Personalized Care',
            'about_value_3_desc' => 'No one-size-fits-all. Every trip is customized to your travel style and needs.',
            'about_value_4_title' => 'Local Expertise',
            'about_value_4_desc' => 'Deep roots in West Bengal and deep knowledge of every destination we serve.',
            'about_services_eyebrow' => 'OUR SERVICES',
            'about_services_title' => 'Everything You Need to Travel',
            'about_services_subtitle' => 'A comprehensive range of travel services under one trusted roof.',
            'about_cta_title' => 'Ready to Start Your Adventure?',
            'about_cta_subtitle' => 'Let us help you turn your travel dreams into reality. Get in touch with our team today.',

            // Services Page
            'services_hero_image' => 'images/darjeeling.jpg',
            'services_hero_title' => 'Our Services',
            'services_hero_subtitle' => 'Complete travel solutions — from group tours to hotel bookings and everything in between.',
            'services_grid_eyebrow' => 'What We Offer',
            'services_grid_title' => 'Premium Travel Services',
            'services_grid_subtitle' => 'Whatever your travel dream, we have a service crafted with care and expertise.',
            'services_item_1_title' => 'Group Tour',
            'services_item_1_desc' => 'Organized group tours with planned itineraries and comfortable travel arrangements for memorable shared journeys.',
            'services_item_2_title' => 'Customised Tour',
            'services_item_2_desc' => 'Fully customizable travel packages tailored to your destination, budget, duration and personal preferences.',
            'services_item_3_title' => 'Corporate Tour',
            'services_item_3_desc' => 'Professional corporate travel solutions for companies, employees, meetings and team trips.',
            'services_item_4_title' => 'Excursion',
            'services_item_4_desc' => 'Well-planned excursions and short-distance travel experiences for quick, refreshing getaways.',
            'services_item_5_title' => 'Hotel Booking',
            'services_item_5_desc' => 'Easy and reliable hotel booking assistance for different destinations and budgets, handpicked for comfort.',
            'services_item_6_title' => 'Car Booking',
            'services_item_6_desc' => 'Comfortable private cars, rental vehicles, airport transfers and local transportation at fair rates.',
            'services_dest_eyebrow' => 'Tour Categories',
            'services_dest_title' => 'Explore by Destination',
            'services_dest_subtitle' => 'Each destination opens a world of carefully planned packages.',

            // Packages Page
            'packages_hero_image' => 'images/darjeeling.jpg',
            'packages_hero_title' => 'Tour Packages',
            'packages_hero_subtitle' => 'Explore our curated collection of unforgettable journeys across India and beyond.',
            'packages_search_placeholder' => 'Search destination, trip name...',
            'packages_cta_title' => "Can't Find Your Ideal Package?",
            'packages_cta_subtitle' => 'We specialize in 100% tailor-made itineraries. Share your destination and travel dates with us for a custom quote.',
            'packages_cta_btn' => 'Request Custom Itinerary',

            // Gallery Page
            'gallery_hero_image' => 'images/bhutan.jpg',
            'gallery_hero_title' => 'Travel Gallery',
            'gallery_hero_subtitle' => 'A glimpse of the breathtaking moments our travellers have lived.',

            // Contact Page
            'contact_hero_image' => 'images/kashmir.jpg',
            'contact_hero_title' => 'Contact Us',
            'contact_hero_subtitle' => "Have a question or ready to plan your trip? We'd love to hear from you.",
            'contact_form1_title' => 'Send Us a Message',
            'contact_form1_subtitle' => 'Fill the form below and our team will get back to you shortly.',
            'contact_form2_title' => 'Quick Tour Inquiry',
            'contact_form2_subtitle' => 'Planning a trip? Send us your travel details directly.',
            'contact_map_title' => 'Find Us on the Map',
            'contact_map_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d113697.58788484196!2d88.2045885078125!3d27.041021799999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39e42e654cf501bb%3A0x4175d691e8081691!2sDarjeeling%2C%20West%20Bengal!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin',

            // Specialty Tour Pages (Group, Corporate, Excursion)
            'group_hero_image' => 'images/groupTour.jpg',
            'group_hero_title' => 'Group Tours',
            'group_hero_subtitle' => "Travel together, make lifelong friends, and explore India's best destinations with organized itineraries and comfortable arrangements.",
            'group_eyebrow' => 'Shared Memories',
            'group_title' => 'Hassle-Free Group Travel for Families, Friends & Communities',
            'group_desc' => 'Our group tours are planned with precision to eliminate logistics headaches. With experienced tour leaders, fixed departure dates, reserved premium coaches, and curated group activities, you can soak in the Himalayan views or coastal breezes with peace of mind.',
            'group_box_title' => 'Plan a Custom Group Trip',
            'group_box_desc' => 'Travelling with 6 or more members? Get exclusive custom group discounts.',

            'corporate_hero_image' => 'images/corporateTour.jpg',
            'corporate_hero_title' => 'Corporate Tours & Offsites',
            'corporate_hero_subtitle' => 'Professional corporate travel solutions for companies, employee retreats, conferences, and team-building expeditions.',
            'corporate_eyebrow' => 'MICE & Retreats',
            'corporate_title' => 'Seamless Offsites Engineered for Productivity & Team Bonding',
            'corporate_desc' => 'We manage complete MICE logistics — hotel ballrooms with AV setups, private airport transfers, curated team dinners, and adventure break-out activities in scenic mountain or coastal destinations.',
            'corporate_box_title' => 'Request Corporate Proposal',
            'corporate_box_desc' => 'Get a tailored proposal with venue options, transport, and itemized budgeting.',

            'excursion_hero_image' => 'images/excursion.jpg',
            'excursion_hero_title' => 'Excursions & Day Tours',
            'excursion_hero_subtitle' => 'Short-distance adventures, sunrise expeditions, wildlife safaris, and heritage walks designed for quick, refreshing getaways.',
            'excursion_eyebrow' => 'Short Escapes',
            'excursion_title' => 'Discover More in Less Time With Handcrafted Day Tours',
            'excursion_desc' => 'Short on time? Our excursions allow you to witness Tiger Hill sunrises, take heritage toy train rides through tea estates, go on Dooars elephant safaris, or hike living root bridges in a single well-spent day.',
            'excursion_box_title' => 'Book Private Day Cab',
            'excursion_box_desc' => 'Hire a private verified cab for local sightseeing with experienced mountain drivers.',

            // Legal Pages (Terms & Privacy)
            'terms_title' => 'Terms & Conditions',
            'terms_updated' => 'December 2026',
            'terms_content' => "1. Introduction\nWelcome to Hills Home Tours & Travels. By accessing our website or booking tours through us, you agree to comply with and be bound by the following terms and conditions.\n\n2. Booking & Confirmation\nAll tour bookings are subject to availability and will be confirmed upon receipt of the agreed initial deposit. Itineraries, vehicles, and hotel categories are specified in your tailored booking voucher.\n\n3. Payments & Cancellations\nRemaining payments must be completed according to the agreed payment schedule prior to departure or upon arrival as stated. Cancellations made well in advance may be eligible for refunds minus non-refundable hotel and vehicle reservation charges.\n\n4. Force Majeure & Weather Conditions\nHimalayan and coastal routes are subject to weather, landslides, roadblocks, and governmental regulations. In unexpected situations beyond our reasonable control, Hills Home reserves the right to alter the itinerary in the best interest of guest safety.\n\n5. Contact Us\nIf you have any questions regarding these terms, please contact us via email or Call/WhatsApp.",

            'privacy_title' => 'Privacy Policy',
            'privacy_updated' => 'December 2026',
            'privacy_content' => "1. Privacy Commitment\nHills Home Tours & Travels respects your privacy and is committed to protecting your personal information. This Privacy Policy explains how we collect, use, and protect your details when you use our website or services.\n\n2. Information We Collect\nWe only collect personal information necessary to process your travel inquiries and bookings, including your name, contact phone number, email address, travel destinations, dates, and member preferences.\n\n3. How We Use Your Information\nYour details are strictly used to coordinate your travel itineraries, reserve hotels, arrange transportation, and communicate trip updates. We do not sell, rent, or trade your personal information to third-party advertisers.\n\n4. Security\nWe implement appropriate technical measures to safeguard your personal data from unauthorized access or alteration.\n\n5. Contact\nFor any queries about your data, reach out to us via email or WhatsApp.",
        ];
    }

    /**
     * Load all merged site settings (defaults + database overrides).
     *
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        $defaults = self::defaults();

        try {
            if (! Schema::hasTable('site_settings')) {
                return $defaults;
            }

            $stored = Cache::remember(self::CACHE_KEY, 3600, function (): array {
                return SiteSetting::query()->pluck('value', 'key')->toArray();
            });

            return array_merge($defaults, array_filter($stored, static fn ($v): bool => $v !== null));
        } catch (\Throwable) {
            return $defaults;
        }
    }

    /**
     * Get a single setting value with fallback.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $all = self::all();

        return $all[$key] ?? $default;
    }

    /**
     * Get an image setting as a full asset URL.
     */
    public static function imageUrl(string $key, string $fallback = 'images/hero.jpg'): string
    {
        $path = (string) self::get($key, $fallback);
        if ($path === '') {
            $path = $fallback;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset($path);
    }

    /**
     * Get hero slides array of relative image paths.
     *
     * @return array<int, string>
     */
    public static function heroSlides(): array
    {
        $raw = self::get('home_hero_slides');
        if (is_array($raw)) {
            $slides = $raw;
        } else {
            $decoded = json_decode((string) $raw, true);
            $slides = is_array($decoded) ? $decoded : [];
        }

        $slides = array_values(array_filter($slides, static fn ($s): bool => is_string($s) && trim($s) !== ''));

        if ($slides === []) {
            return ['images/hero.jpg', 'images/darjeeling.jpg', 'images/kashmir.jpg', 'images/goa.jpg', 'images/sikkim.jpg'];
        }

        return $slides;
    }

    /**
     * Store or update multiple settings at once and flush cache.
     *
     * @param  array<string, mixed>  $values
     */
    public static function setMany(array $values, string $group = 'general', string $type = 'text'): void
    {
        foreach ($values as $key => $value) {
            $storedValue = is_array($value) ? json_encode(array_values($value)) : (string) ($value ?? '');
            SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                [
                    'group' => $group,
                    'value' => $storedValue,
                    'type' => is_array($value) ? 'json' : $type,
                ]
            );
        }

        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Upload an image directly to public/images/uploads and return its relative path.
     */
    public static function uploadImage(UploadedFile $file, string $prefix = 'img'): string
    {
        $uploadDir = public_path('images'.DIRECTORY_SEPARATOR.'uploads');
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: ($file->guessExtension() ?: 'jpg'));
        $safeBase = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $safeBase = Str::limit($safeBase !== '' ? $safeBase : $prefix, 40, '');
        $filename = $prefix.'_'.time().'_'.Str::random(6).'_'.$safeBase.'.'.$extension;

        $targetPath = $uploadDir.DIRECTORY_SEPARATOR.$filename;
        $contents = file_get_contents($file->getRealPath());
        if ($contents === false) {
            $file->move($uploadDir, $filename);
        } else {
            file_put_contents($targetPath, $contents);
        }

        return 'images/uploads/'.$filename;
    }

    /**
     * Parse structured legal text blocks ("Heading\nParagraph\n\nHeading 2\nParagraph 2").
     *
     * @return array<int, array{heading: string, body: string}>
     */
    public static function parseLegalSections(string $text): array
    {
        $blocks = preg_split('/\R{2,}/', trim($text)) ?: [];
        $sections = [];

        foreach ($blocks as $block) {
            $lines = preg_split('/\R/', trim($block)) ?: [];
            if (count($lines) === 0) {
                continue;
            }
            $heading = array_shift($lines);
            $body = trim(implode("\n", $lines));
            if ($body === '') {
                $sections[] = ['heading' => '', 'body' => $heading];
            } else {
                $sections[] = ['heading' => $heading, 'body' => $body];
            }
        }

        return $sections;
    }
}
