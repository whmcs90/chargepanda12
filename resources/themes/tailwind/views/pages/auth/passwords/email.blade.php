@extends('theme::layouts.app', ['title' => __('auth.Reset Password')])

@section('content')
    @include('theme::pages.auth.partials.nifty-auth-styles')

    <main class="cp-auth-page">
        <div class="cp-auth-shell">
            <section class="cp-auth-intro">
                <a href="{{ url('/') }}" class="cp-auth-brand">HexaTheme</a>
                <div>
                    <p class="cp-auth-kicker">Password help</p>
                    <h1 class="cp-auth-title">Reset access without the clutter.</h1>
                    <p class="cp-auth-copy">Enter your account email and we will send a secure password reset link to your inbox.</p>
                </div>
                <div class="cp-auth-note">
                    <span class="material-symbols-outlined">mark_email_read</span>
                    Secure reset delivery
                </div>
            </section>

            <section class="cp-auth-card">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-text-main dark:text-white mb-2">@lang('auth.heading|Reset Password')</h2>
                    <p class="text-text-muted dark:text-gray-400 text-sm">@lang('auth.Enter your email to receive instructions')</p>
                </div>

                @if (session('status'))
                    <div class="mb-4 bg-green-50 border-l-4 border-green-400 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-green-700">
                                    {{ session('status') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                <form class="space-y-5" action="{{ route('password.email') }}" method="POST" id="password-email-form">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-text-main dark:text-gray-200 mb-1.5"
                            for="email">@lang('auth.Email Address')</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-text-muted material-symbols-outlined text-xl">mail</span>
                            <input
                                class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                id="email" name="email" placeholder="name@company.com" required="" type="email" value="{{ old('email') }}" />
                        </div>
                        @if ($errors->has('email'))
                            <p class="mt-2 text-sm text-red-600">{{ $errors->first('email') }}</p>
                        @endif
                    </div>

                    @include('theme::partials.recaptcha', ['formId' => 'password-email-form', 'action' => 'password_reset'])

                    <button
                        class="w-full py-3 px-4 bg-primary hover:bg-primary-dark text-white rounded-lg font-semibold transition-all shadow-lg shadow-primary/20 flex items-center justify-center gap-2 mt-2"
                        type="submit">
                        @lang('auth.button|Send Password Reset Link')
                    </button>
                    
                     <div class="text-center mt-6">
                        <a href="{{ route('login') }}" class="text-sm font-medium text-text-muted hover:text-primary transition-colors">
                            @lang('auth.Back to Login')
                        </a>
                    </div>
                </form>
            </section>
        </div>
    </main>
@endsection
