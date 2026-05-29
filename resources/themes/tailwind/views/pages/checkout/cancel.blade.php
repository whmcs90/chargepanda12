@extends('theme::layouts.app', ['title' => isset($failed) ? __('checkout.title|Payment Failed') : __('checkout.title|Order Cancelled')])

@section('content')
<main class="flex-grow w-full max-w-4xl mx-auto px-6 py-12 lg:py-20">
    <div class="text-center mb-12">
        <div class="relative inline-block mb-6">
            @if(isset($failed))
                <div class="size-20 bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="material-symbols-outlined" style="font-size: 48px;">error</span>
                </div>
                <h1 class="text-4xl font-bold text-text-main dark:text-white mb-3">{{ __('checkout.heading|Payment Failed') }}</h1>
                <p class="text-lg text-text-muted dark:text-gray-400">{{ __('checkout.Unfortunately, we couldn\'t process your payment. Your card was not charged.') }}</p>
            @else
                <div class="size-20 bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="material-symbols-outlined" style="font-size: 48px;">cancel</span>
                </div>
                <h1 class="text-4xl font-bold text-text-main dark:text-white mb-3">{{ __('checkout.heading|Order Cancelled') }}</h1>
                <p class="text-lg text-text-muted dark:text-gray-400">{{ __('checkout.You have cancelled your order. No charges were made.') }}</p>
            @endif
        </div>

        <div class="bg-white dark:bg-surface-dark border border-gray-100 dark:border-gray-800 rounded-2xl shadow-soft overflow-hidden mb-10 text-left">
            <div class="px-8 py-6 border-b border-gray-100 dark:border-gray-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gray-50/50 dark:bg-gray-800/30">
                <div>
                    <p class="text-xs font-semibold text-text-muted uppercase tracking-wider mb-1">{{ __('checkout.Order Reference') }}</p>
                    <p class="text-sm font-bold text-text-main dark:text-white">#{{ $order->order_reference }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-text-muted uppercase tracking-wider mb-1">{{ __('checkout.Date') }}</p>
                    <p class="text-sm font-bold text-text-main dark:text-white">{{ $order->created_at->format('F d, Y') }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-text-muted uppercase tracking-wider mb-1">{{ __('checkout.Status') }}</p>
                    @if(isset($failed))
                        <p class="text-sm font-bold text-red-600 dark:text-red-400 flex items-center gap-2 uppercase tracking-wide">
                            <span class="size-2 bg-red-600 rounded-full"></span>
                            {{ __('checkout.Declined') }}
                        </p>
                    @else
                        <p class="text-sm font-bold text-orange-600 dark:text-orange-400 flex items-center gap-2 uppercase tracking-wide">
                            <span class="size-2 bg-orange-600 rounded-full"></span>
                            {{ __('checkout.Cancelled') }}
                        </p>
                    @endif
                </div>
            </div>

            <div class="p-8">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-sm font-bold text-text-main dark:text-white uppercase tracking-tight">{{ __('checkout.heading|Order Items') }}</h3>
                    @if(isset($failed))
                        <span class="px-2.5 py-1 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 text-[10px] font-bold rounded-full uppercase tracking-wider">{{ __('checkout.Failed') }}</span>
                    @else
                        <span class="px-2.5 py-1 bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400 text-[10px] font-bold rounded-full uppercase tracking-wider">{{ __('checkout.Cancelled') }}</span>
                    @endif
                </div>

                <div class="space-y-6">
                     @foreach($order->main_items as $item)
                        <div class="flex items-start gap-4">
                            <div class="size-20 rounded-xl overflow-hidden flex-shrink-0 bg-gray-100 dark:bg-gray-800 border border-gray-100 dark:border-gray-700 flex items-center justify-center">
                                @if($item->product_image)
                                    <img alt="{{ $item->name }}" class="w-full h-full object-cover grayscale opacity-50" src="{{ $item->product_image }}" />
                                @else
                                    <span class="material-symbols-outlined text-gray-400 text-3xl">inventory_2</span>
                                @endif
                            </div>
                            <div class="flex-grow">
                                <div class="flex items-center gap-2 mb-1">
                                    <h4 class="text-base font-bold text-text-main dark:text-white">{!! $item->name !!}</h4>
                                    @if($item->billing_cycle_label)
                                        <span class="px-2 py-0.5 bg-primary/10 text-primary text-[10px] font-bold rounded uppercase tracking-wider">{{ $item->billing_cycle_label }}</span>
                                    @endif
                                </div>
                                @if($item->description)
                                    <p class="text-sm text-text-muted mb-2">{{ $item->description }}</p>
                                @endif

                                {{-- Included Add-ons Pills --}}
                                @if($order->addon_items->count() > 0)
                                    <div class="mt-3">
                                        <p class="text-xs font-semibold text-text-muted uppercase tracking-wider mb-2">{{ __('checkout.Included Add-ons') }}</p>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($order->addon_items as $addon)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full text-xs text-text-main dark:text-white opacity-50">
                                                    <span class="material-symbols-outlined text-[14px] text-gray-400">extension</span>
                                                    {{ $addon->name }} <span class="text-text-muted">({!! ch_format_price($addon->price, $order->currency) !!})</span>
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <p class="text-sm text-text-muted mt-2">{{ __('checkout.Quantity') }}: {{ $item->quantity }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-base font-bold text-text-main dark:text-white">{!! ch_format_price($item->price, $order->currency) !!}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if(isset($failed))
                <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-800">
                    <div class="p-4 bg-red-50 dark:bg-red-900/10 border border-red-100 dark:border-red-900/20 rounded-xl flex items-start gap-3">
                        <span class="material-symbols-outlined text-red-600 dark:text-red-400 mt-0.5">warning</span>
                        <div class="space-y-1">
                            <p class="text-sm font-bold text-red-800 dark:text-red-300">{{ __('checkout.Potential Reason: Insufficient Funds') }}</p>
                            <p class="text-xs text-red-700/80 dark:text-red-400/80 leading-relaxed">{{ __('checkout.Please ensure your card has enough balance or contact your bank for more information. You can also try a different payment method.') }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <div class="mt-10 flex flex-col sm:flex-row gap-4">
                    @if(isset($failed))
                        <a class="flex-1 px-8 py-4 bg-primary hover:bg-primary-dark text-white rounded-xl font-bold transition-all shadow-lg shadow-primary/20 flex items-center justify-center gap-2"
                            href="{{ route('frontend.order.pay', [$order->encrypted_id]) }}">
                            <span class="material-symbols-outlined">refresh</span>
                            {{ __('checkout.button|Retry Payment') }}
                        </a>
                    @endif
                    <a href="{{ url('/') }}"
                        class="px-8 py-4 bg-white dark:bg-surface-dark border border-gray-200 dark:border-gray-700 text-text-main dark:text-white rounded-xl font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors flex items-center justify-center gap-2">
                        {{ __('checkout.Back to Shop') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-20 text-left">
            <div class="p-6 bg-gray-50/50 dark:bg-white/5 border border-gray-200 dark:border-gray-800 rounded-xl">
                <div class="size-10 bg-gray-100 dark:bg-gray-800 text-gray-400 rounded-lg flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined">help</span>
                </div>
                <h4 class="font-bold text-text-main dark:text-white mb-2">{{ __('checkout.Issue Persists?') }}</h4>
                <p class="text-sm text-text-muted dark:text-gray-400 leading-relaxed">{{ __('checkout.Our support team is available 24/7 to help you with your purchase.') }}</p>
            </div>
            <div class="p-6 bg-gray-50/50 dark:bg-white/5 border border-gray-200 dark:border-gray-800 rounded-xl">
                <div class="size-10 bg-gray-100 dark:bg-gray-800 text-gray-400 rounded-lg flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined">encrypted</span>
                </div>
                <h4 class="font-bold text-text-main dark:text-white mb-2">{{ __('checkout.Secure Transactions') }}</h4>
                <p class="text-sm text-text-muted dark:text-gray-400 leading-relaxed">{{ __('checkout.Your payment data is fully encrypted and never stored on our servers.') }}</p>
            </div>
        </div>
    </div>
</main>
@endsection
