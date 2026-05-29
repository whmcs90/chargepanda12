@extends('admin.layouts.app')

@section('title', 'License Details')

@section('content')
    <div class="col-md-12">
        <!-- Page Heading -->
        <div class="row mb-4">
            <h4 class="c-grey-900">License Details</h4>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Left Section (editable) -->
            <div class="col-md-8">
                <div class="bgc-white bd bdrs-3 p-20 mB-20">
                    <form action="{{ route('ch-admin.license.update', $license->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Expiry Date Field -->
                        <div class="mb-3">
                            <label for="expiry_date" class="form-label">Expiry Date:</label>
                            <input type="text" class="form-control datepicker @error('expiry_date') is-invalid @enderror" id="expiry_date" name="expiry_date" value="{{ old('expiry_date', $license->expiry_date?->format('Y-m-d')) }}">
                            @error('expiry_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Activation Count -->
                        <div class="mb-3">
                            <div class="d-flex align-items-center w-100">
                                <!-- Activation Count -->
                                <div class="flex-grow-1">
                                    <label for="activation_count" class="form-label">Activation Count:</label>
                                    <input type="number" class="form-control @error('activation_count') is-invalid @enderror" id="activation_count" name="activation_count" value="{{ old('activation_count', $license->activation_count) }}" min="1">
                                </div>

                                <span class="mx-3 fs-2 align-self-end">/</span>

                                <!-- Max Activation -->
                                <div class="flex-grow-1">
                                    <label for="max_activations" class="form-label">Maximum Activations Allowed:</label>
                                    <input type="number" class="form-control @error('max_activations') is-invalid @enderror" id="max_activations" name="max_activations" value="{{ old('max_activations', $license->max_activations) }}" min="0">
                                </div>
                            </div>
                            @error('activation_count')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @error('max_activations')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Allowed IPs -->
                        <div class="mb-3">
                            @php
                                $allowedIpsString = implode(', ', $license->allowed_ips ?? []);
                            @endphp
                            <label for="allowed_ips" class="form-label">Allowed IPs:</label>
                            <input type="text" class="form-control @error('allowed_ips') is-invalid @enderror" id="allowed_ips" name="allowed_ips" value="{{ old('allowed_ips', $allowedIpsString) }}" placeholder="Enter IPs, separated by commas">
                            @error('allowed_ips')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Allowed Domains -->
                        <div class="mb-3">
                            @php
                                $allowedDomainsString = implode(', ', $license->allowed_domains ?? []);
                            @endphp
                            <label for="allowed_domains" class="form-label">Allowed Domains:</label>
                            <input type="text" class="form-control @error('allowed_domains') is-invalid @enderror" id="allowed_domains" name="allowed_domains" value="{{ old('allowed_domains', $allowedDomainsString) }}" placeholder="Enter Domains, separated by commas">
                            @error('allowed_domains')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Action Buttons -->
                        <div>
                            <button class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Section (un-editable) -->
            <div class="col-md-4">
                <div class="bgc-white bd bdrs-3 p-20 mB-20">
                    <p title="License key"><i class="fa fa-solid fa-lock me-2"></i>{{ $license->license_key }}</p>
                    <p title="User">
                        <i class="fa fa-solid fa-user me-2"></i>
                        @if($license->order)
                            {{ $license->order->user->first_name }} {{ $license->order->user->last_name }}
                        @else
                            {{ App\Models\User::find($license->user_id)?->first_name }} {{ App\Models\User::find($license->user_id)?->last_name }}
                        @endif
                    </p>
                    <p title="Order Reference">
                        <i class="fa fa-solid fa-shopping-cart me-2"></i>
                        @if($license->order)
                            <a href="{{ route('ch-admin.order.show', $license->order->id) }}">{{ $license->order->order_reference }}</a>
                        @else
                            N/A (Created Manually)
                        @endif
                    </p>
                    <p title="Products">
                        <i class="fa fa-solid fa-shopping-bag me-2"></i>{!! $license->product_name !!}
                    </p>
                    <p title="Status"><strong>Status: </strong>
                        @if (is_null($license->expiry_date) || $license->expiry_date > now())
                            @if($license->is_revoked)
                                <span class="badge bg-danger">Revoked</span>
                            @else
                                <span class="badge bg-success">Valid</span>
                            @endif
                        @else
                            <span class="badge bg-secondary">Expired</span>
                        @endif
                    </p>
                    <div>
                        @if ($license->expiry_date > now())
                            @if($license->is_revoked)
                                <form action="{{ route('ch-admin.license.un.revoke', $license->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-sm btn-success">Reinstate</button>
                                </form>
                            @else
                                <form action="{{ route('ch-admin.license.revoke', $license->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-sm btn-danger">Revoke</button>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
