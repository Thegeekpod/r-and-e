<button
    type="button"
    id="backToTopBtn"
    class="back-to-top-btn"
    aria-label="Back to top"
    title="Back to top"
>
    <svg class="back-to-top-ring" viewBox="0 0 48 48" aria-hidden="true">
        <circle class="back-to-top-track" cx="24" cy="24" r="21"></circle>
        <circle class="back-to-top-progress" cx="24" cy="24" r="21"></circle>
    </svg>
    <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
</button>

@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('backToTopBtn');
    if (!btn) return;

    const progressCircle = btn.querySelector('.back-to-top-progress');
    const radius = 21;
    const circumference = 2 * Math.PI * radius;

    if (progressCircle) {
        progressCircle.style.strokeDasharray = `${circumference} ${circumference}`;
        progressCircle.style.strokeDashoffset = String(circumference);
    }

    let ticking = false;

    function updateBackToTop() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop || 0;
        const maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
        const ratio = Math.min(1, Math.max(0, scrollTop / maxScroll));

        btn.classList.toggle('is-visible', scrollTop > 320);

        if (progressCircle) {
            progressCircle.style.strokeDashoffset = String(circumference * (1 - ratio));
        }

        ticking = false;
    }

    window.addEventListener('scroll', function () {
        if (!ticking) {
            window.requestAnimationFrame(updateBackToTop);
            ticking = true;
        }
    }, { passive: true });

    btn.addEventListener('click', function () {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({
            top: 0,
            behavior: prefersReduced ? 'auto' : 'smooth',
        });
    });

    updateBackToTop();
});
</script>
@endpush
@endonce
