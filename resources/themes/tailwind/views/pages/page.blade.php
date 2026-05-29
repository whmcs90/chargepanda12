@extends('theme::layouts.app', ['title' => $page->title])

@section('content')
@once
<style>
    body footer:not(.cp-nifty-footer) {
        display: none !important;
    }

    .cp-page {
        --cp-ink: #171326;
        --cp-muted: #4e5362;
        --cp-green: #007b5f;
        --cp-soft: #f3f2ef;
        background: var(--cp-soft);
        color: var(--cp-ink);
        font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        border-top: 3px solid var(--cp-green);
    }

    .cp-page-container {
        width: min(100% - 96px, 1760px);
        margin: 0 auto;
    }

    .cp-page-hero {
        padding: 70px 0 54px;
        text-align: center;
        background: #fff;
        border-bottom: 1.5px solid #d8d8d3;
    }

    .cp-page-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
        color: var(--cp-green);
        font-size: 12px;
        font-weight: 900;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .cp-page-eyebrow::before,
    .cp-page-eyebrow::after {
        content: "";
        width: 34px;
        height: 1px;
        background: var(--cp-green);
    }

    .cp-page-hero h1 {
        max-width: 900px;
        margin: 0 auto;
        color: var(--cp-ink);
        font-size: clamp(42px, 5vw, 76px);
        font-weight: 950;
        line-height: .9;
        letter-spacing: 0;
    }

    .cp-page-updated {
        margin-top: 18px;
        color: var(--cp-muted);
        font-size: 14px;
        font-weight: 700;
    }

    .cp-page-body {
        padding: 58px 0 90px;
    }

    .cp-page-card {
        max-width: 1120px;
        margin: 0 auto;
        border: 1.5px solid var(--cp-ink);
        border-radius: 3px;
        background: #fff;
        overflow: hidden;
    }

    .cp-page-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 24px 30px;
        border-bottom: 1.5px solid var(--cp-ink);
    }

    .cp-page-card-head a,
    .cp-page-card-head span {
        color: var(--cp-ink);
        font-size: 13px;
        font-weight: 900;
        text-decoration: none;
    }

    .cp-page-content {
        padding: 42px 48px 52px;
        color: #303544;
        font-size: 17px;
        font-weight: 500;
        line-height: 1.75;
    }

    .cp-page-content :is(h1, h2, h3, h4) {
        color: var(--cp-ink);
        font-weight: 950;
        line-height: 1;
        letter-spacing: 0;
    }

    .cp-page-content h2 {
        margin-top: 34px;
        font-size: clamp(28px, 3vw, 44px);
    }

    .cp-page-content h3 {
        margin-top: 28px;
        font-size: 26px;
    }

    .cp-page-content a {
        color: var(--cp-green);
        font-weight: 900;
        text-decoration: none;
    }

    .cp-page-content ul,
    .cp-page-content ol {
        padding-left: 22px;
    }

    .cp-page-content li {
        margin: 8px 0;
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

    @media (max-width: 760px) {
        .cp-page-container,
        .cp-nifty-footer-inner {
            width: min(100% - 32px, 760px);
        }

        .cp-page-hero {
            padding: 48px 0 40px;
        }

        .cp-page-hero h1 {
            font-size: clamp(34px, 11vw, 52px);
        }

        .cp-page-card-head {
            display: block;
            padding: 20px;
        }

        .cp-page-card-head span {
            display: block;
            margin-top: 10px;
        }

        .cp-page-content {
            padding: 30px 24px 38px;
            font-size: 15px;
        }

        .cp-nifty-footer-inner {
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

        .cp-nifty-footer-made {
            display: block;
            margin-top: 18px;
            text-align: left;
        }
    }
</style>
@endonce

<main class="cp-page">
    <section class="cp-page-hero">
        <div class="cp-page-container">
            <div class="cp-page-eyebrow">{{ setting('app.name', 'HexaTheme') }}</div>
            <h1>{{ $page->title }}</h1>
            <p class="cp-page-updated">@lang('general.Last updated'): {{ $page->updated_at ? $page->updated_at->format('F d, Y') : now()->format('F d, Y') }}</p>
        </div>
    </section>

    <section class="cp-page-body">
        <div class="cp-page-container">
            <article class="cp-page-card">
                <div class="cp-page-card-head">
                    <a href="{{ url('/') }}">@lang('general.Home')</a>
                    <span>{{ $page->title }}</span>
                </div>

                <div class="cp-page-content">
                    {!! $page->content !!}
                </div>
            </article>
        </div>
    </section>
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
                <a href="{{ url('/') }}" class="cp-nifty-footer-brand">{{ setting('app.name', 'HexaTheme') }} &nearr;</a>

                <nav class="cp-nifty-footer-links" aria-label="Footer links">
                    <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>
                    <a href="{{ url('/terms') }}">Terms of Service</a>
                    <a href="{{ url('/refund-policy') }}">Refund Policy</a>
                </nav>
            </div>
        </div>

        <div class="cp-nifty-footer-bottom">
            <span>&copy; {{ date('Y') }} {{ setting('app.name', 'HexaTheme') }}. All rights reserved.</span>
            <span class="cp-nifty-footer-made">Made with <span class="cp-nifty-footer-heart">&hearts;</span> by {{ setting('app.name', 'HexaTheme') }}</span>
        </div>
    </div>
</footer>
@endsection
