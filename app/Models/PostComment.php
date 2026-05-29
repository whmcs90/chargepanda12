<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostComment extends Model
{
    use HasFactory;

    protected $table = 'post_comments';

    protected $fillable = ['post_id', 'user_id', 'parent_id', 'content', 'status'];

    public function post()
    {
        return $this->belongsTo(BlogPost::class, 'post_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function parent()
    {
        return $this->belongsTo(PostComment::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(PostComment::class, 'parent_id')
            ->where('status', 'approved')
            ->orderBy('created_at');
    }

    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }

    public static function filterVisible($comments, $userId, $showPendingRejected)
    {
        return $comments->filter(function ($comment) use ($userId, $showPendingRejected) {
            $isOwn = $comment->user_id === $userId;

            if ($comment->parent_id !== null) return false;

            if ($isOwn) {
                return $showPendingRejected == '1'
                    ? in_array($comment->status, ['pending', 'approved', 'rejected'])
                    : $comment->status === 'approved';
            }

            return $comment->status === 'approved';
        });
    }

}

