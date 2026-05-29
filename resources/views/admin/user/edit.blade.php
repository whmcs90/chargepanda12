@extends('admin.layouts.app')

@section('title', $title)

@section('content')
    <div class="col-md-12">

        <!-- Page Heading -->
        <div class="row mb-3">
            <h4 class="c-grey-900">{{ $title }}</h4>
        </div>

        <form action="{{ route('ch-admin.user.update', $user->id) }}" method="POST" class="user-form">
            @csrf
            @method('PATCH')

            @include('admin.user.partials.form', ['buttonLabel' => 'Update User'])

        </form>

    </div>
@endsection
