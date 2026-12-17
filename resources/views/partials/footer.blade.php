@php
    $footerOverrides = match (true) {
        request()->routeIs('finance') => [
            'phone'     => \App\Models\SiteSetting::get('finance_footer_phone', '7872990099'),
            'instagram' => \App\Models\SiteSetting::get('finance_footer_instagram', 'https://www.instagram.com/royinfinityedge.finance'),
            'facebook'  => \App\Models\SiteSetting::get('finance_footer_facebook', 'https://www.facebook.com/vriddhiedge'),
        ],
        request()->routeIs('education') => [
            'phone'     => \App\Models\SiteSetting::get('education_footer_phone', '7797990099'),
            'instagram' => \App\Models\SiteSetting::get('education_footer_instagram', 'https://www.instagram.com/royinfinityedge.education'),
            'facebook'  => \App\Models\SiteSetting::get('education_footer_facebook', 'https://www.facebook.com/sikshapathik'),
        ],
        request()->routeIs('placement') => [
            'phone'     => \App\Models\SiteSetting::get('placement_footer_phone', '7550990099'),
            'instagram' => \App\Models\SiteSetting::get('placement_footer_instagram', 'https://www.instagram.com/royinfinityedge.career'),
            'facebook'  => \App\Models\SiteSetting::get('placement_footer_facebook', 'https://www.facebook.com/royinfinityhiring'),
        ],
        default => [],
    };

    $footerPhone = $footerOverrides['phone'] ?? \App\Models\SiteSetting::get('contact_phone', '(406) 555-0120');
    $footerFacebook = $footerOverrides['facebook'] ?? \App\Models\SiteSetting::get('social_facebook', '#');
    $footerInstagram = $footerOverrides['instagram'] ?? \App\Models\SiteSetting::get('social_instagram', '#');
@endphp

<footer class="main-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col brand-col">
                <h3 class="footer-logo">Roy Infinity Edge Consulting</h3>
                <p>
                    {{ \App\Models\SiteSetting::get('footer_about', 'We offers a comprehensive suite of digital marketing services that cover all aspects of our online presence. From SEO and social media marketing to content creations and PPC advertising, they have the expertise and resources to handle our diverse marketing needs.') }}
                </p>
                <div class="social-links">
                    <a href="{{ $footerFacebook }}" class="social-icon" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="{{ \App\Models\SiteSetting::get('social_twitter', '#') }}" class="social-icon" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-twitter"></i></a>
                    <a href="{{ \App\Models\SiteSetting::get('social_linkedin', '#') }}" class="social-icon" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="{{ $footerInstagram }}" class="social-icon" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('finance') }}">Finance</a></li>
                    <li><a href="{{ route('education') }}">Education</a></li>
                    <li><a href="{{ route('placement') }}">Placement</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('blog.index') }}">Blog &amp; Insights</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Licence</h4>
                <ul>
                    <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('copyright') }}">Copyright</a></li>
                </ul>
            </div>

            @php
                $footerTel = preg_replace('/[^+\d]/', '', (string) $footerPhone);
                $footerEmail = trim((string) \App\Models\SiteSetting::get('contact_email', 'hey@forestin.com'));
                $footerAddress = trim((string) \App\Models\SiteSetting::get('contact_address', '2972 Westheimer Rd. Santa Ana, Illinois 85486'));
                $footerMapUrl = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($footerAddress);
            @endphp

            <div class="footer-col contact-col">
                <h4>Contact</h4>
                <div class="contact-item">
                    <a href="tel:{{ $footerTel }}" class="contact-link">
                        <span class="icon"><i class="fa-solid fa-phone"></i></span>
                        <span>{{ $footerPhone }}</span>
                    </a>
                </div>
                <div class="contact-item">
                    <a href="mailto:{{ $footerEmail }}" class="contact-link">
                        <span class="icon"><i class="fa-solid fa-envelope"></i></span>
                        <span>{{ $footerEmail }}</span>
                    </a>
                </div>
                <div class="contact-item">
                    <a href="{{ $footerMapUrl }}" class="contact-link" target="_blank" rel="noopener noreferrer">
                        <span class="icon"><i class="fa-solid fa-location-dot"></i></span>
                        <span>{{ $footerAddress }}</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>Copyright &copy; {{ date('Y') }} Developed by <span>Roy Infinity Edge Consulting</span></p>
        </div>
    </div>
</footer>
