@extends('admin.layouts.master')

@section('title', 'Add FAQ')
@section('page-title', 'FAQs (Before Footer)')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div class="d-flex align-items-center gap-2">
        <i class="fa-solid fa-circle-plus fs-3" style="color: var(--primary-accent);"></i>
        <div>
            <h4 class="fw-bold m-0 text-dark">Add New FAQ</h4>
            <p class="text-muted small m-0">Create an FAQ item to display before the footer on non-blog pages.</p>
        </div>
    </div>
    <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary px-3">
        <i class="fa-solid fa-arrow-left me-1"></i> Back
    </a>
</div>

<form action="{{ route('admin.faqs.store') }}" method="POST">
    @csrf

    <div class="admin-card mb-4">
        <div class="admin-card-header">
            <h5><i class="fa-solid fa-clipboard-question me-2" style="color: var(--primary-accent);"></i> FAQ Details</h5>
        </div>
        <div class="admin-card-body p-4">
            <div class="mb-4">
                <label class="form-label fw-bold" for="question">
                    Question <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    id="question"
                    name="question"
                    class="form-control @error('question') is-invalid @enderror"
                    placeholder="e.g. What services does Roy Infinity Edge Consulting provide?"
                    value="{{ old('question') }}"
                    required
                >
                @error('question')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold" for="answer">
                    Answer <span class="text-danger">*</span>
                </label>
                <textarea
                    id="answer"
                    name="answer"
                    rows="5"
                    class="form-control @error('answer') is-invalid @enderror"
                    placeholder="Enter a clear, helpful answer..."
                    required
                >{{ old('answer') }}</textarea>
                @error('answer')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-4">
                <div class="col-md-5">
                    <label class="form-label fw-bold" for="page_scope">Show On Page</label>
                    <select id="page_scope" name="page_scope" class="form-select @error('page_scope') is-invalid @enderror">
                        @foreach(\App\Models\Faq::PAGE_SCOPES as $scopeKey => $scopeLabel)
                            <option value="{{ $scopeKey }}" {{ old('page_scope', 'all') === $scopeKey ? 'selected' : '' }}>{{ $scopeLabel }}</option>
                        @endforeach
                    </select>
                    <div class="form-text text-muted mt-1">"All Pages (Global)" shows across all non-blog pages.</div>
                    @error('page_scope')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold" for="order">Display Order</label>
                    <input
                        type="number"
                        id="order"
                        name="order"
                        min="0"
                        class="form-control @error('order') is-invalid @enderror"
                        value="{{ old('order', $nextOrder) }}"
                    >
                    @error('order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3 d-flex align-items-end pb-2">
                    <div class="form-check form-switch fs-5">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label fs-6 fw-semibold text-dark ms-2" for="is_active">Active</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between">
        <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary px-4 py-2">
            Cancel
        </a>
        <button type="submit" class="btn btn-primary-admin px-4 py-2">
            <i class="fa-solid fa-floppy-disk me-1"></i> Save FAQ
        </button>
    </div>
</form>
@endsection
