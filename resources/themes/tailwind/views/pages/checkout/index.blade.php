@extends('theme::layouts.app', ['title' => __('checkout.title|Secure Checkout')])

@push('ch_header')
<style>
    #checkout-app.cp-checkout-page {
        background: #f3f2ef !important;
        color: #171326 !important;
        border-top: 4px solid #007b5f !important;
        padding-bottom: 70px !important;
    }

    #checkout-app .cp-checkout-container {
        width: min(100% - 96px, 1720px) !important;
        margin: 0 auto !important;
    }

    #checkout-app .cp-checkout-form {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr) 360px !important;
        gap: 0 !important;
        border: 1.5px solid #171326 !important;
        border-radius: 3px !important;
        background: #fff !important;
        overflow: visible !important;
        align-items: stretch !important;
    }

    #checkout-app .cp-checkout-left {
        display: grid !important;
        gap: 0 !important;
        background: #fff !important;
        min-width: 0 !important;
        width: auto !important;
        flex: none !important;
    }

    #checkout-app .cp-checkout-left > section {
        border: 0 !important;
        border-bottom: 1.5px solid #171326 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        background: #fff !important;
        padding: 0 !important;
        overflow: visible !important;
    }

    #checkout-app .cp-checkout-left > section > .flex:first-child,
    #checkout-app .cp-checkout-summary-card > h3 {
        margin: 0 !important;
        padding: 22px 26px !important;
        border-bottom: 1.5px solid #171326 !important;
    }

    #checkout-app .cp-checkout-left h2,
    #checkout-app .cp-checkout-summary-card h3 {
        color: #171326 !important;
        font-size: 24px !important;
        font-weight: 900 !important;
        letter-spacing: -0.035em !important;
        line-height: 1 !important;
    }

    #checkout-app .cp-checkout-right {
        border-left: 1.5px solid #171326 !important;
        background: #fff !important;
        min-width: 0 !important;
        align-self: stretch !important;
        width: auto !important;
        flex: none !important;
    }

    #checkout-app .cp-checkout-summary-card,
    #checkout-app .cp-checkout-trust-card {
        border: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        background: #fff !important;
    }

    #checkout-app input:not([type="radio"]):not([type="checkbox"]),
    #checkout-app select,
    #checkout-app textarea {
        min-height: 46px !important;
        border: 1.5px solid #171326 !important;
        border-radius: 3px !important;
        background: #fff !important;
        color: #171326 !important;
        box-shadow: none !important;
    }

    @media (max-width: 760px) {
        #checkout-app .cp-checkout-form {
            display: block !important;
            grid-template-columns: 1fr !important;
            overflow: visible !important;
        }

        #checkout-app .cp-checkout-right {
            border-left: 0 !important;
            border-top: 1.5px solid #171326 !important;
            width: 100% !important;
            flex: none !important;
        }

        #checkout-app .cp-checkout-left {
            width: 100% !important;
            flex: none !important;
            overflow: visible !important;
        }

        #checkout-app .cp-checkout-left > section,
        #checkout-app .cp-checkout-left > section > div {
            overflow: visible !important;
        }
    }

    @media (max-width: 720px) {
        #checkout-app .cp-checkout-container {
            width: min(100% - 32px, 1720px) !important;
        }
    }
</style>
@endpush

