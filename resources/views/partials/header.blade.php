<header class="main-header">
    <div class="container header-container">
        <div class="logo-wrapper">
            <div class="logo">
                <a href="{{ route('home') }}">
                    <img src="{{ \App\Models\SiteSetting::getImageUrl('site_logo', 'images/logo.webp') }}" alt="Roy Infinity Edge" class="brand-logo" />
                </a>
            </div>
        </div>
        <nav class="main-nav" aria-label="Main Navigation">
            <button
                type="button"
                class="mobile-nav-toggle"
                aria-label="Toggle navigation menu"
                aria-expanded="false"
                aria-controls="mainNavMenu"
            >
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>
            <ul id="mainNavMenu">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('finance') }}" class="{{ request()->routeIs('finance') ? 'active' : '' }}">Finance</a></li>
                <li><a href="{{ route('education') }}" class="{{ request()->routeIs('education') ? 'active' : '' }}">Education</a></li>
                <li><a href="{{ route('placement') }}" class="{{ request()->routeIs('placement') ? 'active' : '' }}">Placement</a></li>
                <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About Us</a></li>
                <li><a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'active' : '' }}">Blog</a></li>
                <li><a href="{{ route('contact') }}" class="btn-contact {{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a></li>
            </ul>
        </nav>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const nav = document.querySelector('.main-nav');
        const toggleBtn = document.querySelector('.mobile-nav-toggle');
        const icon = toggleBtn ? toggleBtn.querySelector('i') : null;

        function setNavOpen(isOpen) {
            if (!nav) return;
            nav.classList.toggle('active', isOpen);
            if (toggleBtn) {
                toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            }
            if (icon) {
                icon.classList.toggle('fa-bars', !isOpen);
                icon.classList.toggle('fa-xmark', isOpen);
            }
        }

        if (nav && toggleBtn) {
            toggleBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                setNavOpen(!nav.classList.contains('active'));
            });

            nav.querySelectorAll('a').forEach(function(link) {
                link.addEventListener('click', function() {
                    setNavOpen(false);
                });
            });

            document.addEventListener('click', function(e) {
                if (!nav.contains(e.target)) {
                    setNavOpen(false);
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    setNavOpen(false);
                }
            });
        }
    });
</script>
