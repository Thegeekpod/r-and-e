@php
    $pageScope = $pageScope ?? match(true) {
        request()->routeIs('home') => 'home',
        request()->routeIs('education') => 'education',
        request()->routeIs('placement') => 'placement',
        request()->routeIs('jobs.*') => 'jobs',
        request()->routeIs('about') => 'about',
        request()->routeIs('contact') => 'contact',
        default => 'all',
    };

    $allSettings = $settings ?? [];
    $headingLine1 = $headingLine1 ?? ($allSettings['queries_title_line1'] ?? 'If You Have any Queries');
    $headingHighlight = $headingHighlight ?? ($allSettings['queries_title_highlight'] ?? 'Feel Free To Ask !');
    $fullHeading = $fullHeading ?? null;

    if ($fullHeading !== null) {
        $needle = 'Feel Free To Ask !';
        $pos = stripos($fullHeading, $needle);
        if ($pos !== false) {
            $headingLine1 = trim(substr($fullHeading, 0, $pos));
            $headingHighlight = substr($fullHeading, $pos);
        } else {
            $headingLine1 = $fullHeading;
            $headingHighlight = '';
        }
    }

    $cardTitle = $cardTitle ?? ($allSettings['queries_card_title'] ?? 'Ask Question');
    $cardSubtitle = $cardSubtitle ?? ($allSettings['queries_card_subtitle'] ?? 'If you have Any Queries Feel Free To ask !');
    $placeholder = $placeholder ?? ($allSettings['queries_placeholder'] ?? 'What we do ...');

    $askQuestions = collect();
    if (\Illuminate\Support\Facades\Schema::hasTable('ask_questions')) {
        $askQuestions = \App\Models\AskQuestion::active()
            ->forPage($pageScope)
            ->orderBy('order')
            ->orderBy('id')
            ->get(['id', 'question', 'answer', 'keywords', 'page_scope']);
    }

    $askPayload = $askQuestions->map(function ($q) {
        return [
            'id'       => $q->id,
            'question' => $q->question,
            'answer'   => $q->answer,
            'keywords' => $q->keywords ?? '',
        ];
    })->values();

    $widgetId = 'askWidget-' . uniqid();
@endphp

