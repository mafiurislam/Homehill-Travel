@extends('layouts.admin')

@section('title', 'Edit Package — ' . $package->name)
@section('page_title', 'Edit Tour Package')
@section('page_subtitle', $package->name)

@section('content')

    <form method="POST" action="{{ route('admin.packages.update', $package->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="adm-section-card">
            <div class="adm-section-header accent-indigo">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-indigo">1</span>
                    <div>
                        <h3 class="adm-section-title">Basic Package Information</h3>
                        <p class="adm-section-desc">Update name, destination, duration, category & tags</p>
                    </div>
                </div>
                <div class="flex-row">
                    <a href="{{ route('packages.show', $package->slug) }}" target="_blank" class="btn btn-sm btn-soft-sky">Preview</a>
                    <a href="{{ route('admin.packages.index') }}" class="btn btn-sm btn-outline">&larr; Back</a>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-grid-2">
                    <div class="adm-field">
                        <label class="adm-label">Package Name *</label>
                        <input type="text" name="name" value="{{ old('name', $package->name) }}" required class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Category *</label>
                        <select name="category_slug" required class="adm-select">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ $package->category_slug === $cat->slug ? 'selected' : '' }}>{{ $cat->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="adm-grid-3 mt-2">
                    <div class="adm-field">
                        <label class="adm-label">Destination *</label>
                        <input type="text" name="destination" value="{{ old('destination', $package->destination) }}" required class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Duration *</label>
                        <input type="text" name="duration" value="{{ old('duration', $package->duration) }}" required class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Price (₹) *</label>
                        <input type="number" name="price" value="{{ old('price', (int) $package->price) }}" required min="0" class="adm-input">
                    </div>
                </div>

                <div class="adm-grid-2 mt-2">
                    <div class="adm-field">
                        <label class="adm-label">Package Type *</label>
                        <select name="type" required class="adm-select">
                            <option value="regular" {{ $package->type === 'regular' ? 'selected' : '' }}>Regular</option>
                            <option value="group" {{ $package->type === 'group' ? 'selected' : '' }}>Group Tour</option>
                            <option value="corporate" {{ $package->type === 'corporate' ? 'selected' : '' }}>Corporate Tour</option>
                            <option value="excursion" {{ $package->type === 'excursion' ? 'selected' : '' }}>Excursion / Day Tour</option>
                        </select>
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Homepage & Visibility</label>
                        <div class="adm-checkbox-row">
                            <label class="adm-check-pill">
                                <input type="checkbox" name="featured" value="1" {{ $package->featured ? 'checked' : '' }}>
                                <span>Featured on Homepage</span>
                            </label>
                            <label class="adm-check-pill">
                                <input type="checkbox" name="popular" value="1" {{ $package->popular ? 'checked' : '' }}>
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
                        <p class="adm-section-desc">Replace main cover photo or manage card slideshow photos directly</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <x-admin.image-upload name="image_file" label="Main Cover Photo" :current="$package->image_url" />

                @php $pkgGallery = is_array($package->gallery) ? $package->gallery : []; @endphp
                @if(count($pkgGallery) > 0)
                    <div class="adm-subbox mt-4">
                        <div class="adm-subbox-title">Current Slider Gallery Photos ({{ count($pkgGallery) }})</div>
                        <div class="adm-slides-grid">
                            @foreach($pkgGallery as $gIdx => $gPath)
                                <div class="adm-slide-thumb">
                                    <img src="{{ str_starts_with($gPath, 'http') ? $gPath : asset($gPath) }}" alt="Gallery {{ $gIdx + 1 }}">
                                    <span class="adm-slide-num">#{{ $gIdx + 1 }}</span>
                                    <button type="button" class="adm-slide-del" title="Remove photo"
                                            onclick="if(confirm('Remove this gallery photo?')) { document.getElementById('delPkgGal{{ $gIdx }}').submit(); }">
                                        &times;
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="adm-upload-box mt-4">
                    <div class="flex-between">
                        <div>
                            <div class="font-bold text-sm">Add More Slider Photos (Direct Upload)</div>
                            <div class="text-xs text-muted mt-2">Choose one or multiple photos to append to this package's slider</div>
                        </div>
                        <label for="pkgGalleryEdit" class="adm-upload-trigger">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span>Add Slider Photos</span>
                        </label>
                        <input id="pkgGalleryEdit" type="file" name="gallery_files[]" accept="image/*" multiple class="adm-upload-file-input" onchange="document.getElementById('pkgGalEditMeta').textContent = this.files.length + ' photo(s) ready to upload'">
                    </div>
                    <div id="pkgGalEditMeta" class="adm-upload-meta is-selected"></div>
                </div>
            </div>
        </div>

        <div class="adm-section-card">
            <div class="adm-section-header accent-violet">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-violet">3</span>
                    <div>
                        <h3 class="adm-section-title">Itinerary, Highlights, Inclusions & Exclusions</h3>
                        <p class="adm-section-desc">One bullet point per line for highlights, inclusions & exclusions</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <div class="adm-field">
                    <label class="adm-label">Short Description</label>
                    <textarea name="short_description" rows="2" class="adm-textarea">{{ old('short_description', $package->short_description) }}</textarea>
                </div>

                <div class="adm-field">
                    <label class="adm-label">Detailed Description</label>
                    <textarea name="description" rows="5" class="adm-textarea">{{ old('description', $package->description) }}</textarea>
                </div>

                <div class="adm-grid-3 mt-2">
                    <div class="adm-field">
                        <label class="adm-label">Highlights (One per line)</label>
                        <textarea name="highlights_text" rows="5" class="adm-textarea">{{ implode("\n", $package->highlights ?? []) }}</textarea>
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">What's Included (One per line)</label>
                        <textarea name="inclusions_text" rows="5" class="adm-textarea">{{ implode("\n", $package->inclusions ?? []) }}</textarea>
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">What's Excluded (One per line)</label>
                        <textarea name="exclusions_text" rows="5" class="adm-textarea">{{ implode("\n", $package->exclusions ?? []) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="adm-sticky-save">
            <a href="{{ route('admin.packages.index') }}" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-emerald btn-lg">
                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/></svg>
                <span>Update Tour Package</span>
            </button>
        </div>
    </form>

    @foreach($pkgGallery as $gIdx => $gPath)
        <form id="delPkgGal{{ $gIdx }}" method="POST" action="{{ route('admin.packages.gallery.delete', [$package->id, $gIdx]) }}" style="display:none">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

@endsection
