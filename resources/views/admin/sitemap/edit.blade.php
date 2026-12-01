@extends('admin.layouts.master')

@section('title', 'Edit Sitemap URL')
@section('page-title', 'Sitemap Manager')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div class="d-flex align-items-center gap-2">
        <i class="fa-solid fa-pen-to-square fs-3" style="color: var(--primary-accent);"></i>
        <div>
            <h4 class="fw-bold m-0 text-dark">Edit Sitemap URL</h4>
            <p class="text-muted small m-0">Update URL path, priority, change frequency, or visibility in <code>/sitemap.xml</code>.</p>
        </div>
    </div>
    <a href="{{ route('admin.sitemap.index') }}" class="btn btn-outline-secondary px-3">
        <i class="fa-solid fa-arrow-left me-1"></i> Back
    </a>
</div>

<form action="{{ route('admin.sitemap.update', $sitemap->id) }}" method="POST">
    @csrf
    @method('PUT')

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
                        placeholder="e.g. /about"
                        value="{{ old('url', $sitemap->url) }}"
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
                        value="{{ old('title', $sitemap->title) }}"
                    >
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold" for="type">Entry Type</label>
                    <select id="type" name="type" class="form-select @error('type') is-invalid @enderror">
                        <option value="custom" {{ old('type', $sitemap->type) === 'custom' ? 'selected' : '' }}>Custom URL</option>
                        <option value="page" {{ old('type', $sitemap->type) === 'page' ? 'selected' : '' }}>Page</option>
                        <option value="blog" {{ old('type', $sitemap->type) === 'blog' ? 'selected' : '' }}>Blog Post</option>
                        <option value="blog_category" {{ old('type', $sitemap->type) === 'blog_category' ? 'selected' : '' }}>Blog Category</option>
                        <option value="job" {{ old('type', $sitemap->type) === 'job' ? 'selected' : '' }}>Job Opening</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold" for="changefreq">Change Frequency</label>
                    <select id="changefreq" name="changefreq" class="form-select @error('changefreq') is-invalid @enderror">
                        @foreach(\App\Models\SitemapEntry::CHANGE_FREQUENCIES as $val => $label)
                            <option value="{{ $val }}" {{ old('changefreq', $sitemap->changefreq) === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('changefreq')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold" for="priority">Priority (0.0 – 1.0)</label>
                    @php $currentPriority = number_format((float) old('priority', $sitemap->priority), 1, '.', ''); @endphp
                    <select id="priority" name="priority" class="form-select @error('priority') is-invalid @enderror">
                        @foreach(\App\Models\SitemapEntry::PRIORITIES as $val => $label)
                            <option value="{{ $val }}" {{ $currentPriority === $val ? 'selected' : '' }}>{{ $label }}</option>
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
                        value="{{ old('lastmod', ($sitemap->lastmod ?? $sitemap->updated_at)?->format('Y-m-d\TH:i')) }}"
                    >
                    @error('lastmod')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 d-flex align-items-end pb-2">
                    <div class="form-check form-switch fs-5">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $sitemap->is_active) ? 'checked' : '' }}>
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
            <i class="fa-solid fa-floppy-disk me-1"></i> Update Changes
        </button>
    </div>
</form>
@endsection
