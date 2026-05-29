@once
    <style>
        .cp-product-card {
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            min-height: 300px;
            overflow: hidden;
            border: 1.5px solid #171326;
            border-radius: 4px;
            background: #fff;
            color: #171326;
            text-decoration: none;
        }

        .cp-product-card-media {
            position: relative;
            min-height: 260px;
            overflow: hidden;
            background: #090909;
        }

        .cp-product-card-media img {
            width: 100%;
            height: 100%;
            min-height: 260px;
            object-fit: cover;
            display: block;
            transition: transform .35s ease;
        }

        .cp-product-card:hover .cp-product-card-media img {
            transform: scale(1.04);
        }

        .cp-product-card-badge {
            display: none;
            position: absolute;
            top: 16px;
            left: 16px;
            max-width: calc(100% - 32px);
            color: #fff;
            font-size: 24px;
            font-weight: 900;
            letter-spacing: -0.04em;
            line-height: .95;
            text-shadow: 0 1px 16px rgba(0,0,0,.45);
        }

        .cp-product-card-mark {
            display: inline-flex;
            width: 20px;
            height: 20px;
            align-items: center;
            justify-content: center;
            margin-left: 6px;
            border-radius: 50%;
            background: #00a77d;
            color: #fff;
            font-size: 14px;
            line-height: 1;
            vertical-align: 3px;
        }

        .cp-product-card-body {
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 18px;
            border-left: 1.5px solid #171326;
        }

        .cp-product-card-title {
            margin: 0 0 12px;
            color: #171326;
            font-size: 19px;
            font-weight: 900;
            letter-spacing: -0.025em;
            line-height: 1.08;
        }

        .cp-product-card-table {
            width: 100%;
            margin-bottom: 18px;
            border-collapse: collapse;
            color: #171326;
            font-size: 12px;
            font-weight: 700;
        }

        .cp-product-card-table tr {
            border-bottom: 1px solid #b8b8b1;
        }

        .cp-product-card-table td {
            padding: 9px 0;
            vertical-align: top;
        }

        .cp-product-card-table td:last-child {
            text-align: right;
            font-weight: 900;
        }

        .cp-product-card-desc {
            margin: 0 0 20px;
            color: #5c6473;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.55;
        }

        .cp-product-card-actions {
            display: grid;
            gap: 9px;
            margin-top: auto;
        }

        .cp-product-card-button {
            display: flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #171326;
            border-radius: 3px;
            color: #171326;
            font-size: 12px;
            font-weight: 900;
            text-decoration: none;
            transition: background .2s ease, color .2s ease;
        }

        .cp-product-card-button-primary {
            border-color: #007b5f;
            background: #007b5f;
            color: #fff;
        }

        .cp-product-card-button:hover {
            background: #171326;
            color: #fff;
        }

        .cp-product-card-button-primary:hover {
            background: #006b53;
        }

        .cp-product-card-button .material-symbols-outlined {
            margin-left: 5px;
            font-size: 14px;
        }

        @media (max-width: 760px) {
            .cp-product-card {
                grid-template-columns: 1fr;
            }

            .cp-product-card-body {
                border-left: 0;
                border-top: 1.5px solid #171326;
            }
        }
    </style>
@endonce

<article class="cp-product-card">
    <div class="cp-product-card-media">
        <a href="{{ route('ch_product_single', $product['slug']) }}">
            <img src="{{ $product->getImageUrl() }}" alt="{{ $product->name }}">
        </a>
        <div class="cp-product-card-badge">
            {{ $product->name }} <span class="cp-product-card-mark">✦</span>
        </div>
    </div>

    <div class="cp-product-card-body">
        <h3 class="cp-product-card-title">{{ $product->name }}</h3>

        <table class="cp-product-card-table">
            <tbody>
                <tr>
                    <td>Category</td>
                    <td>{{ $product->category->name ?? 'Digital Product' }}</td>
                </tr>
                <tr>
                    <td>Type</td>
                    <td>{{ $product->isBundle() ? __('shop.Bundle') : __('shop.Product') }}</td>
                </tr>
                <tr>
                    <td>Updated</td>
                    <td>{{ optional($product->updated_at)->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td>Price</td>
                    <td>{!! function_exists('ch_format_storefront_price') ? ch_format_storefront_price($product->starting_price) : ch_format_price($product->starting_price) !!}</td>
                </tr>
            </tbody>
        </table>

        <p class="cp-product-card-desc">{{ Str::limit(strip_tags($product->description), 86) }}</p>

        <div class="cp-product-card-actions">
            <a href="{{ route('ch_product_single', $product['slug']) }}" class="cp-product-card-button">
                More Details
            </a>
            <a href="{{ route('ch_product_single', $product['slug']) }}" class="cp-product-card-button cp-product-card-button-primary">
                Live Demo
                <span class="material-symbols-outlined">visibility</span>
            </a>
        </div>
    </div>
</article>
