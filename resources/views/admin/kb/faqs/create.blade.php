@extends('admin.layouts.app')

@section('title', $title)

@section('content')
    @include('admin.kb.faqs.partials.form', [
        'title' => $title,
        'products' => $products,
        'faqs' => [],
        'route' => route('ch-admin.kb.faqs.store'),
        ])
@endsection
