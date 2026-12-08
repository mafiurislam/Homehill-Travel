@extends('layouts.admin')

@section('title', 'Edit Home Page')
@section('page_title', 'Home Page — Section-by-Section Editor')
@section('page_subtitle', 'Customize hero banner slideshow, stats, destinations header, travel styles, 4 steps & CTA banner')

@section('content')

    <!-- Mobile-Friendly Section Jump Pills -->
    <div class="adm-jump-bar">
        <a href="#sec-hero" class="adm-jump-pill">1. Hero Banner</a>
        <a href="#sec-stats" class="adm-jump-pill">2. Quick Stats</a>
        <a href="#sec-cats" class="adm-jump-pill">3. Destinations</a>
        <a href="#sec-styles" class="adm-jump-pill">4. Travel Styles</a>
        <a href="#sec-featured" class="adm-jump-pill">5. Featured Tours</a>
        <a href="#sec-steps" class="adm-jump-pill">6. 4 Simple Steps</a>
        <a href="#sec-gallery" class="adm-jump-pill">7. Gallery & Reviews</a>
        <a href="#sec-cta" class="adm-jump-pill">8. Adventure CTA</a>
    </div>

    <form id="homePageForm" method="POST" action="{{ route('admin.pages.home.update') }}" enctype="multipart/form-data">
        @csrf

        <!-- Section 1: Hero Banner & Slideshow -->
        <div id="sec-hero" class="adm-section-card">
            <div class="adm-section-header accent-emerald">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-emerald">1</span>
                    <div>
                        <h3 class="adm-section-title">Hero Banner & Slideshow Images</h3>
                        <p class="adm-section-desc">Main headline, subtitle, CTA buttons & direct banner photo uploads</p>
                    </div>
                </div>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-soft-sky">Preview</a>
            </div>
            <div class="adm-section-body">
                <!-- Current Hero Slideshow Images -->
                <div class="adm-subbox mb-4">
                    <div class="adm-subbox-title">Active Hero Banner Slides ({{ count($heroSlides) }})</div>
                    <div class="adm-slides-grid">
                        @foreach($heroSlides as $idx => $slidePath)
                            <div class="adm-slide-thumb">
                                <img src="{{ str_starts_with($slidePath, 'http') ? $slidePath : asset($slidePath) }}" alt="Slide {{ $idx + 1 }}">
                                <span class="adm-slide-num">Slide {{ $idx + 1 }}</span>
                                @if(count($heroSlides) > 1)
                                    <button type="button" class="adm-slide-del" title="Remove slide"
                                            onclick="if(confirm('Remove banner slide {{ $idx + 1 }}?')) { document.getElementById('delSlideForm{{ $idx }}').submit(); }">
                                        &times;
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="adm-upload-box">
                        <div class="flex-between">
                            <div>
                                <div class="font-bold text-sm">Add New Hero Banner Slides (Direct Upload)</div>
                                <div class="text-xs text-muted mt-2">Select 1 or multiple high-res landscape images from your phone or PC</div>
                            </div>
                            <label for="newHeroSlidesInput" class="adm-upload-trigger">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                <span>Upload Banner Photos</span>
                            </label>
                            <input id="newHeroSlidesInput" type="file" name="new_hero_slides[]" accept="image/*" multiple class="adm-upload-file-input" onchange="showMultiFileCount(this, 'heroSlidesMeta')">
                        </div>
                        <div id="heroSlidesMeta" class="adm-upload-meta"></div>
                    </div>
                </div>

                <!-- Hero Text Fields -->
                <div class="adm-grid-2">
                    <div class="adm-field">
                        <label class="adm-label">Top Badge Text</label>
                        <input type="text" name="home_hero_badge" value="{{ $site['home_hero_badge'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Headline Line 1</label>
                        <input type="text" name="home_hero_title_line1" value="{{ $site['home_hero_title_line1'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Highlighted Mint Words</label>
                        <input type="text" name="home_hero_title_highlight" value="{{ $site['home_hero_title_highlight'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Headline Ending Words</label>
                        <input type="text" name="home_hero_title_line2" value="{{ $site['home_hero_title_line2'] }}" class="adm-input">
                    </div>
                </div>

                <div class="adm-field mt-3">
                    <label class="adm-label">Hero Description Paragraph</label>
                    <textarea name="home_hero_subtitle" rows="2" class="adm-textarea">{{ $site['home_hero_subtitle'] }}</textarea>
                </div>

                <div class="adm-grid-2 mt-3">
                    <div class="adm-field">
                        <label class="adm-label">Primary Button Label</label>
                        <input type="text" name="home_hero_cta_text" value="{{ $site['home_hero_cta_text'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">WhatsApp Button Label</label>
                        <input type="text" name="home_hero_whatsapp_text" value="{{ $site['home_hero_whatsapp_text'] }}" class="adm-input">
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Quick Stats Counter Bar -->
        <div id="sec-stats" class="adm-section-card">
            <div class="adm-section-header accent-sky">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-sky">2</span>
                    <div>
                        <h3 class="adm-section-title">Quick Stats Counter Bar</h3>
                        <p class="adm-section-desc">The 4 animated highlight counters right below the hero banner</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-4">
                    @for($i = 1; $i <= 4; $i++)
                        <div class="adm-subbox">
                            <div class="adm-subbox-title">Stat #{{ $i }}</div>
                            <div class="adm-field">
                                <label class="adm-label">Number</label>
                                <input type="text" name="home_stat{{ $i }}_num" value="{{ $site["home_stat{$i}_num"] }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Suffix (e.g. k+, +)</label>
                                <input type="text" name="home_stat{{ $i }}_suffix" value="{{ $site["home_stat{$i}_suffix"] }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Label</label>
                                <input type="text" name="home_stat{{ $i }}_label" value="{{ $site["home_stat{$i}_label"] }}" class="adm-input">
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Section 3: Package Categories Header -->
        <div id="sec-cats" class="adm-section-card">
            <div class="adm-section-header accent-indigo">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-indigo">3</span>
                    <div>
                        <h3 class="adm-section-title">Choose Your Destination (Categories Section)</h3>
                        <p class="adm-section-desc">Section heading — manage the circular destination items & images in Categories CRUD</p>
                    </div>
                </div>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-emerald">Manage Categories</a>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-2">
                    <div class="adm-field">
                        <label class="adm-label">Eyebrow Tag</label>
                        <input type="text" name="home_categories_eyebrow" value="{{ $site['home_categories_eyebrow'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Section Heading</label>
                        <input type="text" name="home_categories_title" value="{{ $site['home_categories_title'] }}" class="adm-input">
                    </div>
                </div>
                <div class="adm-field mt-2">
                    <label class="adm-label">Section Subtitle</label>
                    <input type="text" name="home_categories_subtitle" value="{{ $site['home_categories_subtitle'] }}" class="adm-input">
                </div>
            </div>
        </div>

        <!-- Section 4: Choose Your Travel Style (4 Cards with Direct Image Upload!) -->
        <div id="sec-styles" class="adm-section-card">
            <div class="adm-section-header accent-amber">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-amber">4</span>
                    <div>
                        <h3 class="adm-section-title">Choose Your Travel Style (4 Feature Cards)</h3>
                        <p class="adm-section-desc">Edit titles, badges, bullet points & directly upload card cover photos</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-3 mb-4">
                    <div class="adm-field">
                        <label class="adm-label">Eyebrow Tag</label>
                        <input type="text" name="home_styles_eyebrow" value="{{ $site['home_styles_eyebrow'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Section Heading</label>
                        <input type="text" name="home_styles_title" value="{{ $site['home_styles_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Section Subtitle</label>
                        <input type="text" name="home_styles_subtitle" value="{{ $site['home_styles_subtitle'] }}" class="adm-input">
                    </div>
                </div>

                <div class="adm-grid-2">
                    @for($i = 1; $i <= 4; $i++)
                        <div class="adm-subbox">
                            <div class="adm-subbox-title">
                                <span class="adm-badge badge-amber">Card {{ $i }}</span>
                                <span>{{ $site["home_style_{$i}_title"] }}</span>
                            </div>

                            <x-admin.image-upload
                                name="home_style_{{ $i }}_image_file"
                                label="Card Cover Photo"
                                :current="$site['home_style_'.$i.'_image']"
                            />

                            <div class="adm-grid-2">
                                <div class="adm-field">
                                    <label class="adm-label">Title</label>
                                    <input type="text" name="home_style_{{ $i }}_title" value="{{ $site["home_style_{$i}_title"] }}" class="adm-input">
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">Top Badge</label>
                                    <input type="text" name="home_style_{{ $i }}_badge" value="{{ $site["home_style_{$i}_badge"] }}" class="adm-input">
                                </div>
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Short Description</label>
                                <textarea name="home_style_{{ $i }}_desc" rows="2" class="adm-textarea">{{ $site["home_style_{$i}_desc"] }}</textarea>
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Bullet Highlights (One per line)</label>
                                <textarea name="home_style_{{ $i }}_highlights" rows="2" class="adm-textarea">{{ $site["home_style_{$i}_highlights"] }}</textarea>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Section 5: Featured Tours Header -->
        <div id="sec-featured" class="adm-section-card">
            <div class="adm-section-header accent-violet">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-violet">5</span>
                    <div>
                        <h3 class="adm-section-title">Featured Tours Section</h3>
                        <p class="adm-section-desc">Section heading — choose which packages appear here inside Tour Packages CRUD</p>
                    </div>
                </div>
                <a href="{{ route('admin.packages.index') }}" class="btn btn-sm btn-primary">Manage Packages</a>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-2">
                    <div class="adm-field">
                        <label class="adm-label">Eyebrow Tag</label>
                        <input type="text" name="home_featured_eyebrow" value="{{ $site['home_featured_eyebrow'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Section Heading</label>
                        <input type="text" name="home_featured_title" value="{{ $site['home_featured_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Section Subtitle</label>
                        <input type="text" name="home_featured_subtitle" value="{{ $site['home_featured_subtitle'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Button Text</label>
                        <input type="text" name="home_featured_btn" value="{{ $site['home_featured_btn'] }}" class="adm-input">
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 6: 4 Simple Steps -->
        <div id="sec-steps" class="adm-section-card">
            <div class="adm-section-header accent-teal">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-teal">6</span>
                    <div>
                        <h3 class="adm-section-title">Your Journey in 4 Simple Steps</h3>
                        <p class="adm-section-desc">How It Works section shown on Home & Services pages</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-3 mb-4">
                    <div class="adm-field">
                        <label class="adm-label">Eyebrow</label>
                        <input type="text" name="home_steps_eyebrow" value="{{ $site['home_steps_eyebrow'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Heading</label>
                        <input type="text" name="home_steps_title" value="{{ $site['home_steps_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Subtitle</label>
                        <input type="text" name="home_steps_subtitle" value="{{ $site['home_steps_subtitle'] }}" class="adm-input">
                    </div>
                </div>

                <div class="adm-grid-2">
                    @for($i = 1; $i <= 4; $i++)
                        <div class="adm-subbox">
                            <div class="adm-subbox-title"><span class="adm-badge badge-emerald">Step 0{{ $i }}</span></div>
                            <div class="adm-field">
                                <label class="adm-label">Step Title</label>
                                <input type="text" name="home_step_{{ $i }}_title" value="{{ $site["home_step_{$i}_title"] }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Step Description</label>
                                <textarea name="home_step_{{ $i }}_desc" rows="2" class="adm-textarea">{{ $site["home_step_{$i}_desc"] }}</textarea>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Section 7 & 8: Gallery & Testimonials Headers -->
        <div id="sec-gallery" class="adm-section-card">
            <div class="adm-section-header accent-rose">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-pink">7</span>
                    <div>
                        <h3 class="adm-section-title">Gallery Marquee & Testimonials Headings</h3>
                        <p class="adm-section-desc">Edit section titles or jump directly to upload gallery photos & reviews</p>
                    </div>
                </div>
                <div class="flex-row">
                    <a href="{{ route('admin.gallery.index') }}" class="btn btn-sm btn-soft-sky">Gallery Photos</a>
                    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-sm btn-soft-emerald">Reviews</a>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-2">
                    <div class="adm-subbox">
                        <div class="adm-subbox-title">Gallery Section</div>
                        <div class="adm-field">
                            <label class="adm-label">Eyebrow</label>
                            <input type="text" name="home_gallery_eyebrow" value="{{ $site['home_gallery_eyebrow'] }}" class="adm-input">
                        </div>
                        <div class="adm-grid-2">
                            <div class="adm-field">
                                <label class="adm-label">Heading Start</label>
                                <input type="text" name="home_gallery_title" value="{{ $site['home_gallery_title'] }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Italic Accent Word</label>
                                <input type="text" name="home_gallery_title_highlight" value="{{ $site['home_gallery_title_highlight'] }}" class="adm-input">
                            </div>
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Button Label</label>
                            <input type="text" name="home_gallery_btn" value="{{ $site['home_gallery_btn'] }}" class="adm-input">
                        </div>
                    </div>

                    <div class="adm-subbox">
                        <div class="adm-subbox-title">Testimonials Section</div>
                        <div class="adm-field">
                            <label class="adm-label">Eyebrow</label>
                            <input type="text" name="home_testimonials_eyebrow" value="{{ $site['home_testimonials_eyebrow'] }}" class="adm-input">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Heading</label>
                            <input type="text" name="home_testimonials_title" value="{{ $site['home_testimonials_title'] }}" class="adm-input">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Subtitle</label>
                            <input type="text" name="home_testimonials_subtitle" value="{{ $site['home_testimonials_subtitle'] }}" class="adm-input">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 9: Bottom Adventure CTA Banner -->
        <div id="sec-cta" class="adm-section-card">
            <div class="adm-section-header accent-orange">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-orange">8</span>
                    <div>
                        <h3 class="adm-section-title">Bottom Adventure CTA Banner & Stats</h3>
                        <p class="adm-section-desc">Dark green call-to-action card with 4 achievement metrics</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-4 mb-4">
                    @for($i = 1; $i <= 4; $i++)
                        <div class="adm-subbox">
                            <div class="adm-field">
                                <label class="adm-label">CTA Stat {{ $i }} Value</label>
                                <input type="text" name="home_cta_stat{{ $i }}_val" value="{{ $site["home_cta_stat{$i}_val"] }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Label</label>
                                <input type="text" name="home_cta_stat{{ $i }}_label" value="{{ $site["home_cta_stat{$i}_label"] }}" class="adm-input">
                            </div>
                        </div>
                    @endfor
                </div>

                <div class="adm-grid-2">
                    <div class="adm-field">
                        <label class="adm-label">CTA Headline</label>
                        <input type="text" name="home_cta_title" value="{{ $site['home_cta_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">CTA Subtitle</label>
                        <input type="text" name="home_cta_subtitle" value="{{ $site['home_cta_subtitle'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Primary Button Label</label>
                        <input type="text" name="home_cta_btn" value="{{ $site['home_cta_btn'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">WhatsApp Button Label</label>
                        <input type="text" name="home_cta_whatsapp_btn" value="{{ $site['home_cta_whatsapp_btn'] }}" class="adm-input">
                    </div>
                </div>
            </div>
        </div>

        <div class="adm-sticky-save">
            <span class="adm-sticky-save-text">Save all Home Page sections & uploaded photos live</span>
            <button type="submit" class="btn btn-emerald btn-lg">
                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/></svg>
                <span>Save Home Page</span>
            </button>
        </div>
    </form>

    <!-- Hidden Individual Hero Slide Delete Forms -->
    @foreach($heroSlides as $idx => $slidePath)
        <form id="delSlideForm{{ $idx }}" method="POST" action="{{ route('admin.pages.home.slide.delete', $idx) }}" style="display:none">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

@endsection

@push('scripts')
<script>
    function showMultiFileCount(input, targetId) {
        const el = document.getElementById(targetId);
        if (!el || !input.files) return;
        if (input.files.length > 0) {
            el.textContent = `${input.files.length} banner photo(s) selected — click "Save Home Page" to upload!`;
            el.classList.add('is-selected');
        }
    }
</script>
@endpush
