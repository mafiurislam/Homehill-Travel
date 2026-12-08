@extends('layouts.admin')

@section('title', 'Header, Logo & Global Settings')
@section('page_title', 'Header, Logo, Phone & Footer')
@section('page_subtitle', 'Upload your brand logo, update phone & WhatsApp numbers, edit navigation & footer links')

@section('content')

    <div class="adm-jump-bar">
        <a href="#sec-branding" class="adm-jump-pill">Logo & Header</a>
        <a href="#sec-nav" class="adm-jump-pill">Menu Labels</a>
        <a href="#sec-contact" class="adm-jump-pill">Phone & WhatsApp</a>
        <a href="#sec-footer" class="adm-jump-pill">Footer & Socials</a>
    </div>

    <form method="POST" action="{{ route('admin.pages.global.update') }}" enctype="multipart/form-data">
        @csrf

        <!-- Section 1: Header & Logo Upload -->
        <div id="sec-branding" class="adm-section-card">
            <div class="adm-section-header accent-amber">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-amber">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <div>
                        <h3 class="adm-section-title">Header & Brand Logos (Direct Upload)</h3>
                        <p class="adm-section-desc">Upload header & footer logo directly from your device — instant live update</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-2">
                    <x-admin.image-upload
                        name="site_logo_file"
                        label="Header Logo & Favicon"
                        :current="$site['site_logo']"
                        :isLogo="true"
                        hint="PNG or WEBP with transparent background recommended"
                    />
                    <x-admin.image-upload
                        name="footer_logo_file"
                        label="Footer Logo"
                        :current="$site['footer_logo']"
                        :isLogo="true"
                        hint="Displayed in the dark footer section"
                    />
                </div>

                <div class="adm-grid-3 mt-4">
                    <div class="adm-field">
                        <label class="adm-label">Website / Brand Name</label>
                        <input type="text" name="site_name" value="{{ $site['site_name'] }}" required class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Browser Title Tagline</label>
                        <input type="text" name="site_tagline" value="{{ $site['site_tagline'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Header CTA Button Text</label>
                        <input type="text" name="header_cta_text" value="{{ $site['header_cta_text'] }}" class="adm-input">
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Header Navigation Menu Labels -->
        <div id="sec-nav" class="adm-section-card">
            <div class="adm-section-header accent-indigo">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-indigo">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </span>
                    <div>
                        <h3 class="adm-section-title">Header Menu Link Names</h3>
                        <p class="adm-section-desc">Customize the top navigation bar labels across desktop & mobile</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-3">
                    <div class="adm-field">
                        <label class="adm-label">Home Link</label>
                        <input type="text" name="nav_home" value="{{ $site['nav_home'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">About Link</label>
                        <input type="text" name="nav_about" value="{{ $site['nav_about'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Packages Link</label>
                        <input type="text" name="nav_packages" value="{{ $site['nav_packages'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Services Link</label>
                        <input type="text" name="nav_services" value="{{ $site['nav_services'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Gallery Link</label>
                        <input type="text" name="nav_gallery" value="{{ $site['nav_gallery'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Contact Link</label>
                        <input type="text" name="nav_contact" value="{{ $site['nav_contact'] }}" class="adm-input">
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Phone, WhatsApp & Email -->
        <div id="sec-contact" class="adm-section-card">
            <div class="adm-section-header accent-emerald">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-emerald">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </span>
                    <div>
                        <h3 class="adm-section-title">Phone Number, WhatsApp & Email</h3>
                        <p class="adm-section-desc">Updates header, footer, contact cards, floating buttons & booking forms automatically</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-2">
                    <div class="adm-field">
                        <label class="adm-label">Call Phone Number *</label>
                        <input type="text" name="phone" value="{{ $site['phone'] }}" required class="adm-input" placeholder="9088877795">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">WhatsApp Display Number</label>
                        <input type="text" name="whatsapp_display" value="{{ $site['whatsapp_display'] }}" class="adm-input" placeholder="9088877795">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">WhatsApp Chat Number (With Country Code) *</label>
                        <input type="text" name="whatsapp" value="{{ $site['whatsapp'] }}" required class="adm-input" placeholder="919088877795">
                        <div class="adm-help">Digits only with country code (e.g. 919088877795 for India)</div>
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Business Email Address *</label>
                        <input type="email" name="email" value="{{ $site['email'] }}" required class="adm-input">
                    </div>
                </div>

                <div class="adm-grid-2 mt-3">
                    <div class="adm-field">
                        <label class="adm-label">Default WhatsApp Pre-filled Message</label>
                        <input type="text" name="whatsapp_default_msg" value="{{ $site['whatsapp_default_msg'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Office / Service Area Text</label>
                        <input type="text" name="location_text" value="{{ $site['location_text'] }}" class="adm-input">
                    </div>
                </div>

                <div class="adm-checkbox-row mt-2">
                    <label class="adm-check-pill">
                        <input type="checkbox" name="show_floating_buttons" value="1" {{ ($site['show_floating_buttons'] ?? '1') === '1' ? 'checked' : '' }}>
                        <span>Show Floating WhatsApp & Call Buttons on Website</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Section 4: Footer & Social Media Links -->
        <div id="sec-footer" class="adm-section-card">
            <div class="adm-section-header accent-violet">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-violet">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    </span>
                    <div>
                        <h3 class="adm-section-title">Footer Description & Social Media Links</h3>
                        <p class="adm-section-desc">Manage brand description, copyright notice & social profile links</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-2">
                    <div class="adm-field">
                        <label class="adm-label">Footer About Text</label>
                        <textarea name="footer_description" rows="3" class="adm-textarea">{{ $site['footer_description'] }}</textarea>
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Copyright Line (Year is added automatically)</label>
                        <input type="text" name="footer_copyright" value="{{ $site['footer_copyright'] }}" class="adm-input">
                    </div>
                </div>

                <div class="adm-grid-2 mt-3">
                    <div class="adm-field">
                        <label class="adm-label">Facebook Page Link</label>
                        <input type="text" name="social_facebook" value="{{ $site['social_facebook'] }}" class="adm-input" placeholder="https://facebook.com/...">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Instagram Profile Link</label>
                        <input type="text" name="social_instagram" value="{{ $site['social_instagram'] }}" class="adm-input" placeholder="https://instagram.com/...">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">YouTube Channel Link</label>
                        <input type="text" name="social_youtube" value="{{ $site['social_youtube'] }}" class="adm-input" placeholder="https://youtube.com/...">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Telegram Channel Link</label>
                        <input type="text" name="social_telegram" value="{{ $site['social_telegram'] }}" class="adm-input" placeholder="https://t.me/...">
                    </div>
                </div>
            </div>
        </div>

        <div class="adm-sticky-save">
            <span class="adm-sticky-save-text">Ready to apply your Header, Logo & Footer changes live?</span>
            <button type="submit" class="btn btn-emerald btn-lg">
                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/></svg>
                <span>Save All Global Settings</span>
            </button>
        </div>
    </form>

@endsection
