@props([
    'name',
    'label' => 'Upload Image',
    'current' => null,
    'hint' => 'Direct upload from phone or PC (JPG, PNG, WEBP — max 5MB)',
    'isLogo' => false,
    'required' => false,
    'id' => null,
])

@php
    $inputId = $id ?? ('upload_' . preg_replace('/[^a-zA-Z0-9_]/', '_', $name) . '_' . \Illuminate\Support\Str::random(4));
    $previewUrl = $current
        ? (str_starts_with($current, 'http://') || str_starts_with($current, 'https://') || str_starts_with($current, '/') ? $current : asset($current))
        : asset('images/darjeeling.jpg');
@endphp

<div class="adm-field">
    @if($label)
        <label class="adm-label" for="{{ $inputId }}">{{ $label }} @if($required)<span style="color:#e11d48">*</span>@endif</label>
    @endif
    <div class="adm-upload-box" data-upload-box>
        <div class="adm-upload-flex">
            <div class="adm-upload-preview-wrap {{ $isLogo ? 'is-logo' : '' }}">
                <img src="{{ $previewUrl }}" alt="{{ $label }}" class="adm-upload-preview" data-upload-preview>
            </div>
            <div class="adm-upload-controls">
                <label for="{{ $inputId }}" class="adm-upload-trigger">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    <span>Choose Photo / Upload</span>
                </label>
                <input
                    type="file"
                    id="{{ $inputId }}"
                    name="{{ $name }}"
                    accept="image/*"
                    class="adm-upload-file-input"
                    data-upload-input
                    {{ $required ? 'required' : '' }}
                >
                <div class="adm-upload-meta" data-upload-meta>{{ $hint }}</div>
            </div>
        </div>
    </div>
</div>
