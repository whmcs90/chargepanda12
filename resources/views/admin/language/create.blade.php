@extends('admin.layouts.app')

@section('title', $title)

@section('content')
    <div class="col-md-12">
        <form action="{{ route('ch-admin.language.store') }}" method="POST">
            @csrf
            @method('POST')

            @include('admin.language.partials.form')
        </form>
    </div>
@endsection
