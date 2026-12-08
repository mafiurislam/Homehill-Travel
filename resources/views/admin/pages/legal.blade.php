@extends('layouts.admin')

@section('title', 'Edit Terms & Privacy Pages')
@section('page_title', 'Terms & Conditions / Privacy Policy')
@section('page_subtitle', 'Customize legal page titles, dates & full policy content')

@section('content')

    <form method="POST" action="{{ route('admin.pages.legal.update') }}">
        @csrf

        <!-- Terms & Conditions -->
        <div class="adm-section-card">
            <div class="adm-section-header accent-indigo">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-indigo">1</span>
                    <div>
                        <h3 class="adm-section-title">Terms & Conditions Page</h3>
                        <p class="adm-section-desc">Separate each numbered section with a blank line (first line becomes bold heading)</p>
                    </div>
                </div>
                <a href="{{ route('terms') }}" target="_blank" class="btn btn-sm btn-soft-sky">Preview</a>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-2">
                    <div class="adm-field">
                        <label class="adm-label">Page Title</label>
                        <input type="text" name="terms_title" value="{{ $site['terms_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Last Updated Label</label>
                        <input type="text" name="terms_updated" value="{{ $site['terms_updated'] }}" class="adm-input">
                    </div>
                </div>
                <div class="adm-field mt-2">
                    <label class="adm-label">Terms & Conditions Content</label>
                    <textarea name="terms_content" rows="10" class="adm-textarea">{{ $site['terms_content'] }}</textarea>
                </div>
            </div>
        </div>

        <!-- Privacy Policy -->
        <div class="adm-section-card">
            <div class="adm-section-header accent-emerald">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-emerald">2</span>
                    <div>
                        <h3 class="adm-section-title">Privacy Policy Page</h3>
                        <p class="adm-section-desc">Separate each numbered section with a blank line (first line becomes bold heading)</p>
                    </div>
                </div>
                <a href="{{ route('privacy') }}" target="_blank" class="btn btn-sm btn-soft-sky">Preview</a>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-2">
                    <div class="adm-field">
                        <label class="adm-label">Page Title</label>
                        <input type="text" name="privacy_title" value="{{ $site['privacy_title'] }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Last Updated Label</label>
                        <input type="text" name="privacy_updated" value="{{ $site['privacy_updated'] }}" class="adm-input">
                    </div>
                </div>
                <div class="adm-field mt-2">
                    <label class="adm-label">Privacy Policy Content</label>
                    <textarea name="privacy_content" rows="10" class="adm-textarea">{{ $site['privacy_content'] }}</textarea>
                </div>
            </div>
        </div>

        <div class="adm-sticky-save">
            <span class="adm-sticky-save-text">Save Terms & Conditions and Privacy Policy</span>
            <button type="submit" class="btn btn-emerald btn-lg">
                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/></svg>
                <span>Save Legal Pages</span>
            </button>
        </div>
    </form>

@endsection
