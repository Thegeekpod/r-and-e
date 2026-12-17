@php
    $brochurePath = trim((string) ($settings[$fileKey] ?? ''));
    $brochureUrl = $brochurePath !== ''
        ? (\Illuminate\Support\Str::startsWith($brochurePath, ['http://', 'https://']) ? $brochurePath : asset($brochurePath))
        : null;
    $brochureLabel = trim((string) ($settings[$textKey] ?? '')) ?: 'Download Brochure';
@endphp

@if($brochureUrl)
    <a href="{{ $brochureUrl }}" download target="_blank" rel="noopener" class="btn-download-brochure">
        <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i>
        <span>{{ $brochureLabel }}</span>
    </a>
@endif
