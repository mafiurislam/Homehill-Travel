@extends('layouts.app')

@section('title', ($site['about_hero_title'] ?? 'About Hills Home') . ' — ' . ($site['site_name'] ?? 'Hills Home Travels'))
@section('meta_description', $site['about_hero_subtitle'] ?? 'Learn about Hills Home Travels.')

@php
    $waNumber = preg_replace('/[^0-9]/', '', $site['whatsapp'] ?? '919088877795');
    $waMsg = rawurlencode($site['whatsapp_default_msg'] ?? 'Hello Hills Home Travels! I am ready to start my adventure.');
@endphp

@section('content')

    <!-- Hero Banner with Breadcrumbs -->
    <section class="relative pt-32 pb-20 overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ \App\Services\SiteContent::imageUrl('about_hero_image', 'images/darjeeling.jpg') }}" alt="{{ $site['about_hero_title'] }}" class="h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/60 to-black/85"></div>
        </div>

        <div class="relative z-10 container-px mx-auto max-w-7xl text-center">
            <nav class="flex items-center justify-center gap-2 text-sm text-white/70 mb-4">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">{{ $site['nav_home'] ?? 'Home' }}</a>
                <span>&gt;</span>
                <span class="text-white font-medium">{{ $site['nav_about'] ?? 'About Us' }}</span>
            </nav>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-tight">
                {{ $site['about_hero_title'] }}
            </h1>

            <p class="mt-4 max-w-2xl mx-auto text-base sm:text-lg text-white/85 leading-relaxed">
                {{ $site['about_hero_subtitle'] }}
            </p>
        </div>
    </section>

    <!-- Who We Are Story & Stats -->
    <section class="section-py container-px mx-auto max-w-7xl">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
            
            <div class="space-y-6">
                <div class="relative rounded-3xl overflow-hidden shadow-float h-[24rem] sm:h-[28rem]">
                    <img src="{{ \App\Services\SiteContent::imageUrl('about_team_image', 'images/aboutTeam.jpg') }}" alt="{{ $site['site_name'] }} Team" class="h-full w-full object-cover">
                </div>

                <div class="rounded-2xl bg-white p-5 shadow-soft border border-emerald-100 grid grid-cols-2 sm:grid-cols-4 gap-4 text-center divide-x divide-border/60">
                    <div>
                        <div class="text-2xl font-extrabold text-primary">{{ $site['home_cta_stat1_val'] }}</div>
                        <span class="text-[11px] text-muted-foreground mt-0.5 block">{{ $site['home_cta_stat1_label'] }}</span>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-primary">{{ $site['home_cta_stat2_val'] }}</div>
                        <span class="text-[11px] text-muted-foreground mt-0.5 block">{{ $site['home_cta_stat2_label'] }}</span>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-primary">{{ $site['home_cta_stat3_val'] }}</div>
                        <span class="text-[11px] text-muted-foreground mt-0.5 block">{{ $site['home_cta_stat3_label'] }}</span>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-primary">{{ $site['home_cta_stat4_val'] }}</div>
                        <span class="text-[11px] text-muted-foreground mt-0.5 block">{{ $site['home_cta_stat4_label'] }}</span>
                    </div>
                </div>
            </div>

            <div class="space-y-5">
                <span class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold uppercase tracking-[0.2em] text-primary">
                    <span class="h-px w-8 bg-primary/60"></span>
                    {{ $site['about_story_eyebrow'] }}
                </span>
                
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-foreground leading-tight">
                    {{ $site['about_story_title'] }}
                </h2>

                <p class="text-sm sm:text-base text-muted-foreground leading-relaxed">
                    {{ $site['about_story_p1'] }}
                </p>

                <p class="text-sm sm:text-base text-muted-foreground leading-relaxed">
                    {{ $site['about_story_p2'] }}
                </p>
            </div>

        </div>

        <!-- Mission & Vision 2 Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 my-16">
            <div class="rounded-3xl bg-white p-8 sm:p-10 shadow-soft border border-emerald-100 flex flex-col justify-between">
                <div>
                    <div class="h-12 w-12 rounded-2xl bg-primary text-white flex items-center justify-center mb-6 shadow-sm">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2v2m0 16v2m10-10h-2M4 12H2"/></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-foreground mb-3">{{ $site['about_mission_title'] }}</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">
                        {{ $site['about_mission_text'] }}
                    </p>
                </div>
            </div>

            <div class="rounded-3xl bg-white p-8 sm:p-10 shadow-soft border border-emerald-100 flex flex-col justify-between">
                <div>
                    <div class="h-12 w-12 rounded-2xl bg-primary text-white flex items-center justify-center mb-6 shadow-sm">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-foreground mb-3">{{ $site['about_vision_title'] }}</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">
                        {{ $site['about_vision_text'] }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values Section -->
    <section class="section-py bg-white/70 border-t border-border/70">
        <div class="container-px mx-auto max-w-7xl">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold uppercase tracking-[0.2em] text-primary mb-2">
                    <span class="h-px w-8 bg-primary/60"></span>
                    {{ $site['about_values_eyebrow'] }}
                </span>
                <h2 class="text-3xl sm:text-4xl font-bold text-foreground">{{ $site['about_values_title'] }}</h2>
                <p class="mt-3 text-sm sm:text-base text-muted-foreground">{{ $site['about_values_subtitle'] }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="rounded-3xl bg-white p-7 shadow-soft border border-border">
                    <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-primary flex items-center justify-center mb-5">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <h4 class="text-lg font-bold text-foreground mb-2">{{ $site['about_value_1_title'] }}</h4>
                    <p class="text-xs sm:text-sm text-muted-foreground leading-relaxed">{{ $site['about_value_1_desc'] }}</p>
                </div>

                <div class="rounded-3xl bg-white p-7 shadow-soft border border-border">
                    <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-primary flex items-center justify-center mb-5">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h4 class="text-lg font-bold text-foreground mb-2">{{ $site['about_value_2_title'] }}</h4>
                    <p class="text-xs sm:text-sm text-muted-foreground leading-relaxed">{{ $site['about_value_2_desc'] }}</p>
                </div>

                <div class="rounded-3xl bg-white p-7 shadow-soft border border-border">
                    <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-primary flex items-center justify-center mb-5">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h4 class="text-lg font-bold text-foreground mb-2">{{ $site['about_value_3_title'] }}</h4>
                    <p class="text-xs sm:text-sm text-muted-foreground leading-relaxed">{{ $site['about_value_3_desc'] }}</p>
                </div>

                <div class="rounded-3xl bg-white p-7 shadow-soft border border-border">
                    <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-primary flex items-center justify-center mb-5">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h4 class="text-lg font-bold text-foreground mb-2">{{ $site['about_value_4_title'] }}</h4>
                    <p class="text-xs sm:text-sm text-muted-foreground leading-relaxed">{{ $site['about_value_4_desc'] }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Everything You Need to Travel -->
    <section class="section-py container-px mx-auto max-w-7xl">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold uppercase tracking-[0.2em] text-primary mb-2">
                <span class="h-px w-8 bg-primary/60"></span>
                {{ $site['about_services_eyebrow'] }}
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold text-foreground">{{ $site['about_services_title'] }}</h2>
            <p class="mt-3 text-sm sm:text-base text-muted-foreground">{{ $site['about_services_subtitle'] }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="{{ route('packages.category', 'group-tour') }}" class="group rounded-3xl bg-white p-7 shadow-soft border border-border hover:border-primary transition-all">
                <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-primary flex items-center justify-center mb-5">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <h4 class="text-lg font-bold text-foreground group-hover:text-primary transition-colors mb-2">{{ $site['services_item_1_title'] }}</h4>
                <p class="text-xs sm:text-sm text-muted-foreground leading-relaxed">{{ $site['services_item_1_desc'] }}</p>
            </a>

            <a href="{{ route('packages.category', 'customised-tour') }}" class="group rounded-3xl bg-white p-7 shadow-soft border border-border hover:border-primary transition-all">
                <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-primary flex items-center justify-center mb-5">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                </div>
                <h4 class="text-lg font-bold text-foreground group-hover:text-primary transition-colors mb-2">{{ $site['services_item_2_title'] }}</h4>
                <p class="text-xs sm:text-sm text-muted-foreground leading-relaxed">{{ $site['services_item_2_desc'] }}</p>
            </a>

            <a href="{{ route('packages.category', 'corporate-tour') }}" class="group rounded-3xl bg-white p-7 shadow-soft border border-border hover:border-primary transition-all">
                <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-primary flex items-center justify-center mb-5">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h4 class="text-lg font-bold text-foreground group-hover:text-primary transition-colors mb-2">{{ $site['services_item_3_title'] }}</h4>
                <p class="text-xs sm:text-sm text-muted-foreground leading-relaxed">{{ $site['services_item_3_desc'] }}</p>
            </a>

            <a href="{{ route('packages.category', 'excursion') }}" class="group rounded-3xl bg-white p-7 shadow-soft border border-border hover:border-primary transition-all">
                <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-primary flex items-center justify-center mb-5">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2v2m0 16v2m10-10h-2M4 12H2"/></svg>
                </div>
                <h4 class="text-lg font-bold text-foreground group-hover:text-primary transition-colors mb-2">{{ $site['services_item_4_title'] }}</h4>
                <p class="text-xs sm:text-sm text-muted-foreground leading-relaxed">{{ $site['services_item_4_desc'] }}</p>
            </a>

            <div onclick="openBookingDrawer('', 'Hotel Booking')" class="group rounded-3xl bg-white p-7 shadow-soft border border-border hover:border-primary transition-all cursor-pointer">
                <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-primary flex items-center justify-center mb-5">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </div>
                <h4 class="text-lg font-bold text-foreground group-hover:text-primary transition-colors mb-2">{{ $site['services_item_5_title'] }}</h4>
                <p class="text-xs sm:text-sm text-muted-foreground leading-relaxed">{{ $site['services_item_5_desc'] }}</p>
            </div>

            <div onclick="openBookingDrawer('', 'Car Booking')" class="group rounded-3xl bg-white p-7 shadow-soft border border-border hover:border-primary transition-all cursor-pointer">
                <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-primary flex items-center justify-center mb-5">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                </div>
                <h4 class="text-lg font-bold text-foreground group-hover:text-primary transition-colors mb-2">{{ $site['services_item_6_title'] }}</h4>
                <p class="text-xs sm:text-sm text-muted-foreground leading-relaxed">{{ $site['services_item_6_desc'] }}</p>
            </div>
        </div>
    </section>

@endsection
