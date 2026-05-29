@extends('theme::layouts.app')

@section('content')
@php
    $plan = $defaultPlan;
    $tier = isset($plan['pricing_tiers']) ? $plan['pricing_tiers']->first() : null;
    $price = $tier['price'] ?? $product->starting_price ?? 0;
    $tierId = $tier['id'] ?? null;
    $latestFile = $product->files()->first();
    $demoUrl = $product->getMeta('demo_url') ?? $product->getMeta('preview_url') ?? null;
    $version = $latestFile->version ?? $product->getMeta('version') ?? '1.0.0';
    $lastUpdate = $latestFile && $latestFile->released_at
        ? $latestFile->released_at->format('d M Y')
        : optional($product->updated_at)->format('d M Y');
    $specs = [
        'Package' => $product->category->name ?? setting('app.name', 'HexaTheme'),
        'Version' => $version,
        'Compatible' => $product->getMeta('compatible_with') ?? 'Latest Version',
        'Available Modes' => $product->getMeta('available_modes') ?? 'Dark - Light',
        'Last Update' => $lastUpdate,
        'SEO Optimized' => 'check',
        'One-time Purchase' => 'check',
        'Lifetime Updates' => 'check',
        'Available Modules' => $product->files()->count() ?: '1',
        'Included Files' => $product->getMeta('included_files') ?? 'PHP, TPL, CSS, JS',
        'Compatible Browsers' => $product->getMeta('compatible_browsers') ?? 'Firefox, Safari, Opera, Chrome, Edge',
        'Columns' => $product->getMeta('columns') ?? '4+',
        'Documentation' => $product->getMeta('documentation') ?? 'Well Documented',
        'Layout' => $product->getMeta('layout') ?? 'Responsive',
        'File Size' => $product->getMeta('file_size') ?? '22.4 MB',
    ];
    $currencySymbol = setting('price_format', '1') == '2'
        ? setting('currency', 'USD')
        : ch_currency_symbol(setting('currency', 'USD'));
@endphp

