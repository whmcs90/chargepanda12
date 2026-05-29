@extends('admin.layouts.app')

@section('title', $title)

@section('content')
    <div class="col-md-12">
        <form action="{{ route('ch-admin.language.update', $language->id) }}" method="POST">
            @csrf
            @method('PUT')

            @include('admin.language.partials.form')
        </form>
    </div>
@endsection
