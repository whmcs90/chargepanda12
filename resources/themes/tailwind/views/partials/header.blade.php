<style>
    .cp-site-header {
        position: sticky;
        top: 0;
        z-index: 50;
        background: #fff;
        border-top: 3px solid #007b5f;
        border-bottom: 1.5px solid #171326;
        box-shadow: none;
    }

    .cp-site-header-inner {
        width: min(100% - 96px, 1760px);
        min-height: 68px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 24px;
    }

    .cp-site-logo h2 {
        color: #171326;
        font-size: 22px;
        font-weight: 900;
        letter-spacing: -0.04em;
    }

    .cp-site-nav {
        display: flex;
        align-items: center;
        gap: 34px;
    }

    .cp-site-nav-link {
        display: inline-flex;
        align-items: center;
        border: 0;
        background: transparent;
        color: #171326;
        font-size: 14px;
        font-weight: 800;
        line-height: 1;
        text-decoration: none;
        cursor: pointer;
        transition: color .2s ease;
    }

    .cp-site-nav-link:hover {
        color: #007b5f;
    }

    .cp-site-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 18px;
    }

    .cp-login-button {
        display: inline-flex;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 22px;
        border: 1.5px solid #007b5f;
        border-radius: 3px;
        background: #007b5f;
        color: #fff !important;
        font-size: 14px;
        font-weight: 900;
        line-height: 1;
        text-decoration: none;
        transition: background .2s ease, border-color .2s ease, transform .2s ease;
    }

    .cp-login-button:hover {
        background: #006b53;
        border-color: #006b53;
        transform: translateY(-1px);
    }

    .cp-user-button {
        min-height: 44px;
        padding: 0 14px 0 10px !important;
        border: 1.5px solid #171326;
        border-radius: 3px !important;
        background: #fff;
        color: #171326;
        font-weight: 800;
    }

    .cp-header-menu-btn {
        width: 44px;
        height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        background: transparent;
        color: #171326;
    }

    .cp-header-menu-btn .material-symbols-outlined {
        font-size: 34px;
        font-weight: 300;
    }

    @media (max-width: 900px) {
        .cp-site-header-inner {
            width: min(100% - 32px, 760px);
            min-height: 64px;
            grid-template-columns: 1fr auto;
        }

        .cp-site-nav {
            display: none;
        }

        .cp-login-button {
            min-height: 38px;
            padding: 0 14px;
            font-size: 12px;
        }
    }
</style>

