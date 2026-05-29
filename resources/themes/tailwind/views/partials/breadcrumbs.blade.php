<div class="bg-surface-light dark:bg-surface-dark border-b border-gray-100 dark:border-gray-800">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-10 py-4">
        <div class="flex items-center gap-2 text-sm text-text-muted">
            @foreach($pageHeader['breadcrumbs'] ?? [] as $breadcrumb)
                @if(!$loop->last)
                    <a class="hover:text-primary transition-colors" href="{{ $breadcrumb['url'] ?? '#' }}">{{ $breadcrumb['label'] }}</a>
                    <span class="material-symbols-outlined text-[14px] text-gray-400">chevron_right</span>
                @else
                    <span class="text-text-main dark:text-white font-medium">{{ $breadcrumb['label'] }}</span>
                @endif
            @endforeach
        </div>
    </div>
</div>
