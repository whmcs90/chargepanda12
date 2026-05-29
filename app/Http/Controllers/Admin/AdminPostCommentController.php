<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\PostComment;
use App\Models\User;
use Illuminate\Http\Request;

class AdminPostCommentController extends Controller
{
    protected $data = [];

    public function index()
    {
        $this->data['title'] = 'Comments';

        $query = PostComment::orderBy('id', 'desc');

        if (request('post_id')) {
            $query->where('post_id', request('post_id'));
        }

        if (request('user_id')) {
            $query->where('user_id', request('user_id'));
        }

        if (request('status')) {
            $query->where('status', request('status'));
        }

        $this->data['comments'] = $query->paginate(10);

        $this->data['posts'] = BlogPost::has('comments')->get();

        $this->data['users'] = User::has('comments')->get();

        return view('admin.blog.comments.index', $this->data);
    }

    public function edit($id)
    {
        $this->data['title'] = 'Edit Comment';

        $this->data['comment'] = PostComment::findOrFail($id);

        return view('admin.blog.comments.edit', $this->data);
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'content' => 'nullable',
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $comment = PostComment::findOrFail($id);

        $comment->update([
            'content' => $validatedData['content'],
            'status' => $validatedData['status'],
        ]);

        return redirect()->route('ch-admin.blog.comments.edit', $comment->id)->with('success', 'Comment updated successfully.');
    }

    public function destroy($id)
    {
        $comment = PostComment::findOrFail($id);

        $comment->delete();

        return redirect()->route('ch-admin.blog.comments.index')->with('success', 'Comment deleted successfully.');
    }

    public function bulkDestroy(Request $request)
    {
        $validatedData = $request->validate([
            'comments' => 'required|array|min:1',
            'comments.*' => 'exists:post_comments,id',
        ]);

        PostComment::whereIn('id', $validatedData['comments'])->delete();

        session()->flash('success', 'Selected Comments deleted successfully!');

        return response()->json(['success' => true]);
    }
}
