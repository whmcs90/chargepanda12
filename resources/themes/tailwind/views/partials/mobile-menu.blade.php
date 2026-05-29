<div id="mobile-menu" class="fixed inset-0 z-[60] bg-surface-light dark:bg-surface-dark hidden opacity-0 transition-opacity duration-300">
    <div class="flex flex-col h-full bg-white dark:bg-surface-dark">
        <div class="h-16 flex items-center justify-between px-6 border-b border-gray-100 dark:border-gray-800">
            <div class="flex items-center gap-3">
                <div class="size-8 text-primary bg-primary/10 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">dataset</span>
                </div>
                <span class="text-text-main dark:text-white text-lg font-bold">DigitalStore</span>
            </div>
            <button id="close-menu-btn" class="p-2 text-text-main dark:text-white">
                <span class="material-symbols-outlined text-[24px]">close</span>
            </button>
        </div>
        <nav class="flex-grow p-6 space-y-3 overflow-y-auto font-display">
            <a href="{{ route('home') }}#themes" class="flex items-center justify-between px-3 py-3 rounded-xl text-sm font-bold text-text-main dark:text-white hover:text-primary hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                Theme <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
            <a href="{{ route('home') }}#features" class="flex items-center justify-between px-3 py-3 rounded-xl text-sm font-bold text-text-main dark:text-white hover:text-primary hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                Features <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
            <a href="{{ route('home') }}#testimonials" class="flex items-center justify-between px-3 py-3 rounded-xl text-sm font-bold text-text-main dark:text-white hover:text-primary hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                Testimonials <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
            <a href="{{ route('home') }}#faqs" class="flex items-center justify-between px-3 py-3 rounded-xl text-sm font-bold text-text-main dark:text-white hover:text-primary hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                Faqs <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
            <button type="button" data-contact-open class="w-full flex items-center justify-between px-3 py-3 rounded-xl text-sm font-bold text-text-main dark:text-white hover:text-primary hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                Contact Us <span class="material-symbols-outlined text-[18px]">chat_bubble</span>
            </button>
        </nav>
        <div class="p-6 border-t border-gray-100 dark:border-gray-800 space-y-1">
            @auth
                @php $mobileModuleItems = app('module.account.menu')->sortBy('order'); @endphp
                @foreach($mobileModuleItems as $item)
                    @if(!isset($item['condition']) || call_user_func($item['condition']))
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-text-muted dark:text-gray-400 hover:text-primary hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                            <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                            {{ $item['label'] }}
                        </a>
                    @endif
                @endforeach
                <a href="{{ route('frontend.user.account') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-text-muted dark:text-gray-400 hover:text-primary hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                    <span class="material-symbols-outlined text-[20px]">settings</span>
                    Account Settings
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">logout</span>
                        Sign Out
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 rounded-xl shadow-lg shadow-primary/20 flex items-center justify-center gap-2 transition-all active:scale-[0.98]">
                    <span class="material-symbols-outlined text-[20px]">person</span>
                    Log In / Sign Up
                </a>
            @endauth
        </div>
    </div>
</div>
