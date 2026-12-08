@php
    $adminLogo = \App\Services\SiteContent::imageUrl('site_logo', 'images/logo.png');
    $brandName = $site['site_name'] ?? 'Hills Home Travels';
    $newInquiriesCount = \App\Models\Inquiry::where('status', 'new')->count();
    $packagesCount = \App\Models\TourPackage::count();
    $categoriesCount = \App\Models\Category::count();
    $galleryCount = \App\Models\GalleryImage::count();
    $testimonialsCount = \App\Models\Testimonial::count();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') — {{ $brandName }}</title>

    <link rel="icon" type="image/png" href="{{ $adminLogo }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>
<body>
<div class="adm-shell">

    <!-- Mobile Backdrop -->
    <div id="admBackdrop" class="adm-backdrop" onclick="closeAdminSidebar()"></div>

    <!-- Left Slide-Out Navigation Menu (Page-Wise & Section-Wise CMS) -->
    <aside id="admSidebar" class="adm-sidebar" aria-label="Admin Navigation">
        <!-- Brand Header -->
        <div class="adm-brand">
            <a href="{{ route('admin.dashboard') }}" class="adm-brand-left">
                <img src="{{ $adminLogo }}" alt="{{ $brandName }}" class="adm-brand-logo">
                <div style="min-width:0">
                    <div class="adm-brand-title">{{ $brandName }}</div>
                    <div class="adm-brand-sub">
                        <span class="adm-brand-dot"></span>
                        <span>CMS Studio</span>
                    </div>
                </div>
            </a>
            <button type="button" class="adm-close-mobile" onclick="closeAdminSidebar()" aria-label="Close menu">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Scrollable Collapsible Groups -->
        <nav class="adm-nav-scroll">

            <!-- Group 1: Overview -->
            <div class="adm-nav-group">
                <button type="button" class="adm-nav-group-btn" onclick="toggleNavGroup(this)">
                    <span>Overview</span>
                    <svg class="chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="adm-nav-group-items">
                    <a href="{{ route('admin.dashboard') }}" class="adm-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                        <span class="adm-nav-link-main">
                            <span class="adm-nav-ico ico-indigo">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            </span>
                            <span>Dashboard</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.inquiries') }}" class="adm-nav-link {{ request()->routeIs('admin.inquiries*') ? 'is-active' : '' }}">
                        <span class="adm-nav-link-main">
                            <span class="adm-nav-ico ico-rose">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                            </span>
                            <span>Inquiries & Bookings</span>
                        </span>
                        @if($newInquiriesCount > 0)
                            <span class="adm-nav-badge">{{ $newInquiriesCount }}</span>
                        @endif
                    </a>
                </div>
            </div>

            <!-- Group 2: Header, Logo & Global -->
            <div class="adm-nav-group">
                <button type="button" class="adm-nav-group-btn" onclick="toggleNavGroup(this)">
                    <span>Header, Logo & Global</span>
                    <svg class="chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="adm-nav-group-items">
                    <a href="{{ route('admin.pages.global') }}" class="adm-nav-link {{ request()->routeIs('admin.pages.global') ? 'is-active' : '' }}">
                        <span class="adm-nav-link-main">
                            <span class="adm-nav-ico ico-amber">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3" stroke-width="2"/></svg>
                            </span>
                            <span>Header, Logo, Phone & Footer</span>
                        </span>
                    </a>
                </div>
            </div>

            <!-- Group 3: Pages (Page-by-Page & Section-by-Section Editor) -->
            <div class="adm-nav-group">
                <button type="button" class="adm-nav-group-btn" onclick="toggleNavGroup(this)">
                    <span>Website Pages (Section Editor)</span>
                    <svg class="chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="adm-nav-group-items">
                    <a href="{{ route('admin.pages.home') }}" class="adm-nav-link {{ request()->routeIs('admin.pages.home') ? 'is-active' : '' }}">
                        <span class="adm-nav-link-main">
                            <span class="adm-nav-ico ico-emerald">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
                            </span>
                            <span>Home Page</span>
                        </span>
                        <span class="adm-nav-subbadge">9 sec</span>
                    </a>

                    <a href="{{ route('admin.pages.about') }}" class="adm-nav-link {{ request()->routeIs('admin.pages.about') ? 'is-active' : '' }}">
                        <span class="adm-nav-link-main">
                            <span class="adm-nav-ico ico-sky">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                            <span>About Us Page</span>
                        </span>
                        <span class="adm-nav-subbadge">5 sec</span>
                    </a>

                    <a href="{{ route('admin.pages.services') }}" class="adm-nav-link {{ request()->routeIs('admin.pages.services') ? 'is-active' : '' }}">
                        <span class="adm-nav-link-main">
                            <span class="adm-nav-ico ico-violet">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <span>Services Page</span>
                        </span>
                        <span class="adm-nav-subbadge">3 sec</span>
                    </a>

                    <a href="{{ route('admin.pages.packages-page') }}" class="adm-nav-link {{ request()->routeIs('admin.pages.packages-page') ? 'is-active' : '' }}">
                        <span class="adm-nav-link-main">
                            <span class="adm-nav-ico ico-orange">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            </span>
                            <span>Tour Packages Page</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.pages.gallery-page') }}" class="adm-nav-link {{ request()->routeIs('admin.pages.gallery-page') ? 'is-active' : '' }}">
                        <span class="adm-nav-link-main">
                            <span class="adm-nav-ico ico-pink">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </span>
                            <span>Gallery Page</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.pages.contact') }}" class="adm-nav-link {{ request()->routeIs('admin.pages.contact') ? 'is-active' : '' }}">
                        <span class="adm-nav-link-main">
                            <span class="adm-nav-ico ico-teal">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </span>
                            <span>Contact Us Page</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.pages.specialty-tours') }}" class="adm-nav-link {{ request()->routeIs('admin.pages.specialty-tours') ? 'is-active' : '' }}">
                        <span class="adm-nav-link-main">
                            <span class="adm-nav-ico ico-cyan">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </span>
                            <span>Group / Corp / Excursions</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.pages.legal') }}" class="adm-nav-link {{ request()->routeIs('admin.pages.legal') ? 'is-active' : '' }}">
                        <span class="adm-nav-link-main">
                            <span class="adm-nav-ico ico-indigo">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </span>
                            <span>Terms & Privacy Pages</span>
                        </span>
                    </a>
                </div>
            </div>

            <!-- Group 4: Content CRUD Managers -->
            <div class="adm-nav-group">
                <button type="button" class="adm-nav-group-btn" onclick="toggleNavGroup(this)">
                    <span>Content CRUD & Uploads</span>
                    <svg class="chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="adm-nav-group-items">
                    <a href="{{ route('admin.packages.index') }}" class="adm-nav-link {{ request()->routeIs('admin.packages*') ? 'is-active' : '' }}">
                        <span class="adm-nav-link-main">
                            <span class="adm-nav-ico ico-sky">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            </span>
                            <span>Tour Packages</span>
                        </span>
                        <span class="adm-nav-subbadge">{{ $packagesCount }}</span>
                    </a>

                    <a href="{{ route('admin.categories.index') }}" class="adm-nav-link {{ request()->routeIs('admin.categories*') ? 'is-active' : '' }}">
                        <span class="adm-nav-link-main">
                            <span class="adm-nav-ico ico-emerald">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </span>
                            <span>Categories</span>
                        </span>
                        <span class="adm-nav-subbadge">{{ $categoriesCount }}</span>
                    </a>

                    <a href="{{ route('admin.gallery.index') }}" class="adm-nav-link {{ request()->routeIs('admin.gallery*') ? 'is-active' : '' }}">
                        <span class="adm-nav-link-main">
                            <span class="adm-nav-ico ico-pink">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </span>
                            <span>Gallery Photos</span>
                        </span>
                        <span class="adm-nav-subbadge">{{ $galleryCount }}</span>
                    </a>

                    <a href="{{ route('admin.testimonials.index') }}" class="adm-nav-link {{ request()->routeIs('admin.testimonials*') ? 'is-active' : '' }}">
                        <span class="adm-nav-link-main">
                            <span class="adm-nav-ico ico-amber">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            </span>
                            <span>Testimonials</span>
                        </span>
                        <span class="adm-nav-subbadge">{{ $testimonialsCount }}</span>
                    </a>
                </div>
            </div>

            <!-- Group 5: Account -->
            <div class="adm-nav-group">
                <button type="button" class="adm-nav-group-btn" onclick="toggleNavGroup(this)">
                    <span>Admin Account</span>
                    <svg class="chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="adm-nav-group-items">
                    <a href="{{ route('admin.account') }}" class="adm-nav-link {{ request()->routeIs('admin.account*') ? 'is-active' : '' }}">
                        <span class="adm-nav-link-main">
                            <span class="adm-nav-ico ico-violet">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </span>
                            <span>Login ID & Password</span>
                        </span>
                    </a>
                </div>
            </div>
        </nav>

        <!-- Sidebar Footer -->
        <div class="adm-sidebar-footer">
            <a href="{{ route('home') }}" target="_blank" class="adm-sidebar-site-btn">
                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>View Live Website</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="adm-logout-btn">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="adm-main-wrap">
        <!-- Sticky Topbar -->
        <header class="adm-topbar">
            <div class="adm-topbar-left">
                <button type="button" class="adm-hamburger" onclick="openAdminSidebar()" aria-label="Open menu">
                    <svg width="21" height="21" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div style="min-width:0">
                    <h1 class="adm-page-title">@yield('page_title', 'Dashboard Overview')</h1>
                    @hasSection('page_subtitle')
                        <p class="adm-page-subtitle">@yield('page_subtitle')</p>
                    @endif
                </div>
            </div>

            <div class="adm-topbar-right">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-soft-emerald" title="Open live site">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span class="adm-user-label">Live Site</span>
                </a>
                <a href="{{ route('admin.account') }}" class="adm-user-pill">
                    <span class="adm-user-avatar">{{ strtoupper(substr(Auth::user()->username ?? Auth::user()->name ?? 'A', 0, 1)) }}</span>
                    <span class="adm-user-label">{{ Auth::user()->username ?? Auth::user()->name ?? 'Admin' }}</span>
                </a>
            </div>
        </header>

        <!-- Content Slot -->
        <main class="adm-content">
            @if(session('success'))
                <div class="adm-alert adm-alert-success">
                    <div class="flex-row">
                        <svg width="19" height="19" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" class="adm-alert-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="adm-alert adm-alert-error">
                    <span>{{ session('error') }}</span>
                    <button type="button" class="adm-alert-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div class="adm-alert adm-alert-error">
                    <div>
                        <strong>Please fix the following:</strong>
                        <ul style="margin:6px 0 0 18px;padding:0">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="adm-alert-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</div>

