@extends('theme::layouts.app', ['title' => trans('auth.title|Register')])

@section('content')
    @include('theme::pages.auth.partials.nifty-auth-styles')

    <main class="cp-auth-page cp-auth-page--register">
        <div class="cp-auth-shell">
            <section class="cp-auth-intro">
                <a href="{{ url('/') }}" class="cp-auth-brand">HexaTheme</a>
                <div>
                    <p class="cp-auth-kicker">Create account</p>
                    <h1 class="cp-auth-title">Start with premium digital resources.</h1>
                    <p class="cp-auth-copy">Create an account to buy, download, and manage your products with a polished marketplace experience.</p>
                </div>
                <div class="cp-auth-note">
                    <span class="material-symbols-outlined">workspace_premium</span>
                    Instant access after purchase
                </div>
            </section>

            <section class="cp-auth-card">
                <div class="text-center mb-10">
                    <h1 class="text-3xl font-bold text-text-main dark:text-white mb-2">@lang('auth.heading|Register')</h1>
                    <p class="text-text-muted dark:text-gray-400">@lang('auth.Join our community of digital creators.')</p>
                </div>
                
                <form action="{{ route('register') }}" class="space-y-5" method="POST" id="register-form">
                    @csrf
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-text-main dark:text-gray-200 mb-1.5"
                                for="first_name">@lang('auth.First Name')</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-text-muted material-symbols-outlined text-xl">person</span>
                                <input
                                    class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                    id="first_name" name="first_name" placeholder="John" required="" type="text" value="{{ old('first_name') }}" />
                            </div>
                            @if ($errors->has('first_name'))
                                <p class="mt-2 text-sm text-red-600">{{ $errors->first('first_name') }}</p>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-text-main dark:text-gray-200 mb-1.5"
                                for="last_name">@lang('auth.Last Name')</label>
                            <div class="relative">
                                <input
                                    class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                    id="last_name" name="last_name" placeholder="Doe" required="" type="text" value="{{ old('last_name') }}" />
                            </div>
                            @if ($errors->has('last_name'))
                                <p class="mt-2 text-sm text-red-600">{{ $errors->first('last_name') }}</p>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-text-main dark:text-gray-200 mb-1.5"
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

                    <div>
                        <label class="block text-sm font-semibold text-text-main dark:text-gray-200 mb-1.5"
                            for="password">@lang('auth.Password')</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-text-muted material-symbols-outlined text-xl">lock</span>
                            <input
                                class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                id="password" name="password" placeholder="••••••••" required="" type="password" />
                        </div>
                        @if ($errors->has('password'))
                            <p class="mt-2 text-sm text-red-600">{{ $errors->first('password') }}</p>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-text-main dark:text-gray-200 mb-1.5"
                            for="password-confirm">@lang('auth.Confirm Password')</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-text-muted material-symbols-outlined text-xl">lock_reset</span>
                            <input
                                class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                id="password-confirm" name="password_confirmation" placeholder="••••••••" required="" type="password" />
                        </div>
                    </div>
                    
                    @if(!empty($registrationFields) && $registrationFields->isNotEmpty())
                        @foreach($registrationFields as $regField)
                            <div>
                                <label class="block text-sm font-semibold text-text-main dark:text-gray-200 mb-1.5">
                                    {{ $regField->label }}
                                    @if($regField->is_required) <span class="text-red-500">*</span> @endif
                                </label>

                                @if($regField->type === 'textarea')
                                    <textarea name="reg_fields[{{ $regField->name }}]"
                                        class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                        placeholder="{{ $regField->placeholder }}"
                                        {{ $regField->is_required ? 'required' : '' }}>{{ old("reg_fields.{$regField->name}") }}</textarea>

                                @elseif($regField->type === 'select')
                                    <select name="reg_fields[{{ $regField->name }}]"
                                        class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                        {{ $regField->is_required ? 'required' : '' }}>
                                        <option value="">{{ $regField->placeholder ?: 'Please select' }}</option>
                                        @foreach($regField->options_array as $opt)
                                            <option value="{{ $opt }}" {{ old("reg_fields.{$regField->name}") == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                        @endforeach
                                    </select>

                                @elseif($regField->type === 'checkbox')
                                    <div class="flex items-center gap-2">
                                        <input type="hidden" name="reg_fields[{{ $regField->name }}]" value="0">
                                        <input type="checkbox" name="reg_fields[{{ $regField->name }}]"
                                            id="cf_{{ $regField->name }}" value="1"
                                            class="rounded border-gray-300 text-primary focus:ring-primary"
                                            {{ old("reg_fields.{$regField->name}") == '1' ? 'checked' : '' }}
                                            {{ $regField->is_required ? 'required' : '' }}>
                                        <label for="cf_{{ $regField->name }}" class="text-sm text-text-muted dark:text-gray-400">
                                            {{ $regField->placeholder ?: $regField->label }}
                                        </label>
                                    </div>

                                @else
                                    <input type="{{ $regField->type }}" name="reg_fields[{{ $regField->name }}]"
                                        class="w-full px-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                        placeholder="{{ $regField->placeholder }}"
                                        value="{{ old("reg_fields.{$regField->name}") }}"
                                        {{ $regField->is_required ? 'required' : '' }}>
                                @endif

                                @if($errors->has("reg_fields.{$regField->name}"))
                                    <p class="mt-1 text-sm text-red-600">{{ $errors->first("reg_fields.{$regField->name}") }}</p>
                                @endif
                            </div>
                        @endforeach
                    @endif

                    @include('theme::partials.recaptcha', ['formId' => 'register-form', 'action' => 'register'])

                    <div class="flex items-start">
                         <p class="text-xs text-text-muted dark:text-gray-400">
                            @lang('auth.By registering you agree to the <a href=":url" class="text-primary font-medium hover:underline">terms and conditions</a>.', ['url' => url('page/terms-of-service')])
                        </p>
                    </div>

                    <button
                        class="w-full py-3 bg-primary hover:bg-primary-dark text-white rounded-lg font-semibold transition-all shadow-lg shadow-primary/20 flex items-center justify-center gap-2 mt-4"
                        type="submit">
                        @lang('auth.button|Register')
                    </button>
                </form>

                @include('theme::pages.auth.social')

                <div class="flex items-center justify-center gap-6 mt-8">
                     <p class="text-center text-sm text-text-muted dark:text-gray-400">
                        @lang('auth.Already have an account?')
                        <a class="text-primary font-bold hover:underline" href="{{ route('login') }}">@lang('auth.Log in')</a>
                    </p>
                </div>
            </section>
        </div>
    </main>
@endsection
