<?php

namespace App\Http\Controllers\Frontend\Helpdesk;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Order;
use App\Models\Product;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use App\Notifications\Ticket\CustomerResponseNotification;
use App\Notifications\Ticket\TicketClosureNotification;
use App\Notifications\Ticket\TicketCreatedAdminNotification;
use App\Notifications\Ticket\TicketCreatedNotification;
use App\Notifications\Ticket\TicketStatusUpdateNotification;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use MediaUploader;

class TicketsController extends Controller
{
    protected array $data = [];
    protected $upload_path = '';

    public function index(Request $request)
    {
        $this->data['title'] = __('tickets.title|Tickets');

        // Build query
        $query = Ticket::where('user_id', auth()->id());

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('reference_id', 'like', '%' . $search . '%')
                  ->orWhere('subject', 'like', '%' . $search . '%');
            });
            $this->data['search'] = $search;
        }

        // Apply status filter
        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
            $this->data['status'] = $request->input('status');
        }

        // Get paginated results
        $this->data['tickets'] = $query->orderBy('created_at', 'desc')->paginate(5)->appends($request->except('page'));

        $this->data['pageHeader'] = [
            'title' => __('tickets.title|Tickets'),
            'subtitle' => __('tickets.Manage your support tickets'),
            'breadcrumbs' => [
                ['label' => __('general.Home'), 'url' => url('/')],
                ['label' => __('tickets.Tickets')],
            ]
        ];

        return view('theme::pages.account.tickets.index', $this->data);
    }

    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('warning', __('tickets.You must be logged in to create a ticket'));
        }

        $this->data['title'] = __('tickets.Create Ticket');

        $this->data['categories'] = TicketCategory::all();

        $this->data['products'] = Product::all();

        $this->data['orders'] = Order::where('user_id', auth()->id())->get();

        $maxOpenTickets = setting('ticket_system.max_tickets_per_user', 3);

        $openTicketCount = Ticket::where('user_id', auth()->id())
            ->where('status', 'Open')
            ->count();

        if ($openTicketCount >= $maxOpenTickets) {
            session()->flash('warning', __('tickets.You already have :count open tickets. Please resolve them before creating a new one', ['count' => $maxOpenTickets]));
        }

        return view('theme::pages.account.tickets.create', $this->data);
    }

    public function store(Request $request)
    {
        $maxOpenTickets = setting('ticket_system.max_tickets_per_user', 3);

        $openTicketCount = Ticket::where('user_id', auth()->id())
            ->where('status', 'Open')
            ->count();

        if ($openTicketCount >= $maxOpenTickets) {
            return redirect()->route('helpdesk.tickets.create')
                ->with('warning', __('tickets.You already have :count open tickets. Please resolve them before creating a new one', ['count' => $maxOpenTickets]));
        }

        $validatedData = $request->validate([
            'order_id' => 'nullable|exists:orders,id',
            'category_id' => 'required|exists:ticket_categories,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ], [
            'order_id.exists' => __('tickets.The order field is not valid'),
            'category_id.required' => __('tickets.The category field is required'),
            'category_id.exists' => __('tickets.The category field is not valid'),
        ]);

        $ticket = Ticket::create([
            'order_id' => $validatedData['order_id'] ?? null,
            'category_id' => $validatedData['category_id'],
            'subject' => $validatedData['subject'],
            'user_id' => auth()->id(),
            'priority' => setting('ticket_system.default_priority', 'Medium'),
        ]);

        $ticketMessage = $ticket->messages()->create([
            'user_id' => auth()->id(),
            'message_content' => $validatedData['message'],
        ]);

        if (setting('ticket_system.file_attachments', 1)) {
            if ($request->has('attachments') && count($request->input('attachments')) > 0) {
                $ticketMessage->syncMedia($request->input('attachments'), 'attachments');

            }
        }

        if (setting('ticket_system.copy_to_customer', 1)) {
            $ticket->user->notify(new TicketCreatedNotification($ticket));
        }

        if (setting('ticket_system.notify_admin', 1)) {
            $adminUsers = User::whereHas('roles', function ($query) {
                $query->whereName('administrator');
            })->get();

            foreach ($adminUsers as $admin) {
                $admin->notify(new TicketCreatedAdminNotification($ticket));
            }
        }

        return redirect()->route('helpdesk.tickets.show', [$ticket->id])->with('success', __('tickets.Your ticket has been created successfully'));
    }

    public function show($id)
    {
        $ticket = Ticket::whereId($id)->first();

        $this->data['title'] = __('tickets.Ticket [:reference]', ['reference' => $ticket->reference_id]);

        $this->data['ticket'] = $ticket;

        $this->data['messages'] = $ticket->messages()->with('media')->latest('created_at')->get();

        $this->data['categories'] = TicketCategory::all();

        $this->data['pageHeader'] = [
            'title' => __('tickets.title|Ticket Details'),
            'subtitle' => __('tickets.View ticket details and messages'),
            'breadcrumbs' => [
                ['label' => __('general.Home'), 'url' => url('/')],
                ['label' => __('tickets.Tickets'), 'url' => route('helpdesk.tickets.index')],
                ['label' => __('tickets.Ticket Details')],
            ]
        ];

        return view('theme::pages.account.tickets.show', $this->data);
    }

    public function update(Request $request, $id)
    {
        // Check if this is a status-only update (from Mark as Resolved/Reopen button)
        $isStatusOnly = $request->boolean('status_only');

        $validatedData = $request->validate([
            'message' => $isStatusOnly ? 'nullable|string' : 'required|string',
            'status' => 'nullable|in:Open,In Progress,Resolved,Closed',
        ]);

        $ticket = Ticket::findOrFail($id);

        $originalStatus = $ticket->status;

        $newStatus = $validatedData['status'] ?? null;
        if ($newStatus && $newStatus !== $ticket->status) {
            $ticket->update([
                'status' => $newStatus,
            ]);
        }

        $ticket->update([
            'updated_at' => now(),
        ]);

        // Only create a message if one was provided
        if (!empty($validatedData['message'])) {
            $ticketMessage = $ticket->messages()->create([
                'user_id' => auth()->id(),
                'message_content' => $validatedData['message'],
            ]);

            if (setting('ticket_system.file_attachments', 1)) {
                if ($request->has('attachments') && count($request->input('attachments')) > 0) {
                    $ticketMessage->syncMedia($request->input('attachments'), 'attachments');
                }
            }

            if (setting('ticket_system.customer_response_to_admin', 1)) {
                $adminUsers = User::whereHas('roles', function ($query) {
                    $query->whereName('administrator');
                })->get();

                foreach ($adminUsers as $admin) {
                    $admin->notify(new CustomerResponseNotification($ticketMessage));
                }
            }
        }

        if ($originalStatus !== $ticket->status) {
            if (in_array($ticket->status, ['Resolved', 'Closed'])) {
                $ticket->user->notify(new TicketClosureNotification($ticket));
            } else {
                $ticket->user->notify(new TicketStatusUpdateNotification($ticket));
            }
        }

        return redirect()->back()->with('success', __('tickets.Ticket updated successfully'));
    }

    public function uploadAttachment(): JsonResponse
    {
        $file = \request()->file('file');
        $disk = \request()->has('disk') ? \request()->input('disk') : 'public';

        $this->upload_path = ($disk == 'public') ? $this->upload_path : str_replace('uploads', 'local', $this->upload_path);

        try {
            $media = MediaUploader::fromSource($file)
                ->toDestination($disk, $this->upload_path)
                ->upload();
        } catch (Exception $exception) {
            return response()->json(['error' => $exception->getMessage()], 422);
        }

        return response()->json($media->id, 200);
    }

    public function deleteAttachment(): JsonResponse
    {
        $media = Media::find(\request('id'));
        if (!isset($media->id)) {
            return response()->json(__('tickets.Unable to delete file'), 422);
        } else {
            $id = $media->id;

            $media->delete();

            return response()->json($id, 200);
        }
    }
}
