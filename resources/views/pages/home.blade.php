@extends('layouts.app')

@section('title', ($site['site_name'] ?? 'Hills Home Travels') . ' — ' . ($site['site_tagline'] ?? 'Explore the World, Create Unforgettable Memories'))

@php
    $waNumber = preg_replace('/[^0-9]/', '', $site['whatsapp'] ?? '919088877795');
    $waMsg = rawurlencode($site['whatsapp_default_msg'] ?? 'Hello Hills Home Travels! I would like to plan a tour.');
@endphp

@section('content')

    <!-- 1. Hero Section with Slideshow -->
    <section class="relative min-h-[92vh] flex items-center overflow-hidden">
        <!-- Background Slider Images -->
        <div id="heroSlider" class="absolute inset-0">
            @foreach($heroSlides as $idx => $slideUrl)
                <img src="{{ $slideUrl }}" alt="{{ $site['site_name'] ?? 'Hills Home Travels' }} Banner {{ $idx + 1 }}" class="hero-slide absolute inset-0 h-full w-full object-cover transition-opacity duration-1000 {{ $idx === 0 ? 'opacity-100' : 'opacity-0' }}">
            @endforeach

            <!-- Dark Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/75"></div>
        </div>

        <!-- Hero Content -->
        <div class="relative z-10 container-px mx-auto max-w-7xl pt-24 pb-32">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full glass px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-white shadow-soft">
                    <svg class="h-3.5 w-3.5 text-emerald-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <span>{{ $site['home_hero_badge'] }}</span>
                </span>

                <h1 class="mt-5 text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-bold leading-[1.05] text-white">
                    {{ $site['home_hero_title_line1'] }}<br>
                    <span class="text-emerald-300">{{ $site['home_hero_title_highlight'] }}</span> {{ $site['home_hero_title_line2'] }}
                </h1>

                <p class="mt-5 max-w-xl text-base sm:text-lg text-white/90 leading-relaxed">
                    {{ $site['home_hero_subtitle'] }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('packages.index') }}" class="group inline-flex items-center gap-2 rounded-full bg-primary px-6 py-3.5 text-sm font-semibold text-white shadow-float hover:bg-primary-light transition-all">
                        <span>{{ $site['home_hero_cta_text'] }}</span>
                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>

                    <a href="https://wa.me/{{ $waNumber }}?text={{ $waMsg }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-[#25D366] px-6 py-3.5 text-sm font-semibold text-white shadow-float hover:brightness-105 transition-all">
                        <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 2C6.495 2 2 6.495 2 12.031c0 1.968.568 3.805 1.554 5.358L2 22l4.773-1.523A9.974 9.974 0 0012.031 22C17.568 22 22 17.505 22 12.031 22 6.495 17.568 2 12.031 2zm5.79 14.394c-.24.673-1.397 1.285-1.928 1.365-.497.075-1.144.108-3.411-.83-2.902-1.201-4.757-4.148-4.901-4.341-.143-.193-1.168-1.553-1.168-2.96 0-1.408.736-2.099.997-2.387.261-.287.57-.359.761-.359.19 0 .381.002.548.01.177.009.414-.067.648.495.24.575.814 1.986.885 2.13.072.143.12.311.024.498-.096.186-.144.3-.287.467-.144.167-.302.373-.432.5-.144.144-.294.3-.127.587.167.287.742 1.226 1.593 1.984 1.096.976 2.02 1.278 2.308 1.422.287.144.455.12.623-.072.167-.193.717-.837.909-1.125.19-.287.382-.24.644-.144.263.096 1.666.786 1.953.93.287.144.478.215.548.334.072.12.072.694-.168 1.367z"/></svg>
                        <span>{{ $site['home_hero_whatsapp_text'] }}</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Slide Indicators -->
        @if(count($heroSlides) > 1)
            <div class="absolute bottom-16 left-1/2 -translate-x-1/2 z-20 flex gap-2">
                @foreach($heroSlides as $idx => $slideUrl)
                    <button onclick="setHeroSlide({{ $idx }})" class="hero-dot h-2 {{ $idx === 0 ? 'w-8 bg-white' : 'w-2 bg-white/50' }} rounded-full transition-all"></button>
                @endforeach
            </div>
        @endif

        <!-- Gradient fade to content -->
        <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-background to-transparent z-10 pointer-events-none"></div>
    </section>

    <!-- 2. Quick Stats Section -->
    <section class="relative z-20 -mt-8 mb-14 container-px mx-auto max-w-7xl">
        <div class="stat-counter-card rounded-3xl bg-white p-4 sm:p-7 lg:p-8 shadow-soft border border-emerald-100/70">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-6 lg:gap-8">
                
                <div class="stat-counter-item">
                    <div class="h-11 w-11 sm:h-14 sm:w-14 shrink-0 rounded-xl sm:rounded-2xl bg-emerald-50 text-emerald-800 flex items-center justify-center shadow-xs">
                        <svg class="h-5 w-5 sm:h-7 sm:w-7 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="stat-counter-number">
                            <span id="counter-travellers">{{ $site['home_stat1_num'] }}</span><span>{{ $site['home_stat1_suffix'] }}</span>
                        </div>
                        <p class="text-xs sm:text-sm font-normal text-slate-500 mt-0.5 truncate">{{ $site['home_stat1_label'] }}</p>
                    </div>
                </div>

                <div class="stat-counter-item">
                    <div class="h-11 w-11 sm:h-14 sm:w-14 shrink-0 rounded-xl sm:rounded-2xl bg-emerald-50 text-emerald-800 flex items-center justify-center shadow-xs">
                        <svg class="h-5 w-5 sm:h-7 sm:w-7 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="stat-counter-number">
                            <span id="counter-itineraries">{{ $site['home_stat2_num'] }}</span><span>{{ $site['home_stat2_suffix'] }}</span>
                        </div>
                        <p class="text-xs sm:text-sm font-normal text-slate-500 mt-0.5 truncate">{{ $site['home_stat2_label'] }}</p>
                    </div>
                </div>

                <div class="stat-counter-item">
                    <div class="h-11 w-11 sm:h-14 sm:w-14 shrink-0 rounded-xl sm:rounded-2xl bg-emerald-50 text-emerald-800 flex items-center justify-center shadow-xs">
                        <svg class="h-5 w-5 sm:h-7 sm:w-7 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="8" r="6" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.21 13.89L7 22l5-3 5 3-1.21-8.11"/></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="stat-counter-number">
                            <span id="counter-experience">{{ $site['home_stat3_num'] }}</span><span>{{ $site['home_stat3_suffix'] }}</span>
                        </div>
                        <p class="text-xs sm:text-sm font-normal text-slate-500 mt-0.5 truncate">{{ $site['home_stat3_label'] }}</p>
                    </div>
                </div>

                <div class="stat-counter-item">
                    <div class="h-11 w-11 sm:h-14 sm:w-14 shrink-0 rounded-xl sm:rounded-2xl bg-emerald-50 text-emerald-800 flex items-center justify-center shadow-xs">
                        <svg class="h-5 w-5 sm:h-7 sm:w-7 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="stat-counter-number">
                            <span id="counter-rating">{{ $site['home_stat4_num'] }}</span><span>{{ $site['home_stat4_suffix'] }}</span>
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-emerald-700 fill-current inline-block ml-0.5 shrink-0" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                        <p class="text-xs sm:text-sm font-normal text-slate-500 mt-0.5 truncate">{{ $site['home_stat4_label'] }}</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 3. Package Categories: Choose Your Destination -->
    <section class="py-16 sm:py-20 lg:py-24 bg-white destinations-section" id="destinations">
        <div class="container-px mx-auto max-w-7xl">
            <div class="text-center max-w-2xl mx-auto mb-12 sm:mb-14">
                <span class="inline-flex items-center justify-center gap-2.5 text-xs sm:text-sm font-semibold uppercase tracking-[0.2em] text-primary mb-3">
                    <span class="h-px w-8 sm:w-10 bg-primary/40"></span>
                    {{ $site['home_categories_eyebrow'] }}
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-foreground leading-tight">{{ $site['home_categories_title'] }}</h2>
                <p class="mt-3 text-sm sm:text-base text-muted-foreground max-w-xl mx-auto leading-relaxed">{{ $site['home_categories_subtitle'] }}</p>
            </div>

            <div class="destinations-grid">
                @foreach($categories as $cat)
                    <a href="{{ route('packages.category', $cat->slug) }}" class="destination-item group">
                        <div class="destination-circle">
                            <img src="{{ $cat->image_url }}" alt="{{ $cat->title }}" class="destination-img" loading="lazy">
                            <div class="destination-overlay"></div>
                            <div class="destination-icon-btn">
                                <span class="destination-icon-badge">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </span>
                            </div>
                        </div>
                        <h3 class="destination-title">{{ $cat->title }}</h3>
                        <p class="destination-desc">{{ $cat->short ?? $cat->description }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. Choose Your Travel Style -->
    <section class="py-16 sm:py-20 lg:py-24 container-px mx-auto max-w-7xl">
        <div class="text-center max-w-2xl mx-auto mb-12 sm:mb-14">
            <span class="inline-flex items-center justify-center gap-2.5 text-xs sm:text-sm font-semibold uppercase tracking-[0.2em] text-primary mb-3">
                <span class="h-px w-8 sm:w-10 bg-primary/40"></span>
                {{ $site['home_styles_eyebrow'] }}
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-foreground leading-tight">{{ $site['home_styles_title'] }}</h2>
            <p class="mt-3 text-sm sm:text-base text-muted-foreground max-w-xl mx-auto leading-relaxed">{{ $site['home_styles_subtitle'] }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($travelStyles as $style)
                <div class="group rounded-3xl overflow-hidden bg-white shadow-soft hover:shadow-float border border-emerald-100/70 hover:border-emerald-300/80 transition-all duration-300 flex flex-col justify-between h-full">
                    <a href="{{ $style['url'] }}" class="relative h-48 sm:h-52 w-full overflow-hidden bg-slate-100 block">
                        <img src="{{ $style['image'] }}" alt="{{ $style['title'] }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-108" loading="lazy">
                        @if(!empty($style['badge']))
                            <div class="absolute top-3.5 left-3.5 z-10">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/95 backdrop-blur-md px-3 py-1 text-[11px] font-semibold text-primary shadow-sm border border-emerald-100">
                                    {{ $style['badge'] }}
                                </span>
                            </div>
                        @endif
                    </a>

                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between bg-white space-y-4">
                        <div class="space-y-2.5">
                            <h3 class="text-xl font-bold text-foreground group-hover:text-primary transition-colors leading-snug">
                                <a href="{{ $style['url'] }}" class="hover:underline">{{ $style['title'] }}</a>
                            </h3>
                            <p class="text-xs sm:text-sm text-muted-foreground leading-relaxed line-clamp-2">{{ $style['description'] }}</p>

                            @if(!empty($style['highlights']))
                                <ul class="space-y-1.5 pt-1.5 text-xs text-foreground/80">
                                    @foreach($style['highlights'] as $hl)
                                        <li class="flex items-center gap-2">
                                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                            <span class="line-clamp-1">{{ $hl }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="pt-4 border-t border-border/60">
                            <a href="{{ $style['url'] }}" class="w-full inline-flex items-center justify-between rounded-xl bg-emerald-50 hover:bg-primary px-4 py-2.5 text-xs sm:text-sm font-semibold text-primary hover:text-white transition-all group/btn shadow-xs">
                                <span>View Details</span>
                                <svg class="h-4 w-4 transition-transform group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 5. Plan Your Next Adventure: Featured Tours -->
    <section class="section-py container-px mx-auto max-w-7xl">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-12">
            <div>
                <span class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold uppercase tracking-[0.2em] text-primary mb-2">
                    <span class="h-px w-8 bg-primary/60"></span>
                    {{ $site['home_featured_eyebrow'] }}
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-foreground">{{ $site['home_featured_title'] }}</h2>
                <p class="mt-2 text-sm sm:text-base text-muted-foreground">{{ $site['home_featured_subtitle'] }}</p>
            </div>

            <a href="{{ route('packages.index') }}" class="view-all-packages-btn group self-start sm:self-auto">
                <span>{{ $site['home_featured_btn'] }}</span>
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach($featuredPackages->take(6) as $pkg)
                <x-package-card :pkg="$pkg" />
            @endforeach
        </div>
    </section>

    <!-- 6. Your Journey in 4 Simple Steps -->
    <section class="section-py bg-white/70 border-t border-border/70">
        <div class="container-px mx-auto max-w-7xl">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold uppercase tracking-[0.2em] text-primary mb-2">
                    <span class="h-px w-8 bg-primary/60"></span>
                    {{ $site['home_steps_eyebrow'] }}
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-foreground">{{ $site['home_steps_title'] }}</h2>
                <p class="mt-3 text-sm sm:text-base text-muted-foreground">{{ $site['home_steps_subtitle'] }}</p>
            </div>

            <div class="relative grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="hidden lg:block absolute top-10 left-[12%] right-[12%] h-0.5 bg-emerald-100 z-0 pointer-events-none"></div>

                @foreach($steps as $idx => $s)
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="relative mb-5">
                            <div class="h-20 w-20 rounded-full bg-white shadow-soft border-2 border-emerald-100 flex items-center justify-center text-primary">
                                @if($idx === 0)
                                    <svg class="h-8 w-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                @elseif($idx === 1)
                                    <svg class="h-8 w-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                @elseif($idx === 2)
                                    <svg class="h-8 w-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                @else
                                    <svg class="h-8 w-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                @endif
                            </div>
                            <span class="absolute -top-1 -right-1 h-6 w-6 rounded-full bg-primary text-[11px] font-bold text-white flex items-center justify-center shadow-sm">
                                {{ $s['step'] }}
                            </span>
                        </div>
                        <h3 class="text-lg font-bold text-foreground mb-1.5">{{ $s['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-muted-foreground leading-relaxed max-w-xs">{{ $s['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 7. From Our Gallery -->
    <section class="section-py bg-white overflow-hidden">
        <div class="container-px mx-auto max-w-7xl mb-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                <div>
                    <span class="inline-flex items-center gap-2.5 text-xs sm:text-sm font-semibold uppercase tracking-[0.2em] text-primary mb-2">
                        <span class="h-px w-8 bg-primary/60"></span>
                        {{ $site['home_gallery_eyebrow'] }}
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-foreground">
                        {{ $site['home_gallery_title'] }} <span class="italic text-primary">{{ $site['home_gallery_title_highlight'] }}</span>
                    </h2>
                </div>
                <a href="{{ route('gallery') }}" class="group inline-flex items-center gap-2 self-start rounded-full border border-foreground/60 px-6 py-2.5 text-sm font-semibold text-foreground hover:bg-foreground hover:text-white transition-all shadow-sm">
                    <span>{{ $site['home_gallery_btn'] }}</span>
                    <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>

        <div class="gallery-ticker-container relative overflow-hidden py-4 cursor-pointer" id="galleryMarqueeContainer">
            <div class="gallery-ticker-track flex items-center gap-6" id="galleryMarqueeTrack">
                @php
                    $loopImages = $galleryImages->count() > 0 ? $galleryImages : collect([
                        (object)['image_url' => asset('images/kashmir.jpg'), 'title' => 'Kashmir Dal Lake'],
                        (object)['image_url' => asset('images/himachal.jpg'), 'title' => 'Himachal Valleys'],
                        (object)['image_url' => asset('images/goa.jpg'), 'title' => 'Goa Sunset Beach'],
                        (object)['image_url' => asset('images/darjeeling.jpg'), 'title' => 'Darjeeling Tea Gardens'],
                        (object)['image_url' => asset('images/sikkim.jpg'), 'title' => 'Sikkim Mountains'],
                    ]);
                @endphp

                @foreach($loopImages as $img)
                    <div class="relative h-64 sm:h-72 w-72 sm:w-80 shrink-0 rounded-3xl overflow-hidden shadow-soft group transition-transform duration-300 hover:scale-[1.02]">
                        <img src="{{ $img->image_url }}" alt="{{ $img->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-5">
                            <span class="text-white text-sm font-semibold">{{ $img->title }}</span>
                        </div>
                    </div>
                @endforeach

                @foreach($loopImages as $img)
                    <div class="relative h-64 sm:h-72 w-72 sm:w-80 shrink-0 rounded-3xl overflow-hidden shadow-soft group transition-transform duration-300 hover:scale-[1.02]">
                        <img src="{{ $img->image_url }}" alt="{{ $img->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-5">
                            <span class="text-white text-sm font-semibold">{{ $img->title }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 8. What Our Travellers Say -->
    <section class="testimonials-section py-20 sm:py-24 relative overflow-hidden">
        <div class="container-px mx-auto max-w-5xl text-center">
            <span class="inline-flex items-center justify-center gap-2.5 text-xs sm:text-sm font-semibold uppercase tracking-[0.2em] text-emerald-400 mb-3">
                <span class="h-px w-8 sm:w-10 bg-emerald-400/50"></span>
                {{ $site['home_testimonials_eyebrow'] }}
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight text-white">{{ $site['home_testimonials_title'] }}</h2>
            <p class="mt-3 text-sm sm:text-base text-emerald-100/70 max-w-xl mx-auto leading-relaxed">{{ $site['home_testimonials_subtitle'] }}</p>

            <div id="testimonialCarousel" class="mt-12 relative max-w-3xl mx-auto">
                @foreach($testimonials as $index => $t)
                    <div class="testimonial-slide {{ $index === 0 ? '' : 'hidden' }} testimonial-card-box p-8 sm:p-12 transition-all duration-500">
                        <div class="flex justify-center mb-4">
                            <svg class="w-10 h-10 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 21c3 0 7-1 7-8V5c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v6c0 7 4 8 7 8zm14 0c3 0 7-1 7-8V5c0-1.1-.9-2-2-2h-4c-1.1 0-2 .9-2 2v6c0 7 4 8 7 8z"/>
                            </svg>
                        </div>

                        <div class="flex justify-center gap-1.5 text-amber-400 mb-6">
                            @for($i = 0; $i < ($t->rating ?? 5); $i++)
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>

                        <p class="text-base sm:text-lg text-white/95 italic leading-relaxed max-w-2xl mx-auto font-light">
                            "{{ $t->review }}"
                        </p>

                        <div class="mt-8 flex items-center justify-center gap-3.5">
                            @if($t->photo)
                                <img src="{{ str_starts_with($t->photo, 'http') ? $t->photo : asset($t->photo) }}" alt="{{ $t->customer_name }}" class="w-12 h-12 rounded-full object-cover border-2 border-emerald-400 shrink-0 shadow-sm">
                            @else
                                <div class="w-12 h-12 rounded-full bg-emerald-500 text-white font-bold text-lg flex items-center justify-center shrink-0 shadow-sm">
                                    {{ strtoupper(substr($t->customer_name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="text-left">
                                <h4 class="text-base font-bold text-white leading-tight">{{ $t->customer_name }}</h4>
                                <span class="text-xs text-emerald-300 font-medium">{{ $t->destination }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="flex items-center justify-center gap-4 mt-8">
                    <button type="button" onclick="window.stepTestimonial(-1)" aria-label="Previous testimonial" class="testimonial-nav-btn">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    <div class="flex items-center gap-2">
                        @foreach($testimonials as $index => $t)
                            <button onclick="setTestimonialSlide({{ $index }})" aria-label="Slide {{ $index + 1 }}" class="testimonial-dot testimonial-dot-pill {{ $index === 0 ? 'is-active' : '' }}"></button>
                        @endforeach
                    </div>

                    <button type="button" onclick="window.stepTestimonial(1)" aria-label="Next testimonial" class="testimonial-nav-btn">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. Ready to Start Your Adventure? (CTA Banner) -->
    <section class="container-px mx-auto max-w-7xl my-16 sm:my-20">
        <div class="cta-banner-card p-10 sm:p-16 text-center text-white">
            <div class="relative z-10 max-w-4xl mx-auto">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 sm:gap-8 mb-10 pb-8 text-center">
                    <div>
                        <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white">{{ $site['home_cta_stat1_val'] }}</div>
                        <span class="text-xs sm:text-sm text-emerald-100/80 mt-1 block font-medium">{{ $site['home_cta_stat1_label'] }}</span>
                    </div>
                    <div>
                        <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white">{{ $site['home_cta_stat2_val'] }}</div>
                        <span class="text-xs sm:text-sm text-emerald-100/80 mt-1 block font-medium">{{ $site['home_cta_stat2_label'] }}</span>
                    </div>
                    <div>
                        <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white">{{ $site['home_cta_stat3_val'] }}</div>
                        <span class="text-xs sm:text-sm text-emerald-100/80 mt-1 block font-medium">{{ $site['home_cta_stat3_label'] }}</span>
                    </div>
                    <div>
                        <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white">{{ $site['home_cta_stat4_val'] }}</div>
                        <span class="text-xs sm:text-sm text-emerald-100/80 mt-1 block font-medium">{{ $site['home_cta_stat4_label'] }}</span>
                    </div>
                </div>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight text-white">{{ $site['home_cta_title'] }}</h2>
                <p class="mt-3 text-sm sm:text-base text-emerald-100/90 leading-relaxed max-w-xl mx-auto">
                    {{ $site['home_cta_subtitle'] }}
                </p>

                <div class="mt-9 sm:mt-10 flex flex-wrap justify-center items-center gap-4">
                    <a href="{{ route('packages.index') }}" class="cta-btn-white">
                        <span>{{ $site['home_cta_btn'] }}</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    
                    <a href="https://wa.me/{{ $waNumber }}?text={{ $waMsg }}" target="_blank" rel="noopener noreferrer" class="cta-btn-whatsapp">
                        <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 2C6.495 2 2 6.495 2 12.031c0 1.968.568 3.805 1.554 5.358L2 22l4.773-1.523A9.974 9.974 0 0012.031 22C17.568 22 22 17.505 22 12.031 22 6.495 17.568 2 12.031 2zm5.79 14.394c-.24.673-1.397 1.285-1.928 1.365-.497.075-1.144.108-3.411-.83-2.902-1.201-4.757-4.148-4.901-4.341-.143-.193-1.168-1.553-1.168-2.96 0-1.408.736-2.099.997-2.387.261-.287.57-.359.761-.359.19 0 .381.002.548.01.177.009.414-.067.648.495.24.575.814 1.986.885 2.13.072.143.12.311.024.498-.096.186-.144.3-.287.467-.144.167-.302.373-.432.5-.144.144-.294.3-.127.587.167.287.742 1.226 1.593 1.984 1.096.976 2.02 1.278 2.308 1.422.287.144.455.12.623-.072.167-.193.717-.837.909-1.125.19-.287.382-.24.644-.144.263.096 1.666.786 1.953.93.287.144.478.215.548.334.072.12.072.694-.168 1.367z"/></svg>
                        <span>{{ $site['home_cta_whatsapp_btn'] }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    let currentHeroIndex = 0;
    const heroSlides = document.querySelectorAll('.hero-slide');
    const heroDots = document.querySelectorAll('.hero-dot');

    function setHeroSlide(index) {
        if (!heroSlides.length) return;
        currentHeroIndex = index;
        heroSlides.forEach((slide, i) => {
            slide.classList.toggle('opacity-100', i === index);
            slide.classList.toggle('opacity-0', i !== index);
        });
        heroDots.forEach((dot, i) => {
            if (i === index) {
                dot.classList.remove('w-2', 'bg-white/50');
                dot.classList.add('w-8', 'bg-white');
            } else {
                dot.classList.remove('w-8', 'bg-white');
                dot.classList.add('w-2', 'bg-white/50');
            }
        });
    }

    if (heroSlides.length > 1) {
        setInterval(() => {
            setHeroSlide((currentHeroIndex + 1) % heroSlides.length);
        }, 5000);
    }

    const galleryTrack = document.getElementById('galleryMarqueeTrack');
    const galleryContainer = document.getElementById('galleryMarqueeContainer');
    if (galleryContainer && galleryTrack) {
        galleryContainer.addEventListener('mouseenter', () => galleryTrack.classList.add('is-paused'));
        galleryContainer.addEventListener('mouseleave', () => galleryTrack.classList.remove('is-paused'));
        galleryContainer.addEventListener('touchstart', () => galleryTrack.classList.add('is-paused'), { passive: true });
        galleryContainer.addEventListener('touchend', () => {
            setTimeout(() => galleryTrack.classList.remove('is-paused'), 1200);
        }, { passive: true });
    }

    let currentTestimonialIndex = 0;
    const testSlides = document.querySelectorAll('.testimonial-slide');
    const testDots = document.querySelectorAll('.testimonial-dot');

    function setTestimonialSlide(index) {
        if (!testSlides.length) return;
        currentTestimonialIndex = index;
        testSlides.forEach((s, i) => s.classList.toggle('hidden', i !== index));
        testDots.forEach((d, i) => d.classList.toggle('is-active', i === index));
    }

    window.stepTestimonial = function(dir) {
        if (!testSlides.length) return;
        setTestimonialSlide((currentTestimonialIndex + dir + testSlides.length) % testSlides.length);
    };

    if (testSlides.length > 1) {
        setInterval(() => {
            setTestimonialSlide((currentTestimonialIndex + 1) % testSlides.length);
        }, 6000);
    }

    (function initStatsCounters() {
        const parseNum = (val, fallback) => {
            const n = parseFloat(val);
            return Number.isFinite(n) ? n : fallback;
        };
        const stats = [
            { id: 'counter-travellers', target: parseNum(@json($site['home_stat1_num']), 15), decimal: String(@json($site['home_stat1_num'])).includes('.') ? 1 : 0 },
            { id: 'counter-itineraries', target: parseNum(@json($site['home_stat2_num']), 120), decimal: String(@json($site['home_stat2_num'])).includes('.') ? 1 : 0 },
            { id: 'counter-experience', target: parseNum(@json($site['home_stat3_num']), 14), decimal: String(@json($site['home_stat3_num'])).includes('.') ? 1 : 0 },
            { id: 'counter-rating', target: parseNum(@json($site['home_stat4_num']), 4.9), decimal: String(@json($site['home_stat4_num'])).includes('.') ? 1 : 0 }
        ];

        const countDuration = 2200;
        const holdDuration = 3800;
        const cycleDuration = countDuration + holdDuration;
        let animFrame = null;
        let cycleStart = null;

        function easeOutCubic(t) {
            return 1 - Math.pow(1 - t, 3);
        }

        function step(timestamp) {
            if (!cycleStart) cycleStart = timestamp;
            const elapsed = (timestamp - cycleStart) % cycleDuration;

            stats.forEach(stat => {
                const el = document.getElementById(stat.id);
                if (!el) return;

                if (elapsed < countDuration) {
                    const progress = elapsed / countDuration;
                    const val = stat.target * easeOutCubic(progress);
                    el.textContent = stat.decimal > 0 ? val.toFixed(stat.decimal) : Math.round(val);
                } else {
                    el.textContent = stat.decimal > 0 ? stat.target.toFixed(stat.decimal) : stat.target;
                }
            });

            animFrame = requestAnimationFrame(step);
        }

        animFrame = requestAnimationFrame(step);

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                if (animFrame) cancelAnimationFrame(animFrame);
            } else {
                cycleStart = null;
                animFrame = requestAnimationFrame(step);
            }
        });
    })();
</script>
@endpush
