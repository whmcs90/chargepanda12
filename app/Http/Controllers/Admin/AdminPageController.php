<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class AdminPageController extends Controller
{
    protected $data = [];

    public function __construct()
    {
        $this->data['title'] = 'Pages';
    }

    public function index()
    {
        $this->data['pages'] = Page::latest('id')->paginate(10);
        return view('admin.page.index', $this->data);
    }

    public function create()
    {
        $this->data['title'] = 'Create Page';
        return view('admin.page.create', $this->data);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        Page::create($validatedData);

        return redirect()->route('ch-admin.page.index');
    }

    public function edit($id)
    {
        $this->data['title'] = 'Edit Page';
        $this->data['page'] = Page::findOrFail($id);
        return view('admin.page.edit', $this->data);
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);

        $page = Page::findOrFail($id);

        $page->title = $validatedData['title'];
        $page->is_published = $request->has('is_published');
        $page->meta_title = $validatedData['meta_title'] ?? null;
        $page->meta_description = $validatedData['meta_description'] ?? null;
        $page->content = $validatedData['content'] ?? null;

        $page->save();

        return redirect()->route('ch-admin.page.index');
    }

    public function destroy($id)
    {
        $page = Page::findOrFail($id);
        $page->delete();

        return redirect()->route('ch-admin.page.index');
    }
}