<section class="queries-final-section">
    <div class="container queries-flex">
        <div class="queries-left">
            <h2>
                {{ $headingLine1 }}
                @if(!empty($headingHighlight))
                    <span class="text-green">{{ $headingHighlight }}</span>
                @endif
            </h2>
        </div>
        <div class="queries-right">
            <div class="ask-card ask-qa-widget" id="{{ $widgetId }}" data-page-scope="{{ $pageScope }}" data-source-page="{{ ucfirst($pageScope) }} Page">
                <h3>{{ $cardTitle }}</h3>
                <p>{{ $cardSubtitle }}</p>

                <div class="input-wrapper ask-qa-input-wrap">
                    <input
                        type="text"
                        class="ask-qa-input"
                        placeholder="{{ $placeholder }}"
                        autocomplete="off"
                        aria-label="Ask a question"
                    />
                    <button type="button" class="ask-qa-clear-btn" title="Clear search" aria-label="Clear search" style="display: none;">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    <span class="ask-qa-search-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>

                    {{-- Live Dropdown Suggestions --}}
                    <div class="ask-qa-dropdown" style="display: none;"></div>
                </div>

                {{-- Quick Suggestion Chips --}}
                @if($askQuestions->isNotEmpty())
                    <div class="ask-qa-chips" aria-label="Popular questions">
                        @foreach($askQuestions->take(4) as $chip)
                            <button type="button" class="ask-qa-chip" data-qid="{{ $chip->id }}">
                                <i class="fa-regular fa-circle-question"></i>
                                <span>{{ \Illuminate\Support\Str::limit($chip->question, 42) }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@once
{{-- Global Ask Question Answer & Inquiry Popup Modal --}}
<div class="ask-qa-modal-backdrop" id="askQaModal" aria-hidden="true" role="dialog" aria-labelledby="askQaModalTitle">
    <div class="ask-qa-modal-dialog">
        <div class="ask-qa-modal-header">
            <button type="button" class="ask-qa-modal-close" id="askQaModalClose" aria-label="Close">&times;</button>
            <span class="ask-qa-modal-badge" id="askQaModalBadge">
                <i class="fa-solid fa-circle-check"></i> Instant Answer
            </span>
            <h3 class="ask-qa-modal-title" id="askQaModalTitle">Question</h3>
        </div>

        <div class="ask-qa-modal-body">
            {{-- Answer View --}}
            <div id="askQaAnswerView">
                <div class="ask-qa-modal-answer" id="askQaModalAnswerText"></div>
                <div class="ask-qa-modal-actions">
                    <button type="button" class="ask-qa-btn-secondary" id="askQaSwitchToDirectBtn">
                        <i class="fa-solid fa-paper-plane"></i> Ask Our Team Directly
                    </button>
                    <div class="ask-qa-modal-actions-right">
                        <button type="button" class="ask-qa-btn-outline" id="askQaAskAnotherBtn">
                            <i class="fa-solid fa-rotate-left"></i> Ask Another
                        </button>
                        <button type="button" class="ask-qa-btn-primary" id="askQaDoneBtn">
                            Got it
                        </button>
                    </div>
                </div>
            </div>

            {{-- Direct Question Fallback Form --}}
            <div id="askQaDirectView" style="display: none;">
                <p class="ask-qa-direct-subtitle">Send your question directly to our experts and we will get back to you shortly.</p>
                <div class="ask-qa-fallback-alert" id="askQaModalAlert" style="display: none;"></div>
                <form id="askQaModalForm" class="ask-qa-fallback-form">
                    <input type="hidden" name="source_url" value="{{ url()->current() }}">
                    <input type="hidden" name="source_page" id="askQaModalSourcePage" value="Website Page">
                    <div>
                        <label class="ask-qa-fb-label" for="askQaModalQuestionInput">Your Question <span style="color:#dc2626;">*</span></label>
                        <textarea id="askQaModalQuestionInput" name="question" rows="2" class="ask-qa-fb-field" placeholder="Type your question..." required></textarea>
                    </div>
                    <div class="ask-qa-fb-row">
                        <div>
                            <label class="ask-qa-fb-label" for="askQaModalNameInput">Your Name <span style="color:#dc2626;">*</span></label>
                            <input type="text" id="askQaModalNameInput" name="name" class="ask-qa-fb-field" placeholder="e.g. John Doe" required>
                        </div>
                        <div>
                            <label class="ask-qa-fb-label" for="askQaModalEmailInput">Email Address <span style="color:#dc2626;">*</span></label>
                            <input type="email" id="askQaModalEmailInput" name="email" class="ask-qa-fb-field" placeholder="e.g. john@example.com" required>
                        </div>
                    </div>
                    <div class="ask-qa-fb-row" style="align-items: end;">
                        <div>
                            <label class="ask-qa-fb-label" for="askQaModalPhoneInput">Phone Number <span style="color:#64748b;font-weight:400;">(Optional)</span></label>
                            <input type="tel" id="askQaModalPhoneInput" name="phone" class="ask-qa-fb-field" placeholder="e.g. +91 98765 43210">
                        </div>
                        <button type="submit" class="ask-qa-fb-submit" id="askQaModalSubmitBtn">
                            <span class="fb-btn-text">Send Question</span>
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .ask-qa-widget {
        position: relative;
    }

    .ask-qa-input-wrap {
        position: relative;
    }

    .ask-qa-input-wrap input.ask-qa-input {
        padding-right: 68px;
        color: #1e293b;
        transition: box-shadow 0.2s ease, background-color 0.2s ease;
    }

    .ask-qa-input-wrap input.ask-qa-input:focus {
        background-color: #ffffff;
        box-shadow: 0 0 0 2px #03594A, 0 10px 25px rgba(3, 89, 74, 0.08);
    }

    .ask-qa-search-icon {
        position: absolute;
        right: 22px;
        top: 50%;
        transform: translateY(-50%);
        color: #03594A;
        font-size: 16px;
        pointer-events: none;
    }

    .ask-qa-clear-btn {
        position: absolute;
        right: 46px;
        top: 50%;
        transform: translateY(-50%);
        background: #e2e8f0;
        color: #475569;
        border: none;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        font-size: 12px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }

    .ask-qa-clear-btn:hover {
        background: #cbd5e1;
        color: #0f172a;
    }

    .ask-qa-dropdown {
        position: absolute;
        left: 0;
        right: 0;
        top: calc(100% + 8px);
        background: #ffffff;
        border: 1px solid #d1fae5;
        border-radius: 18px;
        box-shadow: 0 20px 45px rgba(12, 41, 36, 0.14);
        z-index: 50;
        max-height: 280px;
        overflow-y: auto;
        text-align: left;
        padding: 6px;
    }

    .ask-qa-option {
        width: 100%;
        text-align: left;
        background: transparent;
        border: none;
        border-radius: 12px;
        padding: 11px 14px;
        cursor: pointer;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: #0f172a;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.4;
        transition: background-color 0.15s ease;
    }

    .ask-qa-option:hover {
        background-color: #ecfdf5;
        color: #03594A;
    }

    .ask-qa-option i {
        color: #03594A;
        margin-top: 3px;
        flex-shrink: 0;
    }

    .ask-qa-no-match {
        padding: 12px 14px;
        font-size: 13.5px;
        color: #475569;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .ask-qa-ask-direct-btn {
        align-self: flex-start;
        background: #03594A;
        color: #ffffff;
        border: none;
        border-radius: 999px;
        padding: 7px 14px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .ask-qa-ask-direct-btn:hover {
        background: #0C2924;
    }

    .ask-qa-chips {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
        margin-top: 16px;
    }

    .ask-qa-chip {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #334155;
        border-radius: 999px;
        padding: 6px 13px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }

    .ask-qa-chip:hover,
    .ask-qa-chip.active {
        background: #e6f7f3;
        border-color: #03594A;
        color: #03594A;
    }

    /* Popup Modal */
    .ask-qa-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(12, 41, 36, 0.65);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        z-index: 999999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        opacity: 0;
        transition: opacity 0.22s ease;
    }

    .ask-qa-modal-backdrop.is-open {
        display: flex;
        opacity: 1;
    }

    .ask-qa-modal-dialog {
        width: 100%;
        max-width: 600px;
        background: #ffffff;
        border-radius: 26px;
        overflow: hidden;
        box-shadow: 0 30px 70px rgba(0, 0, 0, 0.28);
        transform: translateY(14px) scale(0.98);
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        max-height: 90vh;
        display: flex;
        flex-direction: column;
    }

    .ask-qa-modal-backdrop.is-open .ask-qa-modal-dialog {
        transform: translateY(0) scale(1);
    }

    .ask-qa-modal-header {
        background: linear-gradient(135deg, #0C2924 0%, #03594A 100%);
        color: #ffffff;
        padding: 24px 28px 22px;
        position: relative;
    }

    .ask-qa-modal-close {
        position: absolute;
        top: 16px;
        right: 18px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .ask-qa-modal-close:hover {
        background: rgba(255, 255, 255, 0.28);
        transform: rotate(90deg);
    }

    .ask-qa-modal-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(185, 255, 102, 0.16);
        color: #B9FF66;
        border: 1px solid rgba(185, 255, 102, 0.35);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        padding: 4px 11px;
        border-radius: 999px;
        margin-bottom: 10px;
    }

    .ask-qa-modal-title {
        margin: 0;
        padding-right: 36px;
        font-size: 21px;
        font-weight: 700;
        line-height: 1.35;
        color: #ffffff;
    }

    .ask-qa-modal-body {
        padding: 24px 28px 26px;
        overflow-y: auto;
        text-align: left;
    }

    .ask-qa-modal-answer {
        background: #f0fdf9;
        border: 1.5px solid #99f6e4;
        border-radius: 16px;
        padding: 18px 20px;
        font-size: 15.5px;
        line-height: 1.7;
        color: #1e293b;
        white-space: pre-line;
    }

    .ask-qa-modal-actions {
        margin-top: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .ask-qa-modal-actions-right {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ask-qa-btn-primary {
        background: #03594A;
        color: #ffffff;
        border: none;
        border-radius: 999px;
        padding: 9px 22px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
    }

    .ask-qa-btn-primary:hover {
        background: #0C2924;
    }

    .ask-qa-btn-outline {
        background: #ffffff;
        color: #03594A;
        border: 1.5px solid #03594A;
        border-radius: 999px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .ask-qa-btn-outline:hover {
        background: #ecfdf5;
    }

    .ask-qa-btn-secondary {
        background: transparent;
        color: #475569;
        border: none;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 2px;
    }

    .ask-qa-btn-secondary:hover {
        color: #03594A;
        text-decoration: underline;
    }

    .ask-qa-direct-subtitle {
        font-size: 14px;
        color: #475569;
        margin: 0 0 14px;
    }

    .ask-qa-fallback-form {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .ask-qa-fb-label {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 5px;
    }

    .ask-qa-fb-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .ask-qa-fb-field {
        width: 100%;
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        padding: 10px 13px;
        font-size: 13.5px;
        color: #0f172a;
        outline: none;
        box-sizing: border-box;
    }

    .ask-qa-fb-field:focus {
        background: #ffffff;
        border-color: #03594A;
    }

    .ask-qa-fb-submit {
        background: #03594A;
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 11px 16px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 42px;
    }

    .ask-qa-fb-submit:hover {
        background: #0C2924;
    }

    .ask-qa-fallback-alert {
        padding: 11px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .ask-qa-fallback-alert.success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .ask-qa-fallback-alert.error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    @media (max-width: 767px) {
        .ask-qa-chips {
            justify-content: flex-start;
        }
        .ask-qa-fb-row {
            grid-template-columns: 1fr;
        }
        .ask-qa-modal-header {
            padding: 20px 20px 18px;
        }
        .ask-qa-modal-body {
            padding: 18px 20px 22px;
        }
        .ask-qa-modal-title {
            font-size: 18px;
        }
        .ask-qa-modal-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }
        .ask-qa-modal-actions-right {
            justify-content: flex-end;
        }
    }
</style>
@endpush

@push('scripts')
<script>
(function () {
    const qaList = @json($askPayload);
    const viewUrlTemplate = @json(route('ask-questions.view', ['askQuestion' => '__ID__']));
    const submitQueryUrl = @json(route('ask-questions.submitQuery'));
    const csrfToken = @json(csrf_token());

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text || '';
        return div.innerHTML;
    }

    function scoreItem(item, query) {
        const q = query.toLowerCase().trim();
        if (!q) return 1;

        const qText = (item.question || '').toLowerCase();
        const kText = (item.keywords || '').toLowerCase();
        const aText = (item.answer || '').toLowerCase();

        if (qText === q) return 100;
        if (qText.includes(q)) return 60;
        if (kText.includes(q)) return 45;
        if (aText.includes(q)) return 25;

        const words = q.split(/\s+/).filter(w => w.length > 1);
        if (words.length === 0) return 0;

        let hits = 0;
        words.forEach(w => {
            if (qText.includes(w) || kText.includes(w) || aText.includes(w)) {
                hits++;
            }
        });

        return hits > 0 ? Math.round((hits / words.length) * 35) : 0;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('askQaModal');
        const modalClose = document.getElementById('askQaModalClose');
        const modalBadge = document.getElementById('askQaModalBadge');
        const modalTitle = document.getElementById('askQaModalTitle');
        const answerView = document.getElementById('askQaAnswerView');
        const answerTextEl = document.getElementById('askQaModalAnswerText');
        const directView = document.getElementById('askQaDirectView');
        const switchToDirectBtn = document.getElementById('askQaSwitchToDirectBtn');
        const askAnotherBtn = document.getElementById('askQaAskAnotherBtn');
        const doneBtn = document.getElementById('askQaDoneBtn');
        const modalForm = document.getElementById('askQaModalForm');
        const modalQuestionInput = document.getElementById('askQaModalQuestionInput');
        const modalSourcePageInput = document.getElementById('askQaModalSourcePage');
        const modalAlert = document.getElementById('askQaModalAlert');

        let activeWidget = null;
        let lastQuestionText = '';

        function closeAskModal(clearActiveInput) {
            if (!modal) return;
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';

            if (clearActiveInput && activeWidget) {
                const inp = activeWidget.querySelector('.ask-qa-input');
                const clr = activeWidget.querySelector('.ask-qa-clear-btn');
                activeWidget.querySelectorAll('.ask-qa-chip').forEach(c => c.classList.remove('active'));
                if (inp) {
                    inp.value = '';
                    inp.focus();
                }
                if (clr) clr.style.display = 'none';
            }
        }

        function openAnswerPopup(item, widget) {
            if (!item || !modal) return;
            activeWidget = widget;
            lastQuestionText = item.question;

            modalBadge.innerHTML = '<i class="fa-solid fa-circle-check"></i> Instant Answer';
            modalTitle.textContent = item.question;
            answerTextEl.textContent = item.answer;

            answerView.style.display = 'block';
            directView.style.display = 'none';

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            fetch(viewUrlTemplate.replace('__ID__', item.id), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            }).catch(() => {});
        }

        function openDirectPopup(prefillText, widget) {
            if (!modal) return;
            activeWidget = widget;
            lastQuestionText = prefillText || '';

            modalBadge.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Ask Our Team';
            modalTitle.textContent = 'Send Your Question';
            if (modalAlert) modalAlert.style.display = 'none';
            if (modalQuestionInput) modalQuestionInput.value = lastQuestionText;
            if (modalSourcePageInput && widget) {
                modalSourcePageInput.value = widget.dataset.sourcePage || 'Website Page';
            }

            answerView.style.display = 'none';
            directView.style.display = 'block';

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        if (modalClose) modalClose.addEventListener('click', () => closeAskModal(false));
        if (doneBtn) doneBtn.addEventListener('click', () => closeAskModal(false));
        if (askAnotherBtn) askAnotherBtn.addEventListener('click', () => closeAskModal(true));
        if (switchToDirectBtn) {
            switchToDirectBtn.addEventListener('click', () => openDirectPopup(lastQuestionText, activeWidget));
        }

        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeAskModal(false);
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal && modal.classList.contains('is-open')) {
                closeAskModal(false);
            }
        });

        if (modalForm) {
            modalForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const submitBtn = document.getElementById('askQaModalSubmitBtn');
                const btnText = submitBtn.querySelector('.fb-btn-text');
                submitBtn.disabled = true;
                btnText.textContent = 'Sending...';
                modalAlert.style.display = 'none';

                fetch(submitQueryUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: new FormData(modalForm)
                })
                .then(async res => ({ ok: res.ok, data: await res.json() }))
                .then(res => {
                    if (res.ok && res.data.success) {
                        modalAlert.className = 'ask-qa-fallback-alert success';
                        modalAlert.textContent = res.data.message;
                        modalAlert.style.display = 'block';
                        modalForm.reset();
                    } else {
                        const msg = res.data.errors
                            ? Object.values(res.data.errors).flat().join(' ')
                            : (res.data.message || 'Unable to send question. Please check your details.');
                        modalAlert.className = 'ask-qa-fallback-alert error';
                        modalAlert.textContent = msg;
                        modalAlert.style.display = 'block';
                    }
                })
                .catch(() => {
                    modalAlert.className = 'ask-qa-fallback-alert error';
                    modalAlert.textContent = 'Network error. Please try again.';
                    modalAlert.style.display = 'block';
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    btnText.textContent = 'Send Question';
                });
            });
        }

        document.querySelectorAll('.ask-qa-widget').forEach(function (widget) {
            if (widget.dataset.initialized === '1') return;
            widget.dataset.initialized = '1';

            const input = widget.querySelector('.ask-qa-input');
            const clearBtn = widget.querySelector('.ask-qa-clear-btn');
            const dropdown = widget.querySelector('.ask-qa-dropdown');
            const chips = widget.querySelectorAll('.ask-qa-chip');

            function selectQuestion(item) {
                if (!item) return;
                dropdown.style.display = 'none';
                input.value = item.question;
                clearBtn.style.display = 'flex';
                chips.forEach(c => c.classList.toggle('active', String(c.dataset.qid) === String(item.id)));
                openAnswerPopup(item, widget);
            }

            function renderDropdown(queryText) {
                const trimmed = (queryText || '').trim();
                clearBtn.style.display = trimmed ? 'flex' : 'none';

                if (!qaList.length && !trimmed) {
                    dropdown.style.display = 'none';
                    return;
                }

                const matches = qaList
                    .map(item => ({ item, score: scoreItem(item, trimmed) }))
                    .filter(entry => entry.score > 0)
                    .sort((a, b) => b.score - a.score)
                    .slice(0, 6);

                if (matches.length > 0) {
                    let html = matches.map(({ item }) => `
                        <button type="button" class="ask-qa-option" data-qid="${item.id}">
                            <i class="fa-regular fa-circle-question"></i>
                            <span>${escapeHtml(item.question)}</span>
                        </button>
                    `).join('');

                    if (trimmed) {
                        html += `
                            <div class="ask-qa-no-match" style="border-top: 1px solid #f1f5f9;">
                                <button type="button" class="ask-qa-ask-direct-btn">
                                    <i class="fa-solid fa-paper-plane"></i> Ask "${escapeHtml(trimmed.slice(0, 32))}${trimmed.length > 32 ? '...' : ''}" directly
                                </button>
                            </div>
                        `;
                    }

                    dropdown.innerHTML = html;
                } else {
                    dropdown.innerHTML = `
                        <div class="ask-qa-no-match">
                            <span>No matching FAQ answer found for "<strong>${escapeHtml(trimmed)}</strong>".</span>
                            <button type="button" class="ask-qa-ask-direct-btn">
                                <i class="fa-solid fa-paper-plane"></i> Send this question to our team
                            </button>
                        </div>
                    `;
                }

                dropdown.querySelectorAll('.ask-qa-option').forEach(btn => {
                    btn.addEventListener('click', function () {
                        const found = qaList.find(q => String(q.id) === String(this.dataset.qid));
                        selectQuestion(found);
                    });
                });

                const directBtn = dropdown.querySelector('.ask-qa-ask-direct-btn');
                if (directBtn) {
                    directBtn.addEventListener('click', function () {
                        dropdown.style.display = 'none';
                        openDirectPopup(trimmed, widget);
                    });
                }

                dropdown.style.display = 'block';
            }

            input.addEventListener('focus', function () {
                renderDropdown(this.value);
            });

            input.addEventListener('input', function () {
                renderDropdown(this.value);
            });

            input.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const trimmed = this.value.trim();
                    if (!trimmed) return;

                    const best = qaList
                        .map(item => ({ item, score: scoreItem(item, trimmed) }))
                        .filter(entry => entry.score > 0)
                        .sort((a, b) => b.score - a.score)[0];

                    if (best) {
                        selectQuestion(best.item);
                    } else {
                        dropdown.style.display = 'none';
                        openDirectPopup(trimmed, widget);
                    }
                }
            });

            clearBtn.addEventListener('click', function () {
                input.value = '';
                clearBtn.style.display = 'none';
                dropdown.style.display = 'none';
                chips.forEach(c => c.classList.remove('active'));
                input.focus();
            });

            chips.forEach(chip => {
                chip.addEventListener('click', function () {
                    const found = qaList.find(q => String(q.id) === String(this.dataset.qid));
                    selectQuestion(found);
                });
            });

            document.addEventListener('click', function (e) {
                if (!widget.contains(e.target)) {
                    dropdown.style.display = 'none';
                }
            });
        });
    });
})();
</script>
@endpush
@endonce
