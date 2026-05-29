<div class="bg-white dark:bg-surface-dark p-6 rounded-xl border border-border-light dark:border-border-dark shadow-soft">
    <h3 class="text-lg font-bold text-text-main dark:text-white mb-6">@lang('blog.heading|Popular Posts')</h3>
    <div class="space-y-6">
        @forelse($popular_posts as $post)
            <a class="flex items-center gap-4 group" href="{{ route('blog.post', $post->slug) }}">
                <div class="size-16 flex-shrink-0 rounded-lg overflow-hidden">
                    <img 
                        alt="{{ $post->title }}"
                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                        src="{{ $post->image ?? get_placeholder_img('blog') }}" 
                    />
                </div>
                <div>
                    <h4 class="text-sm font-bold text-text-main dark:text-white group-hover:text-primary transition-colors leading-snug line-clamp-2">
                        {{ $post->title }}
                    </h4>
                    <p class="text-xs text-text-muted mt-1">
                        {{ $post->created_at->format('M d, Y') }}
                    </p>
                </div>
            </a>
        @empty
            <p class="text-sm text-text-muted">@lang('blog.No popular posts found.')</p>
        @endforelse
    </div>
</div>
