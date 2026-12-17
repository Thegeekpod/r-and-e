@extends('layouts.app')

@section('title', $title . ' | Roy Infinity Edge Consulting')

@push('styles')
<style>
    .legal-hero {
        background: linear-gradient(135deg, #0C2924 0%, #03594A 100%);
        color: #ffffff;
        padding: 120px 0 65px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .legal-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(185, 255, 102, 0.14);
        border: 1px solid rgba(185, 255, 102, 0.35);
        color: #B9FF66;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 6px 16px;
        border-radius: 999px;
        margin-bottom: 18px;
    }

    .legal-hero h1 {
        font-size: clamp(30px, 4.5vw, 48px);
        font-weight: 800;
        margin: 0 auto 14px;
        max-width: 780px;
        color: #ffffff;
    }

    .legal-hero-subtitle {
        font-size: var(--p-font-size, 16px);
        color: rgba(255, 255, 255, 0.82);
        max-width: 680px;
        margin: 0 auto 18px;
        line-height: 1.65;
    }

    .legal-updated-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.78);
        background: rgba(255, 255, 255, 0.08);
        padding: 6px 14px;
        border-radius: 999px;
    }

    .legal-body-section {
        background-color: #f4f9f7;
        padding: 60px 0 85px;
    }

    .legal-card {
        max-width: 920px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 26px;
        padding: 44px 50px;
        border: 1px solid #d1fae5;
        box-shadow: 0 20px 50px rgba(12, 41, 36, 0.06);
    }

    .legal-rich-content {
        color: #334155;
        font-size: var(--p-font-size, 16px);
        line-height: 1.75;
    }

    .legal-rich-content h1,
    .legal-rich-content h2,
    .legal-rich-content h3 {
        color: #0C2924;
        font-weight: 700;
        margin-top: 28px;
        margin-bottom: 12px;
        line-height: 1.35;
    }

    .legal-rich-content h2:first-child,
    .legal-rich-content h3:first-child {
        margin-top: 0;
    }

    .legal-rich-content h2 {
        font-size: 22px;
        padding-bottom: 8px;
        border-bottom: 1px solid #e2e8f0;
    }

    .legal-rich-content h3 {
        font-size: 18px;
    }

    .legal-rich-content p {
        margin-bottom: 16px;
    }

    .legal-rich-content ul,
    .legal-rich-content ol {
        margin: 0 0 18px 22px;
        padding: 0;
    }

    .legal-rich-content li {
        margin-bottom: 8px;
    }

    .legal-rich-content a {
        color: #03594A;
        font-weight: 600;
        text-decoration: underline;
    }

    .legal-footer-nav {
        margin-top: 34px;
        padding-top: 22px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .legal-nav-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #03594A;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        padding: 9px 18px;
        border-radius: 999px;
        border: 1.5px solid #cbd5e1;
        transition: all 0.2s ease;
    }

    .legal-nav-link:hover {
        border-color: #03594A;
        background: #ecfdf5;
    }

    @media (max-width: 767px) {
        .legal-hero {
            padding: 95px 0 48px;
        }
        .legal-card {
            padding: 26px 20px;
            border-radius: 18px;
        }
        .legal-rich-content h2 {
            font-size: 19px;
        }
    }
</style>
@endpush

@section('content')
<section class="legal-hero">
    <div class="container">
        <span class="legal-hero-badge">
            <i class="fa-solid fa-shield-halved"></i> {{ $badge }}
        </span>
        <h1>{{ $title }}</h1>
        @if(!empty($subtitle))
            <p class="legal-hero-subtitle">{{ $subtitle }}</p>
        @endif
        @if(!empty($lastUpdated))
            <div class="legal-updated-pill">
                <i class="fa-regular fa-calendar-check"></i> Last Updated: {{ $lastUpdated }}
            </div>
        @endif
    </div>
</section>

<section class="legal-body-section">
    <div class="container">
        <div class="legal-card">
            <div class="legal-rich-content">
                {!! $content !!}
            </div>

            <div class="legal-footer-nav">
                @if($pageKey === 'privacy')
                    <a href="{{ route('copyright') }}" class="legal-nav-link">
                        <i class="fa-regular fa-copyright"></i> View Copyright Notice
                    </a>
                @else
                    <a href="{{ route('privacy-policy') }}" class="legal-nav-link">
                        <i class="fa-solid fa-user-shield"></i> View Privacy Policy
                    </a>
                @endif

                <a href="{{ route('contact') }}" class="legal-nav-link">
                    <i class="fa-solid fa-envelope"></i> Contact Us
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
