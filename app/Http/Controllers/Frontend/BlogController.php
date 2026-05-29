<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\PostComment;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    protected $data = [];

    public function index()
    {
        $this->data['title'] = __('blog.title|Blog');

        $search = request()->input('search');

        $query = BlogPost::with('categories')
            ->where('status', 'published')
            ->orderBy('id', 'desc');

        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('content', 'like', '%' . $search . '%');
            });
            $this->data['search'] = $search;
        }

        $this->data['posts'] = $query->paginate(setting('blog.posts_count', 8))->appends(['search' => $search]);

        $this->data['categories'] = BlogCategory::with(['posts' => function ($query) {
            $query->where('status', 'published');
        }])
            ->take(setting('blog.categories_widget_count', 5))
            ->get();

        $this->data['pageHeader'] = [
            'title' => $search
                ? __('blog.Search results for') . ' "' . e($search) . '"'
                : ($this->data['posts']->currentPage() > 1
                    ? __('blog.Blog') . ' - ' . __('blog.Page') . ' ' . $this->data['posts']->currentPage()
                    : __('blog.Blog')),
            'subtitle' => __('blog.Latest posts and updates'),
            'breadcrumbs' => [
                ['label' => __('general.Home'), 'url' => url('/')],
                ['label' => __('blog.Blog')],
            ]
        ];

        if ($search) {
            return view('theme::pages.blog.search', $this->data);
        } else {
            return view('theme::pages.blog.index', $this->data);
        }
    }

    public function category($slug)
    {
        $category = BlogCategory::with('posts')->where('slug', $slug)->firstOrFail();

        $this->data['title'] = $category->name;

        $this->data['category'] = $category;

        $this->data['posts'] = $category->posts()->orderBy('created_at', 'desc')->paginate(setting('blog.posts_count', 8));

        $this->data['categories'] = BlogCategory::with(['posts' => function ($query) {
            $query->where('status', 'published');
        }])
            ->take(setting('blog.categories_widget_count', 5))
            ->get();

        $this->data['pageHeader'] = [
            'title' => $category->name,
            'subtitle' => __('blog.Posts in category') . ' ' . $category->name,
            'breadcrumbs' => [
                ['label' => __('general.Home'), 'url' => url('/')],
                ['label' => __('blog.Blog'), 'url' => route('blog.index')],
                ['label' => $category->name],
            ]
        ];

        return view('theme::pages.blog.category', $this->data);
    }

    public function post($slug)
    {
        $post = BlogPost::where('slug', $slug)->firstOrFail();

        $show_pending_rejected_comments = setting('blog.show_pending_rejected_comments', '0');
        $userId = auth()->id();

        $comments = PostComment::with(['user', 'childrenRecursive'])
            ->where('post_id', $post->id)
            ->whereNull('parent_id')
            ->when(!$userId, function ($query) {
                $query->where('status', 'approved');
            })
            ->when($userId, function ($query) use ($userId, $show_pending_rejected_comments) {
                $query->where(function ($q) use ($userId, $show_pending_rejected_comments) {
                    $q->where('user_id', $userId);

                    if ($show_pending_rejected_comments != '1') {
                        $q->where('status', 'approved');
                    } else {
                        $q->whereIn('status', ['approved', 'pending', 'rejected']);
                    }
                });
            })
            ->orderBy('created_at', 'asc')
            ->get();

        $pageHeader = [
            'title' => $post->title,
            // meta as subtitle,
//            'subtitle' => $post->meta_description ?: __('blog.Read more about') . ' ' . $post->title,
            'breadcrumbs' => [
                ['label' => __('general.Home'), 'url' => url('/')],
                ['label' => __('blog.Blog'), 'url' => route('blog.index')],
                ['label' => $post->title],
            ],
            'colClass' => 'col-lg-10 mx-auto',
        ];

        $relatedPosts = BlogPost::whereHas('categories', function ($query) use ($post) {
            $query->whereIn('blog_categories.id', $post->categories->pluck('id'));
        })
            ->where('id', '!=', $post->id)
            ->where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->take(2)
            ->get();

        return view('theme::pages.blog.post', [
            'post' => $post,
            'pageHeader' => $pageHeader,
            'title' => $post->title,
            'comments' => $comments,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    public function storeComment(Request $request, $id)
    {
        $validatedData = $request->validate([
            'content' => 'required',
        ]);

        $post = BlogPost::findOrFail($id);

        $parentId = $request->input('parent_id');

        if ($parentId) {
            $parentComment = PostComment::find($parentId);

            if ($parentComment) {
                $depth = 0;
                $parent = $parentComment;

                while ($parent->parent) {
                    $depth++;
                    $parent = $parent->parent;
                }

                if ($depth >= 4) {
                    return redirect()->back()->with('error', __('blog.Maximum reply depth reached. You cannot reply to this comment'));
                }
            }
        }

        PostComment::create([
            'post_id' => $post->id,
            'user_id' => auth()->check() ? auth()->id() : null,
            'content' => $validatedData['content'],
            'parent_id' => $parentId,
            'status' => setting('blog.comments_default_status', 'approved'),
        ]);

        return redirect()->back()->with('success', __('blog.Your comment has been submitted'));
    }

    public function updateComment(Request $request, $postId, $commentId)
    {
        $validatedData = $request->validate([
            'content' => 'required',
        ]);

        $comment = PostComment::findOrFail($commentId);

        if ($comment->user_id !== auth()->id()) {
            return redirect()->back()->with('error', __('blog.You can only edit your own comments'));
        }

        $commentAge = \Carbon\Carbon::parse($comment->created_at);
        $now = \Carbon\Carbon::now();
        $minutesPassed = $commentAge->diffInMinutes($now);

        if ($minutesPassed > 10) {
            return redirect()->back()->with('error', __('blog.You can only edit your comment within 10 minutes of posting'));
        }

        $comment->update([
            'content' => $validatedData['content'],
        ]);

        return redirect()->back()->with('success', __('blog.Your comment has been updated successfully'));
    }
}
