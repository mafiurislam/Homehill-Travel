@extends('layouts.admin')

@section('title', 'Add New Tour Package')
@section('page_title', 'Create Tour Package')
@section('page_subtitle', 'Add a new tour package with direct photo uploads from phone or PC')

@section('content')

    <form method="POST" action="{{ route('admin.packages.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="adm-section-card">
            <div class="adm-section-header accent-emerald">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-emerald">1</span>
                    <div>
                        <h3 class="adm-section-title">Basic Package Information</h3>
                        <p class="adm-section-desc">Title, category, destination, duration & pricing</p>
                    </div>
                </div>
                <a href="{{ route('admin.packages.index') }}" class="btn btn-sm btn-outline">&larr; Back to Packages</a>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-2">
                    <div class="adm-field">
                        <label class="adm-label">Package Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Majestic Darjeeling & Gangtok" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Category *</label>
                        <select name="category_slug" required class="adm-select">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ old('category_slug') === $cat->slug ? 'selected' : '' }}>{{ $cat->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="adm-grid-3 mt-2">
                    <div class="adm-field">
                        <label class="adm-label">Destination *</label>
                        <input type="text" name="destination" value="{{ old('destination') }}" required placeholder="e.g. Darjeeling, Sikkim" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Duration *</label>
                        <input type="text" name="duration" value="{{ old('duration') }}" required placeholder="e.g. 5N / 6D" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Price (₹) *</label>
                        <input type="number" name="price" value="{{ old('price', 12000) }}" required min="0" class="adm-input">
                    </div>
                </div>

                <div class="adm-grid-2 mt-2">
                    <div class="adm-field">
                        <label class="adm-label">Package Type *</label>
                        <select name="type" required class="adm-select">
                            <option value="regular">Regular</option>
                            <option value="group">Group Tour</option>
                            <option value="corporate">Corporate Tour</option>
                            <option value="excursion">Excursion / Day Tour</option>
                        </select>
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Homepage & Visibility</label>
                        <div class="adm-checkbox-row">
                            <label class="adm-check-pill">
                                <input type="checkbox" name="featured" value="1" {{ old('featured') ? 'checked' : '' }}>
                                <span>Featured on Homepage</span>
                            </label>
                            <label class="adm-check-pill">
                                <input type="checkbox" name="popular" value="1" {{ old('popular') ? 'checked' : '' }}>
                                <span>Mark as Popular</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="adm-section-card">
            <div class="adm-section-header accent-sky">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-sky">2</span>
                    <div>
                        <h3 class="adm-section-title">Package Photos (Direct Upload)</h3>
                        <p class="adm-section-desc">Upload cover photo & optional slider gallery photos directly</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <x-admin.image-upload name="image_file" label="Main Cover Photo" :current="asset('images/darjeeling.jpg')" />

                <div class="adm-upload-box mt-4">
                    <div class="flex-between">
                        <div>
                            <div class="font-bold text-sm">Additional Card Slider Photos (Optional)</div>
                            <div class="text-xs text-muted mt-2">Select multiple photos to show in the package card slideshow</div>
                        </div>
                        <label for="pkgGalleryCreate" class="adm-upload-trigger">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span>Upload Slider Photos</span>
                        </label>
                        <input id="pkgGalleryCreate" type="file" name="gallery_files[]" accept="image/*" multiple class="adm-upload-file-input" onchange="document.getElementById('pkgGalMeta').textContent = this.files.length + ' slider photo(s) selected'">
                    </div>
                    <div id="pkgGalMeta" class="adm-upload-meta is-selected"></div>
                </div>
            </div>
        </div>

        <div class="adm-section-card">
            <div class="adm-section-header accent-violet">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-violet">3</span>
                    <div>
                        <h3 class="adm-section-title">Itinerary, Highlights, Inclusions & Exclusions</h3>
                        <p class="adm-section-desc">Detailed content shown on package cards & package detail page</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-field">
                    <label class="adm-label">Short Description</label>
                    <textarea name="short_description" rows="2" placeholder="Brief summary displayed on package card..." class="adm-textarea">{{ old('short_description') }}</textarea>
                </div>

                <div class="adm-field">
                    <label class="adm-label">Detailed Description / Itinerary Overview</label>
                    <textarea name="description" rows="4" placeholder="Full itinerary and package overview..." class="adm-textarea">{{ old('description') }}</textarea>
                </div>

                <div class="adm-grid-3 mt-2">
                    <div class="adm-field">
                        <label class="adm-label">Highlights (One per line)</label>
                        <textarea name="highlights_text" rows="4" placeholder="Sunrise at Tiger Hill&#10;Ghoom Monastery visit&#10;Tea Garden Tour" class="adm-textarea">{{ old('highlights_text') }}</textarea>
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">What's Included (One per line)</label>
                        <textarea name="inclusions_text" rows="4" placeholder="Hotel accommodation with breakfast&#10;Private cab transfers" class="adm-textarea">{{ old('inclusions_text') }}</textarea>
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">What's Excluded (One per line)</label>
                        <textarea name="exclusions_text" rows="4" placeholder="Airfare / train fare&#10;Personal expenses" class="adm-textarea">{{ old('exclusions_text') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="adm-sticky-save">
            <a href="{{ route('admin.packages.index') }}" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-emerald btn-lg">
                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/></svg>
                <span>Create Tour Package</span>
            </button>
        </div>
    </form>

@endsection
