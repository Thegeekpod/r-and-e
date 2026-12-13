@extends('admin.layouts.master')

@section('title', 'Edit Question & Answer')
@section('page-title', 'Ask Question (Q&A) Manager')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div class="d-flex align-items-center gap-2">
        <i class="fa-solid fa-pen-to-square fs-3" style="color: var(--primary-accent);"></i>
        <div>
            <h4 class="fw-bold m-0 text-dark">Edit Question &amp; Answer</h4>
            <p class="text-muted small m-0">Update the question, answer, page visibility, or search keywords.</p>
        </div>
    </div>
    <a href="{{ route('admin.ask-questions.index') }}" class="btn btn-outline-secondary px-3">
        <i class="fa-solid fa-arrow-left me-1"></i> Back
    </a>
</div>

<form action="{{ route('admin.ask-questions.update', $askQuestion->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="admin-card mb-4">
        <div class="admin-card-header">
            <h5><i class="fa-solid fa-circle-question me-2" style="color: var(--primary-accent);"></i> Q&amp;A Details</h5>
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
                    value="{{ old('question', $askQuestion->question) }}"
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
                    required
                >{{ old('answer', $askQuestion->answer) }}</textarea>
                @error('answer')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label fw-bold" for="page_scope">Show On Page</label>
                    <select id="page_scope" name="page_scope" class="form-select @error('page_scope') is-invalid @enderror">
                        @foreach(\App\Models\AskQuestion::PAGE_SCOPES as $scopeKey => $scopeLabel)
                            <option value="{{ $scopeKey }}" {{ old('page_scope', $askQuestion->page_scope) === $scopeKey ? 'selected' : '' }}>{{ $scopeLabel }}</option>
                        @endforeach
                    </select>
                    <div class="form-text text-muted mt-1">"All Pages (Global)" displays across every page.</div>
                    @error('page_scope')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold" for="keywords">Search Keywords (Optional)</label>
                    <input
                        type="text"
                        id="keywords"
                        name="keywords"
                        class="form-control @error('keywords') is-invalid @enderror"
                        value="{{ old('keywords', $askQuestion->keywords) }}"
                    >
                    <div class="form-text text-muted mt-1">Comma-separated keywords to improve visitor search matching.</div>
                    @error('keywords')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-bold" for="order">Display Order</label>
                    <input
                        type="number"
                        id="order"
                        name="order"
                        min="0"
                        class="form-control @error('order') is-invalid @enderror"
                        value="{{ old('order', $askQuestion->order) }}"
                    >
                    @error('order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-2 d-flex align-items-end pb-2">
                    <div class="form-check form-switch fs-5">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $askQuestion->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fs-6 fw-semibold text-dark ms-2" for="is_active">Active</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between">
        <a href="{{ route('admin.ask-questions.index') }}" class="btn btn-outline-secondary px-4 py-2">
            Cancel
        </a>
        <button type="submit" class="btn btn-primary-admin px-4 py-2">
            <i class="fa-solid fa-floppy-disk me-1"></i> Update Changes
        </button>
    </div>
</form>
@endsection