<header class="cp-site-header">
    <div class="cp-site-header-inner">
        <div class="flex items-center gap-4">
            <a class="cp-site-logo flex items-center gap-3 group" href="{{ route('home') }}">
                <h2 class="text-text-main dark:text-white text-lg font-bold tracking-tight [&>img]:h-9 [&>img]:w-auto flex items-center">
                    {!! get_logo() !!}
                </h2>
            </a>
        </div>
        <nav class="cp-site-nav">
            <a class="cp-site-nav-link" href="{{ route('home') }}#themes">Theme</a>
            <a class="cp-site-nav-link" href="{{ route('home') }}#features">Features</a>
            <a class="cp-site-nav-link" href="{{ route('home') }}#testimonials">Testimonials</a>
            <a class="cp-site-nav-link" href="{{ route('home') }}#faqs">Faqs</a>
            <button type="button" class="cp-site-nav-link" data-contact-open>Contact Us</button>
        </nav>
        <div class="cp-site-actions">
            <!-- Language Switcher -->
            @if ($active_languages->count() > 1)
                <div class="relative hidden sm:block" id="lang-switcher">
                    <button id="lang-switcher-btn" class="flex items-center gap-2 px-3 py-1.5 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition-colors">
                        <span class="fi fi-{{ch_get_country_code($default_lang->locale)}} text-lg"></span>
                        <span class="text-sm font-medium uppercase">{{$default_lang->locale}}</span>
                        <span class="material-symbols-outlined text-[18px]" id="lang-arrow">expand_more</span>
                    </button>
                    <div id="lang-dropdown" class="absolute right-0 mt-2 w-40 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 opacity-0 invisible transition-all duration-200 z-50">
                        @foreach($active_languages as $language)
                            @if((session()->has('locale') && $language->locale == session()->get('locale')) || $default_lang->locale == $language->locale)
                                @continue
                            @endif
                            <a href="{{route('switch_lang', [$language->locale])}}" class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors first:rounded-t-lg last:rounded-b-lg">
                                <span class="fi fi-{{ch_get_country_code($language->locale)}} text-lg"></span>
                                <span class="text-sm font-medium uppercase">{{$language->locale}}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
            
            <div class="h-6 w-px bg-gray-200 dark:bg-gray-700 mx-1 hidden sm:block"></div>
            @auth
                <div class="relative hidden sm:block" id="header-user-menu">
                    <button id="header-user-btn"
                            class="cp-user-button flex items-center gap-2 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                        <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&size=64' }}"
                             alt="{{ auth()->user()->name }}"
                             class="size-7 rounded-full object-cover flex-shrink-0" />
                        <span class="text-sm font-medium text-text-main dark:text-white max-w-[120px] truncate">
                            {{ auth()->user()->name }}
                        </span>
                        <span class="material-symbols-outlined text-[18px] text-text-muted dark:text-gray-400" id="header-user-arrow">expand_more</span>
                    </button>

                    <div id="header-user-dropdown"
                         class="hidden absolute right-0 mt-2 w-56 bg-white dark:bg-gray-900 rounded-xl shadow-lg border border-border-light dark:border-border-dark overflow-hidden z-50">

                        <div class="px-4 py-3 border-b border-border-light dark:border-border-dark">
                            <p class="text-xs font-semibold text-text-main dark:text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-text-muted dark:text-gray-400 truncate">{{ auth()->user()->email }}</p>
                        </div>

                        {{-- Module-injected links (e.g. "SEO Agents") --}}
                        @php $headerModuleItems = app('module.account.menu')->sortBy('order'); @endphp
                        @if($headerModuleItems->isNotEmpty())
                            <div class="py-1">
                                @foreach($headerModuleItems as $item)
                                    @if(!isset($item['condition']) || call_user_func($item['condition']))
                                        <a href="{{ route($item['route']) }}"
                                           class="flex items-center gap-3 px-4 py-2 text-sm text-text-muted dark:text-gray-400 hover:text-primary hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">{{ $item['icon'] }}</span>
                                            {{ $item['label'] }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                            <div class="border-t border-border-light dark:border-border-dark"></div>
                        @endif

                        {{-- Extra items pushed by individual views --}}
                        @stack('header_user_dropdown')

                        <div class="py-1">
                            <a href="{{ route('ch_user_orders') }}"
                               class="flex items-center gap-3 px-4 py-2 text-sm text-text-muted dark:text-gray-400 hover:text-primary hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <span class="material-symbols-outlined text-[16px]">shopping_cart</span>
                                My Orders
                            </a>
                            <a href="{{ route('frontend.subscriptions.index') }}"
                               class="flex items-center gap-3 px-4 py-2 text-sm text-text-muted dark:text-gray-400 hover:text-primary hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <span class="material-symbols-outlined text-[16px]">card_membership</span>
                                Subscriptions
                            </a>
                            <a href="{{ route('helpdesk.tickets.index') }}"
                               class="flex items-center gap-3 px-4 py-2 text-sm text-text-muted dark:text-gray-400 hover:text-primary hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <span class="material-symbols-outlined text-[16px]">contact_support</span>
                                Support Tickets
                            </a>
                            <a href="{{ route('frontend.user.account') }}"
                               class="flex items-center gap-3 px-4 py-2 text-sm text-text-muted dark:text-gray-400 hover:text-primary hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <span class="material-symbols-outlined text-[16px]">settings</span>
                                Account Settings
                            </a>
                        </div>

                        <div class="border-t border-border-light dark:border-border-dark py-1">
                            <form id="header-logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                            <button onclick="document.getElementById('header-logout-form').submit()"
                                    class="w-full flex items-center gap-3 px-4 py-2 text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                <span class="material-symbols-outlined text-[16px]">logout</span>
                                Sign Out
                            </button>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="cp-login-button">
                    <span>Log In</span>
                </a>
            @endauth
            <button id="menu-btn" class="cp-header-menu-btn">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>
    </div>
</header>

<script>
(function () {
    var btn      = document.getElementById('header-user-btn');
    var dropdown = document.getElementById('header-user-dropdown');
    var arrow    = document.getElementById('header-user-arrow');
    if (!btn || !dropdown) return;
    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        var open = !dropdown.classList.contains('hidden');
        dropdown.classList.toggle('hidden', open);
        if (arrow) arrow.textContent = open ? 'expand_more' : 'expand_less';
    });
    document.addEventListener('click', function () {
        dropdown.classList.add('hidden');
        if (arrow) arrow.textContent = 'expand_more';
    });
})();
</script>
