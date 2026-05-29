@extends('admin.layouts.app')

@section('title', $title)

@section('content')
    <div class="col-md-12">
        <!-- Page Heading -->
        <div class="row">
            <h4 class="c-grey-900 mT-10 mB-30">{{ $title }}</h4>
        </div>

        <form action="{{ route('ch-admin.pages.update', $page->id) }}" method="POST">
            @csrf

            @include('admin.pages.partials.form', ['submitLabel' => 'Update Page'])
        </form>
    </div>
@endsection
