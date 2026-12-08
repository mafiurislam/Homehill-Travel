@extends('layouts.admin')

@section('title', 'Edit Contact Us Page')
@section('page_title', 'Contact Us Page — Section Editor')
@section('page_subtitle', 'Customize hero banner, contact details, form headings & Google Maps embed')

@section('content')

    <div class="adm-jump-bar">
        <a href="#sec-hero" class="adm-jump-pill">1. Hero Banner</a>
        <a href="#sec-info" class="adm-jump-pill">2. Phone, WhatsApp & Email</a>
        <a href="#sec-forms" class="adm-jump-pill">3. Contact Forms</a>
        <a href="#sec-map" class="adm-jump-pill">4. Google Map</a>
    </div>

    <form method="POST" action="{{ route('admin.pages.contact.update') }}" enctype="multipart/form-data">
        @csrf

        <div id="sec-hero" class="adm-section-card">
            <div class="adm-section-header accent-teal">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-teal">1</span>
                    <div>
                        <h3 class="adm-section-title">Contact Page Hero Banner</h3>
                        <p class="adm-section-desc">Direct banner upload & headline</p>
                    </div>
                </div>
                <a href="{{ route('contact') }}" target="_blank" class="btn btn-sm btn-soft-sky">Preview</a>
            </div>
            <div class="adm-section-body">
                <x-admin.image-upload name="contact_hero_image_file" label="Hero Banner Image" :current="$site['contact_hero_image']" />
                <div class="adm-grid-2 mt-3">
                    <div class="adm-field">
                        <label class="adm-label">Page Title</label>
                        <input type="text" name="contact_hero_title" value="{{ $site['contact_hero_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Page Subtitle</label>
                        <input type="text" name="contact_hero_subtitle" value="{{ $site['contact_hero_subtitle'] }}" class="adm-input">
                    </div>
                </div>
            </div>
        </div>

        <div id="sec-info" class="adm-section-card">
            <div class="adm-section-header accent-emerald">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-emerald">2</span>
                    <div>
                        <h3 class="adm-section-title">3 Contact Info Cards (Synced Site-Wide)</h3>
                        <p class="adm-section-desc">WhatsApp, Phone & Email cards displayed on Contact Us, Header & Footer</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-2">
                    <div class="adm-field">
                        <label class="adm-label">Call Phone Number</label>
                        <input type="text" name="phone" value="{{ $site['phone'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">WhatsApp Display Number</label>
                        <input type="text" name="whatsapp_display" value="{{ $site['whatsapp_display'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">WhatsApp Link Number (With Country Code)</label>
                        <input type="text" name="whatsapp" value="{{ $site['whatsapp'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Email Address</label>
                        <input type="email" name="email" value="{{ $site['email'] }}" class="adm-input">
                    </div>
                </div>
            </div>
        </div>

        <div id="sec-forms" class="adm-section-card">
            <div class="adm-section-header accent-indigo">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-indigo">3</span>
                    <div>
                        <h3 class="adm-section-title">Contact & Quick Inquiry Form Headings</h3>
                        <p class="adm-section-desc">Titles and subtitles of the two side-by-side forms</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-2">
                    <div class="adm-subbox">
                        <div class="adm-subbox-title">Left Form</div>
                        <div class="adm-field">
                            <label class="adm-label">Heading</label>
                            <input type="text" name="contact_form1_title" value="{{ $site['contact_form1_title'] }}" class="adm-input">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Subtitle</label>
                            <input type="text" name="contact_form1_subtitle" value="{{ $site['contact_form1_subtitle'] }}" class="adm-input">
                        </div>
                    </div>
                    <div class="adm-subbox">
                        <div class="adm-subbox-title">Right Form</div>
                        <div class="adm-field">
                            <label class="adm-label">Heading</label>
                            <input type="text" name="contact_form2_title" value="{{ $site['contact_form2_title'] }}" class="adm-input">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Subtitle</label>
                            <input type="text" name="contact_form2_subtitle" value="{{ $site['contact_form2_subtitle'] }}" class="adm-input">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="sec-map" class="adm-section-card">
            <div class="adm-section-header accent-sky">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-sky">4</span>
                    <div>
                        <h3 class="adm-section-title">Google Map Embed</h3>
                        <p class="adm-section-desc">Map section title and Google Maps iframe embed link</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-field">
                    <label class="adm-label">Map Section Title</label>
                    <input type="text" name="contact_map_title" value="{{ $site['contact_map_title'] }}" class="adm-input">
                </div>
                <div class="adm-field">
                    <label class="adm-label">Google Maps Embed Src URL</label>
                    <textarea name="contact_map_embed" rows="2" class="adm-textarea">{{ $site['contact_map_embed'] }}</textarea>
                </div>
            </div>
        </div>

        <div class="adm-sticky-save">
            <span class="adm-sticky-save-text">Save all Contact Us page changes live</span>
            <button type="submit" class="btn btn-emerald btn-lg">
                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/></svg>
                <span>Save Contact Page</span>
            </button>
        </div>
    </form>

@endsection
