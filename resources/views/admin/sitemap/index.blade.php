@extends('admin.layouts.master')

@section('title', 'Sitemap Management')
@section('page-title', 'Sitemap Manager')

@section('content')
@php
    $activeTab = request('tab') === 'xml' ? 'xml' : 'urls';
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h4 class="fw-bold m-0 text-dark">XML Sitemap Management</h4>
        <p class="text-muted small m-0">Manage, edit, and control every URL published in your <code>/sitemap.xml</code>.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('sitemap.xml') }}" target="_blank" class="btn btn-outline-secondary px-3">
            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View sitemap.xml
        </a>
        <form action="{{ route('admin.sitemap.sync') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-success px-3" title="Discover new pages, blog posts, and jobs without overwriting existing entries">
                <i class="fa-solid fa-arrows-rotate me-1"></i> Sync Site URLs
            </button>
        </form>
        <a href="{{ route('admin.sitemap.create') }}" class="btn btn-primary-admin px-4">
            <i class="fa-solid fa-plus me-1"></i> Add URL
        </a>
    </div>
</div>

{{-- Quick Stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="admin-card mb-0">
            <div class="admin-card-body p-3">
                <div class="text-muted small fw-semibold">Total URLs</div>
                <div class="fs-4 fw-bold text-dark">{{ $stats['total'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="admin-card mb-0">
            <div class="admin-card-body p-3">
                <div class="text-muted small fw-semibold">Included (Active)</div>
                <div class="fs-4 fw-bold text-success">{{ $stats['active'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="admin-card mb-0">
            <div class="admin-card-body p-3">
                <div class="text-muted small fw-semibold">Excluded</div>
                <div class="fs-4 fw-bold text-warning">{{ $stats['inactive'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="admin-card mb-0">
            <div class="admin-card-body p-3">
                <div class="text-muted small fw-semibold">Active Mode</div>
                <div class="mt-1">
                    @if($sitemapMode === 'custom')
                        <span class="badge bg-info text-dark px-2 py-1"><i class="fa-solid fa-code me-1"></i> Custom Raw XML</span>
                    @else
                        <span class="badge bg-success px-2 py-1"><i class="fa-solid fa-bolt me-1"></i> Dynamic URL List</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Navigation Tabs --}}
<ul class="nav nav-tabs mb-4" id="sitemapTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $activeTab === 'urls' ? 'active' : '' }}" id="urls-tab" data-bs-toggle="tab" data-bs-target="#urls-pane" type="button" role="tab">
            <i class="fa-solid fa-list-ul me-1"></i> Sitemap URLs ({{ $stats['total'] }})
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $activeTab === 'xml' ? 'active' : '' }}" id="xml-tab" data-bs-toggle="tab" data-bs-target="#xml-pane" type="button" role="tab">
            <i class="fa-solid fa-code me-1"></i> Edit Raw XML &amp; Preview
        </button>
    </li>
</ul>

<div class="tab-content" id="sitemapTabsContent">
    {{-- TAB 1: URL Entries Manager --}}
    <div class="tab-pane fade {{ $activeTab === 'urls' ? 'show active' : '' }}" id="urls-pane" role="tabpanel">
        {{-- Search & Filter --}}
        <div class="admin-card mb-4">
            <div class="admin-card-body p-3">
                <form method="GET" action="{{ route('admin.sitemap.index') }}" class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0" placeholder="Search by URL or Title..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="type" class="form-select">
                            <option value="">All Types</option>
                            <option value="page" {{ request('type') === 'page' ? 'selected' : '' }}>Page</option>
                            <option value="blog" {{ request('type') === 'blog' ? 'selected' : '' }}>Blog Post</option>
                            <option value="blog_category" {{ request('type') === 'blog_category' ? 'selected' : '' }}>Blog Category</option>
                            <option value="job" {{ request('type') === 'job' ? 'selected' : '' }}>Job Opening</option>
                            <option value="custom" {{ request('type') === 'custom' ? 'selected' : '' }}>Custom</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary-admin flex-grow-1">Filter</button>
                        @if(request('search') || request('type'))
                            <a href="{{ route('admin.sitemap.index') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- Entries Table --}}
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fa-solid fa-sitemap me-2" style="color: var(--primary-accent);"></i> Configured Sitemap URLs ({{ $entries->total() }})</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>URL &amp; Title</th>
                            <th>Type</th>
                            <th class="text-center">Priority</th>
                            <th class="text-center">Change Freq</th>
                            <th>Last Modified</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($entries as $entry)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-dark-subtle text-dark border px-2 py-1 font-monospace">
                                            {{ $entry->url }}
                                        </span>
                                        <a href="{{ $entry->full_url }}" target="_blank" class="text-muted small text-decoration-none" title="Visit URL">
                                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        </a>
                                    </div>
                                    @if($entry->title)
                                        <div class="small text-muted mt-1">{{ $entry->title }}</div>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $typeBadge = match($entry->type) {
                                            'page'          => 'bg-primary-subtle text-primary border-primary-subtle',
                                            'blog'          => 'bg-info-subtle text-info border-info-subtle',
                                            'blog_category' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                            'job'           => 'bg-success-subtle text-success border-success-subtle',
                                            default         => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                                        };
                                    @endphp
                                    <span class="badge border {{ $typeBadge }} text-uppercase" style="font-size: 0.7rem;">
                                        {{ str_replace('_', ' ', $entry->type) }}
                                    </span>
                                </td>
                                <td class="text-center fw-bold text-dark">
                                    {{ number_format((float) $entry->priority, 1) }}
                                </td>
                                <td class="text-center text-capitalize small text-muted">
                                    {{ $entry->changefreq }}
                                </td>
                                <td class="small text-muted">
                                    {{ ($entry->lastmod ?? $entry->updated_at)?->format('d M Y, h:i A') ?? '—' }}
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('admin.sitemap.toggle', $entry->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $entry->is_active ? 'btn-success' : 'btn-outline-secondary' }} rounded-pill px-3" title="Click to toggle inclusion in sitemap.xml">
                                            @if($entry->is_active)
                                                <i class="fa-solid fa-check me-1"></i> Included
                                            @else
                                                <i class="fa-solid fa-eye-slash me-1"></i> Excluded
                                            @endif
                                        </button>
                                    </form>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.sitemap.edit', $entry->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Entry">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('admin.sitemap.destroy', $entry->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove \'{{ $entry->url }}\' from sitemap?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Entry">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-sitemap fs-2 mb-3 text-secondary d-block"></i>
                                    <h6 class="fw-bold">No sitemap entries found</h6>
                                    <p class="small text-muted mb-3">Click "Sync Site URLs" to populate pages automatically or add a custom URL.</p>
                                    <a href="{{ route('admin.sitemap.create') }}" class="btn btn-sm btn-primary-admin">
                                        <i class="fa-solid fa-plus me-1"></i> Add URL
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($entries->hasPages())
                <div class="card-footer bg-white border-top p-3">
                    {{ $entries->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- TAB 2: Raw XML Editor & Preview --}}
    <div class="tab-pane fade {{ $activeTab === 'xml' ? 'show active' : '' }}" id="xml-pane" role="tabpanel">
        <form action="{{ route('admin.sitemap.updateXml') }}" method="POST">
            @csrf
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5><i class="fa-solid fa-file-code me-2" style="color: var(--primary-accent);"></i> Sitemap XML Mode &amp; Direct Editor</h5>
                    <a href="{{ route('sitemap.xml') }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Open Live /sitemap.xml
                    </a>
                </div>
                <div class="admin-card-body">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Sitemap Generation Mode</label>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="border rounded-3 p-3 d-flex align-items-start gap-2 cursor-pointer {{ $sitemapMode !== 'custom' ? 'border-success bg-success-subtle' : '' }}" style="cursor: pointer;">
                                    <input type="radio" name="sitemap_mode" value="auto" class="form-check-input mt-1" {{ $sitemapMode !== 'custom' ? 'checked' : '' }} onchange="toggleXmlEditor(false)">
                                    <div>
                                        <div class="fw-bold text-dark">Dynamic URL List (Recommended)</div>
                                        <div class="small text-muted">Automatically builds <code>/sitemap.xml</code> from all active entries in the Sitemap URLs tab.</div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="border rounded-3 p-3 d-flex align-items-start gap-2 cursor-pointer {{ $sitemapMode === 'custom' ? 'border-info bg-info-subtle' : '' }}" style="cursor: pointer;">
                                    <input type="radio" name="sitemap_mode" value="custom" class="form-check-input mt-1" {{ $sitemapMode === 'custom' ? 'checked' : '' }} onchange="toggleXmlEditor(true)">
                                    <div>
                                        <div class="fw-bold text-dark">Custom Raw XML</div>
                                        <div class="small text-muted">Manually edit the exact XML served at <code>/sitemap.xml</code>.</div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="sitemap_custom_xml" class="form-label fw-bold m-0">
                                Sitemap XML Content
                            </label>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="loadGeneratedXml()">
                                <i class="fa-solid fa-rotate-left me-1"></i> Load Current Dynamic XML
                            </button>
                        </div>
                        <textarea
                            name="sitemap_custom_xml"
                            id="sitemap_custom_xml"
                            rows="18"
                            class="form-control font-monospace small"
                            {{ $sitemapMode !== 'custom' ? 'readonly' : '' }}
                        >{{ old('sitemap_custom_xml', $sitemapMode === 'custom' ? $customXml : $generatedXml) }}</textarea>
                        <div class="form-text text-muted mt-1" id="xmlModeHint">
                            @if($sitemapMode === 'custom')
                                Custom Raw XML mode is active. Edits saved here are served directly at <code>/sitemap.xml</code>.
                            @else
                                Dynamic mode is active (preview shown above). Select "Custom Raw XML" above to edit raw XML directly.
                            @endif
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary-admin px-4">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Save Sitemap XML Settings
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const generatedSitemapXml = @json($generatedXml);

    function toggleXmlEditor(isCustom) {
        const textarea = document.getElementById('sitemap_custom_xml');
        const hint = document.getElementById('xmlModeHint');
        if (!textarea) return;

        if (isCustom) {
            textarea.removeAttribute('readonly');
            if (hint) {
                hint.innerHTML = 'Custom Raw XML mode selected. Edit the XML above and click <strong>Save Sitemap XML Settings</strong>.';
            }
        } else {
            textarea.setAttribute('readonly', 'readonly');
            if (hint) {
                hint.innerHTML = 'Dynamic mode selected. Click <strong>Save Sitemap XML Settings</strong> to generate <code>/sitemap.xml</code> from your URL list.';
            }
        }
    }

    function loadGeneratedXml() {
        const textarea = document.getElementById('sitemap_custom_xml');
        if (textarea) {
            textarea.value = generatedSitemapXml;
        }
    }
</script>
@endpush
