@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard Overview')
@section('page_subtitle', 'Customize every page, banner, logo, image & tour package from one colorful studio')

@section('content')

    <!-- Vibrant Welcome Hero Banner -->
    <div class="adm-hero-banner">
        <div class="adm-hero-inner">
            <div>
                <span class="adm-badge" style="background:rgba(255,255,255,0.2);color:#fff;margin-bottom:10px">
                    Welcome back, {{ Auth::user()->name ?? 'Admin' }}
                </span>
                <h2 class="adm-hero-title">Full Website CMS & Control Center</h2>
                <p class="adm-hero-sub">
                    Select any page from the left slider menu to edit sections, upload banners, change logos, update phone/WhatsApp numbers, or manage tour packages — works smoothly on both mobile and desktop.
                </p>
            </div>
            <div class="adm-hero-actions">
                <a href="{{ route('admin.pages.home') }}" class="btn btn-white">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span>Edit Home Page</span>
                </a>
                <a href="{{ route('admin.packages.create') }}" class="btn btn-emerald">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M12 4v16m8-8H4"/></svg>
                    <span>Add Package</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 6 Colorful Gradient KPI Stat Cards -->
    <div class="adm-stats-grid">
        <a href="{{ route('admin.inquiries') }}" class="adm-stat-card grad-rose">
            <div class="adm-stat-top">
                <span class="adm-stat-label">Inquiries</span>
                <span class="adm-stat-icon">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                </span>
            </div>
            <div>
                <div class="adm-stat-num">{{ $stats['inquiries'] }}</div>
                <div class="adm-stat-sub">{{ $stats['new_inquiries'] }} pending reply</div>
            </div>
        </a>

        <a href="{{ route('admin.packages.index') }}" class="adm-stat-card grad-indigo">
            <div class="adm-stat-top">
                <span class="adm-stat-label">Tour Packages</span>
                <span class="adm-stat-icon">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </span>
            </div>
            <div>
                <div class="adm-stat-num">{{ $stats['packages'] }}</div>
                <div class="adm-stat-sub">Active tours</div>
            </div>
        </a>

        <a href="{{ route('admin.categories.index') }}" class="adm-stat-card grad-emerald">
            <div class="adm-stat-top">
                <span class="adm-stat-label">Categories</span>
                <span class="adm-stat-icon">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                </span>
            </div>
            <div>
                <div class="adm-stat-num">{{ $stats['categories'] }}</div>
                <div class="adm-stat-sub">Destinations</div>
            </div>
        </a>

        <a href="{{ route('admin.gallery.index') }}" class="adm-stat-card grad-sky">
            <div class="adm-stat-top">
                <span class="adm-stat-label">Gallery</span>
                <span class="adm-stat-icon">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </span>
            </div>
            <div>
                <div class="adm-stat-num">{{ $stats['gallery'] }}</div>
                <div class="adm-stat-sub">Uploaded photos</div>
            </div>
        </a>

        <a href="{{ route('admin.testimonials.index') }}" class="adm-stat-card grad-amber">
            <div class="adm-stat-top">
                <span class="adm-stat-label">Reviews</span>
                <span class="adm-stat-icon">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                </span>
            </div>
            <div>
                <div class="adm-stat-num">{{ $stats['testimonials'] }}</div>
                <div class="adm-stat-sub">Testimonials</div>
            </div>
        </a>

        <a href="{{ route('admin.pages.global') }}" class="adm-stat-card grad-violet">
            <div class="adm-stat-top">
                <span class="adm-stat-label">Pages</span>
                <span class="adm-stat-icon">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
                </span>
            </div>
            <div>
                <div class="adm-stat-num">9</div>
                <div class="adm-stat-sub">Editable pages</div>
            </div>
        </a>
    </div>

    <!-- Quick Page-by-Page Customizer Grid -->
    <div class="adm-section-card">
        <div class="adm-section-header accent-indigo">
            <div class="adm-section-title-wrap">
                <span class="adm-nav-ico ico-indigo">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </span>
                <div>
                    <h3 class="adm-section-title">Quick Page & Section Customizer</h3>
                    <p class="adm-section-desc">Tap any page below to directly edit text, sections & upload images</p>
                </div>
            </div>
        </div>
        <div class="adm-section-body">
            <div class="adm-pages-grid">
                <a href="{{ route('admin.pages.global') }}" class="adm-page-tile">
                    <span class="adm-nav-ico ico-amber"><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg></span>
                    <div class="adm-page-tile-title">Header, Logo & Footer</div>
                    <div class="adm-page-tile-sub">Logo upload, phone, WhatsApp, email & social links</div>
                </a>

                <a href="{{ route('admin.pages.home') }}" class="adm-page-tile">
                    <span class="adm-nav-ico ico-emerald"><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg></span>
                    <div class="adm-page-tile-title">Home Page</div>
                    <div class="adm-page-tile-sub">Hero banners, stats, travel styles, 4 steps & CTA</div>
                </a>

                <a href="{{ route('admin.pages.about') }}" class="adm-page-tile">
                    <span class="adm-nav-ico ico-sky"><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></span>
                    <div class="adm-page-tile-title">About Us Page</div>
                    <div class="adm-page-tile-sub">Banner, team photo, story, mission, vision & values</div>
                </a>

                <a href="{{ route('admin.pages.services') }}" class="adm-page-tile">
                    <span class="adm-nav-ico ico-violet"><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg></span>
                    <div class="adm-page-tile-title">Services Page</div>
                    <div class="adm-page-tile-sub">Hero banner, 6 service cards & destination header</div>
                </a>

                <a href="{{ route('admin.pages.packages-page') }}" class="adm-page-tile">
                    <span class="adm-nav-ico ico-orange"><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg></span>
                    <div class="adm-page-tile-title">Tour Packages Page</div>
                    <div class="adm-page-tile-sub">Page banner, headings & custom itinerary CTA</div>
                </a>

                <a href="{{ route('admin.pages.gallery-page') }}" class="adm-page-tile">
                    <span class="adm-nav-ico ico-pink"><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></span>
                    <div class="adm-page-tile-title">Gallery Page</div>
                    <div class="adm-page-tile-sub">Hero banner & direct gallery photo uploads</div>
                </a>

                <a href="{{ route('admin.pages.contact') }}" class="adm-page-tile">
                    <span class="adm-nav-ico ico-teal"><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg></span>
                    <div class="adm-page-tile-title">Contact Us Page</div>
                    <div class="adm-page-tile-sub">Banner, contact cards, forms & Google map</div>
                </a>

                <a href="{{ route('admin.pages.legal') }}" class="adm-page-tile">
                    <span class="adm-nav-ico ico-indigo"><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></span>
                    <div class="adm-page-tile-title">Terms & Privacy</div>
                    <div class="adm-page-tile-sub">Edit Terms & Conditions and Privacy Policy</div>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Customer Inquiries -->
    <div class="adm-section-card">
        <div class="adm-section-header accent-emerald">
            <div class="adm-section-title-wrap">
                <span class="adm-nav-ico ico-emerald">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                </span>
                <div>
                    <h3 class="adm-section-title">Recent Customer Inquiries</h3>
                    <p class="adm-section-desc">Live leads submitted from booking drawer & contact forms</p>
                </div>
            </div>
            <a href="{{ route('admin.inquiries') }}" class="btn btn-sm btn-primary">View All</a>
        </div>

        <div class="adm-section-body">
            @if($recentInquiries->isEmpty())
                <div style="text-align:center;padding:36px 16px;color:#64748b;font-size:13.5px">
                    No customer inquiries received yet. Website submissions will appear here automatically.
                </div>
            @else
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Contact</th>
                                <th>Type</th>
                                <th>Package / Destination</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th style="text-align:right">Quick Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentInquiries as $inq)
                                <tr>
                                    <td class="font-bold">{{ $inq->full_name }}</td>
                                    <td>
                                        <a href="tel:{{ $inq->contact_number }}" style="color:#4f46e5;font-weight:700">{{ $inq->contact_number }}</a>
                                        @if($inq->email)
                                            <div class="text-xs text-muted">{{ $inq->email }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="adm-badge {{ $inq->type === 'booking' ? 'badge-indigo' : ($inq->type === 'contact' ? 'badge-sky' : 'badge-amber') }}">
                                            {{ ucwords(str_replace('_', ' ', $inq->type)) }}
                                        </span>
                                    </td>
                                    <td>{{ $inq->package_name ?? $inq->destination ?? 'General Inquiry' }}</td>
                                    <td class="text-xs text-muted" style="white-space:nowrap">{{ $inq->created_at->format('M d, Y h:i A') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.inquiries.status', $inq->id) }}">
                                            @csrf
                                            <select name="status" onchange="this.form.submit()" class="adm-select" style="min-height:34px;padding:4px 10px;font-size:12px;width:auto">
                                                <option value="new" {{ $inq->status === 'new' ? 'selected' : '' }}>New</option>
                                                <option value="contacted" {{ $inq->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                                                <option value="completed" {{ $inq->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td style="text-align:right">
                                        <a href="https://wa.me/91{{ preg_replace('/[^0-9]/', '', $inq->contact_number) }}" target="_blank" class="btn btn-sm btn-whatsapp">
                                            WhatsApp
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

@endsection
