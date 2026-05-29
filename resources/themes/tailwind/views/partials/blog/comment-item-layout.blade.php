<div class="flex gap-4" id="comment-{{ $comment->id }}">
    <img alt="{{ $comment->user->name ?? 'Guest' }}" class="size-10 rounded-full flex-shrink-0 object-cover"
         src="{{ !empty($comment->user->avatar) ? asset('storage/' . $comment->user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($comment->user->name ?? 'Guest') }}" />
    <div class="flex-1">
        <div class="bg-gray-50 dark:bg-surface-dark/50 p-4 rounded-xl border border-gray-100 dark:border-gray-800">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-bold text-text-main dark:text-white">
                    {{ $comment->user->name ?? __('blog.Anonymous') }}
                    @if(optional($comment->user)->id && optional($comment->user)->id === optional($post->user)->id)
                        <span class="ml-2 text-[10px] bg-primary/10 text-primary px-1.5 py-0.5 rounded uppercase">@lang('blog.AUTHOR')</span>
                    @endif
                </span>
                <span class="text-xs text-text-muted">{{ $comment->created_at->diffForHumans() }}</span>
            </div>
            <div class="text-sm text-text-muted dark:text-gray-400 prose dark:prose-invert max-w-none">
                {!! nl2br(e($comment->content)) !!}
            </div>
            @auth
            <div class="flex items-center gap-4 mt-4">
                <button
                    onclick="toggleReplyForm('{{ $comment->id }}')"
                    class="flex items-center gap-1 text-xs font-semibold text-primary hover:underline">
                    <span class="material-symbols-outlined text-[12px]" style="font-size: 16px;">reply</span> @lang('blog.button|Reply')
                </button>
            </div>
            {{-- Inline Reply Form --}}
            <div id="reply-form-{{ $comment->id }}" class="hidden mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                <form action="{{ route('blog.post.comment.store', $post->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                    <div class="relative">
                            <textarea
                            name="content"
                                class="w-full min-h-[80px] bg-white dark:bg-surface-dark border border-gray-200 dark:border-gray-700 rounded-lg p-3 text-sm focus:ring-1 focus:ring-primary mb-2 outline-none"
                            placeholder="@lang('blog.Write a reply...')" required></textarea>
                        <div class="flex items-center justify-end gap-2">
                            <button type="button"
                                onclick="toggleReplyForm('{{ $comment->id }}')"
                                class="px-4 py-1.5 text-text-muted hover:text-text-main text-xs font-semibold transition-colors">
                                @lang('general.Cancel')
                            </button>
                            <button
                                class="px-6 py-2 bg-primary text-white text-xs font-semibold rounded-lg hover:bg-primary-dark transition-colors">
                                @lang('blog.button|Reply')
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            @endauth
        </div>

        {{-- Nested Replies --}}
            @if($comment->childrenRecursive->count())
            <div class="mt-6 ml-6 md:ml-12 space-y-6">
                    @foreach($comment->childrenRecursive as $reply)
                    @include('theme::partials.blog.comment-item-layout', ['comment' => $reply, 'post' => $post])
                    @endforeach
            </div>
        @endif
    </div>
</div>
