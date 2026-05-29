@extends('admin.layouts.app')

@section('title', $title)

@section('content')
    @include('admin.kb.faqs.partials.form', [
        'title' => $title,
        'product_id' => $product_id,
        'products' => $products,
        'faqs' => $faqs,
        'route' => route('ch-admin.kb.faqs.update'),
        'method' => 'PUT'
        ])
@endsection