@section('content')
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

    html body .cp-checkout-hero-box h1 {
        font-size: clamp(32px, 3vw, 44px) !important;
        line-height: 1 !important;
        letter-spacing: 0 !important;
    }

    html body #checkout-app form.cp-checkout-form.cp-checkout-form {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr) 380px !important;
        align-items: stretch !important;
        gap: 0 !important;
        width: 100% !important;
        border: 1.5px solid #171326 !important;
        border-radius: 3px !important;
        background: #fff !important;
        overflow: visible !important;
    }

    html body #checkout-app .cp-checkout-left.cp-checkout-left {
        display: block !important;
        grid-column: 1 !important;
        grid-row: 1 !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0 !important;
        flex: none !important;
    }

    html body #checkout-app .cp-checkout-right.cp-checkout-right {
        display: block !important;
        grid-column: 2 !important;
        grid-row: 1 !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0 !important;
        flex: none !important;
        border-left: 1.5px solid #171326 !important;
    }

    html body #checkout-app .cp-checkout-left > section {
        border-left: 0 !important;
        border-right: 0 !important;
    }

    html body #checkout-app .cp-checkout-left > section:first-child {
        border-top: 0 !important;
    }

    html body #checkout-app .cp-checkout-left > section:last-child {
        border-bottom: 0 !important;
    }

    html body #checkout-app .cp-checkout-left > section:nth-of-type(2) > div:not(:first-child) {
        padding: 28px 24px 34px !important;
    }

    html body #checkout-app .cp-checkout-left > section:nth-of-type(2) label {
        margin: 0 !important;
    }

    html body #checkout-app .cp-checkout-left > section:first-child button {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: auto !important;
        min-width: 76px !important;
        min-height: 42px !important;
        margin-top: 14px !important;
        padding: 0 22px !important;
        visibility: visible !important;
        opacity: 1 !important;
        background: #007a5a !important;
        color: #ffffff !important;
        border: 0 !important;
        border-radius: 3px !important;
        font-weight: 800 !important;
    }

    html body #checkout-app .cp-checkout-right > div {
        position: sticky;
        top: 96px;
        padding: 30px 28px !important;
    }

    html body #checkout-app .cp-checkout-right .flex.items-center.gap-3.pt-24 {
        justify-content: center !important;
        text-align: center !important;
    }

    html body #checkout-app .cp-checkout-right .flex.items-center.gap-3.pt-24 .font-bold {
        font-size: 12px !important;
        line-height: 1.15 !important;
    }

    html body #checkout-app .cp-checkout-right .flex.items-center.gap-3.pt-24 .text-xs {
        font-size: 10px !important;
        line-height: 1.2 !important;
    }

    html body #checkout-app [class*="bg-blue-50"]:has(a[href*="login"]),
    html body #checkout-app [class*="bg-primary"]:has(a[href*="login"]) {
        background: #dfeee7 !important;
        border-color: #8fb9a5 !important;
        color: #173f32 !important;
    }

    html body #checkout-app [class*="bg-blue-50"]:has(a[href*="login"]) *,
    html body #checkout-app [class*="bg-primary"]:has(a[href*="login"]) * {
        color: #173f32 !important;
    }

    html body #checkout-app [class*="bg-blue-50"]:has(a[href*="login"]) a,
    html body #checkout-app [class*="bg-primary"]:has(a[href*="login"]) a {
        color: #007a5a !important;
        font-weight: 800 !important;
    }

    html body #checkout-app input,
    html body #checkout-app select,
    html body #checkout-app textarea {
        min-height: 46px;
    }

    @media (max-width: 900px) {
        html body #checkout-app form.cp-checkout-form.cp-checkout-form {
            display: block !important;
            grid-template-columns: 1fr !important;
            overflow: visible !important;
        }

        html body #checkout-app form.cp-checkout-form[style] {
            display: block !important;
            grid-template-columns: 1fr !important;
        }

        html body #checkout-app .cp-checkout-left.cp-checkout-left,
        html body #checkout-app .cp-checkout-right.cp-checkout-right {
            grid-column: auto !important;
            grid-row: auto !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        html body #checkout-app .cp-checkout-right.cp-checkout-right {
            border-left: 0 !important;
            border-top: 1.5px solid #171326 !important;
        }

        html body #checkout-app .cp-checkout-right > div {
            position: static;
            padding: 24px 20px !important;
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
@once
<style>
    .cp-checkout-page {
        --cp-ink: #171326;
        --cp-muted: #4e5362;
        --cp-green: #007b5f;
        --cp-soft: #f3f2ef;
        background: var(--cp-soft);
        color: var(--cp-ink);
        font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        border-top: 4px solid var(--cp-green);
        padding-bottom: 70px;
    }

    .cp-checkout-container {
        width: min(100% - 96px, 1720px);
        margin: 0 auto;
    }

    .cp-checkout-hero {
        padding: 42px 0 24px;
    }

    .cp-checkout-hero-box {
        border: 1.5px solid var(--cp-ink);
        border-radius: 3px;
        background: #fff;
        padding: 40px 52px;
    }

    .cp-checkout-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        color: var(--cp-green);
        font-size: 13px;
        font-weight: 900;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .cp-checkout-eyebrow:before {
        content: "";
        width: 42px;
        height: 2px;
        background: var(--cp-green);
    }

    .cp-checkout-hero h1 {
        max-width: 740px;
        margin: 0 0 14px;
        color: #000;
        font-size: clamp(40px, 4.1vw, 68px);
        font-weight: 900;
        letter-spacing: -0.055em;
        line-height: .95;
    }

    .cp-checkout-hero p {
        max-width: 680px;
        margin: 0;
        color: var(--cp-muted);
        font-size: 17px;
        font-weight: 600;
        line-height: 1.55;
    }

    .cp-checkout-notice,
    .cp-checkout-error {
        width: min(100% - 96px, 1720px);
        margin: 0 auto 16px;
        border: 1.5px solid var(--cp-ink);
        border-radius: 3px;
        background: #fff;
        color: var(--cp-ink);
        padding: 18px 22px;
        font-size: 14px;
        line-height: 1.55;
    }

    .cp-checkout-error {
        border-color: #b42318;
        color: #b42318;
    }

    .cp-checkout-form {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 360px;
        gap: 0;
        align-items: stretch;
        margin-bottom: 68px;
        border: 1.5px solid var(--cp-ink);
        border-radius: 3px;
        background: #fff;
        overflow: visible;
    }

    .cp-checkout-left {
        display: grid;
        gap: 0;
        min-width: 0;
        background: #fff;
    }

    .cp-checkout-left > section,
    .cp-checkout-summary-card,
    .cp-checkout-trust-card {
        border: 0 !important;
        border-radius: 0 !important;
        background: #fff !important;
        box-shadow: none !important;
        color: var(--cp-ink);
    }

    .cp-checkout-left > section {
        padding: 0 !important;
        overflow: visible;
        border-bottom: 1.5px solid var(--cp-ink) !important;
    }

    .cp-checkout-left > section:last-child {
        border-bottom: 0 !important;
    }

    .cp-checkout-left > section > .flex:first-child {
        margin: 0 !important;
        padding: 22px 26px;
        border-bottom: 1.5px solid var(--cp-ink);
    }

    .cp-checkout-left > section > .flex:first-child > div:first-child {
        width: 36px !important;
        height: 36px !important;
        border: 1.5px solid var(--cp-ink);
        border-radius: 50% !important;
        background: var(--cp-green) !important;
        color: #fff !important;
        font-size: 16px !important;
        font-weight: 900 !important;
        flex: 0 0 auto;
    }

    .cp-checkout-left h2,
    .cp-checkout-summary-card h3 {
        color: var(--cp-ink) !important;
        font-size: 24px !important;
        font-weight: 900 !important;
        letter-spacing: -0.035em;
        line-height: 1 !important;
    }

    .cp-checkout-left section > div:not(.flex:first-child) {
        padding-left: 26px;
        padding-right: 26px;
    }

    .cp-checkout-left section > .grid,
    .cp-checkout-left section > .space-y-4,
    .cp-checkout-left section > p,
    .cp-checkout-left section > div[v-for],
    .cp-checkout-left section > div[v-if] {
        padding-bottom: 28px;
    }

    .cp-checkout-left section > .grid {
        padding-top: 22px;
        padding-bottom: 24px;
    }

    .cp-checkout-left section > p {
        padding-top: 26px;
    }

    .cp-checkout-page label {
        color: var(--cp-ink) !important;
        font-size: 13px !important;
        font-weight: 900 !important;
    }

    .cp-checkout-page input:not([type="radio"]):not([type="checkbox"]),
    .cp-checkout-page select,
    .cp-checkout-page textarea {
        min-height: 46px;
        border: 1.5px solid #171326 !important;
        border-radius: 3px !important;
        background: #fff !important;
        color: var(--cp-ink) !important;
        font-size: 14px !important;
        font-weight: 600;
        outline: none;
        box-shadow: none !important;
    }

    .cp-checkout-page textarea {
        min-height: 108px;
    }

    .cp-checkout-page input:focus,
    .cp-checkout-page select:focus,
    .cp-checkout-page textarea:focus {
        border-color: var(--cp-green) !important;
    }

    .cp-checkout-page button,
    .cp-checkout-page .cp-checkout-button {
        border-radius: 3px !important;
        font-weight: 900 !important;
    }

    .cp-checkout-page button[type="submit"],
    .cp-checkout-page .bg-primary {
        background: var(--cp-green) !important;
        color: #fff !important;
    }

    .cp-checkout-summary-card {
        padding: 0 !important;
        overflow: hidden;
        border-bottom: 1.5px solid var(--cp-ink) !important;
    }

    .cp-checkout-summary-card > h3 {
        margin: 0 !important;
        padding: 22px 22px;
        border-bottom: 1.5px solid var(--cp-ink);
    }

    .cp-checkout-summary-card > div,
    .cp-checkout-summary-card > button,
    .cp-checkout-summary-card > p {
        margin-left: 22px !important;
        margin-right: 22px !important;
    }

    .cp-checkout-summary-card > div:first-of-type {
        margin-top: 26px !important;
    }

    .cp-checkout-summary-card > p:last-child {
        margin-bottom: 24px !important;
    }

    .cp-checkout-summary-card button[type="submit"] {
        min-height: 56px;
        border: 1.5px solid var(--cp-green);
        margin-bottom: 16px !important;
    }

    .cp-checkout-summary-card .border-t {
        border-top: 1.5px solid var(--cp-ink) !important;
    }

    .cp-checkout-trust-card {
        padding: 24px 28px !important;
    }

    .cp-checkout-right {
        min-width: 0;
        border-left: 1.5px solid var(--cp-ink);
        background: #fff;
        align-self: stretch;
    }

    .cp-checkout-right .sticky {
        top: 92px;
        position: sticky;
        display: grid;
        gap: 0 !important;
        align-content: start;
    }

    .cp-checkout-summary-card > div.space-y-4 {
        margin-bottom: 20px !important;
    }

    .cp-checkout-summary-card .size-12 {
        width: 42px !important;
        height: 42px !important;
    }

    .cp-checkout-summary-card button[type="submit"] {
        width: calc(100% - 44px) !important;
    }

    .cp-checkout-trust-card {
        border-top: 1.5px solid var(--cp-ink) !important;
        margin-top: 0 !important;
    }

    .cp-checkout-payment-options > label > div {
        border: 1.5px solid var(--cp-ink) !important;
        border-radius: 3px !important;
        background: #fff;
    }

    .cp-checkout-payment-options > label + label {
        margin-top: 12px;
    }

    @media (max-width: 760px) {
        .cp-checkout-form {
            display: block !important;
            overflow: visible !important;
        }

        .cp-checkout-right {
            border-left: 0;
            border-top: 1.5px solid var(--cp-ink);
            width: 100% !important;
        }

        .cp-checkout-left {
            width: 100% !important;
            display: block !important;
            overflow: visible !important;
        }

        .cp-checkout-left > section,
        .cp-checkout-left > section > div {
            overflow: visible !important;
        }

        .cp-checkout-right .sticky {
            position: static;
        }
    }

    @media (max-width: 720px) {
        .cp-checkout-container,
        .cp-checkout-notice,
        .cp-checkout-error {
            width: min(100% - 32px, 1720px);
        }

        .cp-checkout-hero-box {
            padding: 34px 24px;
        }

        .cp-checkout-left > section > .flex:first-child {
            padding: 20px;
        }

        .cp-checkout-left section > div:not(.flex:first-child),
        .cp-checkout-summary-card > h3 {
            padding-left: 20px;
            padding-right: 20px;
        }

        .cp-checkout-summary-card > div,
        .cp-checkout-summary-card > button,
        .cp-checkout-summary-card > p {
            margin-left: 20px !important;
            margin-right: 20px !important;
        }
    }
