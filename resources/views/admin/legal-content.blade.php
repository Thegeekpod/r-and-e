@extends('admin.layouts.master')

@section('title', 'Privacy Policy & Copyright Editor')
@section('page-title', 'Privacy Policy & Copyright')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<style>
    .ql-toolbar.ql-snow {
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
        border-color: #CBD5E1;
        background: #F8FAFC;
    }
    .ql-container.ql-snow {
        border-bottom-left-radius: 10px;
        border-bottom-right-radius: 10px;
        border-color: #CBD5E1;
        min-height: 360px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 15px;
    }
    .ql-editor {
        min-height: 360px;
        line-height: 1.7;
    }
</style>
@endpush

@section('content')
<form action="{{ route('admin.legal-content.update') }}" method="POST" id="legalContentForm">
    @csrf

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h4 class="fw-bold m-0 text-dark">Privacy Policy &amp; Copyright Pages</h4>
            <p class="text-muted small m-0">Add and edit content for the <code>/privacy-policy</code> and <code>/copyright</code> pages linked in the footer.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('privacy-policy') }}" target="_blank" class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Privacy Policy
            </a>
            <a href="{{ route('copyright') }}" target="_blank" class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Copyright
            </a>
            <button type="submit" class="btn btn-primary-admin px-4">
                <i class="fa-solid fa-floppy-disk me-2"></i> Save All Changes
            </button>
        </div>
    </div>

    <ul class="nav nav-tabs mb-4" id="legalTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="privacy-tab" data-bs-toggle="tab" data-bs-target="#privacy-pane" type="button" role="tab">
                <i class="fa-solid fa-user-shield me-1"></i> Privacy Policy
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="copyright-tab" data-bs-toggle="tab" data-bs-target="#copyright-pane" type="button" role="tab">
                <i class="fa-regular fa-copyright me-1"></i> Copyright
            </button>
        </li>
    </ul>

    <div class="tab-content">
        {{-- Privacy Policy Tab --}}
        <div class="tab-pane fade show active" id="privacy-pane" role="tabpanel">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5><i class="fa-solid fa-user-shield me-2" style="color: var(--primary-accent);"></i> Privacy Policy Content</h5>
                    <a href="{{ route('privacy-policy') }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="fa-solid fa-eye me-1"></i> Preview
                    </a>
                </div>
                <div class="admin-card-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <label class="form-label fw-bold" for="legal_privacy_title">Page Title <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                id="legal_privacy_title"
                                name="legal_privacy_title"
                                class="form-control @error('legal_privacy_title') is-invalid @enderror"
                                value="{{ old('legal_privacy_title', $settings['legal_privacy_title'] ?? $defaults['legal_privacy_title']) }}"
                                required
                            >
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold" for="legal_privacy_updated">Last Updated Label</label>
                            <input
                                type="text"
                                id="legal_privacy_updated"
                                name="legal_privacy_updated"
                                class="form-control"
                                placeholder="e.g. December 2026"
                                value="{{ old('legal_privacy_updated', $settings['legal_privacy_updated'] ?? $defaults['legal_privacy_updated']) }}"
                            >
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold" for="legal_privacy_subtitle">Hero Subtitle</label>
                            <textarea
                                id="legal_privacy_subtitle"
                                name="legal_privacy_subtitle"
                                rows="2"
                                class="form-control"
                            >{{ old('legal_privacy_subtitle', $settings['legal_privacy_subtitle'] ?? $defaults['legal_privacy_subtitle']) }}</textarea>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold">Page Body Content <span class="text-danger">*</span></label>
                        <div id="privacyQuillEditor">{!! old('legal_privacy_content', $settings['legal_privacy_content'] ?? $defaults['legal_privacy_content']) !!}</div>
                        <textarea name="legal_privacy_content" id="legal_privacy_content" class="d-none">{{ old('legal_privacy_content', $settings['legal_privacy_content'] ?? $defaults['legal_privacy_content']) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Copyright Tab --}}
        <div class="tab-pane fade" id="copyright-pane" role="tabpanel">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5><i class="fa-regular fa-copyright me-2" style="color: var(--primary-accent);"></i> Copyright Content</h5>
                    <a href="{{ route('copyright') }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="fa-solid fa-eye me-1"></i> Preview
                    </a>
                </div>
                <div class="admin-card-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <label class="form-label fw-bold" for="legal_copyright_title">Page Title <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                id="legal_copyright_title"
                                name="legal_copyright_title"
                                class="form-control @error('legal_copyright_title') is-invalid @enderror"
                                value="{{ old('legal_copyright_title', $settings['legal_copyright_title'] ?? $defaults['legal_copyright_title']) }}"
                                required
                            >
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold" for="legal_copyright_updated">Last Updated Label</label>
                            <input
                                type="text"
                                id="legal_copyright_updated"
                                name="legal_copyright_updated"
                                class="form-control"
                                placeholder="e.g. December 2026"
                                value="{{ old('legal_copyright_updated', $settings['legal_copyright_updated'] ?? $defaults['legal_copyright_updated']) }}"
                            >
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold" for="legal_copyright_subtitle">Hero Subtitle</label>
                            <textarea
                                id="legal_copyright_subtitle"
                                name="legal_copyright_subtitle"
                                rows="2"
                                class="form-control"
                            >{{ old('legal_copyright_subtitle', $settings['legal_copyright_subtitle'] ?? $defaults['legal_copyright_subtitle']) }}</textarea>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold">Page Body Content <span class="text-danger">*</span></label>
                        <div id="copyrightQuillEditor">{!! old('legal_copyright_content', $settings['legal_copyright_content'] ?? $defaults['legal_copyright_content']) !!}</div>
                        <textarea name="legal_copyright_content" id="legal_copyright_content" class="d-none">{{ old('legal_copyright_content', $settings['legal_copyright_content'] ?? $defaults['legal_copyright_content']) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-end mt-3 mb-5">
        <button type="submit" class="btn btn-primary-admin btn-lg px-5 shadow">
            <i class="fa-solid fa-floppy-disk me-2"></i> Save All Changes
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toolbarOptions = [
            [{ 'header': [2, 3, false] }],
            ['bold', 'italic', 'underline'],
            [{ 'list': 'ordered' }, { 'list': 'bullet' }],
            ['link'],
            ['clean']
        ];

        const privacyQuill = new Quill('#privacyQuillEditor', {
            theme: 'snow',
            modules: { toolbar: toolbarOptions }
        });

        const copyrightQuill = new Quill('#copyrightQuillEditor', {
            theme: 'snow',
            modules: { toolbar: toolbarOptions }
        });

        const form = document.getElementById('legalContentForm');
        if (form) {
            form.addEventListener('submit', function () {
                document.getElementById('legal_privacy_content').value = privacyQuill.getSemanticHTML();
                document.getElementById('legal_copyright_content').value = copyrightQuill.getSemanticHTML();
            });
        }
    });
</script>
@endpush
