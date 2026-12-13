@extends('admin.layouts.master')

@section('title', 'Questions & Answers Manager')
@section('page-title', 'Ask Question (Q&A) Manager')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h4 class="fw-bold m-0 text-dark">Questions &amp; Answers (Ask Question Widget)</h4>
        <p class="text-muted small m-0">Upload and manage questions &amp; answers shown across all "Ask Question" sections on the website.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <button type="button" class="btn btn-outline-success px-3" data-bs-toggle="modal" data-bs-target="#csvImportModal">
            <i class="fa-solid fa-file-csv me-1"></i> Bulk Upload CSV
        </button>
        <a href="{{ route('admin.ask-questions.create') }}" class="btn btn-primary-admin px-4">
            <i class="fa-solid fa-plus me-1"></i> Add Question &amp; Answer
        </a>
    </div>
</div>

{{-- Stats Row --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="admin-card mb-0">
            <div class="admin-card-body p-3">
                <div class="text-muted small fw-semibold">Total Q&amp;As</div>
                <div class="fs-4 fw-bold text-dark">{{ $stats['total'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="admin-card mb-0">
            <div class="admin-card-body p-3">
                <div class="text-muted small fw-semibold">Active</div>
                <div class="fs-4 fw-bold text-success">{{ $stats['active'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="admin-card mb-0">
            <div class="admin-card-body p-3">
                <div class="text-muted small fw-semibold">Hidden / Inactive</div>
                <div class="fs-4 fw-bold text-warning">{{ $stats['inactive'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="admin-card mb-0">
            <div class="admin-card-body p-3">
                <div class="text-muted small fw-semibold">Total Answer Views</div>
                <div class="fs-4 fw-bold text-primary">{{ number_format($stats['views']) }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Search & Filter --}}
<div class="admin-card mb-4">
    <div class="admin-card-body p-3">
        <form method="GET" action="{{ route('admin.ask-questions.index') }}" class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by question, answer, or keyword..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="page_scope" class="form-select">
                    <option value="">All Page Scopes</option>
                    @foreach(\App\Models\AskQuestion::PAGE_SCOPES as $scopeKey => $scopeLabel)
                        <option value="{{ $scopeKey }}" {{ request('page_scope') === $scopeKey ? 'selected' : '' }}>{{ $scopeLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary-admin flex-grow-1">Filter</button>
                @if(request('search') || request('page_scope'))
                    <a href="{{ route('admin.ask-questions.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Q&A Table --}}
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fa-solid fa-circle-question me-2" style="color: var(--primary-accent);"></i> Configured Questions &amp; Answers ({{ $questions->total() }})</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 6%;" class="text-center">Order</th>
                    <th style="width: 28%;">Question</th>
                    <th style="width: 32%;">Answer</th>
                    <th style="width: 12%;">Page Scope</th>
                    <th style="width: 7%;" class="text-center">Views</th>
                    <th style="width: 7%;" class="text-center">Status</th>
                    <th style="width: 8%;" class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($questions as $item)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $item->order }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $item->question }}</div>
                            @if($item->keywords)
                                <div class="small text-muted mt-1">
                                    <i class="fa-solid fa-tags me-1 text-secondary"></i>{{ Str::limit($item->keywords, 60) }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="text-muted small">{{ Str::limit($item->answer, 120) }}</span>
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1">
                                {{ \App\Models\AskQuestion::PAGE_SCOPES[$item->page_scope] ?? $item->page_scope }}
                            </span>
                        </td>
                        <td class="text-center small fw-semibold text-muted">{{ number_format($item->views_count) }}</td>
                        <td class="text-center">
                            <form action="{{ route('admin.ask-questions.toggle', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $item->is_active ? 'btn-success' : 'btn-outline-secondary' }} rounded-pill px-3" title="Click to toggle status">
                                    {{ $item->is_active ? 'Active' : 'Hidden' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('admin.ask-questions.edit', $item->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Q&A">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.ask-questions.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this question and answer?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Q&A">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-circle-question fs-2 mb-3 text-secondary d-block"></i>
                            <h6 class="fw-bold">No questions found</h6>
                            <p class="small text-muted mb-3">Add a question &amp; answer manually or upload a CSV file.</p>
                            <a href="{{ route('admin.ask-questions.create') }}" class="btn btn-sm btn-primary-admin">
                                <i class="fa-solid fa-plus me-1"></i> Add Question &amp; Answer
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($questions->hasPages())
        <div class="card-footer bg-white border-top p-3">
            {{ $questions->links() }}
        </div>
    @endif
</div>

{{-- Bulk CSV Upload Modal --}}
<div class="modal fade" id="csvImportModal" tabindex="-1" aria-labelledby="csvImportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route('admin.ask-questions.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="csvImportModalLabel">
                        <i class="fa-solid fa-file-csv text-success me-2"></i> Bulk Upload Questions &amp; Answers (CSV)
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="small text-muted mb-3">
                        Upload a <code>.csv</code> file with columns: <code>question</code>, <code>answer</code>, and optional <code>page_scope</code>, <code>keywords</code>, <code>order</code>, <code>is_active</code>. Matching existing questions will be updated automatically.
                    </p>
                    <div class="mb-3">
                        <a href="{{ route('admin.ask-questions.template') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fa-solid fa-download me-1"></i> Download Sample CSV Template
                        </a>
                    </div>
                    <div class="mb-2">
                        <label for="csv_file" class="form-label fw-bold">Select CSV File <span class="text-danger">*</span></label>
                        <input type="file" name="csv_file" id="csv_file" class="form-control" accept=".csv,.txt" required>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-admin">
                        <i class="fa-solid fa-upload me-1"></i> Upload &amp; Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
