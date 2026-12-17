@extends('admin.layouts.master')

@section('title', 'Add FAQ')
@section('page-title', 'FAQs (Before Footer)')

@section('content')
@php
    $initialRows = old('faqs', [
        [
            'question'   => '',
            'answer'     => '',
            'page_scope' => request('page_scope', 'all'),
            'order'      => $nextOrder,
            'is_active'  => true,
        ],
    ]);
    $initialRows = array_values($initialRows);
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div class="d-flex align-items-center gap-2">
        <i class="fa-solid fa-circle-plus fs-3" style="color: var(--primary-accent);"></i>
        <div>
            <h4 class="fw-bold m-0 text-dark">Add New FAQ(s)</h4>
            <p class="text-muted small m-0">Add one or click "Add More FAQ" to create multiple FAQs at once before the footer.</p>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.faqs.bulk-edit') }}" class="btn btn-outline-primary px-3">
            <i class="fa-solid fa-layer-group me-1"></i> Bulk Edit Existing
        </a>
        <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary px-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Please fix the highlighted fields below:</div>
        <ul class="mb-0 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.faqs.store') }}" method="POST" id="multiFaqForm">
    @csrf

    {{-- Quick Batch Controls --}}
    <div class="admin-card mb-4">
        <div class="admin-card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <label class="fw-semibold small text-muted mb-0" for="bulkScopeApply">Apply Page Scope to All Cards:</label>
                <select id="bulkScopeApply" class="form-select form-select-sm" style="width: auto; min-width: 210px;">
                    @foreach(\App\Models\Faq::PAGE_SCOPES as $scopeKey => $scopeLabel)
                        <option value="{{ $scopeKey }}" {{ request('page_scope', 'all') === $scopeKey ? 'selected' : '' }}>{{ $scopeLabel }}</option>
                    @endforeach
                </select>
                <button type="button" id="applyScopeAllBtn" class="btn btn-sm btn-outline-secondary">
                    <i class="fa-solid fa-check-double me-1"></i> Apply to All
                </button>
            </div>
            <button type="button" class="btn btn-sm btn-outline-success fw-semibold js-add-faq-row">
                <i class="fa-solid fa-plus me-1"></i> Add More FAQ
            </button>
        </div>
    </div>

    <div id="faqRepeaterContainer">
        @foreach($initialRows as $index => $row)
            <div class="admin-card mb-4 faq-repeater-card" data-row-index="{{ $index }}">
                <div class="admin-card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">
                        <i class="fa-solid fa-clipboard-question me-2" style="color: var(--primary-accent);"></i>
                        FAQ Details <span class="badge bg-success-subtle text-success border border-success-subtle ms-2 js-faq-badge-num">#{{ $index + 1 }}</span>
                    </h5>
                    <button
                        type="button"
                        class="btn btn-sm btn-outline-danger js-remove-faq-row {{ count($initialRows) <= 1 ? 'd-none' : '' }}"
                        title="Remove this FAQ row"
                    >
                        <i class="fa-solid fa-trash-can me-1"></i> Remove
                    </button>
                </div>
                <div class="admin-card-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold" for="faq_question_{{ $index }}">
                            Question <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            id="faq_question_{{ $index }}"
                            name="faqs[{{ $index }}][question]"
                            class="form-control @if($errors->has("faqs.{$index}.question")) is-invalid @endif"
                            placeholder="e.g. What services does Roy Infinity Edge Consulting provide?"
                            value="{{ $row['question'] ?? '' }}"
                            required
                        >
                        @if($errors->has("faqs.{$index}.question"))
                            <div class="invalid-feedback">{{ $errors->first("faqs.{$index}.question") }}</div>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold" for="faq_answer_{{ $index }}">
                            Answer <span class="text-danger">*</span>
                        </label>
                        <textarea
                            id="faq_answer_{{ $index }}"
                            name="faqs[{{ $index }}][answer]"
                            rows="4"
                            class="form-control @if($errors->has("faqs.{$index}.answer")) is-invalid @endif"
                            placeholder="Enter a clear, helpful answer..."
                            required
                        >{{ $row['answer'] ?? '' }}</textarea>
                        @if($errors->has("faqs.{$index}.answer"))
                            <div class="invalid-feedback">{{ $errors->first("faqs.{$index}.answer") }}</div>
                        @endif
                    </div>

                    <div class="row g-4">
                        <div class="col-md-5">
                            <label class="form-label fw-bold" for="faq_scope_{{ $index }}">Show On Page</label>
                            <select
                                id="faq_scope_{{ $index }}"
                                name="faqs[{{ $index }}][page_scope]"
                                class="form-select js-faq-scope-select @if($errors->has("faqs.{$index}.page_scope")) is-invalid @endif"
                            >
                                @foreach(\App\Models\Faq::PAGE_SCOPES as $scopeKey => $scopeLabel)
                                    <option value="{{ $scopeKey }}" {{ ($row['page_scope'] ?? 'all') === $scopeKey ? 'selected' : '' }}>{{ $scopeLabel }}</option>
                                @endforeach
                            </select>
                            <div class="form-text text-muted mt-1">"All Pages (Global)" shows across all non-blog pages.</div>
                            @if($errors->has("faqs.{$index}.page_scope"))
                                <div class="invalid-feedback">{{ $errors->first("faqs.{$index}.page_scope") }}</div>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold" for="faq_order_{{ $index }}">Display Order</label>
                            <input
                                type="number"
                                id="faq_order_{{ $index }}"
                                name="faqs[{{ $index }}][order]"
                                min="0"
                                class="form-control js-faq-order-input @if($errors->has("faqs.{$index}.order")) is-invalid @endif"
                                value="{{ $row['order'] ?? ($nextOrder + $index) }}"
                            >
                            @if($errors->has("faqs.{$index}.order"))
                                <div class="invalid-feedback">{{ $errors->first("faqs.{$index}.order") }}</div>
                            @endif
                        </div>

                        <div class="col-md-3 d-flex align-items-end pb-2">
                            <div class="form-check form-switch fs-5">
                                <input
                                    class="form-check-input js-faq-active-input"
                                    type="checkbox"
                                    id="faq_active_{{ $index }}"
                                    name="faqs[{{ $index }}][is_active]"
                                    value="1"
                                    {{ !empty($row['is_active']) ? 'checked' : '' }}
                                >
                                <label class="form-check-label fs-6 fw-semibold text-dark ms-2" for="faq_active_{{ $index }}">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-2">
        <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary px-4 py-2">
            Cancel
        </a>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" class="btn btn-outline-success px-4 py-2 fw-semibold js-add-faq-row">
                <i class="fa-solid fa-plus me-1"></i> Add More FAQ
            </button>
            <button type="submit" class="btn btn-primary-admin px-4 py-2" id="saveAllFaqsBtn">
                <i class="fa-solid fa-floppy-disk me-1"></i>
                <span id="saveAllFaqsLabel">{{ count($initialRows) > 1 ? 'Save All FAQs (' . count($initialRows) . ')' : 'Save FAQ' }}</span>
            </button>
        </div>
    </div>
