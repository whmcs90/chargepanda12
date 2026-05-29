<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coupon\CouponCreateRequest;
use App\Http\Requests\Coupon\CouponUpateRequest;
use App\Repositories\CouponRepository;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Laracasts\Flash\Flash;

class AdminCouponsController extends Controller
{
    protected $data = [];
    protected CouponRepository $couponRepository;
    private $productService;

    public function __construct(CouponRepository $couponRepository, ProductService $productService)
    {
        $this->couponRepository = $couponRepository;

        $this->productService = $productService;
    }

    public function index()
    {
        $this->data['title'] = 'Coupons';

        $searchTerm = \request('search');
        $type = \request('type');
        $startDate = \request('start_date');
        $endDate = \request('end_date');
        $status = \request('status');

        if ($searchTerm || $type || $startDate || $endDate || $status) {
            $this->data['coupons'] = $this->couponRepository->filter($searchTerm, $type, $startDate, $endDate, $status);
        } else {
            $this->data['coupons'] = $this->couponRepository->getAll();
        }

        return view('admin.coupons.index', $this->data);
    }

    public function create()
    {
        $this->data['title'] = 'Create Coupons';

        $this->data['products'] = $this->productService->all()->pluck('name', 'id');

        return view('admin.coupons.create', $this->data);
    }

    public function store(CouponCreateRequest $request)
    {
        $validateData = $request->validated();

        try {
            $coupon = $this->couponRepository->store(Arr::except($validateData, ['products']), $validateData['products'] ?? []);
        } catch (\Exception $ex) {
            return redirect()->back()
                ->withInput()
                ->withErrors($ex->getMessage());
        }

        Flash::success('Coupon added successfully.');

        return redirect()->route('ch-admin.coupons.edit', [$coupon->id]);
    }

    public function edit($id)
    {
        $this->data['title'] = 'Edit Coupon';

        $this->data['coupon'] = $this->couponRepository->getById($id);

        $this->data['products'] = $this->productService->all()->pluck('name', 'id');

        return view('admin.coupons.edit', $this->data);
    }

    public function update(CouponUpateRequest $request, $id)
    {
        $validateData = $request->validated();

        $this->couponRepository->update(Arr::except($validateData, ['products']), $validateData['products'] ?? [], $id);

        Flash::success('Coupon updated successfully.');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $this->couponRepository->deleteById($id);

        return redirect()->back()->with('success', 'Coupon deleted successfully.');
    }

    public function bulkDestroy(Request $request)
    {
        $validateData = $request->validate([
            'coupon_ids' => 'required|array|min:1|exists:coupons,id',
        ]);

        try {
            $this->couponRepository->deleteCoupons($validateData['coupon_ids']);
            Flash::success('Coupons deleted successfully.');
            return response()->json(['success' => true]);
        } catch (\Exception $ex) {
            Flash::error('Failed to delete coupons: ' . $ex->getMessage());
            return response()->json(['success' => false]);
        }
    }
}
