<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Webhook\WebhookBulkDestroyRequest;
use App\Http\Requests\Webhook\WebhookCreateRequest;
use App\Http\Requests\Webhook\WebhookUpdateRequest;
use App\Services\WebhookService;
use Laracasts\Flash\Flash;

class AdminWebhooksController extends Controller
{
    protected $data = [];
    protected $webhookService;

    public function __construct(WebhookService $webhookService)
    {
        $this->webhookService = $webhookService;
    }

    public function index()
    {
        $searchTerm = \request()->input('search');
        $events = \request()->input('events');

        if ($searchTerm || $events) {
            $this->data['webhooks'] = $this->webhookService->search($searchTerm, $events, $perPage = 10);
        } else {
            $this->data['webhooks'] = $this->webhookService->paginate($perPage = 10);
        }

        $this->data['title'] = 'Webhooks';

        return view('admin.webhooks.index', $this->data);
    }

    public function create()
    {
        $this->data['title'] = 'Create Webhook';

        return view('admin.webhooks.create', $this->data);
    }

    public function store(WebhookCreateRequest $request)
    {
        $validateData = $request->validated();

        $webhook = $this->webhookService->store($validateData);

        session()->flash('success', 'Webhook created successfully.');

        return redirect()->route('ch-admin.webhooks.edit', $webhook->id);
    }

    public function edit($id)
    {
        $webhook = $this->webhookService->find($id);

        if (!$webhook) {
            return redirect()->back()->with('error', 'Webhook not found');
        }

        $this->data['webhook'] = $webhook;
        $this->data['title'] = 'Edit ' . $webhook->name;

        return view('admin.webhooks.edit', $this->data);
    }

    public function update(WebhookUpdateRequest $request, $id)
    {
        $validateData = $request->validated();

        $webhook = $this->webhookService->find($id);

        if (!$webhook) {
            return redirect()->back()->with('error', 'Webhook not found');
        }

        $this->webhookService->update($webhook, $validateData);

        session()->flash('success', 'Webhook updated successfully.');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $this->webhookService->destroy($id);

        session()->flash('success', 'Webhook deleted successfully.');

        return redirect()->back();
    }

    public function bulkDestroy(WebhookBulkDestroyRequest $request)
    {
        $validateData = $request->validated();

        try {
            $this->webhookService->deleteWebhooks($validateData);
            Flash::success('Webhooks deleted successfully.');
            return response()->json(['success' => true]);
        } catch (\Exception $ex) {
            Flash::error('Failed to delete webhooks: ' . $ex->getMessage());
            return response()->json(['success' => false]);
        }
    }
}
