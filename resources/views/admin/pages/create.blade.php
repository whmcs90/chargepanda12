@extends('admin.layouts.app')

@section('title', $title)

@section('content')
    <div class="col-md-12">
        <!-- Page Heading -->
        <div class="row">
            <h4 class="c-grey-900 mT-10 mB-30">{{ $title }}</h4>
        </div>

        <form action="{{ route('ch-admin.pages.store') }}" method="POST">
            @csrf

            @include('admin.pages.partials.form', ['submitLabel' => $title])
        </form>
    </div>
@endsection
