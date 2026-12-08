@extends('layouts.admin')

@section('title', 'Edit About Us Page')
@section('page_title', 'About Us Page — Section Editor')
@section('page_subtitle', 'Edit hero banner, team photo, brand story, mission, vision & core values')

@section('content')

    <div class="adm-jump-bar">
        <a href="#sec-hero" class="adm-jump-pill">1. Hero Banner</a>
        <a href="#sec-story" class="adm-jump-pill">2. Who We Are & Team Photo</a>
        <a href="#sec-mv" class="adm-jump-pill">3. Mission & Vision</a>
        <a href="#sec-values" class="adm-jump-pill">4. Core Values</a>
        <a href="#sec-cta" class="adm-jump-pill">5. Bottom CTA</a>
    </div>

    <form method="POST" action="{{ route('admin.pages.about.update') }}" enctype="multipart/form-data">
        @csrf

        <!-- Section 1: Hero Banner -->
        <div id="sec-hero" class="adm-section-card">
            <div class="adm-section-header accent-sky">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-sky">1</span>
                    <div>
                        <h3 class="adm-section-title">About Page Hero Banner</h3>
                        <p class="adm-section-desc">Direct banner image upload & page headline</p>
                    </div>
                </div>
                <a href="{{ route('about') }}" target="_blank" class="btn btn-sm btn-soft-sky">Preview</a>
            </div>
            <div class="adm-section-body">
                <x-admin.image-upload name="about_hero_image_file" label="Hero Banner Background Image" :current="$site['about_hero_image']" />
                <div class="adm-grid-2 mt-3">
                    <div class="adm-field">
                        <label class="adm-label">Page Title</label>
                        <input type="text" name="about_hero_title" value="{{ $site['about_hero_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Page Subtitle</label>
                        <input type="text" name="about_hero_subtitle" value="{{ $site['about_hero_subtitle'] }}" class="adm-input">
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Who We Are Story & Team Image -->
        <div id="sec-story" class="adm-section-card">
            <div class="adm-section-header accent-emerald">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-emerald">2</span>
                    <div>
                        <h3 class="adm-section-title">Who We Are — Story & Team Photo</h3>
                        <p class="adm-section-desc">Upload your team/company photo and edit your story paragraphs</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <x-admin.image-upload name="about_team_image_file" label="Team / Story Image" :current="$site['about_team_image']" />
                <div class="adm-grid-2 mt-3">
                    <div class="adm-field">
                        <label class="adm-label">Eyebrow Tag</label>
                        <input type="text" name="about_story_eyebrow" value="{{ $site['about_story_eyebrow'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Story Headline</label>
                        <input type="text" name="about_story_title" value="{{ $site['about_story_title'] }}" class="adm-input">
                    </div>
                </div>
                <div class="adm-field mt-2">
                    <label class="adm-label">Paragraph 1</label>
                    <textarea name="about_story_p1" rows="3" class="adm-textarea">{{ $site['about_story_p1'] }}</textarea>
                </div>
                <div class="adm-field">
                    <label class="adm-label">Paragraph 2</label>
                    <textarea name="about_story_p2" rows="3" class="adm-textarea">{{ $site['about_story_p2'] }}</textarea>
                </div>
            </div>
        </div>

        <!-- Section 3: Mission & Vision -->
        <div id="sec-mv" class="adm-section-card">
            <div class="adm-section-header accent-violet">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-violet">3</span>
                    <div>
                        <h3 class="adm-section-title">Mission & Vision Cards</h3>
                        <p class="adm-section-desc">Side-by-side mission and vision statements</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-2">
                    <div class="adm-subbox">
                        <div class="adm-field">
                            <label class="adm-label">Mission Title</label>
                            <input type="text" name="about_mission_title" value="{{ $site['about_mission_title'] }}" class="adm-input">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Mission Description</label>
                            <textarea name="about_mission_text" rows="3" class="adm-textarea">{{ $site['about_mission_text'] }}</textarea>
                        </div>
                    </div>
                    <div class="adm-subbox">
                        <div class="adm-field">
                            <label class="adm-label">Vision Title</label>
                            <input type="text" name="about_vision_title" value="{{ $site['about_vision_title'] }}" class="adm-input">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Vision Description</label>
                            <textarea name="about_vision_text" rows="3" class="adm-textarea">{{ $site['about_vision_text'] }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 4: Core Values -->
        <div id="sec-values" class="adm-section-card">
            <div class="adm-section-header accent-amber">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-amber">4</span>
                    <div>
                        <h3 class="adm-section-title">Our Core Values (4 Cards)</h3>
                        <p class="adm-section-desc">The 4 trust pillars displayed on About Us</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-3 mb-4">
                    <div class="adm-field">
                        <label class="adm-label">Eyebrow</label>
                        <input type="text" name="about_values_eyebrow" value="{{ $site['about_values_eyebrow'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Heading</label>
                        <input type="text" name="about_values_title" value="{{ $site['about_values_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Subtitle</label>
                        <input type="text" name="about_values_subtitle" value="{{ $site['about_values_subtitle'] }}" class="adm-input">
                    </div>
                </div>

                <div class="adm-grid-2">
                    @for($i = 1; $i <= 4; $i++)
                        <div class="adm-subbox">
                            <div class="adm-subbox-title"><span class="adm-badge badge-amber">Value {{ $i }}</span></div>
                            <div class="adm-field">
                                <label class="adm-label">Title</label>
                                <input type="text" name="about_value_{{ $i }}_title" value="{{ $site["about_value_{$i}_title"] }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Description</label>
                                <textarea name="about_value_{{ $i }}_desc" rows="2" class="adm-textarea">{{ $site["about_value_{$i}_desc"] }}</textarea>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Section 5: Services Header & Bottom CTA -->
        <div id="sec-cta" class="adm-section-card">
            <div class="adm-section-header accent-rose">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-rose">5</span>
                    <div>
                        <h3 class="adm-section-title">Services Heading & Bottom CTA</h3>
                        <p class="adm-section-desc">Lower sections of the About Us page</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-3">
                    <div class="adm-field">
                        <label class="adm-label">Services Eyebrow</label>
                        <input type="text" name="about_services_eyebrow" value="{{ $site['about_services_eyebrow'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Services Heading</label>
                        <input type="text" name="about_services_title" value="{{ $site['about_services_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Services Subtitle</label>
                        <input type="text" name="about_services_subtitle" value="{{ $site['about_services_subtitle'] }}" class="adm-input">
                    </div>
                </div>

                <div class="adm-grid-2 mt-3">
                    <div class="adm-field">
                        <label class="adm-label">CTA Headline</label>
                        <input type="text" name="about_cta_title" value="{{ $site['about_cta_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">CTA Subtitle</label>
                        <input type="text" name="about_cta_subtitle" value="{{ $site['about_cta_subtitle'] }}" class="adm-input">
                    </div>
                </div>
            </div>
        </div>

        <div class="adm-sticky-save">
            <span class="adm-sticky-save-text">Save all About Us sections & uploaded photos</span>
            <button type="submit" class="btn btn-emerald btn-lg">
                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/></svg>
                <span>Save About Page</span>
            </button>
        </div>
    </form>

@endsection