</form>

<template id="faqRowTemplate">
    <div class="admin-card mb-4 faq-repeater-card" data-row-index="__INDEX__">
        <div class="admin-card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">
                <i class="fa-solid fa-clipboard-question me-2" style="color: var(--primary-accent);"></i>
                FAQ Details <span class="badge bg-success-subtle text-success border border-success-subtle ms-2 js-faq-badge-num">#__NUM__</span>
            </h5>
            <button type="button" class="btn btn-sm btn-outline-danger js-remove-faq-row" title="Remove this FAQ row">
                <i class="fa-solid fa-trash-can me-1"></i> Remove
            </button>
        </div>
        <div class="admin-card-body p-4">
            <div class="mb-4">
                <label class="form-label fw-bold" for="faq_question___INDEX__">
                    Question <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    id="faq_question___INDEX__"
                    name="faqs[__INDEX__][question]"
                    class="form-control"
                    placeholder="e.g. How can businesses get started?"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold" for="faq_answer___INDEX__">
                    Answer <span class="text-danger">*</span>
                </label>
                <textarea
                    id="faq_answer___INDEX__"
                    name="faqs[__INDEX__][answer]"
                    rows="4"
                    class="form-control"
                    placeholder="Enter a clear, helpful answer..."
                    required
                ></textarea>
            </div>

            <div class="row g-4">
                <div class="col-md-5">
                    <label class="form-label fw-bold" for="faq_scope___INDEX__">Show On Page</label>
                    <select id="faq_scope___INDEX__" name="faqs[__INDEX__][page_scope]" class="form-select js-faq-scope-select">
                        @foreach(\App\Models\Faq::PAGE_SCOPES as $scopeKey => $scopeLabel)
                            <option value="{{ $scopeKey }}">{{ $scopeLabel }}</option>
                        @endforeach
                    </select>
                    <div class="form-text text-muted mt-1">"All Pages (Global)" shows across all non-blog pages.</div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold" for="faq_order___INDEX__">Display Order</label>
                    <input
                        type="number"
                        id="faq_order___INDEX__"
                        name="faqs[__INDEX__][order]"
                        min="0"
                        class="form-control js-faq-order-input"
                        value="__ORDER__"
                    >
                </div>

                <div class="col-md-3 d-flex align-items-end pb-2">
                    <div class="form-check form-switch fs-5">
                        <input
                            class="form-check-input js-faq-active-input"
                            type="checkbox"
                            id="faq_active___INDEX__"
                            name="faqs[__INDEX__][is_active]"
                            value="1"
                            checked
                        >
                        <label class="form-check-label fs-6 fw-semibold text-dark ms-2" for="faq_active___INDEX__">Active</label>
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
    const container = document.getElementById('faqRepeaterContainer');
    const template = document.getElementById('faqRowTemplate');
    const saveLabel = document.getElementById('saveAllFaqsLabel');
    const bulkScopeApply = document.getElementById('bulkScopeApply');
    const applyScopeAllBtn = document.getElementById('applyScopeAllBtn');

    if (!container || !template) return;

    let nextIndex = container.querySelectorAll('.faq-repeater-card').length;

    function getNextOrder() {
        let maxOrder = {{ (int) $nextOrder - 1 }};
        container.querySelectorAll('.js-faq-order-input').forEach(function (inp) {
            const val = parseInt(inp.value, 10);
            if (!isNaN(val) && val > maxOrder) {
                maxOrder = val;
            }
        });
        return maxOrder + 1;
    }

    function refreshCardsMeta() {
        const cards = container.querySelectorAll('.faq-repeater-card');
        const total = cards.length;
        cards.forEach(function (card, idx) {
            const badge = card.querySelector('.js-faq-badge-num');
            if (badge) badge.textContent = '#' + (idx + 1);
            const removeBtn = card.querySelector('.js-remove-faq-row');
            if (removeBtn) {
                removeBtn.classList.toggle('d-none', total <= 1);
            }
        });
        if (saveLabel) {
            saveLabel.textContent = total > 1 ? 'Save All FAQs (' + total + ')' : 'Save FAQ';
        }
    }

    function addFaqCard() {
        const cards = container.querySelectorAll('.faq-repeater-card');
        const lastCard = cards[cards.length - 1];
        const inheritedScope = lastCard
            ? (lastCard.querySelector('.js-faq-scope-select')?.value || bulkScopeApply?.value || 'all')
            : (bulkScopeApply?.value || 'all');

        const idx = nextIndex++;
        const nextOrder = getNextOrder();
        const html = template.innerHTML
            .replace(/__INDEX__/g, String(idx))
            .replace(/__NUM__/g, String(cards.length + 1))
            .replace(/__ORDER__/g, String(nextOrder));

        const wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();
        const newCard = wrapper.firstElementChild;

        const scopeSelect = newCard.querySelector('.js-faq-scope-select');
        if (scopeSelect) {
            scopeSelect.value = inheritedScope;
        }

        container.appendChild(newCard);
        refreshCardsMeta();

        const firstInput = newCard.querySelector('input[type="text"]');
        if (firstInput) {
            firstInput.focus();
            newCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    document.querySelectorAll('.js-add-faq-row').forEach(function (btn) {
        btn.addEventListener('click', addFaqCard);
    });

    container.addEventListener('click', function (e) {
        const removeBtn = e.target.closest('.js-remove-faq-row');
        if (!removeBtn) return;
        const cards = container.querySelectorAll('.faq-repeater-card');
        if (cards.length <= 1) return;
        const card = removeBtn.closest('.faq-repeater-card');
        if (card) {
            card.remove();
            refreshCardsMeta();
        }
    });

    if (applyScopeAllBtn && bulkScopeApply) {
        applyScopeAllBtn.addEventListener('click', function () {
            const targetScope = bulkScopeApply.value;
            container.querySelectorAll('.js-faq-scope-select').forEach(function (sel) {
                sel.value = targetScope;
            });
        });
    }

    refreshCardsMeta();
});
</script>
@endpush
