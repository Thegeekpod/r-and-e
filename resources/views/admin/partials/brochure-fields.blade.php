@php
    $btnTextKey = "{$prefix}_brochure_btn_text";
    $fileKey = "{$prefix}_brochure_file";
    $uploadedPathKey = "{$prefix}_brochure_uploaded_path";
    $removeKey = "remove_{$prefix}_brochure_file";
    $currentFile = $settings[$fileKey] ?? '';
    $folder = match ($prefix) {
        'finance_hero'   => 'finance',
        'edu_hero'       => 'education',
        'placement_hero' => 'placement',
        default          => 'finance',
    };
@endphp

<div class="col-12 mt-3">
    <div
        class="p-3 rounded-3 border bg-light-subtle js-brochure-uploader"
        data-folder="{{ $folder }}"
        data-chunk-url="{{ route('admin.brochures.chunk') }}"
        data-csrf="{{ csrf_token() }}"
        style="background: #f8fafc; border-color: #dbe7e3 !important;"
    >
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
                <label class="form-label" for="{{ $fileKey }}">Upload Brochure File (PDF, DOC/DOCX, or Image, max 25 MB)</label>
                <input
                    type="file"
                    id="{{ $fileKey }}"
                    name="{{ $fileKey }}"
                    class="form-control js-brochure-file-input @error($fileKey) is-invalid @enderror"
                    accept=".pdf,.doc,.docx,image/*"
                >
                <input
                    type="hidden"
                    name="{{ $uploadedPathKey }}"
                    class="js-brochure-uploaded-path"
                    value="{{ old($uploadedPathKey, '') }}"
                >
                @error($fileKey)
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <div class="mt-2 d-none js-brochure-progress-wrap">
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success progress-bar-striped progress-bar-animated js-brochure-progress-bar" role="progressbar" style="width: 0%;"></div>
                    </div>
                    <div class="small mt-1 fw-semibold js-brochure-status"></div>
                </div>

                @if(!empty($currentFile))
                    <div class="mt-2 p-2 rounded border bg-white d-flex flex-wrap align-items-center justify-content-between gap-2 js-brochure-current-box">
                        <div class="small text-truncate" style="max-width: 72%;">
                            <i class="fa-solid fa-paperclip text-success me-1"></i>
                            <a href="{{ asset($currentFile) }}" target="_blank" rel="noopener" class="fw-semibold text-decoration-none js-brochure-current-link">
                                {{ basename($currentFile) }}
                            </a>
                        </div>
                        <div class="form-check mb-0">
                            <input class="form-check-input js-brochure-remove-chk" type="checkbox" id="{{ $removeKey }}" name="{{ $removeKey }}" value="1">
                            <label class="form-check-label small text-danger fw-semibold" for="{{ $removeKey }}">Remove file</label>
                        </div>
                    </div>
                @else
                    <div class="form-text text-muted js-brochure-empty-note">No brochure uploaded yet. Once uploaded, the button appears automatically next to Learn More.</div>
                @endif
            </div>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const CHUNK_SIZE = 400 * 1024; // 400 KB per chunk so requests stay under 1 MB nginx limits
    const MAX_BYTES = 25 * 1024 * 1024;
    const ALLOWED_EXT = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'webp'];

    document.querySelectorAll('.js-brochure-uploader').forEach(function (box) {
        const fileInput = box.querySelector('.js-brochure-file-input');
        const hiddenPath = box.querySelector('.js-brochure-uploaded-path');
        const progressWrap = box.querySelector('.js-brochure-progress-wrap');
        const progressBar = box.querySelector('.js-brochure-progress-bar');
        const statusEl = box.querySelector('.js-brochure-status');
        const removeChk = box.querySelector('.js-brochure-remove-chk');
        const emptyNote = box.querySelector('.js-brochure-empty-note');
        const form = box.closest('form');

        if (!fileInput || !hiddenPath) return;

        function setFormBusy(isBusy) {
            if (!form) return;
            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (btn) {
                if (isBusy) {
                    if (!btn.dataset.origHtml) btn.dataset.origHtml = btn.innerHTML;
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Uploading Brochure...';
                } else {
                    btn.disabled = false;
                    if (btn.dataset.origHtml) {
                        btn.innerHTML = btn.dataset.origHtml;
                    }
                }
            });
        }

        function showStatus(percent, text, isError, isDone) {
            if (!progressWrap || !progressBar || !statusEl) return;
            progressWrap.classList.remove('d-none');
            progressBar.style.width = percent + '%';
            progressBar.classList.toggle('bg-danger', !!isError);
            progressBar.classList.toggle('bg-success', !isError);
            progressBar.classList.toggle('progress-bar-animated', !isError && !isDone);
            progressBar.classList.toggle('progress-bar-striped', !isError && !isDone);
            statusEl.className = 'small mt-1 fw-semibold js-brochure-status ' + (isError ? 'text-danger' : 'text-success');
            statusEl.innerHTML = text;
        }

        fileInput.addEventListener('change', async function () {
            const file = fileInput.files && fileInput.files[0];
            if (!file) return;

            const ext = (file.name.split('.').pop() || '').toLowerCase();
            if (!ALLOWED_EXT.includes(ext)) {
                showStatus(100, 'Invalid file type. Allowed: PDF, DOC, DOCX, JPG, PNG, WEBP.', true, true);
                fileInput.value = '';
                hiddenPath.value = '';
                return;
            }

            if (file.size > MAX_BYTES) {
                showStatus(100, 'File exceeds 25 MB limit.', true, true);
                fileInput.value = '';
                hiddenPath.value = '';
                return;
            }

            const folder = box.dataset.folder || 'finance';
            const chunkUrl = box.dataset.chunkUrl;
            const csrf = box.dataset.csrf;
            const uploadId = 'br_' + Date.now() + '_' + Math.random().toString(36).slice(2, 10);
            const totalChunks = Math.max(1, Math.ceil(file.size / CHUNK_SIZE));

            setFormBusy(true);
            hiddenPath.value = '';
            if (removeChk) removeChk.checked = false;

            try {
                let finalResult = null;
                for (let idx = 0; idx < totalChunks; idx++) {
                    const start = idx * CHUNK_SIZE;
                    const end = Math.min(file.size, start + CHUNK_SIZE);
                    const blob = file.slice(start, end);

                    const pct = Math.round(((idx + 0.5) / totalChunks) * 100);
                    showStatus(pct, 'Uploading ' + file.name + ' (' + pct + '%)...', false, false);

                    const fd = new FormData();
                    fd.append('chunk', blob, 'chunk.part');
                    fd.append('upload_id', uploadId);
                    fd.append('chunk_index', String(idx));
                    fd.append('total_chunks', String(totalChunks));
                    fd.append('original_name', file.name);
                    fd.append('folder', folder);

                    const res = await fetch(chunkUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json',
                        },
                        credentials: 'same-origin',
                        body: fd,
                    });

                    const json = await res.json().catch(function () { return {}; });
                    if (!res.ok) {
                        throw new Error(json.message || ('Upload failed with status ' + res.status));
                    }
                    if (json.completed) {
                        finalResult = json;
                    }
                }

                if (!finalResult || !finalResult.path) {
                    throw new Error('Server did not finish assembling the brochure file.');
                }

                hiddenPath.value = finalResult.path;
                fileInput.value = ''; // Prevent re-sending large file on final form Save
                if (emptyNote) emptyNote.classList.add('d-none');

                showStatus(100, '', false, true);
                if (statusEl) {
                    statusEl.textContent = '';
                    const icon = document.createElement('i');
                    icon.className = 'fa-solid fa-circle-check me-1';
                    const prefixTxt = document.createTextNode('Ready: ');
                    const link = document.createElement('a');
                    link.href = finalResult.url;
                    link.target = '_blank';
                    link.rel = 'noopener';
                    link.textContent = file.name;
                    const suffixTxt = document.createTextNode(' — click Save Changes to apply.');
                    statusEl.appendChild(icon);
                    statusEl.appendChild(prefixTxt);
                    statusEl.appendChild(link);
                    statusEl.appendChild(suffixTxt);
                }
            } catch (err) {
                hiddenPath.value = '';
                showStatus(100, '', true, true);
                if (statusEl) {
                    statusEl.textContent = err.message || 'Upload failed.';
                }
            } finally {
                setFormBusy(false);
            }
        });
    });
});
</script>
@endpush
@endonce
