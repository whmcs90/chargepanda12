@extends('admin.layouts.app')

@section('title', $title)

@section('content')
<div class="col-md-12">
    <h4 class="c-grey-900 mb-3">{{ $title }}</h4>

    <form method="POST" action="{{ route('ch-admin.registration-fields.store') }}">
        @csrf
        <div class="row">
            @include('admin.registration_fields.partials.form', ['buttonLabel' => 'Create Field'])
        </div>
    </form>
</div>
@endsection
