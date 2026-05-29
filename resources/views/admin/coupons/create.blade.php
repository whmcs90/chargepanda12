@extends('admin.layouts.app')

@section('title', $title)

@section('content')
    <div class="col-md-12">
        <form action="{{ route('ch-admin.coupons.store') }}" method="POST">
            @csrf

            @include('admin.coupons.partials.form', ['submitLabel' => 'Create Coupon'])
        </form>
    </div>
@endsection
