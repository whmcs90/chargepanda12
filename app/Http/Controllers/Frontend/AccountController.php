<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BillingAddress;
use App\Models\Country;
use App\Models\Order;
use App\Models\Review;
use App\Models\State;
use App\Rules\ValidatePassword;
use App\Services\DownloadLimitService;
use App\Services\OrderService;
use App\Services\RegistrationFieldService;
use App\Services\UserService;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\Rule;
use Laracasts\Flash\Flash;
use Swift_TransportException;

class AccountController extends Controller
{
    protected $data = [];

    private $userService;
    protected $orderService;
    private $zipDownloadService;
    private $downloadLimitService;
    private $registrationFieldService;

    public function __construct(
        UserService $userService,
        OrderService $orderService,
        \App\Services\ZipDownloadService $zipDownloadService,
        DownloadLimitService $downloadLimitService,
        RegistrationFieldService $registrationFieldService
    ) {
        $this->userService              = $userService;
        $this->orderService             = $orderService;
        $this->zipDownloadService       = $zipDownloadService;
        $this->downloadLimitService     = $downloadLimitService;
        $this->registrationFieldService = $registrationFieldService;
    }

    public function downloadAll($id)
    {
        if (! request()->hasValidSignature()) {
            abort(401);
        }

        $versionId = decrypt($id);

        // 1. Get all downloadable items for the user
        $allDownloads = $this->orderService->getDownloadsForUser(\Auth::id());
        
        // 2. Find the DTO that corresponds to the product containing this version
        $targetItem = $allDownloads->first(function ($item) use ($versionId) {
            return $item->product->files->pluck('id')->contains($versionId);
        });

        if (!$targetItem) {
             abort(403, __('account.Version not found or access denied'));
        }

        // 3. Find the specific version (ProductFile)
        $version = $targetItem->product->files->where('id', $versionId)->first();

        // 4. Verify Access using DTO logic
        if (!$targetItem->isAccessible($version)) {
            abort(403, $targetItem->getRefusalReason() ?? 'Access denied.');
        }

        // 5. Check daily download limit (zip counts as one event)
        $user  = \Auth::user();
        $order = $targetItem->order;
        if (!$this->downloadLimitService->canDownload($user, $order)) {
            abort(429, __('account.Daily download limit reached. Resets at midnight.'));
        }

        // 6. Get all files for this version
        $mediaItems = $version->getMedia('product_files');

        if ($mediaItems->isEmpty()) {
            return redirect()->back()->withErrors(['error' => __('account.No files found for this version')]);
        }

        // 7. Log before streaming (zip = no specific media_id)
        $this->downloadLimitService->log($user, $order, 0, $version->id);

        // 8. Create Zip Name (Product Name - Version - Date)
        $zipName = \Str::slug($targetItem->product->name) . '-v' . $version->version . '.zip';

        // 9. Stream Zip
        return $this->zipDownloadService->createZipStream($mediaItems, $zipName);
    }

    public function edit()
    {
        $user           = \Auth::user()->load('meta');
        $billingAddress = $user->billingAddress ?? new BillingAddress;
        $countries      = Country::all()->pluck('name', 'id');
        $states         = $billingAddress->country_id
            ? State::where('country_id', $billingAddress->country_id)->get()->pluck('name', 'id')
            : collect([]);

        $registrationFields = $this->registrationFieldService->getAll()->where('is_user_editable', true);

        $pageHeader = [
            'title'    => __('account.Edit Account'),
            'subtitle' => __('account.Update your account information'),
            'breadcrumbs' => [
                ['label' => __('general.Home'), 'url' => url('/')],
                ['label' => __('account.Edit Profile')],
            ]
        ];

        return view('theme::pages.account.profile', compact('user', 'billingAddress', 'countries', 'states', 'registrationFields', 'pageHeader'));
    }

    public function billingDetails()
    {
        // Billing details have been merged into the profile page
        if (\request()->ajax()) {
            $billingAddress = \Auth::user()->billingAddress ?? new BillingAddress;
            return response()->json([
                'success'         => true,
                'billing_address' => $billingAddress->toArray(),
            ]);
        }

        return redirect()->route('frontend.user.account');
    }

