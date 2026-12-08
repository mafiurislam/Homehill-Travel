@extends('layouts.admin')

@section('title', 'Manage Testimonials')
@section('page_title', 'Customer Testimonials & Reviews (CRUD)')
@section('page_subtitle', 'Add, edit or delete customer reviews and directly upload customer photos')

@section('content')

    <div class="adm-split-layout">

        <!-- Published Testimonials -->
        <div class="adm-section-card">
            <div class="adm-section-header accent-amber">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-amber">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </span>
                    <div>
                        <h3 class="adm-section-title">Published Reviews ({{ $testimonials->total() }})</h3>
                        <p class="adm-section-desc">Shown in the Home Page Testimonials slider</p>
                    </div>
                </div>
            </div>

            <div class="adm-section-body" style="display:flex;flex-direction:column;gap:14px">
                @foreach($testimonials as $t)
                    @php
                        $photoUrl = $t->photo ? (str_starts_with($t->photo, 'http') ? $t->photo : asset($t->photo)) : null;
                    @endphp
                    <div class="adm-subbox" style="background:#ffffff;box-shadow:var(--shadow-sm)">
                        <div class="flex-between">
                            <div class="flex-row" style="gap:10px">
                                @if($photoUrl)
                                    <img src="{{ $photoUrl }}" alt="{{ $t->customer_name }}" style="width:42px;height:42px;border-radius:999px;object-fit:cover;border:2px solid #a7f3d0">
                                @else
                                    <div class="adm-user-avatar" style="width:42px;height:42px;font-size:15px">{{ strtoupper(substr($t->customer_name, 0, 1)) }}</div>
                                @endif
                                <div>
                                    <div class="font-bold text-sm">{{ $t->customer_name }}</div>
                                    <div class="text-xs text-muted">{{ $t->destination }}</div>
                                </div>
                            </div>
                            <div style="color:#f59e0b;font-size:15px;letter-spacing:1px">
                                @for($i = 0; $i < $t->rating; $i++) &#9733; @endfor
                            </div>
                        </div>

                        <p class="text-sm" style="margin:12px 0;color:#334155;font-style:italic;line-height:1.55">
                            "{{ $t->review }}"
                        </p>

                        @php
                            $testEditPayload = [
                                'customer_name' => $t->customer_name,
                                'destination' => $t->destination,
                                'rating' => $t->rating,
                                'review' => $t->review,
                                'photo_url' => $photoUrl ?? asset('images/aboutTeam.jpg'),
                                'action' => route('admin.testimonials.update', $t->id),
                            ];
                        @endphp
                        <div class="flex-row" style="justify-content:flex-end;padding-top:10px;border-top:1px solid #f1f5f9">
                            <button type="button" class="btn btn-sm btn-soft-sky"
                                    data-edit="{{ json_encode($testEditPayload) }}"
                                    onclick="openTestEditModal(JSON.parse(this.dataset.edit))">
                                Edit
                            </button>
                            <form method="POST" action="{{ route('admin.testimonials.delete', $t->id) }}" onsubmit="return confirm('Delete this testimonial?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-soft-rose">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach

                <div class="mt-2">{{ $testimonials->links() }}</div>
            </div>
        </div>

        <!-- Add Testimonial Form -->
        <div class="adm-section-card">
            <div class="adm-section-header accent-indigo">
                <div class="adm-section-title-wrap">
                    <span class="adm-nav-ico ico-indigo">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M12 4v16m8-8H4"/></svg>
                    </span>
                    <div>
                        <h3 class="adm-section-title">Add New Review</h3>
                        <p class="adm-section-desc">Optional direct customer photo upload</p>
                    </div>
                </div>
            </div>

            <div class="adm-section-body">
                <form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data">
                    @csrf

                    <x-admin.image-upload name="photo_file" label="Customer Photo (Optional)" :current="asset('images/aboutTeam.jpg')" />

                    <div class="adm-field">
                        <label class="adm-label">Customer / Group Name *</label>
                        <input type="text" name="customer_name" required placeholder="e.g. Rahul Sharma & Family" class="adm-input">
                    </div>

                    <div class="adm-field">
                        <label class="adm-label">Destination / Trip</label>
                        <input type="text" name="destination" placeholder="e.g. Kashmir 6D/5N" class="adm-input">
                    </div>

                    <div class="adm-field">
                        <label class="adm-label">Star Rating *</label>
                        <select name="rating" required class="adm-select">
                            <option value="5">5 Stars (Excellent)</option>
                            <option value="4">4 Stars (Great)</option>
                            <option value="3">3 Stars (Good)</option>
                        </select>
                    </div>

                    <div class="adm-field">
                        <label class="adm-label">Review Text *</label>
                        <textarea name="review" required rows="4" placeholder="Enter customer experience..." class="adm-textarea"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-full mt-3">Save Testimonial</button>
                </form>
            </div>
        </div>

    </div>

    <!-- Edit Testimonial Modal -->
    <div id="testEditModal" class="adm-modal-backdrop" onclick="if(event.target === this) closeTestEditModal()">
        <div class="adm-modal">
            <div class="adm-modal-head">
                <h3>Edit Customer Review</h3>
                <button type="button" class="adm-modal-close" onclick="closeTestEditModal()">&times;</button>
            </div>
            <div class="adm-modal-body">
                <form id="testEditForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <x-admin.image-upload id="testEditPhotoInput" name="photo_file" label="Upload / Replace Customer Photo" :current="asset('images/aboutTeam.jpg')" />

                    <div class="adm-grid-2">
                        <div class="adm-field">
                            <label class="adm-label">Customer Name *</label>
                            <input type="text" id="testEditName" name="customer_name" required class="adm-input">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Destination</label>
                            <input type="text" id="testEditDest" name="destination" class="adm-input">
                        </div>
                    </div>

                    <div class="adm-field">
                        <label class="adm-label">Rating *</label>
                        <select id="testEditRating" name="rating" required class="adm-select">
                            <option value="5">5 Stars</option>
                            <option value="4">4 Stars</option>
                            <option value="3">3 Stars</option>
                        </select>
                    </div>

                    <div class="adm-field">
                        <label class="adm-label">Review *</label>
                        <textarea id="testEditReview" name="review" required rows="4" class="adm-textarea"></textarea>
                    </div>

                    <div class="flex-between mt-4">
                        <button type="button" class="btn btn-outline" onclick="closeTestEditModal()">Cancel</button>
                        <button type="submit" class="btn btn-emerald">Update Testimonial</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function openTestEditModal(t) {
        const modal = document.getElementById('testEditModal');
        const form = document.getElementById('testEditForm');
        form.action = t.action;
        document.getElementById('testEditName').value = t.customer_name || '';
        document.getElementById('testEditDest').value = t.destination || '';
        document.getElementById('testEditRating').value = t.rating || 5;
        document.getElementById('testEditReview').value = t.review || '';
        const preview = modal.querySelector('[data-upload-preview]');
        if (preview && t.photo_url) preview.src = t.photo_url;
        modal.classList.add('is-open');
    }

    function closeTestEditModal() {
        document.getElementById('testEditModal')?.classList.remove('is-open');
    }
</script>
@endpush
