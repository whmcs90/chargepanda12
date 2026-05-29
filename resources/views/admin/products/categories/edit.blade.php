@extends('admin.layouts.app')

@section('title', $title)

@section('content')
    <div class="col-md-12">
        <form method="POST" action="{{ route('ch-admin.categories.update', $productCategory->id) }}">
            @csrf
            @method('PUT')

            @include('admin.products.categories.partials.form', ['submitLabel' => 'Update Category'])
        </form>
    </div>
@endsection
