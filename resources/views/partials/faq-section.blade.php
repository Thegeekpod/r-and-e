@php
    $faqPageScope = match(true) {
        request()->routeIs('home') => 'home',
        request()->routeIs('finance') => 'finance',
        request()->routeIs('education') => 'education',
        request()->routeIs('placement') => 'placement',
        request()->routeIs('jobs.*') => 'jobs',
        request()->routeIs('about') => 'about',
        request()->routeIs('contact') => 'contact',
        request()->routeIs('privacy-policy', 'copyright') => 'legal',
        default => 'all',
    };

    $footerFaqs = collect();
    if (\Illuminate\Support\Facades\Schema::hasTable('faqs')) {
        $footerFaqs = \App\Models\Faq::active()
            ->forPage($faqPageScope)
            ->orderBy('order')
            ->orderBy('id')
            ->get();
    }

    $faqBadge = \App\Models\SiteSetting::get('faq_section_badge', 'FAQs');
    $faqTitle = \App\Models\SiteSetting::get('faq_section_title', 'Frequently Asked Questions');
    $faqSubtitle = \App\Models\SiteSetting::get('faq_section_subtitle', 'Clear answers to common questions about our finance, education, and placement services.');
@endphp

@if($footerFaqs->isNotEmpty())
<section class="site-faq-section" id="faqs" aria-labelledby="site-faq-heading">
    <div class="container">
        <div class="site-faq-header">
            @if(!empty($faqBadge))
                <span class="site-faq-badge">
                    <i class="fa-solid fa-circle-question" aria-hidden="true"></i>
                    <span>{{ $faqBadge }}</span>
                </span>
            @endif
            <h2 class="site-faq-title" id="site-faq-heading">{{ $faqTitle }}</h2>
            @if(!empty($faqSubtitle))
                <p class="site-faq-subtitle">{{ $faqSubtitle }}</p>
            @endif
        </div>

        <div class="site-faq-list">
            @foreach($footerFaqs as $index => $faq)
                <div class="site-faq-item {{ $index === 0 ? 'is-open' : '' }}">
                    <button
                        type="button"
                        class="site-faq-trigger"
                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                    >
                        <span class="site-faq-q-wrap">
                            <span class="site-faq-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="site-faq-q-text">{{ $faq->question }}</span>
                        </span>
                        <span class="site-faq-icon" aria-hidden="true">
                            <i class="fa-solid fa-plus"></i>
                        </span>
                    </button>
                    <div class="site-faq-panel" style="{{ $index === 0 ? '' : 'display: none;' }}">
                        <div class="site-faq-answer">
                            <p>{!! nl2br(e($faq->answer)) !!}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.site-faq-list').forEach(function (list) {
        list.querySelectorAll('.site-faq-trigger').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const item = btn.closest('.site-faq-item');
                const panel = item ? item.querySelector('.site-faq-panel') : null;
                if (!item || !panel) return;

                const isOpen = item.classList.contains('is-open');

                list.querySelectorAll('.site-faq-item').forEach(function (other) {
                    other.classList.remove('is-open');
                    const otherBtn = other.querySelector('.site-faq-trigger');
                    const otherPanel = other.querySelector('.site-faq-panel');
                    if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                    if (otherPanel) otherPanel.style.display = 'none';
                });

                if (!isOpen) {
                    item.classList.add('is-open');
                    btn.setAttribute('aria-expanded', 'true');
                    panel.style.display = 'block';
                }
            });
        });
    });
});
</script>
@endpush
@endonce
@endif
