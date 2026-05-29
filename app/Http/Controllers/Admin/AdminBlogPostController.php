<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class AdminBlogPostController extends Controller
{
    protected $data = [];

    public function index()
    {
        $this->data['title'] = 'Posts';

        $query = BlogPost::with('categories', 'user')->orderBy('id', 'desc');

        if (request()->filled('category_id')) {
            $query->whereHas('categories', function($query) {
                $query->where('category_id', request('category_id'));
            });
        }

        if (request()->filled('status')) {
            $query->where('status', request('status'));
        }

        if (request('search')) {
            $query->where(function ($query) {
                $query->where('title', 'like', '%' . request('search') . '%')
                    ->orWhere('content', 'like', '%' . request('search') . '%');
            });
        }

        $this->data['posts'] = $query->paginate(10);

        $this->data['categories'] = BlogCategory::has('posts')->get();

        return view('admin.blog.posts.index', $this->data);
    }

    public function create()
    {
        $this->data['title'] = 'Create Post';

        $this->data['categories'] = BlogCategory::all();

        return view('admin.blog.posts.create', $this->data);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'status' => 'required|in:draft,published',
            'category_id' => 'required|array|min:1',
            'category_id.*' => 'exists:blog_categories,id',
        ], [
            'category_id.required' => 'Please select at least one category.',
            'category_id.min' => 'Please select at least one category.',
            'category_id.*.exists' => 'One or more categories do not exist.',
        ]);

        $post = BlogPost::create([
            'title' => $validatedData['title'],
            'content' => $validatedData['content'],
            'status' => $validatedData['status'],
            'published_at' => now(),
            'author_id' => auth()->id(),
        ]);

        $post->categories()->sync($validatedData['category_id']);

        if (\request()->has('featuredImage')) {
            $post->syncMedia(\request()->input('featuredImage'), 'featuredImage');
        }

        return redirect()->route('ch-admin.blog.posts.edit', $post->id)->with('success', 'Post created successfully!');
    }

    public function edit($id)
    {
        $this->data['title'] = 'Edit Post';

        $this->data['post'] = BlogPost::findOrFail($id);

        $this->data['featuredImage'] = $this->data['post']->getMedia('featuredImage')->map(function ($media) {
            return [
                'id' => $media->id,
                'name' => $media->filename . '.' . $media->extension,
                'image_url' => $media->getUrl('thumbnail'),
                'size' => $media->size,
            ];
        });

        $this->data['categories'] = BlogCategory::all();

        return view('admin.blog.posts.edit', $this->data);
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'status' => 'required|in:draft,published',
            'category_id' => 'required|array|min:1',
            'category_id.*' => 'exists:blog_categories,id',
        ], [
            'category_id.required' => 'The category field is required.',
            'category_id.min' => 'At least one category must be selected.',
        ]);

        $post = BlogPost::findOrFail($id);

        if ($post->status == 'published' && $validatedData['status'] == 'draft') {
            $post->published_at = null;
        }

        $post->update([
            'title' => $validatedData['title'],
            'content' => $validatedData['content'],
            'status' => $validatedData['status'],
        ]);

        $post->categories()->sync($validatedData['category_id']);

        if (\request()->has('featuredImage')) {
            $post->syncMedia(\request()->input('featuredImage'), 'featuredImage');
        }

        return redirect()->route('ch-admin.blog.posts.edit', $post->id)->with('success', 'Post updated successfully.');
    }

    public function destroy($id)
    {
        $post = auth()->user()->posts()->where('id', $id)->first();

        $post->delete();

        return redirect()->route('ch-admin.blog.posts.index')->with('success', 'Post deleted successfully.');
    }

    public function bulkDestroy(Request $request)
    {
        $validatedData = $request->validate([
            'posts' => 'required|array|min:1',
            'posts.*' => 'exists:blog_posts,id',
        ]);

        $posts = BlogPost::whereIn('id', $validatedData['posts'])->get();

        foreach ($posts as $post) {
            $post->delete();
        }

        session()->flash('success', 'Selected Posts deleted successfully!');

        return response()->json(['success' => true]);
    }
}
