@php
    $siteLogo = \App\Services\SiteContent::imageUrl('site_logo', 'images/logo.png');
    $footerLogo = \App\Services\SiteContent::imageUrl('footer_logo', 'images/logo.png');
    $siteName = $site['site_name'] ?? 'Hills Home Travels';
    $sitePhone = $site['phone'] ?? '9088877795';
    $sitePhoneClean = preg_replace('/[^0-9+]/', '', $sitePhone);
    $siteWa = preg_replace('/[^0-9]/', '', $site['whatsapp'] ?? '919088877795');
    $siteWaDisplay = $site['whatsapp_display'] ?? $sitePhone;
    $siteWaMsg = rawurlencode($site['whatsapp_default_msg'] ?? 'Hello Hills Home Travels, I would like to plan a trip.');
    $siteEmail = $site['email'] ?? 'hillshome2000@gmail.com';
    $siteLocation = $site['location_text'] ?? 'Serving Darjeeling, Sikkim, North Bengal & all of India';
    $showFloating = ($site['show_floating_buttons'] ?? '1') === '1';
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $siteName . ' — ' . ($site['site_tagline'] ?? 'Explore the World, Create Unforgettable Memories'))</title>
    <meta name="description" content="@yield('meta_description', $site['footer_description'] ?? 'Hills Home — your trusted travel partner for unforgettable journeys across India and beyond.')">
    <meta name="keywords" content="Darjeeling tour packages, Sikkim travel, Kashmir trips, North East India tours, Dooars jungle safari, Hills Home Travels">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ $siteLogo }}">
    <link rel="apple-touch-icon" href="{{ $siteLogo }}">

    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: hsl(144, 30%, 98%);
            color: hsl(160, 30%, 12%);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-emerald-600 selection:text-white pt-20">

    <!-- Flash Toast Notification -->
    @if(session('success'))
        <div id="flashToast" class="fixed top-24 right-5 z-50 flex items-center gap-3 bg-emerald-800 text-white px-5 py-3.5 rounded-2xl shadow-float border border-emerald-600/40 transition-all">
            <svg class="w-5 h-5 text-emerald-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
            <button onclick="document.getElementById('flashToast').remove()" class="ml-2 text-white/70 hover:text-white text-lg">&times;</button>
        </div>
    @endif

    <!-- Fixed Header / Navigation -->
    <header id="mainHeader" class="fixed top-0 inset-x-0 z-50 transition-all duration-300 bg-white shadow-soft py-3">
        <div class="container-px mx-auto max-w-7xl flex items-center justify-between gap-4">
            
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ $siteLogo }}" alt="{{ $siteName }}" class="h-11 w-auto sm:h-12 rounded-lg object-contain shadow-sm">
            </a>

            <!-- Desktop Nav Links -->
            <nav class="hidden lg:flex items-center gap-1">
                <a href="{{ route('home') }}" 
                   class="relative px-4 py-2 text-sm font-medium rounded-full transition-colors {{ request()->routeIs('home') ? 'text-primary font-semibold' : 'text-foreground/70 hover:text-primary' }}">
                    {{ $site['nav_home'] ?? 'Home' }}
                    @if(request()->routeIs('home'))
                        <span class="absolute left-1/2 -bottom-0.5 h-1 w-1 -translate-x-1/2 rounded-full bg-primary"></span>
                    @endif
                </a>

                <a href="{{ route('about') }}" 
                   class="relative px-4 py-2 text-sm font-medium rounded-full transition-colors {{ request()->routeIs('about') ? 'text-primary font-semibold' : 'text-foreground/70 hover:text-primary' }}">
                    {{ $site['nav_about'] ?? 'About Us' }}
                    @if(request()->routeIs('about'))
                        <span class="absolute left-1/2 -bottom-0.5 h-1 w-1 -translate-x-1/2 rounded-full bg-primary"></span>
                    @endif
                </a>

                <a href="{{ route('packages.index') }}" 
                   class="relative px-4 py-2 text-sm font-medium rounded-full transition-colors {{ request()->routeIs('packages.*') ? 'text-primary font-semibold' : 'text-foreground/70 hover:text-primary' }}">
                    {{ $site['nav_packages'] ?? 'Tour Packages' }}
                    @if(request()->routeIs('packages.*'))
                        <span class="absolute left-1/2 -bottom-0.5 h-1 w-1 -translate-x-1/2 rounded-full bg-primary"></span>
                    @endif
                </a>

                <a href="{{ route('services') }}" 
                   class="relative px-4 py-2 text-sm font-medium rounded-full transition-colors {{ request()->routeIs('services') ? 'text-primary font-semibold' : 'text-foreground/70 hover:text-primary' }}">
                    {{ $site['nav_services'] ?? 'Services' }}
                    @if(request()->routeIs('services'))
                        <span class="absolute left-1/2 -bottom-0.5 h-1 w-1 -translate-x-1/2 rounded-full bg-primary"></span>
                    @endif
                </a>

                <a href="{{ route('gallery') }}" 
                   class="relative px-4 py-2 text-sm font-medium rounded-full transition-colors {{ request()->routeIs('gallery') ? 'text-primary font-semibold' : 'text-foreground/70 hover:text-primary' }}">
                    {{ $site['nav_gallery'] ?? 'Gallery' }}
                    @if(request()->routeIs('gallery'))
                        <span class="absolute left-1/2 -bottom-0.5 h-1 w-1 -translate-x-1/2 rounded-full bg-primary"></span>
                    @endif
                </a>

                <a href="{{ route('contact') }}" 
                   class="relative px-4 py-2 text-sm font-medium rounded-full transition-colors {{ request()->routeIs('contact') ? 'text-primary font-semibold' : 'text-foreground/70 hover:text-primary' }}">
                    {{ $site['nav_contact'] ?? 'Contact Us' }}
                    @if(request()->routeIs('contact'))
                        <span class="absolute left-1/2 -bottom-0.5 h-1 w-1 -translate-x-1/2 rounded-full bg-primary"></span>
                    @endif
                </a>
            </nav>

            <!-- Right Header Actions: Phone & Book Now -->
            <div class="hidden lg:flex items-center gap-4">
                <a href="tel:{{ $sitePhoneClean }}" class="flex items-center gap-2 text-sm font-semibold text-foreground/80 hover:text-primary transition-colors">
                    <svg class="h-4 w-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>{{ $sitePhone }}</span>
                </a>

                <button onclick="openBookingDrawer()" class="inline-flex items-center gap-2 rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-white shadow-soft hover:bg-primary-light transition-all">
                    {{ $site['header_cta_text'] ?? 'Book Now' }}
                </button>
            </div>

            <!-- Mobile Menu Toggle Button -->
            <button id="mobileMenuBtn" aria-label="Toggle Menu" class="lg:hidden inline-flex items-center justify-center h-11 w-11 rounded-full bg-white shadow-soft text-primary">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>

        <!-- Mobile Drawer Menu -->
        <div id="mobileMenu" class="hidden lg:hidden border-t border-border bg-white px-6 py-5 space-y-3 shadow-lg">
            <a href="{{ route('home') }}" class="block text-sm font-semibold py-1.5 {{ request()->routeIs('home') ? 'text-primary' : 'text-foreground/80' }}">{{ $site['nav_home'] ?? 'Home' }}</a>
            <a href="{{ route('about') }}" class="block text-sm font-semibold py-1.5 {{ request()->routeIs('about') ? 'text-primary' : 'text-foreground/80' }}">{{ $site['nav_about'] ?? 'About Us' }}</a>
            <a href="{{ route('packages.index') }}" class="block text-sm font-semibold py-1.5 {{ request()->routeIs('packages.*') ? 'text-primary' : 'text-foreground/80' }}">{{ $site['nav_packages'] ?? 'Tour Packages' }}</a>
            <a href="{{ route('services') }}" class="block text-sm font-semibold py-1.5 {{ request()->routeIs('services') ? 'text-primary' : 'text-foreground/80' }}">{{ $site['nav_services'] ?? 'Services' }}</a>
            <a href="{{ route('gallery') }}" class="block text-sm font-semibold py-1.5 {{ request()->routeIs('gallery') ? 'text-primary' : 'text-foreground/80' }}">{{ $site['nav_gallery'] ?? 'Gallery' }}</a>
            <a href="{{ route('contact') }}" class="block text-sm font-semibold py-1.5 {{ request()->routeIs('contact') ? 'text-primary' : 'text-foreground/80' }}">{{ $site['nav_contact'] ?? 'Contact Us' }}</a>

            <div class="pt-4 border-t border-border flex flex-col gap-3">
                <a href="tel:{{ $sitePhoneClean }}" class="flex items-center gap-2 text-sm font-semibold text-foreground">
                    <svg class="h-4 w-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>{{ $sitePhone }}</span>
                </a>
                <button onclick="openBookingDrawer()" class="w-full rounded-full bg-primary py-2.5 text-sm font-semibold text-white shadow-soft">
                    {{ $site['header_cta_text'] ?? 'Book Now' }}
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content Slot -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Slide-over Right Drawer: Book Your Trip -->
    <div id="bookingDrawerBackdrop" class="fixed inset-0 z-[60] bg-black/50 backdrop-blur-sm hidden" onclick="closeBookingDrawer()"></div>

    <aside id="bookingDrawer" class="fixed right-0 top-0 z-[70] h-full w-full max-w-md bg-white shadow-float overflow-y-auto transform transition-transform duration-300 translate-x-full">
        <!-- Drawer Header -->
        <div class="sticky top-0 z-10 flex items-center justify-between bg-primary px-6 py-4 text-white">
            <div>
                <h3 class="text-lg font-bold">Book Your Trip</h3>
                <p class="text-xs text-emerald-100/80 mt-0.5">Fill in your details — we'll confirm shortly.</p>
            </div>
            <button onclick="closeBookingDrawer()" class="rounded-full p-2 hover:bg-white/15 transition-colors text-white text-xl" aria-label="Close">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Success Message inside Drawer -->
        <div id="drawerSuccessView" class="hidden flex flex-col items-center justify-center px-8 py-20 text-center">
            <div class="mb-5 h-16 w-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h4 class="text-2xl font-bold text-foreground">Booking Query Sent!</h4>
            <p id="drawerSuccessMsg" class="mt-2 text-sm text-muted-foreground">Our travel team will contact you shortly to confirm your trip.</p>
            <button onclick="closeBookingDrawer()" class="mt-6 rounded-full bg-primary px-6 py-2.5 text-sm font-semibold text-white">
                Done
            </button>
        </div>

        <!-- Form Body -->
        <form id="drawerBookingForm" method="POST" action="{{ route('inquiries.store') }}" onsubmit="handleDrawerSubmit(event)" class="px-6 py-6 space-y-4">
            @csrf
            <input type="hidden" name="type" value="booking">

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-foreground/70">Full Name *</label>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <input type="text" name="full_name" required placeholder="Your full name" class="w-full rounded-xl border border-border bg-white pl-10 pr-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground/70 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-foreground/70">Contact Number *</label>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <input type="tel" name="contact_number" required placeholder="10-digit mobile number" class="w-full rounded-xl border border-border bg-white pl-10 pr-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground/70 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-foreground/70">From</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <input type="text" name="from_location" placeholder="Departure" class="w-full rounded-xl border border-border bg-white pl-10 pr-3 py-2.5 text-sm text-foreground placeholder:text-muted-foreground/70 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-foreground/70">Destination</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                        <input type="text" name="destination" placeholder="Where to" class="w-full rounded-xl border border-border bg-white pl-10 pr-3 py-2.5 text-sm text-foreground placeholder:text-muted-foreground/70 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-foreground/70">Members</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <input type="number" name="members" value="1" min="1" class="w-full rounded-xl border border-border bg-white pl-10 pr-3 py-2.5 text-sm text-foreground focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-foreground/70">Travel Date</label>
                    <div class="relative">
                        <input type="date" name="travel_date" class="w-full rounded-xl border border-border bg-white px-3 py-2.5 text-sm text-foreground focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                    </div>
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-foreground/70">Selected Tour Package</label>
                <input type="text" id="drawerPackageName" name="package_name" placeholder="Package name" class="w-full rounded-xl border border-border bg-gray-50 px-4 py-2.5 text-sm text-foreground focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
            </div>

            <div class="pt-2 space-y-2.5">
                <button type="submit" id="drawerSubmitBtn" class="w-full rounded-xl bg-primary py-3.5 text-sm font-semibold text-white shadow-soft hover:bg-primary-light transition-all flex items-center justify-center gap-2">
                    <span>Submit Booking Query</span>
                </button>

                <button type="button" onclick="bookViaWhatsAppDirect()" class="w-full rounded-xl bg-[#25D366] py-3.5 text-sm font-semibold text-white flex items-center justify-center gap-2 hover:brightness-105 transition-all">
                    <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 2C6.495 2 2 6.495 2 12.031c0 1.968.568 3.805 1.554 5.358L2 22l4.773-1.523A9.974 9.974 0 0012.031 22C17.568 22 22 17.505 22 12.031 22 6.495 17.568 2 12.031 2zm5.79 14.394c-.24.673-1.397 1.285-1.928 1.365-.497.075-1.144.108-3.411-.83-2.902-1.201-4.757-4.148-4.901-4.341-.143-.193-1.168-1.553-1.168-2.96 0-1.408.736-2.099.997-2.387.261-.287.57-.359.761-.359.19 0 .381.002.548.01.177.009.414-.067.648.495.24.575.814 1.986.885 2.13.072.143.12.311.024.498-.096.186-.144.3-.287.467-.144.167-.302.373-.432.5-.144.144-.294.3-.127.587.167.287.742 1.226 1.593 1.984 1.096.976 2.02 1.278 2.308 1.422.287.144.455.12.623-.072.167-.193.717-.837.909-1.125.19-.287.382-.24.644-.144.263.096 1.666.786 1.953.93.287.144.478.215.548.334.072.12.072.694-.168 1.367z"/></svg>
                    <span>Book via WhatsApp</span>
                </button>
            </div>
        </form>
    </aside>

    <!-- Floating Action Buttons (WhatsApp & Call) -->
    @if($showFloating)
        <div class="fixed right-4 sm:right-6 bottom-20 sm:bottom-6 z-40 flex flex-col gap-3">
            <a href="https://wa.me/{{ $siteWa }}?text={{ $siteWaMsg }}" target="_blank" rel="noreferrer" 
               aria-label="Chat on WhatsApp"
               class="group relative flex h-12 w-12 sm:h-14 sm:w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-float hover:scale-110 transition-transform duration-200">
                <svg class="h-6 w-6 sm:h-7 sm:w-7 fill-current" viewBox="0 0 24 24"><path d="M12.031 2C6.495 2 2 6.495 2 12.031c0 1.968.568 3.805 1.554 5.358L2 22l4.773-1.523A9.974 9.974 0 0012.031 22C17.568 22 22 17.505 22 12.031 22 6.495 17.568 2 12.031 2zm5.79 14.394c-.24.673-1.397 1.285-1.928 1.365-.497.075-1.144.108-3.411-.83-2.902-1.201-4.757-4.148-4.901-4.341-.143-.193-1.168-1.553-1.168-2.96 0-1.408.736-2.099.997-2.387.261-.287.57-.359.761-.359.19 0 .381.002.548.01.177.009.414-.067.648.495.24.575.814 1.986.885 2.13.072.143.12.311.024.498-.096.186-.144.3-.287.467-.144.167-.302.373-.432.5-.144.144-.294.3-.127.587.167.287.742 1.226 1.593 1.984 1.096.976 2.02 1.278 2.308 1.422.287.144.455.12.623-.072.167-.193.717-.837.909-1.125.19-.287.382-.24.644-.144.263.096 1.666.786 1.953.93.287.144.478.215.548.334.072.12.072.694-.168 1.367z"/></svg>
                <span class="pointer-events-none absolute right-full mr-3 hidden sm:group-hover:block whitespace-nowrap rounded-lg bg-foreground px-3 py-1.5 text-xs font-medium text-white shadow-soft">Chat with us</span>
            </a>

            <a href="tel:{{ $sitePhoneClean }}" aria-label="Call now" 
               class="group relative flex h-12 w-12 sm:h-14 sm:w-14 items-center justify-center rounded-full bg-primary text-white shadow-float hover:scale-110 transition-transform duration-200">
                <svg class="h-6 w-6 sm:h-7 sm:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                <span class="pointer-events-none absolute right-full mr-3 hidden sm:group-hover:block whitespace-nowrap rounded-lg bg-foreground px-3 py-1.5 text-xs font-medium text-white shadow-soft">Call now</span>
            </a>
        </div>
    @endif

    <!-- Scroll To Top Button -->
    <button id="scrollToTopBtn" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
            class="scroll-to-top-btn" 
            aria-label="Scroll to top" 
            title="Back to top">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/>
        </svg>
    </button>

    <!-- Footer -->
    <footer class="bg-[hsl(160_50%_10%)] text-emerald-50/80 pt-16 pb-12 border-t border-emerald-950">
        <div class="container-px mx-auto max-w-7xl">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4 pb-12 border-b border-white/10">
                
                <!-- Col 1: Brand & Logo -->
                <div class="space-y-4">
                    <img src="{{ $footerLogo }}" alt="{{ $siteName }}" class="h-14 w-auto rounded-lg object-contain">
                    <p class="text-sm leading-relaxed text-emerald-50/70 max-w-xs">
                        {{ $site['footer_description'] ?? '' }}
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <a href="{{ $site['social_facebook'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 hover:bg-emerald-500 text-white transition-colors">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M9 8H6v4h3v12h5V12h3.642L18 8h-4V6.333C14 5.374 14.5 5 15.5 5H18V0h-3.808C10.597 0 9 1.583 9 4.615V8z"/></svg>
                        </a>
                        <a href="{{ $site['social_instagram'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 hover:bg-emerald-500 text-white transition-colors">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="{{ $site['social_youtube'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 hover:bg-emerald-500 text-white transition-colors">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                        <a href="{{ $site['social_telegram'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 hover:bg-emerald-500 text-white transition-colors">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295-.002 0-.003 0-.005 0l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.643-.204-.657-.643.136-.953l11.57-4.458c.538-.196 1.006.128.832.941z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Company -->
                <div>
                    <h4 class="text-white font-semibold mb-4 text-base">Company</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-emerald-300 transition-colors">{{ $site['nav_home'] ?? 'Home' }}</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-emerald-300 transition-colors">{{ $site['nav_about'] ?? 'About Us' }}</a></li>
                        <li><a href="{{ route('packages.index') }}" class="hover:text-emerald-300 transition-colors">{{ $site['nav_packages'] ?? 'Tour Packages' }}</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-emerald-300 transition-colors">{{ $site['nav_services'] ?? 'Services' }}</a></li>
                        <li><a href="{{ route('gallery') }}" class="hover:text-emerald-300 transition-colors">{{ $site['nav_gallery'] ?? 'Gallery' }}</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-emerald-300 transition-colors">{{ $site['nav_contact'] ?? 'Contact Us' }}</a></li>
                    </ul>
                </div>

                <!-- Col 3: Services -->
                <div>
                    <h4 class="text-white font-semibold mb-4 text-base">Services</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('group-tours') }}" class="hover:text-emerald-300 transition-colors">{{ $site['services_item_1_title'] ?? 'Group Tour' }}</a></li>
                        <li><a href="{{ route('packages.index') }}" class="hover:text-emerald-300 transition-colors">{{ $site['services_item_2_title'] ?? 'Customised Tour' }}</a></li>
                        <li><a href="{{ route('corporate-tours') }}" class="hover:text-emerald-300 transition-colors">{{ $site['services_item_3_title'] ?? 'Corporate Tour' }}</a></li>
                        <li><a href="{{ route('excursions') }}" class="hover:text-emerald-300 transition-colors">{{ $site['services_item_4_title'] ?? 'Excursion' }}</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-emerald-300 transition-colors">{{ $site['services_item_5_title'] ?? 'Hotel Booking' }}</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-emerald-300 transition-colors">{{ $site['services_item_6_title'] ?? 'Car Booking' }}</a></li>
                    </ul>
                </div>

                <!-- Col 4: Contact -->
                <div>
                    <h4 class="text-white font-semibold mb-4 text-base">Contact</h4>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-emerald-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            <a href="https://wa.me/{{ $siteWa }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">WhatsApp: {{ $siteWaDisplay }}</a>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-emerald-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:{{ $sitePhoneClean }}" class="hover:text-white transition-colors">Call: {{ $sitePhone }}</a>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-emerald-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:{{ $siteEmail }}" class="hover:text-white transition-colors break-all">{{ $siteEmail }}</a>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-emerald-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>{{ $siteLocation }}</span>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Bottom Sub-bar -->
            <div class="mt-8 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-emerald-50/60">
                <p>© {{ date('Y') }} {{ $site['footer_copyright'] ?? 'Hills Home Tours & Travels. All rights reserved.' }}</p>
                <div class="flex items-center gap-5">
                    <a href="{{ route('about') }}" class="hover:text-white transition-colors">About</a>
                    <a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact</a>
                    <a href="{{ route('privacy') }}" class="hover:text-white transition-colors">Privacy</a>
                    <a href="{{ route('terms') }}" class="hover:text-white transition-colors">Terms</a>
                    <a href="{{ route('login') }}" class="hover:text-white transition-colors">Admin</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript for Mobile Menu, Drawer, and WhatsApp Handover -->
    <script>
        const SITE_WA_NUMBER = @json($siteWa);
        const SITE_BRAND_NAME = @json($siteName);

        window.addEventListener('scroll', () => {
            const header = document.getElementById('mainHeader');
            if (header) {
                if (window.scrollY > 20) {
                    header.classList.remove('py-3');
                    header.classList.add('py-2');
                } else {
                    header.classList.remove('py-2');
                    header.classList.add('py-3');
                }
            }
        });

        const mobileBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (mobileBtn && mobileMenu) {
            mobileBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        function openBookingDrawer(packageName = '', destination = '') {
            const backdrop = document.getElementById('bookingDrawerBackdrop');
            const drawer = document.getElementById('bookingDrawer');
            const pkgInput = document.getElementById('drawerPackageName');
            const destInput = document.querySelector('#drawerBookingForm input[name="destination"]');
            const successView = document.getElementById('drawerSuccessView');
            const form = document.getElementById('drawerBookingForm');

            if (pkgInput) pkgInput.value = packageName;
            if (destInput && destination) destInput.value = destination;

            if (successView) successView.classList.add('hidden');
            if (form) form.classList.remove('hidden');

            if (backdrop && drawer) {
                backdrop.classList.add('is-open');
                backdrop.classList.remove('hidden');
                drawer.classList.add('is-open');
                drawer.classList.remove('translate-x-full');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeBookingDrawer() {
            const backdrop = document.getElementById('bookingDrawerBackdrop');
            const drawer = document.getElementById('bookingDrawer');
            if (backdrop && drawer) {
                drawer.classList.remove('is-open');
                drawer.classList.add('translate-x-full');
                backdrop.classList.remove('is-open');
                backdrop.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        function openBookingModal(pkg = '', dest = '') {
            openBookingDrawer(pkg, dest);
        }

        async function handleDrawerSubmit(e) {
            e.preventDefault();
            const form = e.target;
            const btn = document.getElementById('drawerSubmitBtn');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = 'Submitting...';

            const formData = new FormData(form);

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await res.json();
                if (data.success) {
                    form.classList.add('hidden');
                    const successView = document.getElementById('drawerSuccessView');
                    const msg = document.getElementById('drawerSuccessMsg');
                    if (msg) {
                        msg.textContent = `Thank you, ${formData.get('full_name')}. Our travel team will contact you on ${formData.get('contact_number')} shortly to confirm your trip.`;
                    }
                    if (successView) successView.classList.remove('hidden');
                    form.reset();
                } else {
                    alert(data.message || 'Something went wrong. Please reach out via WhatsApp.');
                }
            } catch (err) {
                form.submit();
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }

        function bookViaWhatsAppDirect() {
            const form = document.getElementById('drawerBookingForm');
            const name = form.querySelector('input[name="full_name"]').value || 'Traveller';
            const phone = form.querySelector('input[name="contact_number"]').value || '';
            const pkg = form.querySelector('input[name="package_name"]').value || 'Tour Package';
            const from = form.querySelector('input[name="from_location"]').value || '';
            const dest = form.querySelector('input[name="destination"]').value || '';
            const members = form.querySelector('input[name="members"]').value || '1';
            const date = form.querySelector('input[name="travel_date"]').value || '';
            let msg = `Hello ${encodeURIComponent(SITE_BRAND_NAME)}!%0A`
                    + `I would like to book a tour.%0A`
                    + `Package: ${encodeURIComponent(pkg)}%0A`
                    + `Name: ${encodeURIComponent(name)}%0A`
                    + `Contact: ${encodeURIComponent(phone)}%0A`;
            if (from) msg += `From: ${encodeURIComponent(from)}%0A`;
            if (dest) msg += `Destination: ${encodeURIComponent(dest)}%0A`;
            if (members) msg += `Members: ${encodeURIComponent(members)}%0A`;
            if (date) msg += `Travel Date: ${encodeURIComponent(date)}%0A`;

            window.open(`https://wa.me/${SITE_WA_NUMBER}?text=${msg}`, '_blank');
        }

        async function handleBookingSubmit(e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);

            try {
                await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
            } catch (_) {}

            const name = formData.get('full_name') || 'Traveller';
            const phone = formData.get('contact_number') || '';
            const from = formData.get('from_location') || '';
            const dest = formData.get('destination') || '';
            const members = formData.get('members') || '1';
            const message = formData.get('message') || '';
            const type = formData.get('type') || 'Inquiry';

            let msg = `Hello ${encodeURIComponent(SITE_BRAND_NAME)}!%0A`
                    + `New Inquiry (${encodeURIComponent(type)}):%0A`
                    + `Name: ${encodeURIComponent(name)}%0A`
                    + `Contact: ${encodeURIComponent(phone)}%0A`;
            if (from) msg += `From: ${encodeURIComponent(from)}%0A`;
            if (dest) msg += `Destination: ${encodeURIComponent(dest)}%0A`;
            if (members) msg += `Members: ${encodeURIComponent(members)}%0A`;
            if (message) msg += `Note: ${encodeURIComponent(message)}%0A`;

            form.reset();
            window.open(`https://wa.me/${SITE_WA_NUMBER}?text=${msg}`, '_blank');
        }

        const scrollToTopBtn = document.getElementById('scrollToTopBtn');
        window.addEventListener('scroll', () => {
            if (scrollToTopBtn) {
                if (window.scrollY > 250) {
                    scrollToTopBtn.classList.add('is-visible');
                } else {
                    scrollToTopBtn.classList.remove('is-visible');
                }
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeBookingDrawer();
        });
    </script>
    <script src="{{ asset('js/card-slider.js') }}"></script>

    @stack('scripts')
</body>
</html>
