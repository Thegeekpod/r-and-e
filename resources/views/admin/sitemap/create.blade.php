@extends('admin.layouts.master')

@section('title', 'Add Sitemap URL')
@section('page-title', 'Sitemap Manager')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div class="d-flex align-items-center gap-2">
        <i class="fa-solid fa-circle-plus fs-3" style="color: var(--primary-accent);"></i>
        <div>
            <h4 class="fw-bold m-0 text-dark">Add Sitemap URL</h4>
            <p class="text-muted small m-0">Add a new page or custom URL to your XML sitemap.</p>
        </div>
    </div>
    <a href="{{ route('admin.sitemap.index') }}" class="btn btn-outline-secondary px-3">
        <i class="fa-solid fa-arrow-left me-1"></i> Back
    </a>
</div>

<form action="{{ route('admin.sitemap.store') }}" method="POST">
    @csrf

    <div class="admin-card mb-4">
        <div class="admin-card-header">
            <h5><i class="fa-solid fa-sitemap me-2" style="color: var(--primary-accent);"></i> URL Configuration</h5>
        </div>
        <div class="admin-card-body p-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold" for="url">
                        URL Path or Full URL <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        id="url"
                        name="url"
                        class="form-control @error('url') is-invalid @enderror"
                        placeholder="e.g. /about or https://royinfinityedge.in/about"
                        value="{{ old('url') }}"
                        required
                    >
                    <div class="form-text text-muted mt-1">Relative paths (starting with <code>/</code>) automatically use your site's domain.</div>
                    @error('url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold" for="title">Label / Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="form-control @error('title') is-invalid @enderror"
                        placeholder="e.g. About Us Page"
                        value="{{ old('title') }}"
                    >
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold" for="type">Entry Type</label>
                    <select id="type" name="type" class="form-select @error('type') is-invalid @enderror">
                        <option value="custom" {{ old('type', 'custom') === 'custom' ? 'selected' : '' }}>Custom URL</option>
                        <option value="page" {{ old('type') === 'page' ? 'selected' : '' }}>Page</option>
                        <option value="blog" {{ old('type') === 'blog' ? 'selected' : '' }}>Blog Post</option>
                        <option value="blog_category" {{ old('type') === 'blog_category' ? 'selected' : '' }}>Blog Category</option>
                        <option value="job" {{ old('type') === 'job' ? 'selected' : '' }}>Job Opening</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold" for="changefreq">Change Frequency</label>
                    <select id="changefreq" name="changefreq" class="form-select @error('changefreq') is-invalid @enderror">
                        @foreach(\App\Models\SitemapEntry::CHANGE_FREQUENCIES as $val => $label)
                            <option value="{{ $val }}" {{ old('changefreq', 'weekly') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('changefreq')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold" for="priority">Priority (0.0 – 1.0)</label>
                    <select id="priority" name="priority" class="form-select @error('priority') is-invalid @enderror">
                        @foreach(\App\Models\SitemapEntry::PRIORITIES as $val => $label)
                            <option value="{{ $val }}" {{ old('priority', '0.8') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('priority')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold" for="lastmod">Last Modified Date &amp; Time</label>
                    <input
                        type="datetime-local"
                        id="lastmod"
                        name="lastmod"
                        class="form-control @error('lastmod') is-invalid @enderror"
                        value="{{ old('lastmod', now()->format('Y-m-d\TH:i')) }}"
                    >
                    @error('lastmod')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 d-flex align-items-end pb-2">
                    <div class="form-check form-switch fs-5">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label fs-6 fw-semibold text-dark ms-2" for="is_active">Include in <code>/sitemap.xml</code></label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between">
        <a href="{{ route('admin.sitemap.index') }}" class="btn btn-outline-secondary px-4 py-2">
            Cancel
        </a>
        <button type="submit" class="btn btn-primary-admin px-4 py-2">
            <i class="fa-solid fa-floppy-disk me-1"></i> Save URL
        </button>
    </div>
</form>
@endsection
