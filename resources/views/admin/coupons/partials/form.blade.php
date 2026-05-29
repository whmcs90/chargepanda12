<div class="col-md-8">
    <h4 class="c-grey-900 mT-10 mB-30">{{$submitLabel}}</h4>

    <div class="bgc-white bd bdrs-3 p-20 mB-20">
        <!-- Coupon Name -->
        <div class="row mb-3">
            <div class="col-md-2">
                <label for="name">Coupon Name:</label>
            </div>
            <div class="col-md-7">
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="50% Discount offer" value="{{ old('name', $coupon->name ?? '') }}">
                @error('name')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Coupon Code -->
        <div class="row mb-3">
            <div class="col-md-2">
                <label for="code">Coupon Code:</label>
            </div>
            <div class="col-md-7">
                <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" placeholder="50OFF" value="{{ old('code', $coupon->code ?? '') }}">
                @error('code')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Coupon Type -->
        <div class="row mb-3">
            <div class="col-md-2">
                <label for="type">Coupon Type:</label>
            </div>
            <div class="col-md-7">
                <select name="type" id="type" class="form-control @error('type') is-invalid @enderror">
                    <option value="1" {{ old('type', $coupon->type ?? '') == '1' ? 'selected' : '' }}>Percentage</option>
                    <option value="2" {{ old('type', $coupon->type ?? '') == '2' ? 'selected' : '' }}>Flat amount</option>
                </select>
                @error('type')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Discount Amount -->
        <div class="row mb-3">
            <div class="col-md-2">
                <label for="amount">Discount amount:</label>
            </div>
            <div class="col-md-7">
                <input type="number" name="amount" id="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount', $coupon->amount ?? '') }}" placeholder="Enter discount value">
                @error('amount')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                <div class="text-muted">Enter discount percentage or flat amount. 10 = 10% or 10 = $10</div>
            </div>
        </div>

        <!-- Start Date -->
        <div class="row mb-3">
            <div class="col-md-2">
                <label for="start_date">Start Date:</label>
            </div>
            <div class="col-md-7">
                <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', $coupon->start_date ?? '') }}">
                @error('start_date')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                <div class="text-muted">
                    Enter the start date for this discount code in the format of yyyy-mm-dd. For no start date, leave blank.
                </div>
            </div>
        </div>

        <!-- End Date -->
        <div class="row mb-3">
            <div class="col-md-2">
                <label for="end_date">End Date:</label>
            </div>
            <div class="col-md-7">
                <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', $coupon->end_date ?? '') }}">
                @error('end_date')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                <div class="text-muted">
                    Enter the expiration date for this discount code in the format of yyyy-mm-dd. For no expiration, leave blank.
                </div>
            </div>
        </div>

        <!-- Max Uses -->
        <div class="row mb-3">
            <div class="col-md-2">
                <label for="max_uses">Max Uses:</label>
            </div>
            <div class="col-md-7">
                <input type="number" name="max_uses" id="max_uses" class="form-control @error('max_uses') is-invalid @enderror" min="1" value="{{ old('max_uses', $coupon->max_uses ?? '') }}">
                @error('max_uses')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                <div class="text-muted">
                    The maximum number of times this discount can be used. Leave blank for unlimited.
                </div>
            </div>
        </div>

        <!-- Single Use per Customer -->
        <div class="row mb-3">
            <div class="col-md-2">
                <label for="use_once">Single use per customer?</label>
            </div>
            <div class="col-md-7">
                <select name="use_once" id="use_once" class="form-control @error('use_once') is-invalid @enderror">
                    <option value="1" {{ old('use_once', $coupon->use_once ?? '') == '1' ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ old('use_once', $coupon->use_once ?? '') == '0' ? 'selected' : '' }}>No</option>
                </select>
                @error('use_once')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                <div class="text-muted">Limit this discount to a single-use per customer?</div>
            </div>
        </div>

        <!-- Valid Products -->
        <div class="row mb-3">
            <div class="col-md-2">
                <label for="products[]">Valid for products:</label>
            </div>
            <div class="col-md-7">
                <select name="products[]" id="products" class="form-control @error('products') is-invalid @enderror" multiple>
                    @foreach ($products as $id => $name)
                        <option value="{{ $id }}"{{ in_array($id, old('products', isset($coupon) ? $coupon->products->pluck('id')->toArray() : [])) ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                @error('products')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                <div class="text-muted">
                    Coupon code can be applied on selected products. Leave empty to be applied on all products. Hold the CTRL/⌘ key to choose multiple products.
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="box-footer">
        <a href="{{ route('ch-admin.coupons.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    </div>
</div>
