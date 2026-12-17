@extends('admin.layouts.master')

@section('title', 'FAQs Management')
@section('page-title', 'FAQs (Before Footer)')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h4 class="fw-bold m-0 text-dark">Frequently Asked Questions (FAQs)</h4>
        <p class="text-muted small m-0">Manage FAQs displayed right before the footer across all pages (automatically excluded on blog pages).</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.faqs.bulk-edit', request('page_scope') ? ['page_scope' => request('page_scope')] : []) }}" class="btn btn-outline-primary px-3">
            <i class="fa-solid fa-layer-group me-1"></i> Bulk Edit Multiple
        </a>
        <a href="{{ route('admin.faqs.create', request('page_scope') ? ['page_scope' => request('page_scope')] : []) }}" class="btn btn-primary-admin px-4">
            <i class="fa-solid fa-plus me-1"></i> Add FAQ(s)
        </a>
    </div>
</div>

{{-- Stats Row --}}
<div class="row g-3 mb-4">
    <div class="col-md-4 col-12">
        <div class="admin-card mb-0">
            <div class="admin-card-body p-3">
                <div class="text-muted small fw-semibold">Total FAQs</div>
                <div class="fs-4 fw-bold text-dark">{{ $stats['total'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="admin-card mb-0">
            <div class="admin-card-body p-3">
                <div class="text-muted small fw-semibold">Active (Visible)</div>
                <div class="fs-4 fw-bold text-success">{{ $stats['active'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="admin-card mb-0">
            <div class="admin-card-body p-3">
                <div class="text-muted small fw-semibold">Hidden</div>
                <div class="fs-4 fw-bold text-warning">{{ $stats['inactive'] }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Section Heading Settings --}}
<div class="admin-card mb-4">
    <div class="admin-card-header">
        <h5><i class="fa-solid fa-heading me-2" style="color: var(--primary-accent);"></i> FAQ Section Heading &amp; Subtitle</h5>
    </div>
    <div class="admin-card-body p-4">
        <form action="{{ route('admin.faqs.settings') }}" method="POST" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-3">
                <label class="form-label fw-bold" for="faq_section_badge">Badge Label</label>
                <input type="text" id="faq_section_badge" name="faq_section_badge" class="form-control" value="{{ old('faq_section_badge', $sectionSettings['faq_section_badge']) }}" placeholder="e.g. FAQs">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold" for="faq_section_title">Section Title <span class="text-danger">*</span></label>
                <input type="text" id="faq_section_title" name="faq_section_title" class="form-control" value="{{ old('faq_section_title', $sectionSettings['faq_section_title']) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold" for="faq_section_subtitle">Subtitle</label>
                <input type="text" id="faq_section_subtitle" name="faq_section_subtitle" class="form-control" value="{{ old('faq_section_subtitle', $sectionSettings['faq_section_subtitle']) }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary-admin w-100">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Save
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Search & Filter --}}
<div class="admin-card mb-4">
    <div class="admin-card-body p-3">
        <form method="GET" action="{{ route('admin.faqs.index') }}" class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search FAQ question or answer..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="page_scope" class="form-select">
                    <option value="">All Page Scopes</option>
                    @foreach(\App\Models\Faq::PAGE_SCOPES as $scopeKey => $scopeLabel)
                        <option value="{{ $scopeKey }}" {{ request('page_scope') === $scopeKey ? 'selected' : '' }}>{{ $scopeLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary-admin flex-grow-1">Filter</button>
                @if(request('search') || request('page_scope'))
                    <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- FAQ List Table --}}
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fa-solid fa-clipboard-question me-2" style="color: var(--primary-accent);"></i> Configured FAQs ({{ $faqs->total() }})</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 7%;" class="text-center">Order</th>
                    <th style="width: 28%;">Question</th>
                    <th style="width: 35%;">Answer</th>
                    <th style="width: 12%;">Page Scope</th>
                    <th style="width: 8%;" class="text-center">Status</th>
                    <th style="width: 10%;" class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($faqs as $faq)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $faq->order }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $faq->question }}</div>
                        </td>
                        <td>
                            <span class="text-muted small">{{ Str::limit($faq->answer, 140) }}</span>
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1">
                                {{ \App\Models\Faq::PAGE_SCOPES[$faq->page_scope] ?? $faq->page_scope }}
                            </span>
                        </td>
                        <td class="text-center">
                            <form action="{{ route('admin.faqs.toggle', $faq->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $faq->is_active ? 'btn-success' : 'btn-outline-secondary' }} rounded-pill px-3" title="Click to toggle visibility">
                                    {{ $faq->is_active ? 'Active' : 'Hidden' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('admin.faqs.edit', $faq->id) }}" class="btn btn-sm btn-outline-primary" title="Edit FAQ">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.faqs.destroy', $faq->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this FAQ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete FAQ">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-clipboard-question fs-2 mb-3 text-secondary d-block"></i>
                            <h6 class="fw-bold">No FAQs found</h6>
                            <p class="small text-muted mb-3">Add your first FAQ to display it before the footer across pages.</p>
                            <a href="{{ route('admin.faqs.create') }}" class="btn btn-sm btn-primary-admin">
                                <i class="fa-solid fa-plus me-1"></i> Add New FAQ
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($faqs->hasPages())
        <div class="card-footer bg-white border-top p-3">
            {{ $faqs->links() }}
        </div>
    @endif
</div>
@endsection
