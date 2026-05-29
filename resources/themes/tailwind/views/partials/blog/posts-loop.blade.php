<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    @forelse(($isHome ?? false) ? $posts->skip(1) : $posts as $post)
        <x-theme::cards.post :post="$post" />
    @empty
        {{-- This is a placeholder for where the posts will go.
             Once you pass $posts from the controller, the component above will render. --}}
        <div class="col-span-full py-12 text-center text-text-muted">
            <p>@lang('blog.No posts available.')</p>
        </div>
    @endforelse
</div>
<div class="mt-12 flex items-center justify-center gap-2">
    {{ $posts->appends(request()->input())->links('theme::partials.pagination') }}
</div>