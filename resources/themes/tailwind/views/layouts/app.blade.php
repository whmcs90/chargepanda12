<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{ch_get_title($title ?? '')}}</title>
    @if(Route::is('home'))
        <meta name="description" content="{{\setting('seo.home_desc')}}"/>
    @endif

    @if(!Route::is('home') && isset($description))
        <meta name="description" content="{{$description}}"/>
    @endif
    {!! ch_get_favicon() !!}
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="_token" content="{{ csrf_token() }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.0.0/css/flag-icons.min.css" />
    <link rel="stylesheet" href="{{ mix('assets/themes/tailwind/css/app.css') }}">
    @php
        $contentOverflowCss = public_path('assets/themes/tailwind/css/content-overflow.css');
    @endphp
    @if(file_exists($contentOverflowCss))
        <link rel="stylesheet" href="{{ asset('assets/themes/tailwind/css/content-overflow.css') }}?v={{ filemtime($contentOverflowCss) }}">
    @endif
    <script src="{{ mix('assets/themes/tailwind/js/app.js') }}" defer></script>
    @stack('ch_header')
    <style id="appearance-vars">
        {!! app(\App\Services\CssGeneratorService::class)->generate() !!}
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark text-text-main dark:text-gray-100 min-h-screen flex flex-col font-display antialiased selection:bg-primary/20 selection:text-primary">
    @include('theme::partials.demo')
    @include('theme::partials.header')

    @include('theme::partials.flash')

    <main class="flex-grow w-full">
        @yield('content')
    </main>

    @include('theme::partials.footer')

    @include('theme::partials.mobile-menu')
    @include('theme::partials.contact-popup')
    
    @stack('ch_footer')
</body>
</html>
