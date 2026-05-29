<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BillingAddress;
use App\Models\Country;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PricingTier;
use App\Models\State;
use App\Repositories\CouponRepository;
use App\Services\CartService;
use App\Services\CustomFieldService;
use App\Services\PaymentGatewayManager;
use Carbon\Carbon;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    /**
     * @var cart
     */
    private $cart;
    /**
     * @var CouponRepository
     */
    private CouponRepository $couponRepository;

    private PaymentGatewayManager $gatewayManager;

    public function __construct(CartService $cart, CouponRepository $couponRepository, PaymentGatewayManager $gatewayManager)
    {
        $this->cart = $cart;

        $this->couponRepository = $couponRepository;

        $this->gatewayManager = $gatewayManager;
    }

    public function checkout()
    {
        if ($this->cart->countItems() < 1) {
            return redirect('/');
        }

        $gateways = $this->gatewayManager->getAvailableGateways();
        $user_state = $user_country = 0;
        $countries = Country::all();
        $states = collect([]);

        $this->cart->refresh();

        if (\Auth::check()) {
            $user = \Auth::user();

            $billingAddress = $user->billingAddress ?? new BillingAddress; // Fetch the latest billing address

            if ($billingAddress) {
                $states = $billingAddress->country->states ?? collect([]);
                $user_state = $billingAddress->state_id ?? 0;
                $user_country = $billingAddress->country_id ?? 0;
            }
        }

        $cartItems = $this->cart->getCartItemsTransformed();
        $planItems = $this->cart->getPricingTierItems();
        $model = $planItems->first()->model;
        $model->load(['plan.pricingTiers.addons', 'product.addons']);

        // Collect custom checkout field definitions for each cart item
        $rawCartItems = $this->cart->getCartItems();
        $customFieldService = app(CustomFieldService::class);
        $customFieldDefs  = $customFieldService->getFieldsForCart($rawCartItems);
        $customFieldsInit = $customFieldService->getInitialValues($customFieldDefs);

        $plan = $product = $pricing_tier = null;
        if ($model instanceof PricingTier) {
            $plan = $model->plan;
            $product = $model->product;
            $pricing_tier = $model;
        }

        $cart = $this->cart;

        $checkoutMode = 'cart';
        $checkoutUrls = [
            'orderSummary' => route('ch_get_order_summary'),
            'billingDetails' => route('ch_billing_details'),
            'validateBilling' => route('frontend.validate.billing-info'),
            'updateBilling' => route('ch_update_billing'),
            'updateCart' => route('ch_cart_update'),
            'saveOrder' => route('ch_order_save'),
            'safeRedirect' => route('gateway.safe.redirect'),
            'getStates' => url('ch-admin/ajax'),
        ];

        $pageHeader = [
            'title' => __('checkout.Checkout'),
            'subtitle' => __('checkout.Complete your purchase'),
            'breadcrumbs' => [
                ['label' => __('general.Home'), 'url' => url('/')],
                ['label' => __('general.Shop'), 'url' => route('frontend.products.all')],
                ['label' => __('checkout.Checkout')],
            ]
        ];

        return view('theme::pages.checkout.index', compact(
            'product',
            'plan',
            'pricing_tier',
            'countries',
            'states',
            'cart',
            'user_state',
            'user_country',
            'cartItems',
            'planItems',
            'gateways',
            'checkoutMode',
            'checkoutUrls',
            'pageHeader',
            'customFieldDefs',
            'customFieldsInit'
        ));
    }

    /**
     * @throws ValidationException
     */
    public function validateBillingFields(): JsonResponse
    {
        $data = request()->all();

        // Validation rules
        $rules = [
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'address'      => 'required|string|max:255',
            'city'         => 'required|string|max:255',
            'zip'          => 'required|string|max:20',
            'state_id'     => 'required|integer|exists:states,id',
            'country_id'   => 'required|integer|exists:countries,id',
        ];

        if (!auth()->check()) {
            $rules['email'] = 'required|email|max:255|unique:users,email';
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        $messages = [
            'email.unique' => __('auth.The email has already been taken.'),
        ];

        // Validate input
        $validator = Validator::make($data, $rules, $messages);

        if ($validator->fails()) {
            throw ValidationException::withMessages($validator->errors()->toArray());
        }

        // add county name and state name to the data
        $data['country_name'] = Country::find($data['country_id'])->name ?? '';
        $data['state_name'] = State::find($data['state_id'])->name ?? '';

        return response()->json([
            'success' => true,
            'billing_address' => Arr::except($data, ['password', 'password_confirmation']),
        ]);
    }


    public function getOrderSummary(): JsonResponse
    {
        $cartItems = $this->cart->getCartItemsTransformed()->map(function ($item) {
            $itemArray = $item->toArray();
            $itemArray['priceFormatted'] = ch_format_price($item->price);
            $future = $this->cart->getFutureSubscriptionCharges($item);
            if ($future) {
                $itemArray['options']['then'] = $future;
            }
            return $itemArray;
        });

        $totalValue = (float) $this->cart->getTotal(false);

        return response()->json([
            'cartItems' => $cartItems,
            'discount' => $this->cart->discountAmount(false) ? $this->cart->discountAmount() : null,
            'tax' => $this->cart->getTax(false) ? $this->cart->getTax() : null,
            'subtotal' => $this->cart->getSubtotal(),
            'total' => $this->cart->getTotal(),
            'totalValue' => $totalValue,
            'isFree' => $totalValue <= 0,
        ]);
    }

    public function store()
    {
        $this->cart->clearCart();
        $addonIds      = \request('addons') ?? [];
        $pricingTierId = \request('pricing_tier_id');

        $pricingTier = PricingTier::where('id', $pricingTierId)
            ->with(['addons' => function ($query) use ($addonIds) {
                if (!empty($addonIds)) {
                    $query->whereIn('addons.id', $addonIds);
                }
            }])
            ->firstOrFail();

        $seatCount = max(1, (int) \request('seat_count', 1));

        $this->cart->addToCart($pricingTier, $seatCount);

        if (\request()->isJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('ch_cart');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     *
     */
    public function update(Request $request)
    {
        if ($request->input('apply_coupon') && !\session('discounted')) {
            return $this->applyCoupon($request);
        }

        if ($request->input('remove_coupon')) {
            session()->forget('discounted');
            session()->forget('discount_amount');
            session()->forget('coupon_code');
            session()->forget('coupon_id');
            session()->forget('on_subtotal');
        }

        return $this->getOrderSummary();
    }

    public function applyCoupon($request)
    {
        $code = $request->input('code') ? $request->input('code') : \session('coupon_code');

        if (!$code) {
            return response()->json(['error' => trans('checkout.Valid Coupon code is required')], 422);
        }

        $coupon = $this->couponRepository->getByCode($code);

        if (!$coupon) {
            return response()->json(['error' => trans('checkout.Coupon code is invalid')], 422);
        }

        if (!is_null($coupon->start_date) && !Carbon::parse($coupon->start_date)->isPast()) {
            return response()->json(['error' => trans('checkout.This Coupon code is valid from :date', ['date' => $coupon->start_date])], 422);
        }

        if (!is_null($coupon->end_date) && Carbon::parse($coupon->end_date)->addDay()->isPast()) {
            return response()->json(['error' => trans('checkout.Coupon is expired')], 422);
        }

        $products = $coupon->products->pluck('id')->toArray();
        $productModel = $this->cart->getPricingTierItems()->first()->model->load(['product']);

        if (sizeof($products) > 0 && !in_array($productModel?->product?->id, $products)) {
            return response()->json(['error' => trans('checkout.The Coupon is not valid for this product')], 422);
        }

        if ($coupon->use_once == 1) {
            $coupon_used = Order::where('user_id', \auth()->id())->where('discount_code', $coupon->code)->count();

            if ($coupon_used > 0) {
                return response()->json(['error' => trans('checkout.You have already used this coupon')], 422);
            }
        }

        if ($coupon->use_once == 0 && $coupon->max_uses != '') {
            $coupon_used = Order::where('user_id', \auth()->id())->where('discount_code', $coupon->code)->count();

            if ($coupon_used >= $coupon->max_uses) {
                return response()->json(['error' => trans('checkout.Coupon usage limit has exceeded')], 422);
            }
        }

        $this->cart->applyCouponCode($coupon);

        return $this->getOrderSummary();
    }

    public function payOrderShow($order_id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $order_id = decryptId($order_id);
        $data = [];

        $data['order'] = Order::where('user_id', auth()->id())->where('id', $order_id)->firstOrFail();
        $data['orderItems'] = OrderItem::where('order_id', $order_id)->get();

        $data['gateways'] = $this->gatewayManager->getAvailableGateways();
        $data['user_state'] = $data['user_country'] = 0;
        $data['countries'] = Country::all();
        $data['states'] = collect([]);

        if (\Auth::check()) {
            $user = \Auth::user();

            $billingAddress = $user->billingAddress ?? new BillingAddress;

            if ($billingAddress) {
                $data['states'] = $billingAddress->country->states ?? collect([]);
                $data['user_state'] = $billingAddress->state_id ?? 0;
                $data['user_country'] = $billingAddress->country_id ?? 0;
            }
        }

        $data['checkoutMode'] = 'payment';
        $data['checkoutUrls'] = [
            'orderSummary' => route('frontend.order.summary', $data['order']->id),
            'billingDetails' => route('ch_billing_details'),
            'validateBilling' => route('frontend.validate.billing-info'),
            'updateBilling' => route('ch_update_billing'),
            'updateCart' => null,
            'saveOrder' => route('frontend.order.pay', $data['order']->id),
            'safeRedirect' => route('gateway.safe.redirect'),
            'getStates' => url('ch-admin/ajax'),
        ];
        
        // Pass empty/null values for variables expected by the view but not needed for payment
        $data['product'] = null;
        $data['plan'] = null;
        $data['pricing_tier'] = null;
        $data['cart'] = null;
        $data['cartItems'] = collect([]);
        $data['planItems'] = collect([]);

        return view('theme::pages.checkout.index', $data);
    }
}
