<div class="bg-white dark:bg-surface-dark p-6 rounded-xl border border-border-light dark:border-border-dark shadow-soft">
    <h3 class="text-lg font-bold text-text-main dark:text-white mb-4">@lang('blog.heading|Search Blog')</h3>
    <div class="relative group">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-text-muted group-focus-within:text-primary transition-colors">
            <span class="material-symbols-outlined text-[20px]">search</span>
        </span>
        <form action="{{ route('blog.index') }}" method="GET">
            <input
                    name="search"
                    class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-background-dark border border-gray-200 dark:border-gray-700 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary focus:outline-none transition-all"
                    placeholder="@lang('blog.Search articles...')" type="text" value="{{request('search')}}"
            />
        </form>
    </div>
</div>
