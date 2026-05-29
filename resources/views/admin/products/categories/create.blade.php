@extends('admin.layouts.app')

@section('title', $title)

@section('content')
    <div class="col-md-12">
        <form action="{{ route('ch-admin.categories.store') }}" method="POST">
            @csrf

            @include('admin.products.categories.partials.form', ['submitLabel' => 'Create Category'])
        </form>
    </div>
@endsection
