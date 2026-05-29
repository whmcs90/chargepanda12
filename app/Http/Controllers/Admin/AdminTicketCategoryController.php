<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ticket\TicketCreateRequest;
use App\Http\Requests\Ticket\TicketUpdateRequest;
use App\Models\TicketCategory;
use Illuminate\Http\Request;

class AdminTicketCategoryController extends Controller
{
    protected array $data = [];

    public function index()
    {
        $this->data['title'] = 'Ticket Categories';

        $query = TicketCategory::with('tickets')->orderBy('created_at', 'desc');

        if (request('search')) {
            $query->where(function ($query) {
                $query->where('name', 'like', '%' . request('search') . '%')
                    ->orWhere('description', 'like', '%' . request('search') . '%');
            });
        }

        $this->data['ticketCategories'] = $query->paginate(10);

        $this->data['allTicketCategories'] = TicketCategory::all();

        return view('admin.helpdesk.category.index', $this->data);
    }

    public function create()
    {
        $this->data['title'] = 'Create Ticket Category';
        return view('admin.helpdesk.category.create', $this->data);
    }

    public function store(TicketCreateRequest $request)
    {
        $validateData = $request->validated();

        $ticketCategory = TicketCategory::create([
            'name' => $validateData['name'],
            'description' => $validateData['description'],
        ]);

        return redirect()->route('ch-admin.ticket.category.edit', $ticketCategory->id)->with('success', 'Ticket Category Created Successfully.');
    }

    public function edit($id)
    {
        $ticketCategory = TicketCategory::findOrFail($id);

        if(!$ticketCategory){
            return redirect()->back()->with('error', 'Ticket Category Not Found.');
        }

        $this->data['ticketCategory'] = $ticketCategory;
        $this->data['title'] = 'Edit Ticket Category';

        return view('admin.helpdesk.category.edit', $this->data);
    }

    public function update(TicketUpdateRequest $request, $id)
    {
        $ticket = TicketCategory::findOrFail($id);

        $validateData = $request->validated();

        $ticket->update($validateData);

        return redirect()->back()->with('success', 'Ticket category updated successfully.');
    }

    public function destroy(Request $request)
    {
        $deleteArticles = $request->boolean('deleteArticles');
        $singleDelete = $request->boolean('singleDelete');

        if ($singleDelete) {
            $this->handleSingleDelete($request->categoryIds[0], $deleteArticles, $request->movingCategoryId);
        } else {
            $this->handleBulkDelete($request->categoryIds, $deleteArticles, $request->movingCategoryId);
        }

        return response()->json(['success' => true]);
    }

    private function handleSingleDelete($categoryId, $deleteArticles, $movingCategoryId): void
    {
        $category = TicketCategory::findOrFail($categoryId);

        if ($deleteArticles) {
            $this->deleteCategoryWithTickets($category);
            session()->flash('success', 'Category with its tickets deleted successfully.');
        } else {
            $this->moveTicketsToCategory($category, $movingCategoryId);
            session()->flash('success', 'Category deleted and tickets moved successfully.');
        }
    }

    private function handleBulkDelete($categoryIds, $deleteArticles, $movingCategoryId): void
    {
        $categories = TicketCategory::whereIn('id', $categoryIds)->with('tickets')->get();

        foreach ($categories as $category) {
            if ($deleteArticles) {
                $this->deleteCategoryWithTickets($category);
            } else {
                $this->moveTicketsToCategory($category, $movingCategoryId);
            }
        }

        session()->flash('success', $deleteArticles ? 'Selected categories with their tickets deleted successfully.' : 'Selected categories deleted and tickets moved successfully.');
    }

    private function deleteCategoryWithTickets($category): void
    {
        if ($category->tickets && $category->tickets->isNotEmpty()) {
            foreach ($category->tickets as $ticket) {
                $ticket->delete();
            }
        }
        $category->delete();
    }

    private function moveTicketsToCategory($category, $movingCategoryId): void
    {
        $category->load('tickets');

        foreach ($category->tickets as $ticket) {
            $ticket->category_id = $movingCategoryId;
            $ticket->save();
        }

        $category->delete();
    }
}
