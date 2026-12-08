@extends('layouts.admin')

@section('title', 'Manage Categories')
@section('page_title', 'Tour Categories & Destinations (CRUD)')
@section('page_subtitle', 'Add, edit, reorder & directly upload photos for every destination category')

@section('content')

    <div class="adm-split-layout">

        <!-- Categories Table -->
        <div class="adm-section-card">
            <div class="adm-section-header accent-emerald">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-emerald">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    </span>
                    <div>
                        <h3 class="adm-section-title">All Active Categories ({{ $categories->count() }})</h3>
                        <p class="adm-section-desc">Shown on Home circular grid, Services & Packages filter tabs</p>
                    </div>
                </div>
            </div>

            <div class="adm-section-body">
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Title & Tagline</th>
                                <th>Packages</th>
                                <th>Order</th>
                                <th style="text-align:right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $cat)
                                <tr>
                                    <td>
                                        <img src="{{ $cat->image_url }}" alt="{{ $cat->title }}" style="width:52px;height:52px;border-radius:999px;object-fit:cover;border:2px solid #a7f3d0">
                                    </td>
                                    <td>
                                        <a href="{{ route('packages.category', $cat->slug) }}" target="_blank" class="font-bold" style="color:#0f172a">{{ $cat->title }}</a>
                                        <div class="text-xs text-muted">{{ $cat->short ?: $cat->slug }}</div>
                                    </td>
                                    <td>
                                        <span class="adm-badge badge-emerald">{{ $cat->packages_count ?? 0 }} tours</span>
                                    </td>
                                    <td class="font-bold text-muted">{{ $cat->order }}</td>
                                    <td style="text-align:right;white-space:nowrap">
                                        @php
                                            $catEditPayload = [
                                                'id' => $cat->id,
                                                'title' => $cat->title,
                                                'slug' => $cat->slug,
                                                'short' => $cat->short,
                                                'description' => $cat->description,
                                                'order' => $cat->order,
                                                'image_url' => $cat->image_url,
                                                'action' => route('admin.categories.update', $cat->id),
                                            ];
                                        @endphp
                                        <div class="flex-row" style="justify-content:flex-end;gap:6px">
                                            <button type="button" class="btn btn-sm btn-soft-sky"
                                                    data-edit="{{ json_encode($catEditPayload) }}"
                                                    onclick="openCategoryEditModal(JSON.parse(this.dataset.edit))">
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('admin.categories.delete', $cat->id) }}" onsubmit="return confirm('Delete category {{ addslashes($cat->title) }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-soft-rose">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add Category Form (Direct Upload) -->
        <div class="adm-section-card">
            <div class="adm-section-header accent-indigo">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-indigo">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M12 4v16m8-8H4"/></svg>
                    </span>
                    <div>
                        <h3 class="adm-section-title">Add New Category</h3>
                        <p class="adm-section-desc">Direct photo upload — no URL needed</p>
                    </div>
                </div>
            </div>
            <div class="adm-section-body">
                <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
                    @csrf

                    <x-admin.image-upload name="image_file" label="Category Photo" :current="asset('images/darjeeling.jpg')" />

                    <div class="adm-field">
                        <label class="adm-label">Category Title *</label>
                        <input type="text" name="title" required placeholder="e.g. Bhutan & Nepal" class="adm-input">
                    </div>

                    <div class="adm-field">
                        <label class="adm-label">Slug (optional)</label>
                        <input type="text" name="slug" placeholder="auto-generated if empty" class="adm-input">
                    </div>

                    <div class="adm-field">
                        <label class="adm-label">Short Tagline</label>
                        <input type="text" name="short" placeholder="Brief destination tagline..." class="adm-input">
                    </div>

                    <div class="adm-field">
                        <label class="adm-label">Description</label>
                        <textarea name="description" rows="2" placeholder="Displayed on category page hero..." class="adm-textarea"></textarea>
                    </div>

                    <div class="adm-field">
                        <label class="adm-label">Display Order</label>
                        <input type="number" name="order" value="10" class="adm-input">
                    </div>

                    <button type="submit" class="btn btn-primary w-full mt-3">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/></svg>
                        <span>Save New Category</span>
                    </button>
                </form>
            </div>
        </div>

    </div>

    <!-- Edit Category Modal -->
    <div id="catEditModal" class="adm-modal-backdrop" onclick="if(event.target === this) closeCategoryEditModal()">
        <div class="adm-modal">
            <div class="adm-modal-head">
                <h3>Edit Category & Photo</h3>
                <button type="button" class="adm-modal-close" onclick="closeCategoryEditModal()">&times;</button>
            </div>
            <div class="adm-modal-body">
                <form id="catEditForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <x-admin.image-upload id="catEditImageInput" name="image_file" label="Upload New Category Photo" :current="asset('images/darjeeling.jpg')" />

                    <div class="adm-grid-2">
                        <div class="adm-field">
                            <label class="adm-label">Title *</label>
                            <input type="text" id="catEditTitle" name="title" required class="adm-input">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Slug</label>
                            <input type="text" id="catEditSlug" name="slug" class="adm-input">
                        </div>
                    </div>

                    <div class="adm-field">
                        <label class="adm-label">Short Tagline</label>
                        <input type="text" id="catEditShort" name="short" class="adm-input">
                    </div>

                    <div class="adm-field">
                        <label class="adm-label">Description</label>
                        <textarea id="catEditDesc" name="description" rows="3" class="adm-textarea"></textarea>
                    </div>

                    <div class="adm-field">
                        <label class="adm-label">Display Order</label>
                        <input type="number" id="catEditOrder" name="order" class="adm-input">
                    </div>

                    <div class="flex-between mt-4">
                        <button type="button" class="btn btn-outline" onclick="closeCategoryEditModal()">Cancel</button>
                        <button type="submit" class="btn btn-emerald">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function openCategoryEditModal(cat) {
        const modal = document.getElementById('catEditModal');
        const form = document.getElementById('catEditForm');
        form.action = cat.action;
        document.getElementById('catEditTitle').value = cat.title || '';
        document.getElementById('catEditSlug').value = cat.slug || '';
        document.getElementById('catEditShort').value = cat.short || '';
        document.getElementById('catEditDesc').value = cat.description || '';
        document.getElementById('catEditOrder').value = cat.order ?? 0;

        const preview = modal.querySelector('[data-upload-preview]');
        if (preview && cat.image_url) preview.src = cat.image_url;

        modal.classList.add('is-open');
    }

    function closeCategoryEditModal() {
        document.getElementById('catEditModal')?.classList.remove('is-open');
    }
</script>
@endpush
