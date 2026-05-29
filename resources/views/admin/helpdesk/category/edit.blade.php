@extends('admin.layouts.app')

@section('title', $title)

@section('content')
    <div class="col-md-12">
        @include('admin.layouts.notifications')

        <!-- Page Heading -->
        <div class="row mb-3">
            <h4 class="c-grey-900">{{ $title }}</h4>
        </div>

        <form action="{{ route('ch-admin.ticket.category.update', $ticketCategory->id) }}" method="POST">
            @csrf
            @method('PUT')

            @include('admin.helpdesk.category.partials.form')
        </form>
    </div>
@endsection
