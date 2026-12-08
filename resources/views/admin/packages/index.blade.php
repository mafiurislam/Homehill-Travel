@extends('layouts.admin')

@section('title', 'Manage Tour Packages')
@section('page_title', 'Tour Packages (CRUD)')
@section('page_subtitle', 'Create, edit, delete tour packages & upload package cover and slider images')

@section('content')

    <!-- Search & Action Bar -->
    <div class="adm-card">
        <div class="flex-between">
            <form method="GET" action="{{ route('admin.packages.index') }}" class="flex-row" style="flex:1;min-width:260px">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search package or destination..." class="adm-input" style="max-width:260px">

                <select name="category" onchange="this.form.submit()" class="adm-select" style="max-width:210px">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>{{ $cat->title }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-sky">Search</button>
                @if(request('search') || request('category'))
                    <a href="{{ route('admin.packages.index') }}" class="btn btn-outline">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.packages.create') }}" class="btn btn-emerald">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M12 4v16m8-8H4"/></svg>
                <span>Add New Package</span>
            </a>
        </div>
    </div>

    <!-- Packages Table -->
    <div class="adm-section-card">
        <div class="adm-section-header accent-sky">
            <div class="adm-section-title-wrap">
                <span class="adm-nav-ico ico-sky">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </span>
                <div>
                    <h3 class="adm-section-title">All Tour Packages ({{ $packages->total() }})</h3>
                    <p class="adm-section-desc">Tap Edit to update details, highlights, inclusions or upload new photos</p>
                </div>
            </div>
        </div>

        <div class="adm-section-body">
            @if($packages->isEmpty())
                <div style="text-align:center;padding:40px 16px;color:#64748b">No tour packages found.</div>
            @else
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Package Name</th>
                                <th>Destination</th>
                                <th>Category</th>
                                <th>Duration</th>
                                <th>Price</th>
                                <th>Tags</th>
                                <th style="text-align:right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($packages as $pkg)
                                <tr>
                                    <td>
                                        <img src="{{ $pkg->image_url }}" alt="{{ $pkg->name }}" style="width:64px;height:46px;border-radius:10px;object-fit:cover;box-shadow:0 3px 8px rgba(0,0,0,0.12)">
                                    </td>
                                    <td class="font-bold">
                                        <a href="{{ route('packages.show', $pkg->slug) }}" target="_blank" style="color:#0f172a">{{ $pkg->name }}</a>
                                    </td>
                                    <td class="text-muted">{{ $pkg->destination }}</td>
                                    <td>
                                        <span class="adm-badge badge-indigo">{{ $pkg->category->title ?? $pkg->category_slug }}</span>
                                    </td>
                                    <td class="font-bold" style="white-space:nowrap">{{ $pkg->duration ?? '—' }}</td>
                                    <td class="font-extrabold" style="color:#059669;white-space:nowrap">₹{{ number_format($pkg->price, 0) }}</td>
                                    <td>
                                        <div class="flex-row" style="gap:4px">
                                            @if($pkg->featured)
                                                <span class="adm-badge badge-emerald">Featured</span>
                                            @endif
                                            @if($pkg->popular)
                                                <span class="adm-badge badge-amber">Popular</span>
                                            @endif
                                            @if(!$pkg->featured && !$pkg->popular)
                                                <span class="text-xs text-muted">Standard</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td style="text-align:right;white-space:nowrap">
                                        <div class="flex-row" style="justify-content:flex-end;gap:6px">
                                            <a href="{{ route('admin.packages.edit', $pkg->id) }}" class="btn btn-sm btn-soft-sky">Edit</a>
                                            <form method="POST" action="{{ route('admin.packages.delete', $pkg->id) }}" onsubmit="return confirm('Delete package {{ addslashes($pkg->name) }}?')">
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

                <div class="mt-4">{{ $packages->links() }}</div>
            @endif
        </div>
    </div>

@endsection
