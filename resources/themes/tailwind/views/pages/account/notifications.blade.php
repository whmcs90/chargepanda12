@extends('theme::layouts.app', ['title' => $title ?? __('account.title|Notifications')])

@section('content')
<div class="container mx-auto px-4 py-16 text-center">
    <h1 class="text-4xl font-bold mb-4">{{ $pageHeader['title'] ?? __('account.Notifications') }}</h1>
    <p class="text-gray-600">{{ __('account.User notifications - coming soon.') }}</p>
</div>
@endsection