    public function updateBillingDetails(Request $request)
    {
        $user = \Auth::user();

        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'zip' => 'required|string|max:10',
            'phone_number' => 'required|string|max:15',
            'email' => 'nullable|string|email|max:255',
            'country_id' => ['required', Rule::exists('countries', 'id')],
            'state_id' => ['required', Rule::exists('states', 'id')],
        ]);

        $billingAddress = $user->billingAddress()->updateOrCreate(['user_id' => $user->id], $validatedData);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => trans('account.Billing details updated successfully!'),
                'billing_address' => $billingAddress,
            ]);
        }

        Flash::success(trans('account.Billing details updated successfully!'));

        return redirect()->back();
    }

    public function orders()
    {
        $pageHeader = [
            'title' => __('account.Orders'),
            'subtitle' => __('account.Your recent orders'),
            'breadcrumbs' => [
                ['label' => __('general.Home'), 'url' => url('/')],
                ['label' => __('account.Orders')],
            ]
        ];
        $orders = \Auth::user()->orders()->where('order_type', getConstant('BILLING_ONETIME'))->orderBy('id', 'DESC')->paginate(15);
        return view('theme::pages.account.orders.index', compact('orders', 'pageHeader'));
    }

    public function view_order(Request $request, $order_id)
    {
        $productFiles = [];
        if (\auth()->check()) {
            $order = $this->orderService->getOrderByEncryptedId($order_id);
            $order->load('items.customFields');
            $productFiles = $this->orderService->getProductFilesFromOrder($order);
        } else {
            $order = Order::with('items.customFields')->findOrFail($order_id);
            $order_key = $order->getMeta('order_key');

            if (is_null($order_key) || $order_key != $request->input('key')) {
                abort(404);
            }
        }

        $pageHeader = [
            'title' => __('account.Order Details'),
            'subtitle' => __('account.View your order details'),
            'breadcrumbs' => [
                ['label' => __('general.Home'), 'url' => url('/')],
                ['label' => __('account.Orders'), 'url' => route('ch_user_orders')],
                ['label' => __('account.Order Details')],
            ]
        ];

        if ($order->subscription_id) {
            return redirect()->route('frontend.subscriptions.orders.show', [
                'subscription_id' => $order->subscription->id,
                'order_id' => $order_id
            ]);
        }

        return \auth()->guest()
            ? view('theme::pages.account.orders.show', compact('order'))
            : view('theme::pages.account.orders.show', compact('order', 'productFiles', 'pageHeader'));
    }

    public function postReview(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);

        if ($order->user_id !== \auth()->id()) {
            return redirect()->back()->withErrors(['error' => __('account.You are not authorized to rate this order')]);
        }

        $existingReview = Review::where('order_id', $orderId)->first();

        if ($existingReview) {
            return redirect()->back()->withErrors(['error' => __('account.You have already rated this order')]);
        }

        $validateData = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string',
        ]);

        $productData = $this->orderService->getProductDetailsFromOrder($order);

        Review::create([
            'user_id' => \auth()->id(),
            'order_id' => $orderId,
            'product_id' => $productData['product_id'],
            'plan_id' => $productData['plan_id'],
            'pricing_tier_id' => $productData['pricing_tier_id'],
            'rating' => $validateData['rating'],
            'feedback' => $validateData['feedback'],
        ]);

        Flash::success(trans('account.Thank you for your review.'));

        return redirect()->back();
    }

    public function update(Request $request)
    {
        $user  = \Auth::user();
        $input = $request->all();

        $rules = [
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'email'        => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string|max:50',
            'company_name' => 'nullable|string|max:255',
            'address'      => 'nullable|string|max:255',
            'city'         => 'nullable|string|max:255',
            'zip'          => 'nullable|string|max:20',
            'country_id'   => 'nullable|exists:countries,id',
            'state_id'     => 'nullable|exists:states,id',
        ];

        if (isset($input['current_password'])) {
            $rules['current_password'] = [new ValidatePassword($user)];
            $rules['new_password']     = 'required|string|min:6';
            $input['password']         = Hash::make($input['new_password']);
        }

        // Dynamic custom field rules
        $editableFields = $this->registrationFieldService->getAll()->where('is_user_editable', true);
        foreach ($editableFields as $field) {
            if ($field->type === 'checkbox') {
                $rules["reg_fields.{$field->name}"] = $field->is_required ? 'required|accepted' : 'nullable';
            } else {
                $rules["reg_fields.{$field->name}"] = $field->is_required ? 'required|string|max:1000' : 'nullable|string|max:1000';
            }
        }

        $request->validate($rules);

        try {
            // Map billing fields to what UserRepository expects
            $input['billing_address'] = $input['address'] ?? null;
            $input['billing_city']    = $input['city'] ?? null;
            $input['billing_zip']     = $input['zip'] ?? null;
            $input['billing_state']   = $input['state_id'] ?? null;
            $input['billing_country'] = $input['country_id'] ?? null;

            $this->userService->update($input, $user->id);
        } catch (\Exception $ex) {
            return redirect()->back()
                ->withInput()
                ->withErrors(trans('account.An error occurred during your profile update. Please try again later.'));
        }

        Flash::success(trans('account.Profile updated successfully.'));

        return redirect()->route('frontend.user.account');
    }

    public function notifications(Request $request)
    {
        if ($request->ajax()) {

            if ($request->has('mark_all_as_read')) {
                auth()->user()->unreadNotifications->markAsRead();
            }

            if ($request->has('delete_notifications')) {
                auth()->user()->notifications()->delete();
            }

            $view = (string)View::make('theme::account.notifications_popup');
            return response()->json(['success' => true, 'html' => $view]);
        }
    }

    public function licenses()
    {
        $licenses = \Auth::user()->licenses()->orderBy('id', 'DESC')->paginate(15);

        $pageHeader = [
            'title' => __('account.My Licenses'),
            'subtitle' => __('account.View and manage your purchased licenses'),
            'breadcrumbs' => [
                ['label' => __('general.Home'), 'url' => url('/')],
                ['label' => __('account.Licenses')],
            ]
        ];

        return view('theme::pages.account.orders.licenses', compact('licenses', 'pageHeader'));
    }

    public function showLicense($id)
    {
        $license = \Auth::user()->licenses()->findOrFail($id);

        $pageHeader = [
            'title' => __('account.Manage License'),
            'subtitle' => $license->product_name ?? 'Product License',
            'breadcrumbs' => [
                ['label' => __('general.Home'), 'url' => url('/')],
                ['label' => __('account.Licenses'), 'url' => route('frontend.account.licenses')],
                ['label' => __('account.Manage')],
            ]
        ];

        return view('theme::pages.account.orders.manage-license', compact('license', 'pageHeader'));
    }

    public function updateLicense(Request $request, $id)
    {
        $license = \Auth::user()->licenses()->findOrFail($id);

        if ($license->is_revoked || (!is_null($license->expiry_date) && $license->expiry_date < now())) {
            return redirect()->back()->withErrors(['error' => __('account.This license is expired or revoked and cannot be modified.')]);
        }

        // Validate comma-separated IPs and Domains
        $validatedData = $request->validate([
            'allowed_ips' => 'nullable|string',
            'allowed_domains' => 'nullable|string',
        ]);

        // Clean & parse IPs
        $allowedIps = [];
        if (!empty($validatedData['allowed_ips'])) {
            $ips = array_map('trim', explode(',', $validatedData['allowed_ips']));
            foreach ($ips as $ip) {
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    $allowedIps[] = $ip;
                }
            }
            if (count($allowedIps) > 10) {
                return redirect()->back()->withErrors(['error' => __('account.You can only specify up to 10 IP addresses.')]);
            }
        }

        // Clean & parse Domains
        $allowedDomains = [];
        if (!empty($validatedData['allowed_domains'])) {
            $domains = array_map('trim', explode(',', $validatedData['allowed_domains']));
            foreach ($domains as $domain) {
                // Basic domain validation (remove scheme if present)
                $domain = preg_replace('/^https?:\/\//', '', $domain);
                $domain = preg_replace('/^www\./', '', $domain);
                $domain = trim($domain, '/');
                if (preg_match('/^[a-z0-9]+([\-\.]{1}[a-z0-9]+)*\.[a-z]{2,5}(:[0-9]{1,5})?(\/.*)?$/ix', $domain)) {
                    $allowedDomains[] = $domain;
                }
            }
            if (count($allowedDomains) > 10) {
                return redirect()->back()->withErrors(['error' => __('account.You can only specify up to 10 domains.')]);
            }
        }

        $license->update([
            'allowed_ips' => $allowedIps,
            'allowed_domains' => $allowedDomains,
        ]);

        Flash::success(__('account.License updated successfully.'));
        return redirect()->back();
    }

    public function downloads()
    {
        $user      = \Auth::user();
        $downloads = $this->orderService->getDownloadsForUser($user->id);

        // Build per-order quota info (null = unlimited). Keyed by order ID.
        $quotas = [];
        foreach ($downloads as $download) {
            $orderId = $download->order->id;
            if (!array_key_exists($orderId, $quotas)) {
                $quotas[$orderId] = $this->downloadLimitService->getRemaining($user, $download->order);
            }
        }

        // Group bundle children under their parent; keep standalone items as-is.
        // Result: array of ['type' => 'standalone', 'item' => DownloadableItem]
        //                or ['type' => 'bundle', 'product' => Product, 'order' => Order, 'children' => Collection]
        $entries   = [];
        $bundleMap = []; // 'orderId_productId' => index in $entries

        foreach ($downloads as $download) {
            if ($download->bundleProduct) {
                $key = $download->order->id . '_' . $download->bundleProduct->id;
                if (!array_key_exists($key, $bundleMap)) {
                    $bundleMap[$key] = count($entries);
                    $entries[] = [
                        'type'     => 'bundle',
                        'product'  => $download->bundleProduct,
                        'order'    => $download->order,
                        'children' => collect([$download]),
                    ];
                } else {
                    $entries[$bundleMap[$key]]['children']->push($download);
                }
            } else {
                $entries[] = ['type' => 'standalone', 'item' => $download];
            }
        }

        $entries = collect($entries);

        $pageHeader = [
            'title' => __('account.My Downloads'),
            'subtitle' => __('account.Access and manage all your purchased digital products.'),
            'breadcrumbs' => [
                ['label' => __('general.Home'), 'url' => url('/')],
                ['label' => __('account.My Downloads')],
            ]
        ];

        return view('theme::pages.account.downloads.index', compact('entries', 'pageHeader', 'quotas'));
    }

    public function downloadVersions($id)
    {
        try {
            $orderId = decryptId($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $userId = \Auth::id();
        
        // 1. Get all downloads (DTOs)
        $downloads = $this->orderService->getDownloadsForUser($userId);

        // 2. Find the specific download item for this order ID (+ optional product ID for bundle children)
        $productId = request('product');
        $download = $downloads->first(function ($item) use ($orderId, $productId) {
            return $item->order->id == $orderId
                && (!$productId || $item->product->id == $productId);
        });

        if (!$download) {
            abort(403, __('account.Product not found or access denied'));
        }

        // 3. Strict Security Checks requested by User
        // "only accessible if support policy is enabled and support has expired"
        if (!$download->hasPolicy) {
             abort(403, __('account.This product does not have a support policy'));
        }

        if ($download->status !== 'expired') {
             abort(403, __('account.Support is active. You can download the latest version from your dashboard'));
        }

        $product = $download->product;
        
        // 4. Prepare Breadcrumbs
        $pageHeader = [
            'title' => $product->name . ' - ' . __('account.Version History'),
            'breadcrumbs' => [
                ['label' => __('general.Home'), 'url' => url('/')],
                ['label' => __('account.My Downloads'), 'url' => route('frontend.account.downloads')],
                ['label' => $product->name, 'url' => '#'], // Could link to product page if desired
                ['label' => __('account.Version History')],
            ]
        ];

        return view('theme::pages.account.downloads.versions', compact(
            'download',
            'pageHeader'
        ));
    }

    public function attachment($id)
    {
        if (! request()->hasValidSignature()) {
            abort(401);
        }

        $mediaId = decrypt($id);

        return $this->downloadFile($mediaId);
    }

    public function downloadFile($mediaId)
    {
        // 1. Get all downloadable items for the user (using our robust DTO logic)
        $allDownloads = $this->orderService->getDownloadsForUser(\Auth::id());
        
        // 2. Find the DTO that corresponds to the product containing this media
        $targetItem = $allDownloads->first(function ($item) use ($mediaId) {
            return $item->product->files
                ->flatMap(fn($file) => $file->getMedia('product_files'))
                ->pluck('id')
                ->contains($mediaId);
        });

        if (!$targetItem) {
             abort(403, __('account.File not found or access denied'));
        }

        // 3. Find the specific version (ProductFile) for this media
        $version = $targetItem->product->files->first(function ($file) use ($mediaId) {
             return $file->getMedia('product_files')->pluck('id')->contains($mediaId);
        });

        // 4. Verify Access using DTO logic
        if (!$targetItem->isAccessible($version)) {
            abort(403, $targetItem->getRefusalReason() ?? 'Access denied.');
        }

        // 5. Check daily download limit
        $user  = \Auth::user();
        $order = $targetItem->order;
        if (!$this->downloadLimitService->canDownload($user, $order)) {
            abort(429, __('account.Daily download limit reached. Resets at midnight.'));
        }

        // 6. Serve the file
        $media = $version->getMedia('product_files')->where('id', $mediaId)->first();

        if (!\Storage::disk($media->disk)->exists($media->getDiskPath())) {
            abort(404, __('account.File missing from storage'));
        }

        // 7. Log the download
        $this->downloadLimitService->log($user, $order, $media->id, $version->id);

        return \Storage::disk($media->disk)->download($media->getDiskPath(), $media->filename . '.' . $media->extension);
    }
    public function reviews()
    {
        $userId = \Auth::id();

        // 1. Fetch Submitted Reviews
        $submittedReviews = Review::where('user_id', $userId)
            ->with(['product', 'plan', 'order.items']) // Eager load order items for name resolution
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Pre-calculate display names to avoid logic in view
        foreach ($submittedReviews as $review) {
            $productName = $review->product->name ?? 'Product';
            
            if ($review->order && $review->order->main_items && $review->order->main_items->count() > 0) {
                // User requested logic for consistent naming
                $productName = $review->order->main_items->first()->name;
            }
            $review->product_name_display = $productName;
        }

        // 2. Fetch Pending Reviews
        // Get all paid orders
        $orders = \Auth::user()->orders()
            ->where('order_type', getConstant('BILLING_ONETIME')) 
            ->where('status', getConstant('ORDER_STATUS_COMPLETED'))
            ->with('items')
            ->get();

        $reviewedOrderIds = Review::where('user_id', $userId)->pluck('order_id')->toArray();
        
        $pendingReviews = collect();

        foreach ($orders as $order) {
            // Fix: Check if order is already reviewed (since postReview limits 1 review per order)
            if (in_array($order->id, $reviewedOrderIds)) {
                continue;
            }

            foreach ($order->main_items as $item) {
                // Prevent duplicate pending requests for the same product
                if (!$pendingReviews->contains('product_id', $item->product_id)) {
                    $pendingReviews->push((object)[
                        'order_id' => $order->id,
                        'order_reference' => $order->order_reference,
                        'product_id' => $item->product_id,
                        'product_name' => $item->name,
                        'product_image' => $item->product_image, // Check actual attribute name
                        'purchase_date' => $order->created_at
                    ]);
                }
            }
        }

        $pageHeader = [
            'title' => __('account.My Reviews'),
            'subtitle' => __('account.Manage your product reviews and feedback'),
            'breadcrumbs' => [
                ['label' => __('general.Home'), 'url' => url('/')],
                ['label' => __('account.My Reviews')],
            ]
        ];

        return view('theme::pages.account.reviews.index', compact('submittedReviews', 'pendingReviews', 'pageHeader'));
    }
}
