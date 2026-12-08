@extends('layouts.admin')

@section('title', 'Manage Inquiries')
@section('page_title', 'Customer Inquiries & Bookings')
@section('page_subtitle', 'Track leads, update booking status & reply instantly via WhatsApp or Call')

@section('content')

    <!-- Colorful Filters Card -->
    <div class="adm-card">
        <div class="flex-between">
            <div class="adm-filter-row">
                <a href="{{ route('admin.inquiries') }}" class="adm-filter-pill {{ empty($type) ? 'is-active' : '' }}">All Types</a>
                <a href="{{ route('admin.inquiries', ['type' => 'booking']) }}" class="adm-filter-pill {{ $type === 'booking' ? 'is-active' : '' }}">Bookings</a>
                <a href="{{ route('admin.inquiries', ['type' => 'quick_inquiry']) }}" class="adm-filter-pill {{ $type === 'quick_inquiry' ? 'is-active' : '' }}">Quick Inquiries</a>
                <a href="{{ route('admin.inquiries', ['type' => 'contact']) }}" class="adm-filter-pill {{ $type === 'contact' ? 'is-active' : '' }}">Contact Messages</a>
            </div>

            <div class="adm-filter-row">
                <span class="text-xs font-bold text-muted">Status:</span>
                <a href="{{ route('admin.inquiries', ['type' => $type, 'status' => 'new']) }}" class="adm-filter-pill {{ $status === 'new' ? 'is-active' : '' }}">New</a>
                <a href="{{ route('admin.inquiries', ['type' => $type, 'status' => 'contacted']) }}" class="adm-filter-pill {{ $status === 'contacted' ? 'is-active' : '' }}">Contacted</a>
                <a href="{{ route('admin.inquiries', ['type' => $type, 'status' => 'completed']) }}" class="adm-filter-pill {{ $status === 'completed' ? 'is-active' : '' }}">Completed</a>
            </div>
        </div>
    </div>

    <!-- Inquiries List -->
    <div class="adm-section-card">
        <div class="adm-section-header accent-rose">
            <div class="adm-section-title-wrap">
                <span class="adm-nav-ico ico-rose">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                </span>
                <div>
                    <h3 class="adm-section-title">All Inquiries ({{ $inquiries->total() }})</h3>
                    <p class="adm-section-desc">Click phone number to dial or tap WhatsApp to reply directly</p>
                </div>
            </div>
        </div>

        <div class="adm-section-body">
            @if($inquiries->isEmpty())
                <div style="text-align:center;padding:40px 16px;color:#64748b">No inquiries match your selected filter.</div>
            @else
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Contact</th>
                                <th>Type</th>
                                <th>Destination / Package</th>
                                <th>Members</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th style="text-align:right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inquiries as $inq)
                                <tr>
                                    <td class="font-bold">{{ $inq->full_name }}</td>
                                    <td>
                                        <a href="tel:{{ $inq->contact_number }}" style="color:#4f46e5;font-weight:700">{{ $inq->contact_number }}</a>
                                        @if($inq->email)
                                            <div class="text-xs text-muted">{{ $inq->email }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="adm-badge {{ $inq->type === 'booking' ? 'badge-indigo' : ($inq->type === 'contact' ? 'badge-sky' : 'badge-amber') }}">
                                            {{ ucwords(str_replace('_', ' ', $inq->type)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="font-bold">{{ $inq->package_name ?? $inq->destination ?? 'N/A' }}</div>
                                        @if($inq->from_location)
                                            <div class="text-xs text-muted">From: {{ $inq->from_location }}</div>
                                        @endif
                                    </td>
                                    <td class="font-bold">{{ $inq->members ?? 1 }}</td>
                                    <td class="text-xs text-muted" style="max-width:220px">{{ $inq->message ?? '—' }}</td>
                                    <td class="text-xs text-muted" style="white-space:nowrap">{{ $inq->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.inquiries.status', $inq->id) }}">
                                            @csrf
                                            <select name="status" onchange="this.form.submit()" class="adm-select" style="min-height:34px;padding:4px 10px;font-size:12px;width:auto">
                                                <option value="new" {{ $inq->status === 'new' ? 'selected' : '' }}>New</option>
                                                <option value="contacted" {{ $inq->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                                                <option value="completed" {{ $inq->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td style="text-align:right;white-space:nowrap">
                                        <div class="flex-row" style="justify-content:flex-end;gap:6px">
                                            <a href="https://wa.me/91{{ preg_replace('/[^0-9]/', '', $inq->contact_number) }}" target="_blank" class="btn btn-sm btn-whatsapp">WhatsApp</a>
                                            <form method="POST" action="{{ route('admin.inquiries.delete', $inq->id) }}" onsubmit="return confirm('Delete this inquiry?')">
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

                <div class="mt-4">{{ $inquiries->links() }}</div>
            @endif
        </div>
    </div>

@endsection
