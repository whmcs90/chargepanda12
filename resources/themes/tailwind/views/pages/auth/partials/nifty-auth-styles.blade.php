@once
    <style>
        body > header,
        body > footer,
        body .cp-nifty-header,
        body #mobile-menu,
        body footer:not(.cp-auth-keep) {
            display: none !important;
        }

        .cp-auth-page {
            --cp-auth-ink: #171326;
            --cp-auth-muted: #5c6473;
            --cp-auth-green: #007b5f;
            --cp-auth-soft: #f3f2ef;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 56px 24px;
            background: var(--cp-auth-soft);
            color: var(--cp-auth-ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .cp-auth-shell {
            width: min(100%, 1120px);
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(360px, 480px);
            gap: 0;
            border: 1.5px solid var(--cp-auth-ink);
            background: #fff;
        }

        .cp-auth-page--register .cp-auth-shell {
            width: min(100%, 1240px);
            grid-template-columns: minmax(320px, .82fr) minmax(520px, 1fr);
        }

        .cp-auth-intro {
            min-height: 620px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 54px;
            background: #000;
            color: #fff;
        }

        .cp-auth-brand {
            color: #fff;
            font-size: 22px;
            font-weight: 900;
            text-decoration: none;
        }

        .cp-auth-kicker {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 22px;
            color: var(--cp-auth-green);
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .cp-auth-kicker:before {
            content: "";
            width: 42px;
            height: 1px;
            background: var(--cp-auth-green);
        }

        .cp-auth-title {
            max-width: 560px;
            margin: 0;
            color: #fff;
            font-size: clamp(30px, 3.2vw, 48px);
            font-weight: 900;
            line-height: 1.02;
            letter-spacing: 0;
        }

        .cp-auth-copy {
            max-width: 450px;
            margin: 24px 0 0;
            color: rgba(255,255,255,.78);
            font-size: 16px;
            line-height: 1.65;
        }

        .cp-auth-note {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255,255,255,.82);
            font-size: 13px;
            font-weight: 700;
        }

        .cp-auth-note .material-symbols-outlined {
            color: var(--cp-auth-green);
            font-size: 22px;
            font-variation-settings: "FILL" 1, "wght" 700, "GRAD" 0, "opsz" 20;
        }

        .cp-auth-card {
            padding: 50px;
            background: #fff;
        }

        .cp-auth-card > .text-center,
        .cp-auth-heading {
            text-align: left;
            margin-bottom: 30px;
        }

        .cp-auth-card h1,
        .cp-auth-card h2 {
            margin: 0 0 8px;
            color: var(--cp-auth-ink) !important;
            font-size: clamp(30px, 3vw, 44px) !important;
            font-weight: 900 !important;
            line-height: 1 !important;
            letter-spacing: 0 !important;
        }

        .cp-auth-card p {
            color: var(--cp-auth-muted);
        }

        .cp-auth-card label {
            color: var(--cp-auth-ink) !important;
            font-size: 12px !important;
            font-weight: 900 !important;
        }

        .cp-auth-card input:not([type="checkbox"]),
        .cp-auth-card select,
        .cp-auth-card textarea {
            width: 100%;
            min-height: 44px;
            border: 1.5px solid var(--cp-auth-ink) !important;
            border-radius: 4px !important;
            background: #fff !important;
            color: var(--cp-auth-ink) !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            box-shadow: none !important;
        }

        .cp-auth-card textarea {
            min-height: 98px;
        }

        .cp-auth-card input:focus,
        .cp-auth-card select:focus,
        .cp-auth-card textarea:focus {
            outline: none !important;
            border-color: var(--cp-auth-green) !important;
            box-shadow: 0 0 0 3px rgba(0,123,95,.12) !important;
        }

        .cp-auth-card button[type="submit"] {
            min-height: 48px;
            border-radius: 4px !important;
            background: var(--cp-auth-green) !important;
            color: #fff !important;
            font-size: 14px !important;
            font-weight: 800 !important;
            box-shadow: none !important;
        }

        .cp-auth-card a {
            color: var(--cp-auth-green) !important;
            font-weight: 800;
        }

        .cp-auth-card .rounded-2xl,
        .cp-auth-card .rounded-xl,
        .cp-auth-card .rounded-lg {
            border-radius: 4px !important;
        }

        .cp-auth-card .shadow-lg,
        .cp-auth-card .shadow-soft {
            box-shadow: none !important;
        }

        @media (max-width: 980px) {
            .cp-auth-page {
                align-items: flex-start;
                padding: 24px 16px;
            }

            .cp-auth-shell,
            .cp-auth-page--register .cp-auth-shell {
                grid-template-columns: 1fr;
            }

            .cp-auth-intro {
                min-height: auto;
                padding: 34px 28px;
                gap: 42px;
            }

            .cp-auth-title {
                font-size: clamp(30px, 10vw, 42px);
            }

            .cp-auth-card {
                padding: 30px 22px;
            }
        }
    </style>
@endonce
