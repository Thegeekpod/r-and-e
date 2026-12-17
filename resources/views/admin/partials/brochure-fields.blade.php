@php
    $btnTextKey = "{$prefix}_brochure_btn_text";
    $fileKey = "{$prefix}_brochure_file";
    $removeKey = "remove_{$prefix}_brochure_file";
    $currentFile = $settings[$fileKey] ?? '';
@endphp

<div class="col-12 mt-3">
    <div class="p-3 rounded-3 border bg-light-subtle" style="background: #f8fafc; border-color: #dbe7e3 !important;">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="fw-bold text-dark">
                <i class="fa-solid fa-file-arrow-down text-success me-1"></i>
                Hero Brochure Download Button (Shown beside Learn More on {{ $label }} &amp; Home Page)
            </span>
        </div>
        <div class="row g-3 align-items-start">
            <div class="col-md-5">
                <label class="form-label" for="{{ $btnTextKey }}">Brochure Button Text</label>
                <input
                    type="text"
                    id="{{ $btnTextKey }}"
                    name="{{ $btnTextKey }}"
                    class="form-control"
                    value="{{ old($btnTextKey, $settings[$btnTextKey] ?? 'Download Brochure') }}"
                    placeholder="e.g. Download Brochure"
                >
                <div class="form-text">Customize the button label shown next to Learn More.</div>
            </div>
            <div class="col-md-7">
                <label class="form-label" for="{{ $fileKey }}">Upload Brochure File (PDF, DOC/DOCX, or Image, max 20 MB)</label>
                <input
                    type="file"
                    id="{{ $fileKey }}"
                    name="{{ $fileKey }}"
                    class="form-control @error($fileKey) is-invalid @enderror"
                    accept=".pdf,.doc,.docx,image/*"
                >
                @error($fileKey)
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if(!empty($currentFile))
                    <div class="mt-2 p-2 rounded border bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="small text-truncate" style="max-width: 72%;">
                            <i class="fa-solid fa-paperclip text-success me-1"></i>
                            <a href="{{ asset($currentFile) }}" target="_blank" rel="noopener" class="fw-semibold text-decoration-none">
                                {{ basename($currentFile) }}
                            </a>
                        </div>
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" id="{{ $removeKey }}" name="{{ $removeKey }}" value="1">
                            <label class="form-check-label small text-danger fw-semibold" for="{{ $removeKey }}">Remove file</label>
                        </div>
                    </div>
                @else
                    <div class="form-text text-muted">No brochure uploaded yet. Once uploaded, the button appears automatically next to Learn More.</div>
                @endif
            </div>
        </div>
    </div>
</div>
