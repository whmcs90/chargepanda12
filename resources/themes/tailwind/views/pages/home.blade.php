@extends('theme::layouts.app')

@section('content')
    @once
        <style>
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

            @media (max-width: 760px) {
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

                .cp-nifty-footer-made {
                    display: block;
                    margin-top: 18px;
                    text-align: left;
                }
            }
        </style>
    @endonce

    @foreach($sections as $section)
        @if($section['is_visible'] && ($section['slug'] ?? '') !== 'blog')
            @include('theme::pages.partials.home.' . $section['slug'])
        @endif
    @endforeach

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