@once
<style>
    body > footer {
        display: none !important;
    }

    .cp-nifty-footer {
        display: block !important;
        overflow: hidden;
        background: #000;
        color: #fff;
    }

    .cp-nifty-footer-inner {
        width: min(100% - 96px, 1760px);
        margin: 0 auto;
        padding: 76px 0 34px;
    }

    .cp-nifty-footer-top {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 40px;
        align-items: start;
        padding-bottom: 38px;
        border-bottom: 1px solid rgba(255,255,255,.16);
    }

    .cp-nifty-footer-title {
        max-width: 820px;
        margin: 0;
        color: #fff;
        font-size: clamp(26px, 2.2vw, 38px);
        font-weight: 900;
        line-height: 1.06;
        letter-spacing: 0;
    }

    .cp-nifty-footer-side {
        min-width: 360px;
        text-align: right;
    }

    .cp-nifty-footer-side-title {
        margin: 0 0 2px;
        color: #fff;
        font-size: 16px;
        font-weight: 900;
        line-height: 1.05;
    }

    .cp-nifty-footer-brand {
        color: #007b5f;
        font-size: 22px;
        font-weight: 900;
        line-height: 1;
        text-decoration: none;
    }

    .cp-nifty-footer-brand strong {
        display: block;
        color: inherit;
        font-size: inherit;
        font-weight: inherit;
        line-height: inherit;
    }

    .cp-nifty-footer-links {
        display: flex;
        justify-content: flex-end;
        gap: 25px;
        margin-top: 52px;
    }

    .cp-nifty-footer-links a {
        color: #fff;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
    }

    .cp-nifty-footer-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding-top: 34px;
        color: rgba(255,255,255,.88);
        font-size: 13px;
        font-weight: 600;
    }

    .cp-nifty-footer-made {
        text-align: right;
    }

    .cp-nifty-footer-heart {
        color: #ff4066;
        font-size: 0;
    }

    .cp-nifty-footer-heart::before {
        content: "\2665";
        font-size: 13px;
    }

    .cp-detail-page {
        --cp-ink: #171326;
        --cp-muted: #4e5362;
        --cp-green: #007b5f;
        --cp-soft: #f3f2ef;
        background: var(--cp-soft);
        color: var(--cp-ink);
        font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        border-top: 4px solid var(--cp-green);
    }

    .cp-detail-container {
        width: min(100% - 96px, 1720px);
        margin: 0 auto;
    }

    .cp-detail-hero {
        margin: 34px 0 16px;
        min-height: 356px;
        padding: 86px 94px;
        border: 1.5px solid var(--cp-ink);
        border-radius: 3px;
        background: #fff;
        display: flex;
        align-items: center;
    }

    .cp-detail-hero h1 {
        max-width: 900px;
        margin: 0;
        color: #000;
        font-size: clamp(38px, 3.8vw, 64px);
        font-weight: 900;
        letter-spacing: -0.045em;
        line-height: 1;
    }

    .cp-detail-mark {
        display: inline-flex;
        width: .75em;
        height: .75em;
        align-items: center;
        justify-content: center;
        margin-left: .12em;
        border-radius: 50%;
        background: var(--cp-green);
        color: #fff;
        font-size: .48em;
        vertical-align: .18em;
    }

    .cp-detail-shell {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 410px;
        align-items: stretch;
        border: 1.5px solid var(--cp-ink);
        border-radius: 3px;
        background: #fff;
        overflow: hidden;
    }

    .cp-detail-main {
        min-width: 0;
    }

    .cp-detail-titlebar {
        padding: 32px;
        border-bottom: 1.5px solid var(--cp-ink);
    }

    .cp-detail-titlebar h2 {
        margin: 0;
        color: var(--cp-ink);
        font-size: 23px;
        font-weight: 900;
        letter-spacing: -0.03em;
        line-height: 1.08;
    }

    .cp-detail-content {
        padding: 30px 32px 36px;
        color: var(--cp-muted);
        font-size: 16px;
        line-height: 1.55;
    }

    .cp-detail-content h3 {
        margin: 0 0 18px;
        color: var(--cp-ink);
        font-size: 20px;
        font-weight: 900;
        letter-spacing: -0.02em;
    }

    .cp-detail-content h4 {
        margin: 0 0 16px;
        color: var(--cp-ink);
        font-size: 18px;
        font-weight: 900;
    }

    .cp-detail-content p {
        margin: 0 0 26px;
    }

    .cp-detail-content ul {
        margin: 0 0 0 22px;
        padding: 0 0 0 6px;
        list-style: disc;
        list-style-position: outside;
    }

    .cp-detail-content li {
        margin: 9px 0;
        padding-left: 2px;
    }

    .cp-detail-content li::marker {
        color: #171326;
        font-size: .85em;
    }

    .cp-detail-section {
        padding: 28px 0;
        border-top: 1.5px solid var(--cp-ink);
    }

    .cp-detail-section:first-child {
        padding-top: 0;
        border-top: 0;
    }

    .cp-detail-sidebar {
        border-left: 1.5px solid var(--cp-ink);
        padding: 22px;
        background: #fff;
    }

    .cp-detail-sticky {
        position: sticky;
        top: 92px;
    }

    .cp-detail-action {
        display: flex;
        min-height: 52px;
        width: 100%;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-bottom: 14px;
        border: 1.5px solid var(--cp-ink);
        border-radius: 3px;
        background: #fff;
        color: var(--cp-ink);
        font-size: 15px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
    }

    .cp-detail-action-buy {
        border-color: var(--cp-green);
        background: var(--cp-green);
        color: #fff;
    }

    .cp-detail-buy-wrap {
        margin: 0;
    }

    .cp-detail-plan-anchor {
        display: none;
    }

    .cp-detail-specs {
        width: 100%;
        margin-top: 16px;
        border: 1.5px solid var(--cp-ink);
        border-collapse: collapse;
        color: var(--cp-ink);
        font-size: 14px;
    }

    .cp-detail-specs tr {
        border-bottom: 1.5px solid var(--cp-ink);
    }

    .cp-detail-specs tr:last-child {
        border-bottom: 0;
    }

    .cp-detail-specs td {
        padding: 14px 14px;
        vertical-align: middle;
    }

    .cp-detail-specs td:first-child {
        width: 48%;
        font-weight: 900;
    }

    .cp-detail-specs td:last-child {
        color: #343846;
        text-align: right;
        font-weight: 600;
    }

    .cp-detail-check {
        display: inline-flex;
        width: 14px;
        height: 14px;
        align-items: center;
        justify-content: center;
        border-radius: 2px;
        background: #56d485;
        color: #fff;
        font-size: 11px;
        font-weight: 900;
    }

    .cp-detail-copy {
        margin-top: 18px;
        color: #6b7080;
        text-align: center;
        font-size: 13px;
    }

    .cp-detail-footer {
        margin-top: 58px;
        background: #050505;
        color: #fff;
        padding: 62px 0 40px;
        overflow: hidden;
    }

    .cp-detail-footer-top {
        display: flex;
        justify-content: space-between;
        gap: 40px;
        padding-bottom: 44px;
        border-bottom: 1px solid rgba(255,255,255,.14);
    }

    .cp-detail-footer h2 {
        max-width: 700px;
        margin: 0;
        color: #fff;
        font-size: clamp(32px, 3.2vw, 54px);
        font-weight: 900;
        letter-spacing: -0.045em;
        line-height: 1;
    }

    .cp-detail-footer a {
        color: #fff;
        font-weight: 800;
        text-decoration: none;
    }

    .cp-detail-footer-link strong {
        display: block;
        color: var(--cp-green);
        font-size: 24px;
        line-height: 1;
    }

    .cp-detail-footer-meta {
        display: flex;
        justify-content: space-between;
        gap: 24px;
        padding-top: 28px;
        color: rgba(255,255,255,.72);
        font-size: 14px;
    }

    .cp-detail-wordmark {
        margin-top: 34px;
        color: rgba(255,255,255,.32);
        font-size: clamp(88px, 18vw, 290px);
        font-weight: 900;
        letter-spacing: -0.08em;
        line-height: .75;
        white-space: nowrap;
    }

    .cp-detail-footer {
        display: block !important;
        margin-top: 64px !important;
        overflow: hidden !important;
        background: #000 !important;
        color: #fff !important;
        border: 0 !important;
    }

    .cp-detail-footer .cp-detail-container {
        width: min(100% - 96px, 1760px) !important;
        margin: 0 auto !important;
        padding: 76px 0 34px !important;
    }

    .cp-detail-footer-top {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr) auto !important;
        gap: 40px !important;
        align-items: start !important;
        padding-bottom: 38px !important;
        border-bottom: 1px solid rgba(255,255,255,.16) !important;
    }

    .cp-detail-footer-top h2 {
        max-width: 820px !important;
        margin: 0 !important;
        color: #fff !important;
        font-size: clamp(26px, 2.2vw, 38px) !important;
        font-weight: 900 !important;
        line-height: 1.06 !important;
        letter-spacing: 0 !important;
    }

    .cp-detail-footer-link {
        min-width: 360px !important;
        margin: 0 !important;
        color: #fff !important;
        font-size: 16px !important;
        font-weight: 900 !important;
        line-height: 1.05 !important;
        text-align: right !important;
        text-decoration: none !important;
    }

    .cp-detail-footer-link strong {
        display: block !important;
        margin-top: 2px !important;
        color: #007b5f !important;
        font-size: 22px !important;
        font-weight: 900 !important;
        line-height: 1 !important;
    }

    .cp-detail-footer-meta {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 24px !important;
        padding-top: 34px !important;
        color: rgba(255,255,255,.88) !important;
        font-size: 13px !important;
        font-weight: 600 !important;
    }

    .cp-detail-footer-meta nav {
        display: flex !important;
        gap: 25px !important;
        color: #fff !important;
    }

    .cp-detail-footer-meta nav a {
        color: #fff !important;
        font-size: 13px !important;
        font-weight: 800 !important;
        text-decoration: none !important;
    }

    .cp-detail-wordmark {
        display: none !important;
    }

    @media (max-width: 1100px) {
        .cp-detail-shell {
            grid-template-columns: 1fr;
        }

        .cp-detail-sidebar {
            border-left: 0;
            border-top: 1.5px solid var(--cp-ink);
        }

        .cp-detail-sticky {
            position: static;
        }
    }

    @media (max-width: 720px) {
        .cp-detail-container {
            width: min(100% - 32px, 1720px);
        }

        .cp-detail-hero {
            min-height: 260px;
            padding: 42px 28px;
        }

        .cp-detail-titlebar,
        .cp-detail-content {
            padding-left: 22px;
            padding-right: 22px;
        }

        .cp-detail-footer-top,
        .cp-detail-footer-meta {
            display: block;
        }

        .cp-detail-footer-link,
        .cp-detail-footer-meta nav {
            margin-top: 24px;
        }

        .cp-detail-footer .cp-detail-container {
            width: min(100% - 32px, 760px) !important;
            padding: 52px 0 28px !important;
        }

        .cp-detail-footer-top,
        .cp-detail-footer-meta {
            display: block !important;
        }

        .cp-detail-footer-top h2 {
            font-size: clamp(26px, 8vw, 34px) !important;
            margin-bottom: 34px !important;
        }

        .cp-detail-footer-link {
            min-width: 0 !important;
            text-align: left !important;
        }

        .cp-detail-footer-meta nav {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 16px !important;
            margin-top: 18px !important;
        }

        .cp-nifty-footer-inner {
            width: min(100% - 32px, 760px);
            padding: 52px 0 28px;
        }

        .cp-nifty-footer-top,
        .cp-nifty-footer-bottom {
            display: block;
        }

        .cp-nifty-footer-title {
            font-size: clamp(26px, 8vw, 34px);
            margin-bottom: 34px;
        }

        .cp-nifty-footer-side {
            min-width: 0;
            text-align: left;
        }

        .cp-nifty-footer-links {
            justify-content: flex-start;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 34px;
        }

        .cp-nifty-footer-bottom {
            font-size: 13px;
        }

        .cp-nifty-footer-made {
            margin-top: 18px;
            text-align: left;
        }
    }
