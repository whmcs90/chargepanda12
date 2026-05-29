@extends('theme::layouts.app')

@section('title', $title)

@section('content')
    @once
        <style>
            .cp-shop-page {
                --cp-shop-ink: #171326;
                --cp-shop-muted: #5c6473;
                --cp-shop-green: #007b5f;
                --cp-shop-soft: #f3f2ef;
                background: var(--cp-shop-soft);
                color: var(--cp-shop-ink);
                font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            }

            body footer:not(.cp-nifty-footer) {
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
            }

            .cp-shop-container {
                width: min(100% - 96px, 1760px);
                margin: 0 auto;
            }

            .cp-shop-hero {
                padding: 56px 0 46px;
                text-align: center;
                background: #fff;
                border-top: 3px solid var(--cp-shop-green);
                border-bottom: 1px solid #d8d8d3;
            }

            .cp-shop-eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                margin-bottom: 18px;
                color: var(--cp-shop-green);
                font-size: 12px;
                font-weight: 900;
                text-transform: uppercase;
                letter-spacing: .04em;
            }

            .cp-shop-eyebrow:before,
            .cp-shop-eyebrow:after {
                content: "";
                width: 34px;
                height: 1px;
                background: var(--cp-shop-green);
            }

            .cp-shop-hero h1 {
                max-width: 720px;
                margin: 0 auto 16px;
                color: var(--cp-shop-ink);
                font-size: clamp(38px, 5vw, 72px);
                font-weight: 900;
                letter-spacing: -0.045em;
                line-height: .92;
            }

            .cp-shop-hero p {
                max-width: 640px;
                margin: 0 auto;
                color: var(--cp-shop-muted);
                font-size: 16px;
                line-height: 1.65;
            }

            .cp-shop-layout {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                gap: 0;
                padding: 44px 0 72px;
            }

            .cp-shop-layout > aside {
                display: none !important;
            }

            .cp-shop-filter {
                position: sticky;
                top: 92px;
                align-self: start;
                overflow: hidden;
                border: 1.5px solid var(--cp-shop-ink);
                border-radius: 5px;
                background: #fff;
            }

            .cp-shop-filter-head {
                padding: 18px;
                border-bottom: 1.5px solid var(--cp-shop-ink);
                color: var(--cp-shop-ink);
                font-size: 18px;
                font-weight: 900;
            }

            .cp-shop-filter-body {
                padding: 18px;
            }

            .cp-shop-search {
                width: 100%;
                min-height: 42px;
                margin-bottom: 24px;
                padding: 0 13px;
                border: 1.5px solid #b8b8b1;
                border-radius: 4px;
                outline: none;
                color: var(--cp-shop-ink);
                font-size: 13px;
                font-weight: 700;
            }

            .cp-shop-filter-title {
                margin: 0 0 12px;
                color: var(--cp-shop-muted);
                font-size: 12px;
                font-weight: 900;
                text-transform: uppercase;
                letter-spacing: .06em;
            }

            .cp-shop-categories {
                display: grid;
                gap: 8px;
                margin: 0;
                padding: 0;
                list-style: none;
            }

            .cp-shop-categories a {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                min-height: 38px;
                padding: 0 11px;
                border: 1px solid transparent;
                border-radius: 4px;
                color: var(--cp-shop-muted);
                font-size: 13px;
                font-weight: 800;
                text-decoration: none;
            }

            .cp-shop-categories a:hover,
            .cp-shop-categories a.is-active {
                border-color: var(--cp-shop-green);
                background: #e8f4f0;
                color: var(--cp-shop-green);
            }

            .cp-shop-toolbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                margin: 0 auto 18px;
                padding: 15px 18px;
                border: 1.5px solid var(--cp-shop-ink);
                border-radius: 5px;
                background: #fff;
                color: var(--cp-shop-muted);
                font-size: 13px;
                font-weight: 800;
            }

            .cp-shop-arrows {
                display: inline-grid;
                grid-template-columns: repeat(2, 44px);
                height: 44px;
                border: 1.5px solid var(--cp-shop-ink);
                background: #fff;
            }

            .cp-shop-arrow {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border: 0;
                background: transparent;
                color: var(--cp-shop-ink);
                cursor: pointer;
                transition: background .2s ease, color .2s ease;
            }

            .cp-shop-arrow + .cp-shop-arrow {
                border-left: 1.5px solid var(--cp-shop-ink);
            }

            .cp-shop-arrow:hover {
                background: var(--cp-shop-ink);
                color: #fff;
            }

            .cp-shop-arrow .material-symbols-outlined {
                font-size: 30px;
                font-weight: 700;
            }

            .cp-shop-toolbar strong {
                color: var(--cp-shop-ink);
            }

            .cp-shop-grid {
                display: flex;
                gap: 18px;
                overflow-x: auto;
                overflow-y: hidden;
                scroll-behavior: smooth;
                scroll-snap-type: x mandatory;
                padding-bottom: 8px;
                cursor: grab;
                scrollbar-width: none;
                -ms-overflow-style: none;
            }

            .cp-shop-grid::-webkit-scrollbar {
                display: none;
            }

            .cp-shop-grid > * {
                flex: 0 0 min(860px, calc((100% - 18px) / 2));
                min-width: 0;
                scroll-snap-align: start;
            }

            .cp-shop-grid.is-dragging {
                cursor: grabbing;
                scroll-snap-type: none;
            }

            .cp-shop-empty {
                padding: 70px 24px;
                border: 1.5px solid var(--cp-shop-ink);
                border-radius: 5px;
                background: #fff;
                text-align: center;
            }

            .cp-shop-empty h3 {
                margin: 0 0 8px;
                color: var(--cp-shop-ink);
                font-size: 24px;
                font-weight: 900;
            }

            .cp-shop-empty p {
                margin: 0;
                color: var(--cp-shop-muted);
            }

            .cp-shop-pagination {
                display: flex;
                justify-content: center;
                margin-top: 36px;
            }

            @media (max-width: 980px) {
                .cp-shop-layout {
                    grid-template-columns: 1fr;
                }

                .cp-shop-filter {
                    position: static;
                }
            }

            @media (max-width: 760px) {
                .cp-shop-container {
                    width: min(100% - 32px, 1180px);
                }

                .cp-shop-grid {
                    display: flex;
                }

                .cp-shop-toolbar {
                    display: flex;
                    align-items: center;
                }

                .cp-shop-grid > * {
                    flex-basis: min(100%, 560px);
                }

                .cp-shop-arrows {
                    grid-template-columns: repeat(2, 38px);
                    height: 38px;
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

    <main class="cp-shop-page">
        <section class="cp-shop-hero">
            <div class="cp-shop-container">
                <div class="cp-shop-eyebrow">Digital Marketplace</div>
                <h1>{{ $pageHeader['title'] }}</h1>
                <p>{{ $pageHeader['subtitle'] }}</p>
            </div>
        </section>

        <div class="cp-shop-container">
            <div class="cp-shop-layout">
                <aside>
                    <form action="{{ url()->current() }}" method="GET" id="filter-form">
                        @if(request()->routeIs('frontend.products.all') && request()->has('category'))
                            @foreach((array) request('category') as $cat)
                                <input type="hidden" name="category[]" value="{{ $cat }}">
                            @endforeach
                        @endif

                        <div class="cp-shop-filter">
                            <div class="cp-shop-filter-head">Filters</div>
                            <div class="cp-shop-filter-body">
                                <input
                                    name="q"
                                    value="{{ request('q') }}"
                                    class="cp-shop-search"
                                    placeholder="{{ __('shop.Search products...') }}"
                                    type="text"
                                    onchange="this.form.submit()"
                                >

                                <h2 class="cp-shop-filter-title">@lang('general.Categories')</h2>
                                <ul class="cp-shop-categories">
                                    <li>
                                        <a class="{{ request()->routeIs('frontend.products.all') && !request('category') ? 'is-active' : '' }}"
                                           href="{{ route('frontend.products.all') }}">
                                            <span>@lang('general.All Products')</span>
                                            <span>→</span>
                                        </a>
                                    </li>
                                    @foreach($categories as $category)
                                        <li>
                                            <a class="{{ (in_array($category->slug, $selectedCategory) || request()->route('slug') == $category->slug) ? 'is-active' : '' }}"
                                               href="{{ route('frontend.products.category', $category->slug) }}">
                                                <span>{{ $category->name }}</span>
                                                <span>{{ $category->products_count ?? '→' }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </form>
                </aside>

                <section>
                    <div class="cp-shop-toolbar">
                        <span>
                            @lang('shop.Showing')
                            <strong>{{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }}</strong>
                            @lang('shop.of')
                            <strong>{{ $products->total() }}</strong>
                            @lang('shop.products')
                        </span>
                        <div class="cp-shop-arrows" aria-label="Product navigation">
                            <button class="cp-shop-arrow" type="button" data-shop-scroll="prev" aria-label="Previous products">
                                <span class="material-symbols-outlined">chevron_left</span>
                            </button>
                            <button class="cp-shop-arrow" type="button" data-shop-scroll="next" aria-label="Next products">
                                <span class="material-symbols-outlined">chevron_right</span>
                            </button>
                        </div>
                    </div>

                    <div class="cp-shop-grid">
                        @forelse($products as $product)
                            @include('theme::components.cards.product', ['product' => $product])
                        @empty
                            <div class="cp-shop-empty">
                                <h3>@lang('shop.heading|No products found')</h3>
                                <p>@lang('shop.Try adjusting your search or filters.')</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="cp-shop-pagination">
                        {{ $products->appends(request()->input())->links('theme::partials.pagination') }}
                    </div>
                </section>
            </div>
        </div>
    </main>

    <footer class="cp-nifty-footer">
        <div class="cp-nifty-footer-inner">
            <div class="cp-nifty-footer-top">
                <h2 class="cp-nifty-footer-title">
                    Interested in working together,<br>
                    Let's bring your vision to life, Let's talk.
                </h2>

                <div class="cp-nifty-footer-side">
                    <p class="cp-nifty-footer-side-title">Let's work together</p>
                    <a href="{{ url('/') }}" class="cp-nifty-footer-brand">HexaTheme ↗</a>

                    <nav class="cp-nifty-footer-links" aria-label="Footer links">
                        <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>
                        <a href="{{ url('/terms') }}">Terms of Service</a>
                        <a href="{{ url('/refund-policy') }}">Refund Policy</a>
                    </nav>
                </div>
            </div>

            <div class="cp-nifty-footer-bottom">
                <span>© 2026 HexaTheme. All rights reserved.</span>
                <span class="cp-nifty-footer-made">Made with <span class="cp-nifty-footer-heart">♥</span> by HexaTheme</span>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const grid = document.querySelector('.cp-shop-grid');
            const prev = document.querySelector('[data-shop-scroll="prev"]');
            const next = document.querySelector('[data-shop-scroll="next"]');

            if (!grid || !prev || !next) {
                return;
            }

            const scrollAmount = () => Math.max(320, Math.floor(grid.clientWidth * 0.72));

            prev.addEventListener('click', () => {
                grid.scrollBy({ left: -scrollAmount(), behavior: 'smooth' });
            });

            next.addEventListener('click', () => {
                grid.scrollBy({ left: scrollAmount(), behavior: 'smooth' });
            });

            let isDown = false;
            let startX = 0;
            let scrollLeft = 0;

            grid.addEventListener('pointerdown', (event) => {
                if (event.target.closest('a, button, input, select, textarea')) {
                    return;
                }

                isDown = true;
                startX = event.pageX;
                scrollLeft = grid.scrollLeft;
                grid.classList.add('is-dragging');
                grid.setPointerCapture(event.pointerId);
            });

            grid.addEventListener('pointermove', (event) => {
                if (!isDown) {
                    return;
                }

                event.preventDefault();
                grid.scrollLeft = scrollLeft - (event.pageX - startX);
            });

            ['pointerup', 'pointercancel', 'pointerleave'].forEach((eventName) => {
                grid.addEventListener(eventName, () => {
                    isDown = false;
                    grid.classList.remove('is-dragging');
                });
            });
        });
    </script>
@endsection
