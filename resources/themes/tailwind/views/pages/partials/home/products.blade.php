@once
    <style>
        .cp-nifty-products {
            background: #f3f2ef;
            color: #171326;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            padding: 92px 0 0;
        }

        .cp-nifty-container {
            width: min(100% - 96px, 1760px);
            margin: 0 auto;
        }

        .cp-nifty-section-title {
            max-width: 680px;
            margin: 0 auto 64px;
            color: #171326;
            font-size: clamp(44px, 4.8vw, 72px);
            font-weight: 900;
            letter-spacing: -0.045em;
            line-height: 0.94;
            text-align: center;
        }

        .cp-nifty-testimonial-title {
            font-size: clamp(30px, 3.1vw, 46px);
            line-height: 1;
            margin-bottom: 42px;
        }

        .cp-nifty-solutions-title {
            font-size: clamp(30px, 3.2vw, 48px);
            line-height: 1;
            margin-bottom: 42px;
        }

        .cp-nifty-browse-title {
            font-size: clamp(30px, 3.2vw, 48px);
            line-height: 1;
            margin-bottom: 46px;
        }

        #themes,
        #features,
        #testimonials,
        #faqs {
            scroll-margin-top: 90px;
        }

        .cp-nifty-showcase-wrap {
            position: relative;
            margin-bottom: 36px;
        }

        .cp-nifty-slider-controls {
            position: absolute;
            right: 4px;
            top: -48px;
            display: flex;
            align-items: center;
            border: 2px solid #171326;
            background: #f3f2ef;
            z-index: 2;
        }

        .cp-nifty-slider-controls button {
            display: inline-flex;
            width: 46px;
            height: 38px;
            align-items: center;
            justify-content: center;
            border: 0;
            border-right: 2px solid #171326;
            background: transparent;
            color: #171326;
            cursor: pointer;
        }

        .cp-nifty-slider-controls button:last-child {
            border-right: 0;
        }

        .cp-nifty-slider-controls .material-symbols-outlined {
            font-size: 31px;
            font-weight: 700;
        }

        .cp-nifty-showcase {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            overflow-y: hidden;
            scroll-behavior: smooth;
            scroll-snap-type: x mandatory;
            scrollbar-width: none;
            -ms-overflow-style: none;
            cursor: grab;
        }

        .cp-nifty-showcase::-webkit-scrollbar {
            display: none;
        }

        .cp-nifty-showcase.is-dragging {
            cursor: grabbing;
            scroll-snap-type: none;
        }

        .cp-nifty-showcase > * {
            flex: 0 0 min(868px, calc((100% - 16px) / 2));
            scroll-snap-align: start;
        }

        .cp-nifty-showcase .cp-product-card {
            min-height: 450px;
            border-width: 1.5px;
        }

        .cp-nifty-showcase .cp-product-card-media {
            min-height: 450px;
        }

        .cp-nifty-showcase .cp-product-card-media img {
            min-height: 450px;
        }

        .cp-nifty-showcase .cp-product-card-badge {
            top: 64px;
            left: 48px;
            max-width: calc(100% - 96px);
            font-size: clamp(32px, 2.6vw, 52px);
            line-height: .98;
        }

        .cp-nifty-showcase .cp-product-card-body {
            padding: 24px;
            border-left-width: 1.5px;
        }

        .cp-nifty-showcase .cp-product-card-title {
            margin-bottom: 24px;
            font-size: clamp(22px, 1.5vw, 29px);
            line-height: 1;
        }

        .cp-nifty-showcase .cp-product-card-table {
            margin-bottom: 42px;
            font-size: 15px;
        }

        .cp-nifty-showcase .cp-product-card-table td {
            padding: 10px 0;
        }

        .cp-nifty-showcase .cp-product-card-desc {
            display: none;
        }

        .cp-nifty-showcase .cp-product-card-actions {
            gap: 9px;
        }

        .cp-nifty-showcase .cp-product-card-button {
            min-height: 46px;
            font-size: 14px;
        }

        .cp-nifty-showcase .cp-product-card-button .material-symbols-outlined {
            font-size: 18px;
        }

        .cp-nifty-quality {
            display: flex;
            justify-content: center;
            gap: 38px;
            flex-wrap: wrap;
            margin-bottom: 96px;
            color: #007b5f;
            font-size: 18px;
            font-weight: 800;
        }

        .cp-nifty-quality span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .cp-nifty-dot {
            width: 20px;
            height: 20px;
            border: 2px solid #171326;
            border-radius: 999px;
            background: #007b5f;
            position: relative;
        }

        .cp-nifty-dot:after {
            content: "";
            position: absolute;
            left: 5px;
            top: 3px;
            width: 5px;
            height: 9px;
            border: solid #fff;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        .cp-nifty-features {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            grid-template-rows: 200px 200px 200px;
            gap: 12px;
            margin-bottom: 92px;
        }

        .cp-nifty-feature {
            padding: 20px;
            border: 2px solid #171326;
            border-radius: 7px;
            overflow: hidden;
            position: relative;
        }

        .cp-nifty-feature h3 {
            margin: 0 0 14px;
            max-width: 330px;
            color: #171326;
            font-size: 28px;
            font-weight: 900;
            letter-spacing: -0.035em;
            line-height: .95;
            position: relative;
            z-index: 2;
        }

        .cp-nifty-feature p {
            margin: 0;
            max-width: 390px;
            color: #2f3340;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.35;
            position: relative;
            z-index: 2;
        }

        .cp-nifty-vector {
            position: absolute;
            z-index: 1;
            display: block;
            object-fit: contain;
            pointer-events: none;
            user-select: none;
        }

        .cp-nifty-vector-responsive {
            right: 42px;
            bottom: 0;
            width: min(38%, 220px);
            height: 190px;
        }

        .cp-nifty-vector-language {
            right: 0;
            bottom: 0;
            width: min(42%, 270px);
            height: 200px;
        }

        .cp-nifty-vector-support {
            left: -18px;
            bottom: -10px;
            width: 112%;
            height: 300px;
        }

        .cp-nifty-vector-docs {
            left: 42px;
            right: 42px;
            bottom: -32px;
            width: calc(100% - 84px);
            height: 330px;
        }

        .cp-nifty-vector-seo {
            left: 54px;
            right: 54px;
            bottom: 0;
            width: calc(100% - 108px);
            height: 285px;
        }

        .cp-nifty-vector-updates {
            right: 18px;
            bottom: -34px;
            width: min(66%, 270px);
            height: 140px;
        }

        .cp-nifty-feature-yellow {
            grid-column: 1 / 5;
            grid-row: 1 / 2;
            background: #ffd43a;
            padding-top: 58px;
        }

        .cp-nifty-feature-coral {
            grid-column: 5 / 10;
            grid-row: 1 / 2;
            background: #ff826f;
            padding-top: 58px;
        }

        .cp-nifty-feature-blue {
            grid-column: 1 / 4;
            grid-row: 2 / 4;
            background: #a6b9f1;
        }

        .cp-nifty-feature-pink {
            grid-column: 4 / 10;
            grid-row: 2 / 4;
            background: #f093dc;
        }

        .cp-nifty-feature-mint {
            grid-column: 10 / 13;
            grid-row: 1 / 3;
            background: #c4dfc5;
        }

        .cp-nifty-feature-red {
            grid-column: 10 / 13;
            grid-row: 3 / 4;
            background: #e95f4f;
            padding-top: 22px;
        }

        .cp-nifty-feature-mint h3,
        .cp-nifty-feature-red h3 {
            font-size: 31px;
        }

        .cp-nifty-plant {
            position: absolute;
            right: 76px;
            bottom: 16px;
            width: 150px;
            height: 198px;
        }

        .cp-nifty-plant:before,
        .cp-nifty-plant:after {
            content: "";
            position: absolute;
            bottom: 0;
            width: 3px;
            height: 196px;
            background: #171326;
            transform-origin: bottom;
        }

        .cp-nifty-plant:before {
            left: 64px;
            transform: rotate(-8deg);
        }

        .cp-nifty-plant:after {
            left: 100px;
            transform: rotate(14deg);
        }

        .cp-nifty-leaf {
            position: absolute;
            width: 62px;
            height: 28px;
            border: 3px solid #171326;
            border-right: 0;
            border-bottom: 0;
            border-radius: 100% 0 0 0;
            transform: rotate(-35deg);
        }

        .cp-nifty-leaf:nth-child(1) { left: 8px; top: 34px; }
        .cp-nifty-leaf:nth-child(2) { left: 80px; top: 54px; transform: scaleX(-1) rotate(-35deg); }
        .cp-nifty-leaf:nth-child(3) { left: 22px; top: 104px; transform: rotate(-18deg); }

        .cp-nifty-plant .cp-nifty-leaf:after {
            content: "";
            position: absolute;
            left: 12px;
            top: 8px;
            width: 54px;
            border-top: 2px solid #171326;
            transform: rotate(18deg);
        }

        .cp-nifty-mascot {
            position: absolute;
            right: -2px;
            bottom: -6px;
            width: 230px;
            height: 192px;
        }

        .cp-nifty-mascot-body {
            position: absolute;
            right: 0;
            bottom: 0;
            width: 145px;
            height: 158px;
            border: 3px solid #171326;
            border-radius: 48% 45% 8px 36px;
            background: #fff;
        }

        .cp-nifty-mascot-head {
            position: absolute;
            right: 112px;
            top: 18px;
            width: 70px;
            height: 72px;
            border: 3px solid #171326;
            border-radius: 52% 44% 55% 45%;
            background: #fff;
            transform: rotate(-25deg);
        }

        .cp-nifty-mascot-head:before,
        .cp-nifty-mascot-head:after {
            content: "";
            position: absolute;
            top: -22px;
            width: 28px;
            height: 42px;
            border: 3px solid #171326;
            border-bottom: 0;
            border-radius: 18px 18px 0 0;
            background: #fff;
        }

        .cp-nifty-mascot-head:before { left: 2px; transform: rotate(-36deg); }
        .cp-nifty-mascot-head:after { right: -4px; transform: rotate(40deg); }

        .cp-nifty-mascot-eye {
            position: absolute;
            left: 22px;
            top: 30px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #171326;
        }

        .cp-nifty-mascot-eye:after {
            content: "";
            position: absolute;
            left: 24px;
            top: 1px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #171326;
        }

        .cp-nifty-art-plane {
            position: absolute;
            left: -46px;
            bottom: -44px;
            width: 316px;
            height: 152px;
            border: 3px solid #171326;
            border-radius: 55% 45% 50% 50%;
            transform: rotate(-29deg);
            background: #eef3ff;
        }

        .cp-nifty-art-plane:before {
            content: "";
            position: absolute;
            right: 20px;
            top: 22px;
            width: 36px;
            height: 48px;
            border: 5px solid #2b57d9;
            border-left: 0;
            border-radius: 0 70% 70% 0;
        }

        .cp-nifty-art-plane:after {
            content: "";
            position: absolute;
            left: 74px;
            top: 62px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #4776ff;
            box-shadow: 44px -20px 0 #4776ff, 85px -35px 0 #4776ff, 125px -45px 0 #4776ff;
            border: 3px solid #171326;
        }

        .cp-nifty-plane-wing {
            position: absolute;
            left: 144px;
            bottom: 14px;
            width: 122px;
            height: 82px;
            border: 3px solid #171326;
            border-top: 0;
            border-radius: 0 0 50% 50%;
            transform: rotate(-28deg);
            background: #dfe8ff;
        }

        .cp-nifty-browser {
            position: absolute;
            left: 44px;
            right: 44px;
            bottom: -80px;
            height: 376px;
            border: 3px solid #171326;
            border-radius: 22px 22px 0 0;
            background: #fff8f7;
        }

        .cp-nifty-browser:before {
            content: "";
            display: block;
            height: 38px;
            border-bottom: 3px solid #171326;
            background: #fff;
        }

        .cp-nifty-browser:after {
            content: "";
            position: absolute;
            left: 80px;
            right: 80px;
            top: 70px;
            height: 36px;
            border: 3px solid #171326;
            border-radius: 20px;
            background: #fff;
        }

        .cp-nifty-browser-grid {
            position: absolute;
            left: 58px;
            right: 58px;
            top: 142px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .cp-nifty-browser-grid i {
            display: block;
            height: 160px;
            border-radius: 16px;
            background: #ffd3cd;
        }

        .cp-nifty-seo {
            position: absolute;
            left: 84px;
            right: 84px;
            bottom: 28px;
            height: 214px;
            border: 7px solid #171326;
            border-radius: 7px;
            background: #dff0df;
            transform: rotate(-2deg);
        }

        .cp-nifty-seo:before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 40px;
            border-top: 7px solid #171326;
            box-shadow: 22px -22px 0 -18px #171326, 50px -22px 0 -18px #171326, 78px -22px 0 -18px #171326;
        }

        .cp-nifty-seo-chart {
            position: absolute;
            left: 34px;
            right: 36px;
            top: 82px;
            height: 68px;
            border: 7px solid #171326;
            border-top: 0;
            border-right: 0;
            border-radius: 0 0 0 42px;
            transform: skewX(-18deg);
        }

        .cp-nifty-seo-chart:after {
            content: "";
            position: absolute;
            right: -16px;
            top: -46px;
            width: 42px;
            height: 42px;
            border: 7px solid #171326;
            border-radius: 50%;
            transform: skewX(18deg);
        }

        .cp-nifty-box {
            position: absolute;
            left: 80px;
            bottom: -14px;
            width: 176px;
            height: 98px;
            background: #ffd43a;
            border: 3px solid #171326;
            transform: perspective(130px) rotateX(12deg);
        }

        .cp-nifty-box:before {
            content: "";
            position: absolute;
            left: -24px;
            right: -24px;
            top: -52px;
            height: 54px;
            background: #ffcf2d;
            border: 3px solid #171326;
            transform: skewX(-18deg);
        }

        .cp-nifty-box:after {
            content: "";
            position: absolute;
            left: 156px;
            bottom: -4px;
            width: 120px;
            height: 64px;
            border: 3px solid #171326;
            background: #ffc022;
            box-shadow: inset 22px 0 0 #ffc022, inset 24px 0 0 #171326, inset 24px 0 0 #171326;
        }

        .cp-nifty-testimonials {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 84px;
        }

        .cp-nifty-quote {
            display: flex;
            min-height: 190px;
            flex-direction: column;
            padding: 20px;
            border: 1.5px solid #171326;
            border-radius: 5px;
            background: #fff;
        }

        .cp-nifty-quote-mark {
            display: block;
            margin-bottom: 8px;
            color: #171326;
            font-size: 28px;
            font-weight: 900;
            line-height: .7;
        }

        .cp-nifty-quote p {
            margin: 0 0 24px;
            color: #343746;
            font-size: 13px;
            line-height: 1.5;
        }

        .cp-nifty-quote-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: auto;
            border-top: 1px solid #9b9b94;
            padding-top: 16px;
            font-size: 12px;
            font-weight: 900;
        }

        .cp-nifty-reviewer {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
        }

        .cp-nifty-reviewer-text {
            display: grid;
            gap: 2px;
        }

        .cp-nifty-reviewer-text strong,
        .cp-nifty-reviewer-text span {
            display: block;
            line-height: 1.1;
        }

        .cp-nifty-reviewer-text span {
            font-weight: 500;
        }

        .cp-nifty-reviewer-icon {
            display: inline-flex;
            width: 26px;
            height: 26px;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
            border-radius: 50%;
            background: #007b5f;
            color: #fff;
            font-size: 15px;
            font-weight: 900;
        }

        .cp-nifty-reviewer-icon::before {
            content: "\2726";
        }

        .cp-nifty-stars {
            color: #007b5f;
            letter-spacing: 2px;
            white-space: nowrap;
        }

        .cp-nifty-stars::before {
            content: "\2605\2605\2605\2605\2605";
        }

        .cp-nifty-testimonials {
            display: none !important;
        }

        .cp-nifty-testimonials-v2 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 84px;
        }

        @media (max-width: 980px) {
            .cp-nifty-testimonials-v2 {
                grid-template-columns: 1fr;
            }
        }

        .cp-nifty-faq {
            padding: 18px 0 84px;
        }

        .cp-nifty-faq:not(.cp-nifty-faq-new) {
            display: none !important;
        }

        .cp-nifty-faq-new > .cp-nifty-section-title {
            font-size: clamp(30px, 3.1vw, 46px);
            line-height: 1;
            margin-bottom: 42px;
        }

        .cp-nifty-cta {
            display: none !important;
        }

        .cp-nifty-faq-row {
            border-top: 1px solid #171326;
        }

        .cp-nifty-faq-button {
            display: grid;
            grid-template-columns: 54px 1fr 24px;
            align-items: center;
            width: 100%;
            min-height: 74px;
            padding: 0;
            border: 0;
            background: transparent;
            color: #171326;
            font-size: 18px;
            font-weight: 800;
            text-align: left;
            cursor: pointer;
        }

        .cp-nifty-faq-row:last-child {
            border-bottom: 1px solid #171326;
        }

        .cp-nifty-faq-number {
            font-size: 15px;
            font-weight: 900;
        }

        .cp-nifty-faq-arrow {
            justify-self: end;
            font-size: 20px;
            transition: transform .2s ease;
        }

        .cp-nifty-faq-row.is-open .cp-nifty-faq-arrow {
            transform: rotate(90deg);
        }

        .cp-nifty-faq-answer {
            display: none;
            max-width: 880px;
            padding: 0 56px 26px 54px;
            color: #4e5362;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.7;
        }

        .cp-nifty-faq-row.is-open .cp-nifty-faq-answer {
            display: block;
        }

        .cp-nifty-cta {
            background: #050505;
            color: #fff;
            padding: 52px 0 30px;
        }

        .cp-nifty-cta-inner {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 32px;
            border-bottom: 1px solid rgba(255,255,255,.12);
            padding-bottom: 38px;
        }

        .cp-nifty-cta h2 {
            margin: 0;
            max-width: 520px;
            color: #fff;
            font-size: clamp(26px, 3vw, 42px);
            font-weight: 900;
            letter-spacing: -0.04em;
            line-height: .98;
        }

        .cp-nifty-cta a {
            color: #fff;
            font-size: 14px;
            font-weight: 900;
            text-decoration: none;
        }

        .cp-nifty-wordmark {
            margin-top: 24px;
            color: rgba(255,255,255,.28);
            font-size: clamp(56px, 16vw, 210px);
            font-weight: 900;
            line-height: .8;
            letter-spacing: -0.08em;
        }

        @media (max-width: 980px) {
            .cp-nifty-showcase,
            .cp-nifty-testimonials {
                grid-template-columns: 1fr;
            }

            .cp-nifty-features {
                grid-template-columns: 1fr 1fr;
                grid-template-rows: none;
            }

            .cp-nifty-feature-yellow,
            .cp-nifty-feature-coral,
            .cp-nifty-feature-blue,
            .cp-nifty-feature-pink,
            .cp-nifty-feature-mint,
            .cp-nifty-feature-red,
            .cp-nifty-feature-mint {
                grid-column: auto;
                grid-row: auto;
                min-height: 280px;
            }
        }

        @media (max-width: 640px) {
            .cp-nifty-products {
                padding-top: 56px;
            }

            .cp-nifty-container {
                width: min(100% - 32px, 1180px);
            }

            .cp-nifty-slider-controls {
                position: static;
                width: max-content;
                margin-left: auto;
                margin-bottom: 12px;
            }

            .cp-nifty-showcase {
                display: flex;
            }

            .cp-nifty-showcase > * {
                flex-basis: min(100%, 560px);
            }

            .cp-nifty-showcase .cp-product-card,
            .cp-nifty-showcase .cp-product-card-media,
            .cp-nifty-showcase .cp-product-card-media img {
                min-height: 300px;
            }

            .cp-nifty-showcase .cp-product-card,
            .cp-nifty-showcase .cp-product-card-media,
            .cp-nifty-showcase .cp-product-card-media img {
                min-height: 360px;
            }

            .cp-nifty-showcase .cp-product-card-badge {
                top: 34px;
                left: 28px;
                max-width: calc(100% - 56px);
            }

            .cp-nifty-features {
                grid-template-columns: 1fr;
            }

            .cp-nifty-feature-yellow,
            .cp-nifty-feature-coral,
            .cp-nifty-feature-blue,
            .cp-nifty-feature-pink,
            .cp-nifty-feature-mint,
            .cp-nifty-feature-red {
                min-height: 300px;
                padding-top: 24px;
            }

            .cp-nifty-feature-pink {
                min-height: 360px;
            }

            .cp-nifty-cta-inner {
                display: block;
            }

            .cp-nifty-cta a {
                display: inline-block;
                margin-top: 24px;
            }
        }
    </style>