</style>
@endonce

<main class="cp-checkout-page flex-grow w-full" id="checkout-app" v-cloak>
    {{-- Loading Overlay --}}
    <div v-if="loading" class="fixed inset-0 z-50 bg-white/70 dark:bg-black/70 flex items-center justify-center">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary"></div>
    </div>

    <section class="cp-checkout-hero">
        <div class="cp-checkout-container">
            <div class="cp-checkout-hero-box">
                <div class="cp-checkout-eyebrow">{{ $product->name ?? __('checkout.heading|Secure Checkout') }}</div>
                <h1>{{ __('checkout.title|Secure Checkout') }}</h1>
                <p>{{ __('checkout.Complete your order safely. Your billing, payment, and digital delivery details stay protected throughout checkout.') }}</p>
            </div>
        </div>
    </section>

    {{-- Guest Account Notice --}}
    @guest
    <div class="cp-checkout-notice">
            <strong>{{ __("checkout.Don't have an account?") }}</strong>
            {{ __("checkout.We'll create an account automatically for you using your email from the billing details.") }}
            {{ __('checkout.Please create a password below so you can access your new account after checkout.') }}
            {{ __('checkout.If you already have an account,') }}
            <a class="font-semibold underline hover:text-primary" href="{{ route('login') }}">{{ __('checkout.click here to sign in') }}</a>.
    </div>
    @endguest

    {{-- Error Message --}}
    <div v-if="errorMessage" class="cp-checkout-error">
        @{{ errorMessage }}
    </div>

    <div class="cp-checkout-container">
                <form @submit.prevent="submitOrder" class="cp-checkout-form" style="display:grid; grid-template-columns:minmax(0, 1fr) 380px; align-items:stretch; gap:0; width:100%; border:1.5px solid #171326; border-radius:3px; background:#fff; overflow:visible;">
            {{-- Left Column --}}
            <div class="cp-checkout-left lg:col-span-7 xl:col-span-8 space-y-8" style="min-width:0; flex:1 1 auto; width:calc(100% - 360px); display:block; background:#fff; overflow:visible;">

                {{-- Section 1: Billing Information --}}
                <section class="bg-surface-light dark:bg-surface-dark border border-gray-200 dark:border-gray-800 rounded-2xl p-6 md:p-8 shadow-soft">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="size-10 rounded-full bg-primary text-white flex items-center justify-center font-bold text-lg">1</div>
                        <h2 class="text-2xl font-bold text-text-main dark:text-white">{{ __('checkout.heading|Billing Information') }}</h2>
                    </div>

                    {{-- Saved Billing Display (for logged-in users) --}}
                    <div v-if="!showBillingForm && hasBillingInfo" class="mb-6">
                        <div class="bg-gray-50 dark:bg-white/5 p-4 rounded-xl mb-4">
                            <h4 class="font-bold text-text-main dark:text-white mb-1">@{{ billing.first_name }} @{{ billing.last_name }}</h4>
                            <p class="text-sm text-text-muted">
                                @{{ billing.phone_number }}<br v-if="billing.phone_number">
                                @{{ billingDisplayAddress }}
                            </p>
                        </div>
                        <button type="button" @click="editBilling" class="text-sm font-medium text-primary hover:text-primary-dark transition-colors">
                            {{ __('checkout.button|Add/Update Details') }}
                        </button>
                    </div>

                    {{-- Billing Form --}}
                    <div v-if="showBillingForm" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-text-main dark:text-white">{{ __('checkout.First Name') }} *</label>
                            <input v-model="tempBilling.first_name" type="text" required
                                :class="{'border-red-500': errors.first_name}"
                                class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:ring-primary focus:border-primary" />
                            <p v-if="errors.first_name" class="text-xs text-red-500">@{{ errors.first_name[0] }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-text-main dark:text-white">{{ __('checkout.Last Name') }} *</label>
                            <input v-model="tempBilling.last_name" type="text" required
                                :class="{'border-red-500': errors.last_name}"
                                class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:ring-primary focus:border-primary" />
                            <p v-if="errors.last_name" class="text-xs text-red-500">@{{ errors.last_name[0] }}</p>
                        </div>

                        @guest
                        <div class="md:col-span-2 space-y-2">
                            <label class="text-sm font-medium text-text-main dark:text-white">{{ __('checkout.Email Address') }} *</label>
                            <input v-model="tempBilling.email" type="email" required
                                :class="{'border-red-500': errors.email}"
                                class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:ring-primary focus:border-primary" />
                            <p class="text-[11px] text-text-muted">{{ __('checkout.Order confirmation will be sent here.') }}</p>
                            <p v-if="errors.email" class="text-xs text-red-500">@{{ errors.email[0] }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-text-main dark:text-white">{{ __('checkout.Create Password') }} *</label>
                            <input v-model="tempBilling.password" type="password" required autocomplete="new-password"
                                :class="{'border-red-500': errors.password}"
                                class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:ring-primary focus:border-primary" />
                            <p v-if="errors.password" class="text-xs text-red-500">@{{ errors.password[0] }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-text-main dark:text-white">{{ __('checkout.Confirm Password') }} *</label>
                            <input v-model="tempBilling.password_confirmation" type="password" required autocomplete="new-password"
                                class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:ring-primary focus:border-primary" />
                        </div>
                        @endguest

                        <div class="space-y-2">
                            <label class="text-sm font-medium text-text-main dark:text-white">{{ __('checkout.Phone Number') }}</label>
                            <input v-model="tempBilling.phone_number" type="tel"
                                :class="{'border-red-500': errors.phone_number}"
                                class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:ring-primary focus:border-primary" />
                            <p v-if="errors.phone_number" class="text-xs text-red-500">@{{ errors.phone_number[0] }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-text-main dark:text-white">{{ __('checkout.Company Name') }} ({{ __('checkout.Optional') }})</label>
                            <input v-model="tempBilling.company_name" type="text"
                                class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:ring-primary focus:border-primary" />
                        </div>

                        <div class="md:col-span-2 space-y-2">
                            <label class="text-sm font-medium text-text-main dark:text-white">{{ __('checkout.Address') }} *</label>
                            <input v-model="tempBilling.address" type="text" required
                                :class="{'border-red-500': errors.address}"
                                class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:ring-primary focus:border-primary" />
                            <p v-if="errors.address" class="text-xs text-red-500">@{{ errors.address[0] }}</p>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-medium text-text-main dark:text-white">{{ __('checkout.City') }} *</label>
                            <input v-model="tempBilling.city" type="text" required
                                :class="{'border-red-500': errors.city}"
                                class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:ring-primary focus:border-primary" />
                            <p v-if="errors.city" class="text-xs text-red-500">@{{ errors.city[0] }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-text-main dark:text-white">{{ __('checkout.Postal Code') }} *</label>
                            <input v-model="tempBilling.zip" type="text" required
                                :class="{'border-red-500': errors.zip}"
                                class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:ring-primary focus:border-primary" />
                            <p v-if="errors.zip" class="text-xs text-red-500">@{{ errors.zip[0] }}</p>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-medium text-text-main dark:text-white">{{ __('checkout.Country') }} *</label>
                            <select v-model="tempBilling.country_id" @change="updateStates" required
                                :class="{'border-red-500': errors.country_id}"
                                class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:ring-primary focus:border-primary appearance-none">
                                <option value="0">{{ __('checkout.Select country') }}</option>
                                <option v-for="country in countries" :key="country.id" :value="country.id">@{{ country.name }}</option>
                            </select>
                            <p v-if="errors.country_id" class="text-xs text-red-500">@{{ errors.country_id[0] }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-text-main dark:text-white">{{ __('checkout.State/Province') }} *</label>
                            <select v-model="tempBilling.state_id" required
                                :class="{'border-red-500': errors.state_id}"
                                class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:ring-primary focus:border-primary appearance-none">
                                <option value="0">{{ __('checkout.Select state') }}</option>
                                <option v-for="state in states" :key="state.id" :value="state.id">@{{ state.name }}</option>
                            </select>
                            <p v-if="errors.state_id" class="text-xs text-red-500">@{{ errors.state_id[0] }}</p>
                        </div>

                        {{-- Save/Cancel Buttons for logged-in users --}}
                        @auth
                        <div class="md:col-span-2 flex gap-3 pt-2">
                            <button type="button" @click="saveBillingInfo"
                                class="px-6 py-2.5 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-dark transition-colors">
                                {{ __('checkout.button|Save') }}
                            </button>
                            <button type="button" @click="cancelBillingEdit" v-if="hasBillingInfo"
                                class="px-6 py-2.5 bg-gray-100 dark:bg-gray-800 text-text-main dark:text-white rounded-lg text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                                {{ __('checkout.button|Cancel') }}
                            </button>
                        </div>
                        @endauth
                    </div>
                </section>

                {{-- Section 2: Additional Information (Custom Checkout Fields) --}}
                <section v-if="customFieldDefs && Object.keys(customFieldDefs).length > 0"
                    class="bg-surface-light dark:bg-surface-dark border border-gray-200 dark:border-gray-800 rounded-2xl p-6 md:p-8 shadow-soft">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="size-10 rounded-full bg-primary text-white flex items-center justify-center font-bold text-lg">2</div>
                        <h2 class="text-2xl font-bold text-text-main dark:text-white">{{ __('checkout.heading|Additional Information') }}</h2>
                    </div>
                    <p class="text-sm text-text-muted mb-6">{{ __('checkout.Please fill in the details required to set up your service.') }}</p>

                    <div v-for="(group, rowId) in customFieldDefs" :key="rowId" class="mb-8 last:mb-0">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-text-muted mb-4">@{{ group.product_name }}</h3>

                        <div v-for="field in group.fields" :key="field.id" class="mb-5">
                            <label class="block text-sm font-medium text-text-main dark:text-white mb-1.5">
                                @{{ field.label }}
                                <span v-if="field.required" class="text-red-500 ml-0.5">*</span>
                            </label>

                            {{-- text / email / url / number --}}
                            <input
                                v-if="['text','email','url','number'].includes(field.type)"
                                :type="field.type"
                                v-model="customFields[rowId][field.name]"
                                :placeholder="field.placeholder || ''"
                                :class="errors['custom_fields.' + rowId + '.' + field.name] ? 'border-red-500' : 'border-gray-200 dark:border-gray-700'"
                                class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border rounded-lg text-sm focus:ring-primary focus:border-primary"
                            />

                            {{-- textarea --}}
                            <textarea
                                v-else-if="field.type === 'textarea'"
                                v-model="customFields[rowId][field.name]"
                                :placeholder="field.placeholder || ''"
                                rows="3"
                                :class="errors['custom_fields.' + rowId + '.' + field.name] ? 'border-red-500' : 'border-gray-200 dark:border-gray-700'"
                                class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border rounded-lg text-sm focus:ring-primary focus:border-primary resize-none"
                            ></textarea>

                            {{-- select --}}
                            <select
                                v-else-if="field.type === 'select'"
                                v-model="customFields[rowId][field.name]"
                                :class="errors['custom_fields.' + rowId + '.' + field.name] ? 'border-red-500' : 'border-gray-200 dark:border-gray-700'"
                                class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border rounded-lg text-sm focus:ring-primary focus:border-primary appearance-none"
                            >
                                <option value="">{{ __('checkout.Select an option') }}</option>
                                <option v-for="opt in field.options" :key="opt.value" :value="opt.value">@{{ opt.label }}</option>
                            </select>

                            {{-- radio --}}
                            <div v-else-if="field.type === 'radio'" class="flex flex-wrap gap-4 mt-1">
                                <label v-for="opt in field.options" :key="opt.value" class="flex items-center gap-2 cursor-pointer">
                                    <input
                                        type="radio"
                                        :name="'cf_' + rowId + '_' + field.name"
                                        :value="opt.value"
                                        v-model="customFields[rowId][field.name]"
                                        class="text-primary focus:ring-primary"
                                    />
                                    <span class="text-sm text-text-main dark:text-white">@{{ opt.label }}</span>
                                </label>
                            </div>

                            {{-- checkbox --}}
                            <label v-else-if="field.type === 'checkbox'" class="flex items-center gap-3 cursor-pointer mt-1">
                                <input
                                    type="checkbox"
                                    v-model="customFields[rowId][field.name]"
                                    class="rounded text-primary focus:ring-primary"
                                />
                                <span class="text-sm text-text-main dark:text-white">@{{ field.label }}</span>
                            </label>

                            <p v-if="field.help_text" class="text-xs text-text-muted mt-1">@{{ field.help_text }}</p>
                            <p v-if="errors['custom_fields.' + rowId + '.' + field.name]" class="text-xs text-red-500 mt-1">
                                @{{ errors['custom_fields.' + rowId + '.' + field.name][0] }}
                            </p>
                        </div>
                    </div>
                </section>

                {{-- Section 3 (or 2): Payment Method --}}
                <section v-if="!isFreeOrder" class="bg-surface-light dark:bg-surface-dark border border-gray-200 dark:border-gray-800 rounded-2xl p-6 md:p-8 shadow-soft">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="size-10 rounded-full bg-primary text-white flex items-center justify-center font-bold text-lg">
                            @{{ Object.keys(customFieldDefs || {}).length > 0 ? 3 : 2 }}
                        </div>
                        <h2 class="text-2xl font-bold text-text-main dark:text-white">{{ __('checkout.heading|Payment Method') }}</h2>
                    </div>

                    <div class="cp-checkout-payment-options space-y-4">
                        @foreach ($gateways as $gateway)
                        <label class="block cursor-pointer">
                            <input class="sr-only" type="radio" name="payment_method" value="{{ $gateway['id'] }}" v-model="paymentMethod" />
                            <div class="p-5 border rounded-xl transition-all"
                                :class="paymentMethod === '{{ $gateway['id'] }}' ? 'border-primary ring-1 ring-primary' : 'border-gray-200 dark:border-gray-700 hover:border-primary'">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="size-5 rounded-full border transition-colors"
                                            :class="paymentMethod === '{{ $gateway['id'] }}' ? 'border-4 border-primary bg-white' : 'border-gray-300 dark:border-gray-600'"></div>
                                        <span class="font-semibold text-text-main dark:text-white">{{ $gateway['name'] }}</span>
                                    </div>
                                    @if(!empty($gateway['icon']))
                                    <img src="{{ $gateway['icon'] }}" alt="{{ $gateway['name'] }}" class="h-6" />
                                    @endif
                                </div>
                                {{-- Gateway specific form container --}}
                                <div v-if="paymentMethod === '{{ $gateway['id'] }}'" class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 w-full" id="payment-form-{{ $gateway['id'] }}">
                                    @include('core.payment_forms.' . $gateway['id'], $gateway['formParams'] ?? [])
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </section>
                <section v-else class="bg-surface-light dark:bg-surface-dark border border-gray-200 dark:border-gray-800 rounded-2xl p-6 md:p-8 shadow-soft">
                    <div class="flex items-center gap-4">
                        <div class="size-10 rounded-full bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">check_circle</span>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-text-main dark:text-white">{{ __('checkout.heading|Free Order') }}</h2>
                            <p class="text-sm text-text-muted dark:text-gray-400 mt-1">{{ __('checkout.No payment method is required for this free order.') }}</p>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Right Column: Order Summary --}}
            <div class="cp-checkout-right lg:col-span-5 xl:col-span-4" style="min-width:0; flex:0 0 360px; width:360px; border-left:1.5px solid #171326; background:#fff; align-self:stretch;">
                <div class="sticky top-24 space-y-6" style="position:sticky !important; top:92px !important; display:grid !important; gap:0 !important;">
                    <div class="cp-checkout-summary-card bg-white dark:bg-surface-dark border border-gray-200 dark:border-gray-800 rounded-2xl p-6 shadow-soft">
                        <h3 class="text-lg font-bold text-text-main dark:text-white mb-6">{{ __('checkout.heading|Order Summary') }}</h3>

                        {{-- Cart Items --}}
                        <div class="space-y-4 mb-6">
                            <div v-for="(item, key) in orderSummary.cartItems" :key="key" class="flex items-start justify-between gap-4">
                                <div class="flex gap-3">
                                    <div class="size-12 rounded-lg bg-gray-50 dark:bg-background-dark border border-gray-100 dark:border-gray-800 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-primary">inventory_2</span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-text-main dark:text-white" v-html="item.name"></p>
                                        <p v-if="item?.options?.trial_available" class="text-xs text-text-muted">
                                            {{ __('checkout.Free Trial') }}: @{{ item.options.trial_period_info }}
                                        </p>
                                        <p v-if="item?.options?.trial_available && item?.options?.after_trial_price_label" class="text-xs text-text-muted">
                                            <strong>{{ __('checkout.After Trial') }}:</strong> <span v-html="item.options.after_trial_price_label"></span>
                                        </p>
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-text-main dark:text-white" v-html="item.options?.price_label ?? item.priceFormatted"></span>
                            </div>
                        </div>

                        {{-- Coupon Code --}}
                        @if(($checkoutMode ?? 'cart') !== 'payment')
                        <div class="mb-6">
                            <label class="block text-xs font-bold text-text-muted uppercase mb-2">{{ __('checkout.Coupon Code') }}</label>
                            <div class="flex gap-2">
                                <input v-model="couponData.code" type="text" :disabled="couponData.applied" placeholder="{{ __('checkout.Enter code') }}"
                                    class="flex-grow px-3 py-2 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:ring-1 focus:ring-primary focus:outline-none disabled:opacity-60" />
                                <button v-if="!couponData.applied" type="button" @click="applyCoupon"
                                    class="px-4 py-2 bg-text-main dark:bg-gray-100 dark:text-text-main text-white rounded-lg text-sm font-bold hover:bg-black dark:hover:bg-white transition-colors">
                                    {{ __('checkout.button|Apply') }}
                                </button>
                                <button v-else type="button" @click="removeCoupon"
                                    class="px-4 py-2 bg-red-500 text-white rounded-lg text-sm font-bold hover:bg-red-600 transition-colors">
                                    {{ __('checkout.button|Remove') }}
                                </button>
                            </div>
                            <p v-if="couponData.error" class="text-[10px] mt-2 text-red-500">@{{ couponData.error }}</p>
                            <p v-if="couponData.success" class="text-[10px] mt-2 text-green-500">{{ __('checkout.Coupon applied successfully!') }}</p>
                        </div>
                        @endif

                        {{-- Order Totals --}}
                        <div class="space-y-2 mb-8">
                            <div class="flex justify-between text-sm">
                                <span class="text-text-muted">{{ __('checkout.Subtotal') }}</span>
                                <span class="text-text-main dark:text-white" v-html="orderSummary.subtotal"></span>
                            </div>
                            <div v-if="orderSummary.discount" class="flex justify-between text-sm">
                                <span class="text-text-muted">{{ __('checkout.Discount Applied') }}</span>
                                <span class="text-green-500" v-html="orderSummary.discount"></span>
                            </div>
                            <div v-if="orderSummary.tax" class="flex justify-between text-sm">
                                <span class="text-text-muted">{{ __('checkout.Tax') }}</span>
                                <span class="text-text-main dark:text-white" v-html="orderSummary.tax"></span>
                            </div>
                            <div class="flex justify-between items-end pt-4 border-t border-gray-100 dark:border-gray-800">
                                <span class="text-base font-bold text-text-main dark:text-white">{{ __('checkout.Total') }}</span>
                                <span class="text-2xl font-bold text-primary" v-html="orderSummary.total"></span>
                            </div>
                        </div>

                        {{-- Complete Order Button --}}
                        <button type="submit" :disabled="!canSubmit"
                            class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-primary/20 hover:shadow-primary/40 flex items-center justify-center gap-2 mb-4 disabled:opacity-70 disabled:cursor-not-allowed">
                            <span class="material-symbols-outlined text-[20px]">shopping_cart_checkout</span>
                            <span v-if="!submitting">{{ ($checkoutMode ?? 'cart') === 'payment' ? __('checkout.button|Pay Now') : __('checkout.button|Complete Order') }}</span>
                            <span v-else>{{ __('checkout.button|Processing...') }}</span>
                        </button>

                        <p class="text-[11px] text-center text-text-muted leading-relaxed">
                            {{ __('checkout.By completing your purchase, you agree to our Terms of Service & Privacy Policy.') }}
                        </p>
                    </div>

                    {{-- Trust Badges --}}
                    <div class="cp-checkout-trust-card bg-gray-50 dark:bg-surface-dark border border-gray-100 dark:border-gray-800 rounded-xl p-5 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="size-10 rounded-full bg-green-50 dark:bg-green-900/20 text-green-600 flex items-center justify-center">
                                <span class="material-symbols-outlined">verified_user</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-text-main dark:text-white">{{ __('checkout.heading|Secure Checkout') }}</p>
                                <p class="text-[10px] text-text-muted">{{ __('checkout.Your data is always encrypted.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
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

@include('theme::partials.recaptcha', ['action' => 'checkout_order'])
@endsection

@push('ch_footer')
{{-- Vue 3 --}}
<script src="{{ url('assets/themes/tailwind/js/vue.min.js') }}"></script>
<script src="{{ url('assets/themes/tailwind/js/axios.min.js') }}"></script>

{{-- Checkout Config --}}
<script>
    // Global variables required by paymentMethods/config.js
    const get_token_url = '{{ url('gateway/token') }}';
    const safe_redirect_url = '{{ route('gateway.safe.redirect') }}';
    const base_url = '{{ url('/') }}';
    
    // For pay order page (not used in checkout but prevents errors)
    const paying_order_id = null;
    
    // Checkout Config for Vue App
    window.checkoutConfig = {
        isLoggedIn: {{ Auth::check() ? 'true' : 'false' }},
        mode: '{{ $checkoutMode ?? 'cart' }}',
        urls: {!! json_encode($checkoutUrls ?? [
            'orderSummary' => route('ch_get_order_summary'),
            'billingDetails' => route('ch_billing_details'),
            'validateBilling' => route('frontend.validate.billing-info'),
            'updateBilling' => route('ch_update_billing'),
            'updateCart' => route('ch_cart_update'),
            'saveOrder' => route('ch_order_save'),
            'safeRedirect' => route('gateway.safe.redirect'),
            'getStates' => url('ch-admin/ajax')
        ]) !!},
        data: {
            countries: {!! $countries !!},
            states: {!! $states !!},
            userCountry: {{ $user_country ?? 'null' }},
            userState: {{ $user_state ?? 'null' }},
            couponCode: '{{ session()->get('coupon_code', '') }}',
            customFields: {!! json_encode($customFieldDefs ?? []) !!},
            customFieldsInit: {!! json_encode($customFieldsInit ?? []) !!},
        },
        messages: {
            paymentMethodRequired: '{{ __('checkout.Please select a payment method to proceed.') }}'
        }
    };
</script>
<script src="{{ asset('assets/themes/tailwind/js/checkout.js') }}"></script>
@endpush

@push('styles')
<style>
    [v-cloak] { display: none; }
    #checkout-app form.cp-checkout-form {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr) 380px !important;
        gap: 0 !important;
        width: 100% !important;
        border: 1.5px solid #171326 !important;
        border-radius: 3px !important;
        background: #fff !important;
        overflow: visible !important;
        gap: 0 !important;
        align-items: start !important;
    }
    #checkout-app .cp-checkout-left {
        display: block !important;
        gap: 0 !important;
        min-width: 0 !important;
        flex: 1 1 auto !important;
        width: auto !important;
    }
    #checkout-app .cp-checkout-right {
        min-width: 0 !important;
        border-left: 1.5px solid #171326 !important;
        flex: 0 0 360px !important;
        width: auto !important;
    }
    @media (max-width: 760px) {
        #checkout-app form.cp-checkout-form {
            display: block !important;
        }
        #checkout-app .cp-checkout-left,
        #checkout-app .cp-checkout-right {
            width: 100% !important;
            flex: none !important;
        }
        #checkout-app .cp-checkout-right {
            border-left: 0 !important;
            border-top: 1.5px solid #171326 !important;
        }
    }
</style>
@endpush
