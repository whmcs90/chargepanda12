@once
    <style>
        .cp-nifty-home {
            --cp-nifty-ink: #171326;
            --cp-nifty-muted: #5c6473;
            --cp-nifty-green: #007b5f;
            --cp-nifty-soft: #f3f2ef;
            --cp-nifty-line: #d8d8d3;
            color: var(--cp-nifty-ink);
            background: #fff;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .cp-nifty-container {
            width: min(100% - 96px, 1760px);
            margin: 0 auto;
        }

        .cp-nifty-hero {
            padding: 86px 0 86px;
            text-align: center;
            border-top: 3px solid var(--cp-nifty-green);
        }

        .cp-nifty-trust {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            margin-bottom: 26px;
            color: var(--cp-nifty-green);
            font-size: 15px;
            font-weight: 800;
            line-height: 1.1;
        }

        .cp-nifty-avatars {
            display: inline-flex;
            align-items: center;
        }

        .cp-nifty-avatar {
            display: inline-flex;
            width: 34px;
            height: 34px;
            align-items: center;
            justify-content: center;
            margin-left: -11px;
            border: 2px solid #fff;
            border-radius: 999px;
            background: var(--cp-nifty-green);
            color: #fff;
            font-size: 12px;
            font-weight: 900;
        }

        .cp-nifty-avatar .material-symbols-outlined {
            font-size: 21px;
            font-variation-settings: "FILL" 1, "wght" 700, "GRAD" 0, "opsz" 20;
        }

        .cp-nifty-avatar:first-child {
            margin-left: 0;
        }

        .cp-nifty-hero h1 {
            max-width: 880px;
            margin: 0 auto 24px;
            color: var(--cp-nifty-ink);
            font-size: clamp(40px, 4.6vw, 72px);
            font-weight: 900;
            letter-spacing: 0;
            line-height: 0.96;
        }

        .cp-nifty-hero p {
            max-width: 720px;
            margin: 0 auto 38px;
            color: var(--cp-nifty-muted);
            font-size: 20px;
            line-height: 1.55;
        }

        .cp-nifty-actions {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .cp-nifty-btn {
            display: inline-flex;
            min-height: 56px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 0 34px;
            border: 1px solid var(--cp-nifty-ink);
            border-radius: 4px;
            background: #fff;
            color: var(--cp-nifty-ink);
            font-size: 15px;
            font-weight: 800;
            text-decoration: none;
            transition: transform .2s ease, background .2s ease, color .2s ease;
        }

        .cp-nifty-btn:hover {
            transform: translateY(-2px);
        }

        .cp-nifty-btn-primary {
            border-color: var(--cp-nifty-green);
            background: var(--cp-nifty-green);
            color: #fff;
        }

        @media (max-width: 640px) {
            .cp-nifty-container {
                width: min(100% - 32px, 1180px);
            }

            .cp-nifty-hero {
                padding: 52px 0 56px;
            }

            .cp-nifty-actions {
                flex-direction: column;
            }

            .cp-nifty-btn {
                width: 100%;
            }
        }
    </style>
@endonce

<section class="cp-nifty-home cp-nifty-hero">
    <div class="cp-nifty-container">
        <div class="cp-nifty-trust">
            <span class="cp-nifty-avatars" aria-hidden="true">
                <span class="cp-nifty-avatar"><span class="material-symbols-outlined">person</span></span>
                <span class="cp-nifty-avatar"><span class="material-symbols-outlined">person</span></span>
                <span class="cp-nifty-avatar"><span class="material-symbols-outlined">person</span></span>
            </span>
            <span>Trusted by 500+ customers</span>
        </div>

        <h1>Collaborate with HexaTheme and start your digital business.</h1>
        <p>Your one-stop marketplace for premium digital products, templates, UI kits, scripts, and creator tools.</p>

        <div class="cp-nifty-actions">
            <button type="button" class="cp-nifty-btn" data-contact-open>Contact Us</button>
            <a href="{{ route('frontend.products.all') }}" class="cp-nifty-btn cp-nifty-btn-primary">
                Browse Theme
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>
    </div>

</section>
