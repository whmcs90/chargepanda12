@extends('admin.layouts.app')

@section('title', $title)

@section('content')
    <div class="col-md-12">
        <form method="POST" action="{{ route('ch-admin.coupons.update', $coupon->id) }}">
            @csrf
            @method('PUT')

            @include('admin.coupons.partials.form', ['submitLabel' => 'Update Coupon'])
        </form>
    </div>
@endsection
