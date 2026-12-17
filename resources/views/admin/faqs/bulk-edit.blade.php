@extends('admin.layouts.master')

@section('title', 'Bulk Edit FAQs')
@section('page-title', 'FAQs (Before Footer)')

@section('content')
@php
    $oldNewRows = old('new_faqs', []);
    if (!is_array($oldNewRows)) {
        $oldNewRows = [];
    }
    $oldNewRows = array_values($oldNewRows);
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div class="d-flex align-items-center gap-2">
        <i class="fa-solid fa-layer-group fs-3" style="color: var(--primary-accent);"></i>
        <div>
            <h4 class="fw-bold m-0 text-dark">Bulk Edit &amp; Update Multiple FAQs</h4>
            <p class="text-muted small m-0">Edit existing FAQs, change page visibility/order, or click "Add More FAQ" to add new ones at the same time.</p>
        </div>
    </div>
    <a href="{{ route('admin.faqs.index', $selectedScope ? ['page_scope' => $selectedScope] : []) }}" class="btn btn-outline-secondary px-3">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to List
    </a>
</div>

{{-- Filter Scope Bar --}}
<div class="admin-card mb-4">
    <div class="admin-card-body p-3">
        <form method="GET" action="{{ route('admin.faqs.bulk-edit') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <label class="form-label small fw-bold text-muted mb-1" for="filter_page_scope">Filter Existing FAQs by Page Scope</label>
                <select id="filter_page_scope" name="page_scope" class="form-select" onchange="this.form.submit()">
                    <option value="">All Page Scopes ({{ $faqs->count() }} shown)</option>
                    @foreach(\App\Models\Faq::PAGE_SCOPES as $scopeKey => $scopeLabel)
                        <option value="{{ $scopeKey }}" {{ $selectedScope === $scopeKey ? 'selected' : '' }}>{{ $scopeLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-7 d-flex flex-wrap align-items-end justify-content-md-end gap-2 pt-md-4">
                @if($selectedScope)
                    <a href="{{ route('admin.faqs.bulk-edit') }}" class="btn btn-outline-secondary">Show All Scopes</a>
                @endif
                <button type="button" class="btn btn-outline-success fw-semibold js-add-new-bulk-faq">
                    <i class="fa-solid fa-plus me-1"></i> Add More FAQ
                </button>
            </div>
        </form>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Please fix the validation errors below:</div>
        <ul class="mb-0 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.faqs.bulk-update') }}" method="POST" id="bulkFaqForm">
    @csrf
    <input type="hidden" name="filter_scope" value="{{ $selectedScope }}">

    <div id="existingFaqsContainer">
        @forelse($faqs as $idx => $faq)
            @php
                $oldItem = old("items.{$idx}", []);
                $isActive = array_key_exists('id', $oldItem) ? !empty($oldItem['is_active']) : $faq->is_active;
                $isDeleted = !empty($oldItem['_delete']);
                $currentScope = $oldItem['page_scope'] ?? $faq->page_scope;
            @endphp
            <div class="admin-card mb-3 bulk-existing-card {{ $isDeleted ? 'border-danger bg-danger-subtle' : '' }}">
                <input type="hidden" name="items[{{ $idx }}][id]" value="{{ $faq->id }}">
                <div class="admin-card-header d-flex flex-wrap align-items-center justify-content-between gap-2 py-2 px-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-dark-subtle text-dark fw-bold">#{{ $idx + 1 }}</span>
                        <span class="small fw-semibold text-muted">ID {{ $faq->id }}</span>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div class="form-check form-switch mb-0">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="item_active_{{ $idx }}"
                                name="items[{{ $idx }}][is_active]"
                                value="1"
                                {{ $isActive ? 'checked' : '' }}
                            >
                            <label class="form-check-label small fw-semibold" for="item_active_{{ $idx }}">Active</label>
                        </div>
                        <div class="form-check mb-0">
                            <input
                                class="form-check-input border-danger js-bulk-delete-toggle"
                                type="checkbox"
                                id="item_delete_{{ $idx }}"
                                name="items[{{ $idx }}][_delete]"
                                value="1"
                                {{ $isDeleted ? 'checked' : '' }}
                            >
                            <label class="form-check-label small fw-semibold text-danger" for="item_delete_{{ $idx }}">
                                Delete
                            </label>
                        </div>
                    </div>
                </div>
                <div class="admin-card-body p-3">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-bold mb-1" for="item_question_{{ $idx }}">Question <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                id="item_question_{{ $idx }}"
                                name="items[{{ $idx }}][question]"
                                class="form-control @if($errors->has("items.{$idx}.question")) is-invalid @endif"
                                value="{{ $oldItem['question'] ?? $faq->question }}"
                                required
                            >
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1" for="item_scope_{{ $idx }}">Show On Page</label>
                            <select
                                id="item_scope_{{ $idx }}"
                                name="items[{{ $idx }}][page_scope]"
                                class="form-select js-bulk-scope-select"
                            >
                                @foreach(\App\Models\Faq::PAGE_SCOPES as $scopeKey => $scopeLabel)
                                    <option value="{{ $scopeKey }}" {{ $currentScope === $scopeKey ? 'selected' : '' }}>{{ $scopeLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1" for="item_order_{{ $idx }}">Order</label>
                            <input
                                type="number"
                                id="item_order_{{ $idx }}"
                                name="items[{{ $idx }}][order]"
                                min="0"
                                class="form-control js-bulk-order-input"
                                value="{{ $oldItem['order'] ?? $faq->order }}"
                            >
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1" for="item_answer_{{ $idx }}">Answer <span class="text-danger">*</span></label>
                            <textarea
                                id="item_answer_{{ $idx }}"
                                name="items[{{ $idx }}][answer]"
                                rows="2"
                                class="form-control @if($errors->has("items.{$idx}.answer")) is-invalid @endif"
                                required
                            >{{ $oldItem['answer'] ?? $faq->answer }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="admin-card mb-4">
                <div class="admin-card-body p-4 text-center text-muted">
                    No existing FAQs matched this filter. Click <strong>Add More FAQ</strong> below to add new ones here.
                </div>
            </div>
        @endforelse
    </div>

    {{-- Newly Added FAQs in Bulk Mode --}}
    <div id="bulkNewFaqsContainer">
        @foreach($oldNewRows as $nIdx => $row)
            <div class="admin-card mb-3 border-success bulk-new-card" data-new-index="{{ $nIdx }}">
                <div class="admin-card-header d-flex align-items-center justify-content-between py-2 px-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-success text-white">NEW FAQ</span>
                        <span class="small fw-semibold text-success js-new-faq-num">#{{ $nIdx + 1 }}</span>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger js-remove-new-bulk-faq">
                        <i class="fa-solid fa-trash-can me-1"></i> Remove
                    </button>
                </div>
                <div class="admin-card-body p-3">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-bold mb-1" for="new_faq_q_{{ $nIdx }}">Question <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                id="new_faq_q_{{ $nIdx }}"
                                name="new_faqs[{{ $nIdx }}][question]"
                                class="form-control @if($errors->has("new_faqs.{$nIdx}.question")) is-invalid @endif"
                                value="{{ $row['question'] ?? '' }}"
                                required
                            >
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1" for="new_faq_scope_{{ $nIdx }}">Show On Page</label>
                            <select id="new_faq_scope_{{ $nIdx }}" name="new_faqs[{{ $nIdx }}][page_scope]" class="form-select">
                                @foreach(\App\Models\Faq::PAGE_SCOPES as $scopeKey => $scopeLabel)
                                    <option value="{{ $scopeKey }}" {{ ($row['page_scope'] ?? ($selectedScope ?: 'all')) === $scopeKey ? 'selected' : '' }}>{{ $scopeLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1" for="new_faq_order_{{ $nIdx }}">Order</label>
                            <input
                                type="number"
                                id="new_faq_order_{{ $nIdx }}"
                                name="new_faqs[{{ $nIdx }}][order]"
                                min="0"
                                class="form-control js-bulk-order-input"
                                value="{{ $row['order'] ?? ($nextOrder + $nIdx) }}"
                            >
                        </div>
                        <div class="col-md-10">
                            <label class="form-label small fw-bold mb-1" for="new_faq_a_{{ $nIdx }}">Answer <span class="text-danger">*</span></label>
                            <textarea
                                id="new_faq_a_{{ $nIdx }}"
                                name="new_faqs[{{ $nIdx }}][answer]"
                                rows="2"
                                class="form-control @if($errors->has("new_faqs.{$nIdx}.answer")) is-invalid @endif"
                                required
                            >{{ $row['answer'] ?? '' }}</textarea>
                        </div>
                        <div class="col-md-2 d-flex align-items-end pb-2">
                            <div class="form-check form-switch mb-0">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="new_faq_active_{{ $nIdx }}"
                                    name="new_faqs[{{ $nIdx }}][is_active]"
                                    value="1"
                                    {{ !empty($row['is_active']) ? 'checked' : '' }}
                                >
                                <label class="form-check-label small fw-semibold" for="new_faq_active_{{ $nIdx }}">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-2 pb-4">
        <a href="{{ route('admin.faqs.index', $selectedScope ? ['page_scope' => $selectedScope] : []) }}" class="btn btn-outline-secondary px-4 py-2">
            Cancel
        </a>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" class="btn btn-outline-success px-4 py-2 fw-semibold js-add-new-bulk-faq">
                <i class="fa-solid fa-plus me-1"></i> Add More FAQ
            </button>
            <button type="submit" class="btn btn-primary-admin px-4 py-2">
                <i class="fa-solid fa-floppy-disk me-1"></i> Save All Changes
            </button>
        </div>
    </div>
</form>

<template id="bulkNewFaqTemplate">
    <div class="admin-card mb-3 border-success bulk-new-card" data-new-index="__INDEX__">
        <div class="admin-card-header d-flex align-items-center justify-content-between py-2 px-3">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success text-white">NEW FAQ</span>
                <span class="small fw-semibold text-success js-new-faq-num">#__NUM__</span>
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger js-remove-new-bulk-faq">
                <i class="fa-solid fa-trash-can me-1"></i> Remove
            </button>
        </div>
        <div class="admin-card-body p-3">
            <div class="row g-3">
                <div class="col-md-7">
                    <label class="form-label small fw-bold mb-1" for="new_faq_q___INDEX__">Question <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="new_faq_q___INDEX__"
                        name="new_faqs[__INDEX__][question]"
                        class="form-control"
                        placeholder="Enter FAQ question..."
                        required
                    >
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold mb-1" for="new_faq_scope___INDEX__">Show On Page</label>
                    <select id="new_faq_scope___INDEX__" name="new_faqs[__INDEX__][page_scope]" class="form-select">
                        @foreach(\App\Models\Faq::PAGE_SCOPES as $scopeKey => $scopeLabel)
                            <option value="{{ $scopeKey }}" {{ ($selectedScope ?: 'all') === $scopeKey ? 'selected' : '' }}>{{ $scopeLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold mb-1" for="new_faq_order___INDEX__">Order</label>
                    <input
                        type="number"
                        id="new_faq_order___INDEX__"
                        name="new_faqs[__INDEX__][order]"
                        min="0"
                        class="form-control js-bulk-order-input"
                        value="__ORDER__"
                    >
                </div>
                <div class="col-md-10">
                    <label class="form-label small fw-bold mb-1" for="new_faq_a___INDEX__">Answer <span class="text-danger">*</span></label>
                    <textarea
                        id="new_faq_a___INDEX__"
                        name="new_faqs[__INDEX__][answer]"
                        rows="2"
                        class="form-control"
                        placeholder="Enter FAQ answer..."
                        required
                    ></textarea>
                </div>
                <div class="col-md-2 d-flex align-items-end pb-2">
                    <div class="form-check form-switch mb-0">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="new_faq_active___INDEX__"
                            name="new_faqs[__INDEX__][is_active]"
                            value="1"
                            checked
                        >
                        <label class="form-check-label small fw-semibold" for="new_faq_active___INDEX__">Active</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const newContainer = document.getElementById('bulkNewFaqsContainer');
    const template = document.getElementById('bulkNewFaqTemplate');
    if (!newContainer || !template) return;

    let nextNewIndex = newContainer.querySelectorAll('.bulk-new-card').length;

    function getNextOrder() {
        let maxOrder = {{ (int) $nextOrder - 1 }};
        document.querySelectorAll('.js-bulk-order-input').forEach(function (inp) {
            const val = parseInt(inp.value, 10);
            if (!isNaN(val) && val > maxOrder) {
                maxOrder = val;
            }
        });
        return maxOrder + 1;
    }

    function renumberNewCards() {
        newContainer.querySelectorAll('.bulk-new-card').forEach(function (card, idx) {
            const badge = card.querySelector('.js-new-faq-num');
            if (badge) badge.textContent = '#' + (idx + 1);
        });
    }

    document.querySelectorAll('.js-add-new-bulk-faq').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const idx = nextNewIndex++;
            const num = newContainer.querySelectorAll('.bulk-new-card').length + 1;
            const order = getNextOrder();
            const html = template.innerHTML
                .replace(/__INDEX__/g, String(idx))
                .replace(/__NUM__/g, String(num))
                .replace(/__ORDER__/g, String(order));

            const wrapper = document.createElement('div');
            wrapper.innerHTML = html.trim();
            const card = wrapper.firstElementChild;
            newContainer.appendChild(card);

            const qInput = card.querySelector('input[type="text"]');
            if (qInput) {
                qInput.focus();
                card.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    });

    newContainer.addEventListener('click', function (e) {
        const removeBtn = e.target.closest('.js-remove-new-bulk-faq');
        if (!removeBtn) return;
        const card = removeBtn.closest('.bulk-new-card');
        if (card) {
            card.remove();
            renumberNewCards();
        }
    });

    document.querySelectorAll('.js-bulk-delete-toggle').forEach(function (chk) {
        function syncDeleteState() {
            const card = chk.closest('.bulk-existing-card');
            if (!card) return;
            card.classList.toggle('border-danger', chk.checked);
            card.classList.toggle('bg-danger-subtle', chk.checked);
            card.querySelectorAll('input[type="text"], textarea').forEach(function (field) {
                field.required = !chk.checked;
            });
        }
        chk.addEventListener('change', syncDeleteState);
        syncDeleteState();
    });
});
</script>
@endpush
