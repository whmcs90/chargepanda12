<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Faq\FaqBulkDestroyRequest;
use App\Http\Requests\Faq\FaqCreateRequest;
use App\Http\Requests\Faq\FaqUpdateRequest;
use App\Models\Product;
use App\Services\FaqService;

class AdminFaqsController extends Controller
{
    protected array $data = [];
    private $faqService;

    public function __construct(FaqService $faqService)
    {
        $this->faqService = $faqService;
    }

    public function index()
    {
        $this->data['title'] = 'FAQs';

        $faqs = $this->faqService->all()->load('product');

        $search = \request()->get('search', '');

        if (!empty($search)) {
            $faqs = $faqs->filter(function ($faq) use ($search) {
                return stripos($faq->question, $search) !== false || stripos($faq->answer, $search) !== false;
            });
        }

        $this->data['faqs'] = $faqs->groupBy('product_id');

        return view('admin.kb.faqs.index', $this->data);
    }

    public function create()
    {
        $this->data['title'] = 'Create FAQs';

        $this->data['products'] = Product::select('id', 'name')->get();

        return view('admin.kb.faqs.create', $this->data);
    }

    public function store(FaqCreateRequest $request)
    {
        $validateData = $request->validated();

        foreach ($validateData['faqs'] as $faqData) {
            $this->faqService->create([
                'product_id' => $validateData['product_id'] ?? 0,
                'question' => $faqData['question'],
                'answer' => $faqData['answer'],
            ]);
        }

        return redirect()->route('ch-admin.kb.faqs.edit', $validateData['product_id'] ?? 0)->with('success', 'FAQs created successfully!');
    }

    public function edit($productId)
    {
        $this->data['title'] = 'Edit FAQs';

        $this->data['faqs'] = $this->faqService->findAllByProduct($productId);

        $this->data['products'] = Product::select('id', 'name')->get();

        $this->data['product_id'] = $productId;

        return view('admin.kb.faqs.edit', $this->data);
    }

    public function update(FaqUpdateRequest $request)
    {
        $validateData = $request->validated();

        $productId = $validateData['product_id'] ?? 0;

        $existingFaqs = $this->faqService->findAllByProduct($productId);

        $updatedFaqIds = collect($validateData['faqs'])->pluck('id')->filter()->all();

        foreach ($existingFaqs as $faq) {
            if (!in_array($faq->id, $updatedFaqIds)) {
                $faq->delete();
            }
        }

        foreach ($validateData['faqs'] as $faqData) {
            if (isset($faqData['id'])) {
                $faq = $this->faqService->find($faqData['id']);
                if ($faq) {
                    $faq->update([
                        'product_id' => $validateData['product_id'],
                        'question' => $faqData['question'],
                        'answer' => $faqData['answer'],
                    ]);
                }
            } else {
                $this->faqService->create([
                    'product_id' => $productId,
                    'question' => $faqData['question'],
                    'answer' => $faqData['answer'],
                ]);
            }
        }

        return redirect()->route('ch-admin.kb.faqs.edit', $productId)->with('success', 'FAQs updated successfully!');
    }

    public function destroy($productId)
    {
        $this->faqService->deleteAllWithProductId($productId);

        return redirect()->back()->with('success', 'FAQs deleted successfully!');
    }

    public function bulkDestroy(FaqBulkDestroyRequest $request)
    {
        $validateData = $request->validated();

        $productIds = $validateData['product_ids'];

        foreach ($productIds as $productId) {
            $this->faqService->deleteAllWithProductId($productId);
        }

        session()->flash('success', 'Selected faqs deleted successfully!');

        return response()->json(['success' => true]);
    }
}
