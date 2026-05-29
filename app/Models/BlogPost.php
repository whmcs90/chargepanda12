<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Cviebrock\EloquentSluggable\SluggableScopeHelpers;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Plank\Mediable\Mediable;

class BlogPost extends Model
{
    use HasFactory, Sluggable, SluggableScopeHelpers, Mediable;

    protected $table = 'blog_posts';

    protected $guarded = ['id'];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    protected $appends = [
        'excerpt',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
                'onUpdate' => true,
                'unique' => true,
            ],
        ];
    }

    protected static function booted()
    {
        static::deleted(function ($post) {
            $post->comments()->delete();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function categories()
    {
        return $this->belongsToMany(BlogCategory::class, 'post_category', 'post_id', 'category_id');
    }

    public function category()
    {
        return $this->belongsToMany(BlogCategory::class, 'post_category', 'post_id', 'category_id')->limit(1);
    }

    public function comments()
    {
        return $this->hasMany(PostComment::class, 'post_id')->orderBy('created_at', 'desc');
    }

    public function getExcerptAttribute()
    {
        return Str::limit(strip_tags($this->attributes['content'] ?? ''), 93, '...');
    }

    public function hasFeaturedImage()
    {
        return $this->hasMedia('featuredImage');
    }

    public function getFeaturedImage($size = 'medium')
    {
        return $this->firstMedia('featuredImage')->getUrl($size);
    }

    public function getReadTimeAttribute()
    {
        $wordCount = str_word_count(strip_tags($this->content));
        $minutes = max(1, ceil($wordCount / 200));
        return $minutes;
    }
}
