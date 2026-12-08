@extends('layouts.admin')

@section('title', 'Edit Services Page')
@section('page_title', 'Services Page — Section Editor')
@section('page_subtitle', 'Customize services banner, all 6 service cards & destination showcase headings')

@section('content')

    <div class="adm-jump-bar">
        <a href="#sec-hero" class="adm-jump-pill">1. Hero Banner</a>
        <a href="#sec-cards" class="adm-jump-pill">2. 6 Travel Services</a>
        <a href="#sec-dest" class="adm-jump-pill">3. Destination Section</a>
    </div>

    <form method="POST" action="{{ route('admin.pages.services.update') }}" enctype="multipart/form-data">
        @csrf

        <!-- Section 1: Hero Banner -->
        <div id="sec-hero" class="adm-section-card">
            <div class="adm-section-header accent-violet">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-violet">1</span>
                    <div>
                        <h3 class="adm-section-title">Services Page Hero Banner</h3>
                        <p class="adm-section-desc">Direct banner upload & headline</p>
                    </div>
                </div>
                <a href="{{ route('services') }}" target="_blank" class="btn btn-sm btn-soft-sky">Preview</a>
            </div>
            <div class="adm-section-body">
                <x-admin.image-upload name="services_hero_image_file" label="Hero Banner Image" :current="$site['services_hero_image']" />
                <div class="adm-grid-2 mt-3">
                    <div class="adm-field">
                        <label class="adm-label">Page Title</label>
                        <input type="text" name="services_hero_title" value="{{ $site['services_hero_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Page Subtitle</label>
                        <input type="text" name="services_hero_subtitle" value="{{ $site['services_hero_subtitle'] }}" class="adm-input">
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: 6 Service Cards -->
        <div id="sec-cards" class="adm-section-card">
            <div class="adm-section-header accent-indigo">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-indigo">2</span>
                    <div>
                        <h3 class="adm-section-title">Premium Travel Services (6 Cards)</h3>
                        <p class="adm-section-desc">Also updates the Services list on About Us and Footer automatically</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-3 mb-4">
                    <div class="adm-field">
                        <label class="adm-label">Eyebrow</label>
                        <input type="text" name="services_grid_eyebrow" value="{{ $site['services_grid_eyebrow'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Section Heading</label>
                        <input type="text" name="services_grid_title" value="{{ $site['services_grid_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Subtitle</label>
                        <input type="text" name="services_grid_subtitle" value="{{ $site['services_grid_subtitle'] }}" class="adm-input">
                    </div>
                </div>

                <div class="adm-grid-2">
                    @for($i = 1; $i <= 6; $i++)
                        <div class="adm-subbox">
                            <div class="adm-subbox-title"><span class="adm-badge badge-violet">Service #{{ $i }}</span></div>
                            <div class="adm-field">
                                <label class="adm-label">Service Title</label>
                                <input type="text" name="services_item_{{ $i }}_title" value="{{ $site["services_item_{$i}_title"] }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Service Description</label>
                                <textarea name="services_item_{{ $i }}_desc" rows="2" class="adm-textarea">{{ $site["services_item_{$i}_desc"] }}</textarea>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Section 3: Explore by Destination Header -->
        <div id="sec-dest" class="adm-section-card">
            <div class="adm-section-header accent-emerald">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-emerald">3</span>
                    <div>
                        <h3 class="adm-section-title">Explore by Destination Section</h3>
                        <p class="adm-section-desc">Section heading shown above the destination cards</p>
                    </div>
                </div>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-emerald">Manage Destinations</a>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-3">
                    <div class="adm-field">
                        <label class="adm-label">Eyebrow</label>
                        <input type="text" name="services_dest_eyebrow" value="{{ $site['services_dest_eyebrow'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Heading</label>
                        <input type="text" name="services_dest_title" value="{{ $site['services_dest_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Subtitle</label>
                        <input type="text" name="services_dest_subtitle" value="{{ $site['services_dest_subtitle'] }}" class="adm-input">
                    </div>
                </div>
            </div>
        </div>

        <div class="adm-sticky-save">
            <span class="adm-sticky-save-text">Save all Services page sections live</span>
            <button type="submit" class="btn btn-emerald btn-lg">
                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/></svg>
                <span>Save Services Page</span>
            </button>
        </div>
    </form>

@endsection