@endonce

<section class="cp-nifty-products" id="themes">
    <div class="cp-nifty-container">
        <h2 class="cp-nifty-section-title cp-nifty-browse-title">Browse<br>High Quality<br>Templates Now</h2>

        <div class="cp-nifty-showcase-wrap">
            <div class="cp-nifty-slider-controls" aria-label="Product slider controls">
                <button type="button" aria-label="Previous products" data-home-products-scroll="prev">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>
                <button type="button" aria-label="Next products" data-home-products-scroll="next">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>
            </div>

            <div class="cp-nifty-showcase">
                @forelse($products as $product)
                    @include('theme::components.cards.product', ['product' => $product])
                @empty
                    <div class="cp-nifty-quote">
                        <p>@lang('home.No products found.')</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="cp-nifty-quality">
            <span><i class="cp-nifty-dot"></i> High Quality</span>
            <span><i class="cp-nifty-dot"></i> Responsive Design</span>
            <span><i class="cp-nifty-dot"></i> Easy Customization</span>
        </div>

        <h2 class="cp-nifty-section-title cp-nifty-solutions-title" id="features">Experience Modern Solutions That Drive Success</h2>

        <div class="cp-nifty-features">
            <div class="cp-nifty-feature cp-nifty-feature-yellow">
                <h3>Always Responsive</h3>
                <p>Designed to fit every screen, every time.</p>
                <img class="cp-nifty-vector cp-nifty-vector-responsive" src="{{ asset('images/vectors/01.webp') }}" alt="">
            </div>
            <div class="cp-nifty-feature cp-nifty-feature-coral">
                <h3>Language Aware System</h3>
                <p>Designs that adapt across every language.</p>
                <img class="cp-nifty-vector cp-nifty-vector-language" src="{{ asset('images/vectors/02.webp') }}" alt="">
            </div>
            <div class="cp-nifty-feature cp-nifty-feature-mint">
                <h3>SEO Optimized</h3>
                <p>Clean structure for better discoverability.</p>
                <img class="cp-nifty-vector cp-nifty-vector-seo" src="{{ asset('images/vectors/03.webp') }}" alt="">
            </div>
            <div class="cp-nifty-feature cp-nifty-feature-blue">
                <h3>Premium Support Access</h3>
                <p>Expert assistance, fast and reliable.</p>
                <img class="cp-nifty-vector cp-nifty-vector-support" src="{{ asset('images/vectors/04.webp') }}" alt="">
            </div>
            <div class="cp-nifty-feature cp-nifty-feature-pink">
                <h3>Detailed Documentation</h3>
                <p>Comprehensive resources for smooth development.</p>
                <img class="cp-nifty-vector cp-nifty-vector-docs" src="{{ asset('images/vectors/05.webp') }}" alt="">
            </div>
            <div class="cp-nifty-feature cp-nifty-feature-red">
                <h3>Free Updates</h3>
                <p>Regular improvements and new features.</p>
                <img class="cp-nifty-vector cp-nifty-vector-updates" src="{{ asset('images/vectors/06.webp') }}" alt="">
            </div>
        </div>

        <h2 class="cp-nifty-section-title cp-nifty-testimonial-title" id="testimonials">Trusted by<br>Hosting Providers<br>Worldwide</h2>

        <div class="cp-nifty-testimonials-v2">
            <div class="cp-nifty-quote">
                <span class="cp-nifty-quote-mark">&ldquo;</span>
                <p>"I don't understand what some people mean here exactly. I installed TheHost and I'm totally satisfied. What I got is exactly what I saw in the demo. Neither bug nor any error. I can only recommend it! Very well done professional template. Keep it up!"</p>
                <div class="cp-nifty-quote-footer"><span class="cp-nifty-reviewer"><i class="cp-nifty-reviewer-icon"></i><span class="cp-nifty-reviewer-text"><strong>Mehmet Gedik</strong><span>For Design Quality</span></span></span><span class="cp-nifty-stars"></span></div>
            </div>
            <div class="cp-nifty-quote">
                <span class="cp-nifty-quote-mark">&ldquo;</span>
                <p>"Great support when you have an issue with the theme, very friendly guy up-keeping a very high quality and well maintained web template and WHMCS theme."</p>
                <div class="cp-nifty-quote-footer"><span class="cp-nifty-reviewer"><i class="cp-nifty-reviewer-icon"></i><span class="cp-nifty-reviewer-text"><strong>ABRhosting</strong><span>For Customer Support</span></span></span><span class="cp-nifty-stars"></span></div>
            </div>
            <div class="cp-nifty-quote">
                <span class="cp-nifty-quote-mark">&ldquo;</span>
                <p>"Amazing template, comes with php version too which is amazing!!! Makes turning this into a server side supported site a breeze."</p>
                <div class="cp-nifty-quote-footer"><span class="cp-nifty-reviewer"><i class="cp-nifty-reviewer-icon"></i><span class="cp-nifty-reviewer-text"><strong>Drewbllc</strong><span>For Design Quality</span></span></span><span class="cp-nifty-stars"></span></div>
            </div>
            <div class="cp-nifty-quote">
                <span class="cp-nifty-quote-mark">&ldquo;</span>
                <p>"TheHost looks consistently amazing. The responsive design and quality coding standards meant we launched faster than we expected."</p>
                <div class="cp-nifty-quote-footer"><span class="cp-nifty-reviewer"><i class="cp-nifty-reviewer-icon"></i><span class="cp-nifty-reviewer-text"><strong>Lucas Brown</strong><span>For Design Quality</span></span></span><span class="cp-nifty-stars"></span></div>
            </div>
            <div class="cp-nifty-quote">
                <span class="cp-nifty-quote-mark">&ldquo;</span>
                <p>"TheHost completely transformed our hosting storefront. The modern aesthetics, clean layouts, and ease of customization make building a sleek site a breeze. WHMCS integration worked flawlessly from the outset. Really impressed!"</p>
                <div class="cp-nifty-quote-footer"><span class="cp-nifty-reviewer"><i class="cp-nifty-reviewer-icon"></i><span class="cp-nifty-reviewer-text"><strong>Fatima Ali</strong><span>For Design Quality</span></span></span><span class="cp-nifty-stars"></span></div>
            </div>
            <div class="cp-nifty-quote">
                <span class="cp-nifty-quote-mark">&ldquo;</span>
                <p>"Seamless WHMCS integration with pricing tables, compare layouts, and special offer blocks made our workflow smoother than ever. Everything from dynamic pricing to client area functions with precision. Excellent theme."</p>
                <div class="cp-nifty-quote-footer"><span class="cp-nifty-reviewer"><i class="cp-nifty-reviewer-icon"></i><span class="cp-nifty-reviewer-text"><strong>James Walker</strong><span>For Design Quality</span></span></span><span class="cp-nifty-stars"></span></div>
            </div>
            <div class="cp-nifty-quote">
                <span class="cp-nifty-quote-mark">&ldquo;</span>
                <p>"Our clients love the new portal design. Smooth navigation, clear pricing tables, and a modern look-exactly what we needed for our hosting business."</p>
                <div class="cp-nifty-quote-footer"><span class="cp-nifty-reviewer"><i class="cp-nifty-reviewer-icon"></i><span class="cp-nifty-reviewer-text"><strong>Ethan Parker</strong><span>For Customer Support</span></span></span><span class="cp-nifty-stars"></span></div>
            </div>
            <div class="cp-nifty-quote">
                <span class="cp-nifty-quote-mark">&ldquo;</span>
                <p>"The support team was incredibly helpful and quick to respond. They made sure every detail was perfect before launch. Truly top-level service!"</p>
                <div class="cp-nifty-quote-footer"><span class="cp-nifty-reviewer"><i class="cp-nifty-reviewer-icon"></i><span class="cp-nifty-reviewer-text"><strong>David Thompson</strong><span>For Customer Support</span></span></span><span class="cp-nifty-stars"></span></div>
            </div>
            <div class="cp-nifty-quote">
                <span class="cp-nifty-quote-mark">&ldquo;</span>
                <p>"The amount of features built in is amazing. Pricing tables, client area design, and the responsive layout made our WHMCS site look world-class."</p>
                <div class="cp-nifty-quote-footer"><span class="cp-nifty-reviewer"><i class="cp-nifty-reviewer-icon"></i><span class="cp-nifty-reviewer-text"><strong>William Harris</strong><span>For Customer Support</span></span></span><span class="cp-nifty-stars"></span></div>
            </div>
        </div>

        <div class="cp-nifty-testimonials">
            <div class="cp-nifty-quote">
                <p>"Clean templates, fast delivery, and a checkout experience that feels simple for our customers."</p>
                <div class="cp-nifty-quote-footer"><span class="cp-nifty-reviewer"><i class="cp-nifty-reviewer-icon">✦</i> Creative Studio</span><span class="cp-nifty-stars">★★★★★</span></div>
            </div>
            <div class="cp-nifty-quote">
                <p>"The product pages look professional and the download flow is exactly what we needed."</p>
                <div class="cp-nifty-quote-footer"><span class="cp-nifty-reviewer"><i class="cp-nifty-reviewer-icon">✦</i> Code Seller</span><span class="cp-nifty-stars">★★★★★</span></div>
            </div>
            <div class="cp-nifty-quote">
                <p>"A polished marketplace experience that makes our digital products feel premium."</p>
                <div class="cp-nifty-quote-footer"><span class="cp-nifty-reviewer"><i class="cp-nifty-reviewer-icon">✦</i> Marketplace Owner</span><span class="cp-nifty-stars">★★★★★</span></div>
            </div>
            <div class="cp-nifty-quote">
                <p>"We launched our resource shop faster than planned. The theme feels clean, sharp, and easy for customers to trust."</p>
                <div class="cp-nifty-quote-footer"><span class="cp-nifty-reviewer"><i class="cp-nifty-reviewer-icon">âœ¦</i> UI Kit Founder</span><span class="cp-nifty-stars">â˜…â˜…â˜…â˜…â˜…</span></div>
            </div>
            <div class="cp-nifty-quote">
                <p>"Product browsing, checkout, and delivery all feel smooth. It saved our team a lot of setup and design time."</p>
                <div class="cp-nifty-quote-footer"><span class="cp-nifty-reviewer"><i class="cp-nifty-reviewer-icon">âœ¦</i> SaaS Builder</span><span class="cp-nifty-stars">â˜…â˜…â˜…â˜…â˜…</span></div>
            </div>
            <div class="cp-nifty-quote">
                <p>"The layout gives our templates a premium feel without making the store difficult to manage or update."</p>
                <div class="cp-nifty-quote-footer"><span class="cp-nifty-reviewer"><i class="cp-nifty-reviewer-icon">âœ¦</i> Theme Studio</span><span class="cp-nifty-stars">â˜…â˜…â˜…â˜…â˜…</span></div>
            </div>
        </div>
        <div class="cp-nifty-faq cp-nifty-faq-new" id="faqs">
            <h2 class="cp-nifty-section-title">Frequently<br>Asked Questions</h2>
            <div class="cp-nifty-faq-row">
                <button class="cp-nifty-faq-button" type="button"><span class="cp-nifty-faq-number">01</span><span>What is HexaTheme?</span><span class="cp-nifty-faq-arrow">&rarr;</span></button>
                <div class="cp-nifty-faq-answer">HexaTheme is a creative hub for premium WHMCS templates and themes. We design, develop, and customize WHMCS solutions to help hosting providers and web companies create a professional online presence.</div>
            </div>
            <div class="cp-nifty-faq-row">
                <button class="cp-nifty-faq-button" type="button"><span class="cp-nifty-faq-number">02</span><span>Do I need a WHMCS license to use your themes?</span><span class="cp-nifty-faq-arrow">&rarr;</span></button>
                <div class="cp-nifty-faq-answer">Yes. HexaTheme provides themes and templates only. You'll need a valid WHMCS license from whmcs.com.</div>
            </div>
            <div class="cp-nifty-faq-row">
                <button class="cp-nifty-faq-button" type="button"><span class="cp-nifty-faq-number">03</span><span>Are your WHMCS themes responsive?</span><span class="cp-nifty-faq-arrow">&rarr;</span></button>
                <div class="cp-nifty-faq-answer">Absolutely. All our templates are fully responsive and optimized to work seamlessly across desktops, tablets, and mobile devices.</div>
            </div>
            <div class="cp-nifty-faq-row">
                <button class="cp-nifty-faq-button" type="button"><span class="cp-nifty-faq-number">04</span><span>Do you provide installation services?</span><span class="cp-nifty-faq-arrow">&rarr;</span></button>
                <div class="cp-nifty-faq-answer">Yes, we offer optional installation and setup services if you prefer a hands-off approach. Our team can install, configure, and even customize the theme for you.</div>
            </div>
            <div class="cp-nifty-faq-row">
                <button class="cp-nifty-faq-button" type="button"><span class="cp-nifty-faq-number">05</span><span>What kind of support do you provide?</span><span class="cp-nifty-faq-arrow">&rarr;</span></button>
                <div class="cp-nifty-faq-answer">Every purchase comes with dedicated customer support. We assist with installation issues, bug fixes, and guidance on using the theme. For advanced customizations, we also provide development services.</div>
            </div>
            <div class="cp-nifty-faq-row">
                <button class="cp-nifty-faq-button" type="button"><span class="cp-nifty-faq-number">06</span><span>Will future updates be included with my purchase?</span><span class="cp-nifty-faq-arrow">&rarr;</span></button>
                <div class="cp-nifty-faq-answer">Yes. You'll receive free lifetime updates for your purchased theme, ensuring compatibility with the latest version of WHMCS.</div>
            </div>
            <div class="cp-nifty-faq-row">
                <button class="cp-nifty-faq-button" type="button"><span class="cp-nifty-faq-number">07</span><span>Can you build a custom WHMCS theme from scratch?</span><span class="cp-nifty-faq-arrow">&rarr;</span></button>
                <div class="cp-nifty-faq-answer">Of course! If you need something unique for your hosting business, our team can design and develop a tailor-made WHMCS theme that matches your exact requirements.</div>
            </div>
        </div>

        <div class="cp-nifty-faq">
            <h2 class="cp-nifty-section-title">Frequently Asked Questions</h2>
            <div class="cp-nifty-faq-row"><span>01</span><span>What is HexaTheme?</span><span>→</span></div>
            <div class="cp-nifty-faq-row"><span>02</span><span>Do I receive files immediately after purchase?</span><span>→</span></div>
            <div class="cp-nifty-faq-row"><span>03</span><span>Are the products responsive?</span><span>→</span></div>
            <div class="cp-nifty-faq-row"><span>04</span><span>Do you provide support?</span><span>→</span></div>
            <div class="cp-nifty-faq-row"><span>05</span><span>Will future updates be included?</span><span>→</span></div>
        </div>
    </div>

    <div class="cp-nifty-cta">
        <div class="cp-nifty-container">
            <div class="cp-nifty-cta-inner">
                <h2>Interested in working together, Let's bring your vision to life, Let's talk.</h2>
                <a href="{{ route('frontend.products.all') }}">Browse Products →</a>
            </div>
            <div class="cp-nifty-wordmark">{{ setting('app.name', 'HexaTheme') }}</div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.cp-nifty-faq-new .cp-nifty-faq-button').forEach((button) => {
            button.addEventListener('click', () => {
                button.closest('.cp-nifty-faq-row')?.classList.toggle('is-open');
            });
        });

        const showcase = document.querySelector('.cp-nifty-showcase');
        const prev = document.querySelector('[data-home-products-scroll="prev"]');
        const next = document.querySelector('[data-home-products-scroll="next"]');

        if (!showcase || !prev || !next) {
            return;
        }

        const scrollAmount = () => Math.max(340, Math.floor(showcase.clientWidth * 0.72));

        prev.addEventListener('click', () => {
            showcase.scrollBy({ left: -scrollAmount(), behavior: 'smooth' });
        });

        next.addEventListener('click', () => {
            showcase.scrollBy({ left: scrollAmount(), behavior: 'smooth' });
        });

        let isDragging = false;
        let startX = 0;
        let scrollLeft = 0;

        showcase.addEventListener('pointerdown', (event) => {
            if (event.target.closest('a, button')) {
                return;
            }

            isDragging = true;
            startX = event.pageX;
            scrollLeft = showcase.scrollLeft;
            showcase.classList.add('is-dragging');
            showcase.setPointerCapture(event.pointerId);
        });

        showcase.addEventListener('pointermove', (event) => {
            if (!isDragging) {
                return;
            }

            event.preventDefault();
            showcase.scrollLeft = scrollLeft - (event.pageX - startX);
        });

        ['pointerup', 'pointercancel', 'pointerleave'].forEach((eventName) => {
            showcase.addEventListener(eventName, () => {
                isDragging = false;
                showcase.classList.remove('is-dragging');
            });
        });
    });
</script>
