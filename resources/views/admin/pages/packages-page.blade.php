@extends('layouts.admin')

@section('title', 'Edit Tour Packages Page')
@section('page_title', 'Tour Packages Page — Section Editor')
@section('page_subtitle', 'Customize packages page hero banner, search bar & bottom custom itinerary CTA')

@section('content')

    <form method="POST" action="{{ route('admin.pages.packages-page.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="adm-section-card">
            <div class="adm-section-header accent-orange">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-orange">1</span>
                    <div>
                        <h3 class="adm-section-title">Packages Page Hero Banner</h3>
                        <p class="adm-section-desc">Shown on the main /packages catalog page</p>
                    </div>
                </div>
                <div class="flex-row">
                    <a href="{{ route('admin.packages.index') }}" class="btn btn-sm btn-primary">Manage All Packages</a>
                    <a href="{{ route('packages.index') }}" target="_blank" class="btn btn-sm btn-soft-sky">Preview</a>
                </div>
            </div>
            <div class="adm-section-body">
                <x-admin.image-upload name="packages_hero_image_file" label="Default Packages Hero Banner Image" :current="$site['packages_hero_image']" />
                <div class="adm-grid-2 mt-3">
                    <div class="adm-field">
                        <label class="adm-label">Page Headline</label>
                        <input type="text" name="packages_hero_title" value="{{ $site['packages_hero_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Search Box Placeholder</label>
                        <input type="text" name="packages_search_placeholder" value="{{ $site['packages_search_placeholder'] }}" class="adm-input">
                    </div>
                </div>
                <div class="adm-field mt-2">
                    <label class="adm-label">Page Subtitle</label>
                    <textarea name="packages_hero_subtitle" rows="2" class="adm-textarea">{{ $site['packages_hero_subtitle'] }}</textarea>
                </div>
            </div>
        </div>

        <div class="adm-section-card">
            <div class="adm-section-header accent-emerald">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-emerald">2</span>
                    <div>
                        <h3 class="adm-section-title">Custom Itinerary CTA Banner</h3>
                        <p class="adm-section-desc">Bottom call-to-action card on the Tour Packages page</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-2">
                    <div class="adm-field">
                        <label class="adm-label">CTA Headline</label>
                        <input type="text" name="packages_cta_title" value="{{ $site['packages_cta_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Primary Button Text</label>
                        <input type="text" name="packages_cta_btn" value="{{ $site['packages_cta_btn'] }}" class="adm-input">
                    </div>
                </div>
                <div class="adm-field mt-2">
                    <label class="adm-label">CTA Description</label>
                    <textarea name="packages_cta_subtitle" rows="2" class="adm-textarea">{{ $site['packages_cta_subtitle'] }}</textarea>
                </div>
            </div>
        </div>

        <div class="adm-sticky-save">
            <span class="adm-sticky-save-text">Save Tour Packages page settings live</span>
            <button type="submit" class="btn btn-emerald btn-lg">
                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/></svg>
                <span>Save Packages Page</span>
            </button>
        </div>
    </form>

@endsection