<script>
    function openAdminSidebar() {
        document.getElementById('admSidebar')?.classList.add('is-open');
        document.getElementById('admBackdrop')?.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    function closeAdminSidebar() {
        document.getElementById('admSidebar')?.classList.remove('is-open');
        document.getElementById('admBackdrop')?.classList.remove('is-open');
        document.body.style.overflow = '';
    }

    function toggleNavGroup(btn) {
        btn.closest('.adm-nav-group')?.classList.toggle('is-collapsed');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAdminSidebar();
            document.querySelectorAll('.adm-modal-backdrop.is-open').forEach((m) => m.classList.remove('is-open'));
        }
    });

    // Live Preview & Drag-and-Drop for ALL Direct Image Uploaders
    function initImageUploadBoxes() {
        document.querySelectorAll('[data-upload-box]').forEach((box) => {
            if (box.dataset.bound === '1') return;
            box.dataset.bound = '1';

            const input = box.querySelector('[data-upload-input]');
            const preview = box.querySelector('[data-upload-preview]');
            const meta = box.querySelector('[data-upload-meta]');

            const handleFiles = (files) => {
                if (!files || !files[0]) return;
                const file = files[0];
                if (!file.type.startsWith('image/')) return;
                const url = URL.createObjectURL(file);
                if (preview) preview.src = url;
                if (meta) {
                    const kb = Math.max(1, Math.round(file.size / 1024));
                    meta.textContent = `Selected: ${file.name} (${kb} KB) — ready to save`;
                    meta.classList.add('is-selected');
                }
            };

            input?.addEventListener('change', (e) => handleFiles(e.target.files));

            box.addEventListener('dragover', (e) => {
                e.preventDefault();
                box.classList.add('is-dragover');
            });
            box.addEventListener('dragleave', () => box.classList.remove('is-dragover'));
            box.addEventListener('drop', (e) => {
                e.preventDefault();
                box.classList.remove('is-dragover');
                if (e.dataTransfer?.files?.length && input) {
                    input.files = e.dataTransfer.files;
                    handleFiles(e.dataTransfer.files);
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', initImageUploadBoxes);
</script>
@stack('scripts')
</body>
</html>
