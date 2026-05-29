<section class="bg-background-light dark:bg-background-dark py-16 lg:py-24 border-t border-gray-100 dark:border-gray-800">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-10">
        <div class="flex items-end justify-between mb-10">
            <div>
                <h2 class="text-2xl font-bold text-text-main dark:text-white mb-2">@lang('home.heading|Latest from the Blog')</h2>
                <p class="text-text-muted dark:text-gray-400">@lang('home.Insights into design, development, and digital business.')</p>
            </div>
            <a class="hidden sm:flex items-center gap-1 text-primary font-medium hover:gap-2 transition-all"
                href="{{ route('blog.index') }}">
                @lang('home.Read all articles')
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($posts as $post)
                @include('theme::components.cards.post', ['post' => $post])
            @empty
                <div class="col-span-full text-center py-10 text-text-muted">
                    @lang('home.No blog posts found.')
                </div>
            @endforelse
        </div>
    </div>
</section>
