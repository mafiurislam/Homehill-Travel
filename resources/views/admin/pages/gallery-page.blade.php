@extends('layouts.admin')

@section('title', 'Edit Gallery Page')
@section('page_title', 'Gallery Page — Banner & Header Editor')
@section('page_subtitle', 'Upload the Gallery page hero banner and edit page headings')

@section('content')

    <form method="POST" action="{{ route('admin.pages.gallery-page.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="adm-section-card">
            <div class="adm-section-header accent-rose">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-pink">1</span>
                    <div>
                        <h3 class="adm-section-title">Gallery Page Hero Banner</h3>
                        <p class="adm-section-desc">Direct banner upload & headline for the /gallery page</p>
                    </div>
                </div>
                <div class="flex-row">
                    <a href="{{ route('admin.gallery.index') }}" class="btn btn-sm btn-primary">Upload Gallery Photos</a>
                    <a href="{{ route('gallery') }}" target="_blank" class="btn btn-sm btn-soft-sky">Preview</a>
                </div>
            </div>
            <div class="adm-section-body">
                <x-admin.image-upload name="gallery_hero_image_file" label="Gallery Hero Banner Image" :current="$site['gallery_hero_image']" />
                <div class="adm-grid-2 mt-3">
                    <div class="adm-field">
                        <label class="adm-label">Page Title</label>
                        <input type="text" name="gallery_hero_title" value="{{ $site['gallery_hero_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Page Subtitle</label>
                        <input type="text" name="gallery_hero_subtitle" value="{{ $site['gallery_hero_subtitle'] }}" class="adm-input">
                    </div>
                </div>
            </div>
        </div>

        <div class="adm-sticky-save">
            <span class="adm-sticky-save-text">Save Gallery page banner & heading</span>
            <button type="submit" class="btn btn-emerald btn-lg">
                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/></svg>
                <span>Save Gallery Page</span>
            </button>
        </div>
    </form>

@endsection
