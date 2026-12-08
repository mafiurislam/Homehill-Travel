@extends('layouts.admin')

@section('title', 'Manage Gallery Photos')
@section('page_title', 'Travel Gallery Photos (CRUD)')
@section('page_subtitle', 'Directly upload, edit captions, replace photos or delete gallery images')

@section('content')

    <div class="adm-split-layout">

        <!-- Gallery Photos Grid -->
        <div class="adm-section-card">
            <div class="adm-section-header accent-rose">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-pink">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <div>
                        <h3 class="adm-section-title">Uploaded Gallery Photos ({{ $images->total() }})</h3>
                        <p class="adm-section-desc">Shown in Home marquee slider & the Travel Gallery page</p>
                    </div>
                </div>
                <a href="{{ route('gallery') }}" target="_blank" class="btn btn-sm btn-soft-sky">Preview Gallery</a>
            </div>

            <div class="adm-section-body">
                <div class="adm-gallery-grid">
                    @foreach($images as $img)
                        <div class="adm-gallery-card">
                            <img src="{{ $img->image_url }}" alt="{{ $img->title }}">
                            <div style="padding:12px">
                                <div class="font-bold text-sm" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $img->title }}</div>
                                <div style="margin:6px 0 10px">
                                    <span class="adm-badge badge-violet">{{ ucwords(str_replace('_', ' ', $img->category)) }}</span>
                                </div>
                                @php
                                    $galEditPayload = [
                                        'title' => $img->title,
                                        'category' => $img->category,
                                        'image_url' => $img->image_url,
                                        'action' => route('admin.gallery.update', $img->id),
                                    ];
                                @endphp
                                <div class="flex-row" style="gap:6px">
                                    <button type="button" class="btn btn-sm btn-soft-sky" style="flex:1"
                                            data-edit="{{ json_encode($galEditPayload) }}"
                                            onclick="openGalleryEditModal(JSON.parse(this.dataset.edit))">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('admin.gallery.delete', $img->id) }}" onsubmit="return confirm('Delete this gallery photo?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-soft-rose">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">{{ $images->links() }}</div>
            </div>
        </div>

        <!-- Upload Gallery Photo Form (Direct Upload ONLY) -->
        <div class="adm-section-card">
            <div class="adm-section-header accent-emerald">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-emerald">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    </span>
                    <div>
                        <h3 class="adm-section-title">Upload New Gallery Photo</h3>
                        <p class="adm-section-desc">Direct upload from your phone or computer</p>
                    </div>
                </div>
            </div>

            <div class="adm-section-body">
                <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data">
                    @csrf

                    <x-admin.image-upload name="image_file" label="Select Photo to Upload" :current="asset('images/darjeeling.jpg')" :required="true" />

                    <div class="adm-field">
                        <label class="adm-label">Photo Title / Caption *</label>
                        <input type="text" name="title" required placeholder="e.g. Sunrise over Kanchenjunga" class="adm-input">
                    </div>

                    <div class="adm-field">
                        <label class="adm-label">Category *</label>
                        <select name="category" required class="adm-select">
                            <option value="destinations">Destinations</option>
                            <option value="hotels">Hotels</option>
                            <option value="group_tours">Group Tours</option>
                            <option value="transport">Transport</option>
                            <option value="nature">Nature</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-emerald w-full mt-3">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <span>Upload to Gallery</span>
                    </button>
                </form>
            </div>
        </div>

    </div>

    <!-- Edit Gallery Photo Modal -->
    <div id="galEditModal" class="adm-modal-backdrop" onclick="if(event.target === this) closeGalleryEditModal()">
        <div class="adm-modal">
            <div class="adm-modal-head">
                <h3>Edit Gallery Photo</h3>
                <button type="button" class="adm-modal-close" onclick="closeGalleryEditModal()">&times;</button>
            </div>
            <div class="adm-modal-body">
                <form id="galEditForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <x-admin.image-upload id="galEditImageInput" name="image_file" label="Replace Photo (Optional)" :current="asset('images/darjeeling.jpg')" />

                    <div class="adm-field">
                        <label class="adm-label">Photo Title *</label>
                        <input type="text" id="galEditTitle" name="title" required class="adm-input">
                    </div>

                    <div class="adm-field">
                        <label class="adm-label">Category *</label>
                        <select id="galEditCat" name="category" required class="adm-select">
                            <option value="destinations">Destinations</option>
                            <option value="hotels">Hotels</option>
                            <option value="group_tours">Group Tours</option>
                            <option value="transport">Transport</option>
                            <option value="nature">Nature</option>
                        </select>
                    </div>

                    <div class="flex-between mt-4">
                        <button type="button" class="btn btn-outline" onclick="closeGalleryEditModal()">Cancel</button>
                        <button type="submit" class="btn btn-emerald">Update Photo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function openGalleryEditModal(img) {
        const modal = document.getElementById('galEditModal');
        const form = document.getElementById('galEditForm');
        form.action = img.action;
        document.getElementById('galEditTitle').value = img.title || '';
        document.getElementById('galEditCat').value = img.category || 'destinations';
        const preview = modal.querySelector('[data-upload-preview]');
        if (preview && img.image_url) preview.src = img.image_url;
        modal.classList.add('is-open');
    }

    function closeGalleryEditModal() {
        document.getElementById('galEditModal')?.classList.remove('is-open');
    }
</script>
@endpush
