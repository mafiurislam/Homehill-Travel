@extends('layouts.admin')

@section('title', 'Edit Group, Corporate & Excursion Pages')
@section('page_title', 'Group, Corporate & Excursion Pages')
@section('page_subtitle', 'Customize banners, titles & content for Group Tours, Corporate Tours & Excursions')

@section('content')

    <div class="adm-jump-bar">
        <a href="#sec-group" class="adm-jump-pill">1. Group Tours</a>
        <a href="#sec-corp" class="adm-jump-pill">2. Corporate Tours</a>
        <a href="#sec-exc" class="adm-jump-pill">3. Excursions</a>
    </div>

    <form method="POST" action="{{ route('admin.pages.specialty-tours.update') }}" enctype="multipart/form-data">
        @csrf

        <!-- Group Tours -->
        <div id="sec-group" class="adm-section-card">
            <div class="adm-section-header accent-emerald">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-emerald">1</span>
                    <div>
                        <h3 class="adm-section-title">Group Tours Page</h3>
                        <p class="adm-section-desc">Banner photo, headings & description</p>
                    </div>
                </div>
                <a href="{{ route('group-tours') }}" target="_blank" class="btn btn-sm btn-soft-sky">Preview</a>
            </div>
            <div class="adm-section-body">
                <x-admin.image-upload name="group_hero_image_file" label="Group Tours Hero Banner" :current="$site['group_hero_image']" />
                <div class="adm-grid-2 mt-3">
                    <div class="adm-field">
                        <label class="adm-label">Hero Title</label>
                        <input type="text" name="group_hero_title" value="{{ $site['group_hero_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Section Eyebrow</label>
                        <input type="text" name="group_eyebrow" value="{{ $site['group_eyebrow'] }}" class="adm-input">
                    </div>
                </div>
                <div class="adm-field">
                    <label class="adm-label">Hero Subtitle</label>
                    <textarea name="group_hero_subtitle" rows="2" class="adm-textarea">{{ $site['group_hero_subtitle'] }}</textarea>
                </div>
                <div class="adm-field">
                    <label class="adm-label">Content Headline</label>
                    <input type="text" name="group_title" value="{{ $site['group_title'] }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label class="adm-label">Content Description</label>
                    <textarea name="group_desc" rows="3" class="adm-textarea">{{ $site['group_desc'] }}</textarea>
                </div>
            </div>
        </div>

        <!-- Corporate Tours -->
        <div id="sec-corp" class="adm-section-card">
            <div class="adm-section-header accent-indigo">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-indigo">2</span>
                    <div>
                        <h3 class="adm-section-title">Corporate Tours & Offsites Page</h3>
                        <p class="adm-section-desc">Banner photo, headings & MICE description</p>
                    </div>
                </div>
                <a href="{{ route('corporate-tours') }}" target="_blank" class="btn btn-sm btn-soft-sky">Preview</a>
            </div>
            <div class="adm-section-body">
                <x-admin.image-upload name="corporate_hero_image_file" label="Corporate Tours Hero Banner" :current="$site['corporate_hero_image']" />
                <div class="adm-grid-2 mt-3">
                    <div class="adm-field">
                        <label class="adm-label">Hero Title</label>
                        <input type="text" name="corporate_hero_title" value="{{ $site['corporate_hero_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Section Eyebrow</label>
                        <input type="text" name="corporate_eyebrow" value="{{ $site['corporate_eyebrow'] }}" class="adm-input">
                    </div>
                </div>
                <div class="adm-field">
                    <label class="adm-label">Hero Subtitle</label>
                    <textarea name="corporate_hero_subtitle" rows="2" class="adm-textarea">{{ $site['corporate_hero_subtitle'] }}</textarea>
                </div>
                <div class="adm-field">
                    <label class="adm-label">Content Headline</label>
                    <input type="text" name="corporate_title" value="{{ $site['corporate_title'] }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label class="adm-label">Content Description</label>
                    <textarea name="corporate_desc" rows="3" class="adm-textarea">{{ $site['corporate_desc'] }}</textarea>
                </div>
            </div>
        </div>

        <!-- Excursions -->
        <div id="sec-exc" class="adm-section-card">
            <div class="adm-section-header accent-amber">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-amber">3</span>
                    <div>
                        <h3 class="adm-section-title">Excursions & Day Tours Page</h3>
                        <p class="adm-section-desc">Banner photo, headings & short trips description</p>
                    </div>
                </div>
                <a href="{{ route('excursions') }}" target="_blank" class="btn btn-sm btn-soft-sky">Preview</a>
            </div>
            <div class="adm-section-body">
                <x-admin.image-upload name="excursion_hero_image_file" label="Excursions Hero Banner" :current="$site['excursion_hero_image']" />
                <div class="adm-grid-2 mt-3">
                    <div class="adm-field">
                        <label class="adm-label">Hero Title</label>
                        <input type="text" name="excursion_hero_title" value="{{ $site['excursion_hero_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Section Eyebrow</label>
                        <input type="text" name="excursion_eyebrow" value="{{ $site['excursion_eyebrow'] }}" class="adm-input">
                    </div>
                </div>
                <div class="adm-field">
                    <label class="adm-label">Hero Subtitle</label>
                    <textarea name="excursion_hero_subtitle" rows="2" class="adm-textarea">{{ $site['excursion_hero_subtitle'] }}</textarea>
                </div>
                <div class="adm-field">
                    <label class="adm-label">Content Headline</label>
                    <input type="text" name="excursion_title" value="{{ $site['excursion_title'] }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label class="adm-label">Content Description</label>
                    <textarea name="excursion_desc" rows="3" class="adm-textarea">{{ $site['excursion_desc'] }}</textarea>
                </div>
            </div>
        </div>

        <div class="adm-sticky-save">
            <span class="adm-sticky-save-text">Save Group, Corporate & Excursion page settings</span>
            <button type="submit" class="btn btn-emerald btn-lg">
                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/></svg>
                <span>Save Specialty Pages</span>
            </button>
        </div>
    </form>

@endsection