</style>
@endonce

<main class="cp-detail-page">
    <div class="cp-detail-container">
        <section class="cp-detail-hero">
            <h1>{{ $product->name }} <span class="cp-detail-mark">✦</span></h1>
        </section>

        <section class="cp-detail-shell">
            <article class="cp-detail-main">
                <div class="cp-detail-titlebar">
                    <h2>{{ $product->name }}</h2>
                </div>

                <div class="cp-detail-content">
                    <div class="cp-detail-section">
                        <h3>Let's build your app with {{ Str::limit($product->name, 32, '') }}</h3>
                        @if($product->description)
                            {!! $product->description !!}
                        @else
                            <p>{{ $product->name }} is a sleek, responsive digital product designed for modern online businesses. With a clean interface and smooth user experience, it helps you launch faster and look professional from day one.</p>
                        @endif
                    </div>

                    <div class="cp-detail-section">
                        <h4>Key Features:</h4>
                        <ul>
                            <li>Fully responsive design for desktop, tablet, and mobile</li>
                            <li>Clean, modern, and professional look</li>
                            <li>Optimized structure for performance and SEO</li>
                            <li>Easy customization for branding and colors</li>
                            <li>Pre-built pages and reusable sections</li>
                            <li>Fast loading and production-friendly layout</li>
                        </ul>
                    </div>

                    <div class="cp-detail-section">
                        <h4>Perfect For:</h4>
                        <ul>
                            <li>Digital product sellers</li>
                            <li>Agencies and service businesses</li>
                            <li>Developers launching client projects</li>
                            <li>Businesses that want a polished look</li>
                        </ul>
                    </div>

                    <div class="cp-detail-section">
                        <h4>Available Modules:</h4>
                        <ul>
                            <li>{{ $product->category->name ?? 'Product Manager' }}</li>
                        </ul>
                    </div>

                    <div class="cp-detail-section">
                        <h4>Demo Login:</h4>
                        <ul>
                            <li>Email: demo@example.com</li>
                            <li>Password: 123@123</li>
                        </ul>
                    </div>
                </div>
            </article>

            <aside class="cp-detail-sidebar">
                <div class="cp-detail-sticky">
                    @if($demoUrl)
                        <a href="{{ $demoUrl }}" target="_blank" rel="noopener" class="cp-detail-action">Demo</a>
                    @else
                        <a href="{{ $product->getImageUrl('original') }}" target="_blank" rel="noopener" class="cp-detail-action">Demo</a>
                    @endif

                    <form action="{{ route('ch_cart_save') }}" method="POST" class="cp-detail-buy-wrap">
                        @csrf
                        <div class="cp-detail-plan-anchor"
                             data-cp-container="product"
                             data-cp-plan="{{ $plan['slug'] ?? 'default' }}"
                             data-plan-cycles="onetime"
                             data-price-onetime="{{ number_format((float) $price, 2, '.', '') }}"
                             data-tier-onetime="{{ $tierId }}"
                             data-tier-id="{{ $tierId }}"
                             data-price="{{ number_format((float) $price, 2, '.', '') }}">
                            <input type="hidden" name="plan_id" value="{{ $plan['id'] ?? '' }}">
                            <input type="hidden" name="pricing_tier_id" id="selected-pricing-tier-id" value="{{ $tierId }}">
                            <span data-cp-target="total">{!! function_exists('ch_format_storefront_price') ? ch_format_storefront_price($price) : ch_format_price($price) !!}</span>
                        </div>
                        <button type="button" data-cp-action="submit-cart" class="cp-detail-action cp-detail-action-buy">
                            Buy Now
                            <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                        </button>
                    </form>

                    <table class="cp-detail-specs">
                        <tbody>
                        @foreach($specs as $label => $value)
                            <tr>
                                <td>{{ $label }}</td>
                                <td>
                                    @if($value === 'check')
                                        <span class="cp-detail-check">✓</span>
                                    @else
                                        {{ $value }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    <p class="cp-detail-copy">© All Rights Reserved {{ setting('app.name', 'HexaTheme') }}</p>
                </div>
            </aside>
        </section>
    </div>

    <footer class="cp-nifty-footer">
        <div class="cp-nifty-footer-inner">
            <div class="cp-nifty-footer-top">
                <h2 class="cp-nifty-footer-title">Interested in working together,<br>Let's bring your vision to life, Let's talk.</h2>
                <div class="cp-nifty-footer-side">
                    <p class="cp-nifty-footer-side-title">Let's work together</p>
                    <a href="{{ url('/') }}" class="cp-nifty-footer-brand">
                    <strong>{{ setting('app.name', 'HexaTheme') }} ↗</strong>
                </a>
                    <nav class="cp-nifty-footer-links" aria-label="Footer links">
                        <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>
                        <a href="{{ url('/terms') }}">Terms of Service</a>
                        <a href="{{ url('/refund-policy') }}">Refund Policy</a>
                    </nav>
            </div>
            </div>
            <div class="cp-nifty-footer-bottom">
                <span>© {{ date('Y') }} {{ setting('app.name', 'HexaTheme') }}. All rights reserved.</span>
                <span class="cp-nifty-footer-made">Made with <span class="cp-nifty-footer-heart">â™¥</span> by {{ setting('app.name', 'HexaTheme') }}</span>
            </div>
        </div>
    </footer>
</main>
@endsection

@push('ch_footer')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    window.pricingData = @json($pricingData);
    window.cartUrl = "{{ route('ch_cart_save') }}";
    window.checkoutUrl = "{{ route('ch_checkout') }}";
    window.currency = {
        symbol: @json($currencySymbol),
        code: @json(setting('currency', 'USD')),
        position: @json(setting('currency_position', 'left')),
        freeLabel: @json(__('shop.Free'))
    };
    window.symbol = window.currency.symbol;
</script>
@php
    $chargepandaProductJs = public_path('assets/js/chargepanda-product.js');
@endphp
@if(file_exists($chargepandaProductJs))
    <script src="{{ asset('assets/js/chargepanda-product.js') }}?v={{ filemtime($chargepandaProductJs) }}"></script>
@endif
@foreach(app('cp.module.scripts') as $moduleScript)
<script src="{{ $moduleScript }}"></script>
@endforeach
@endpush
