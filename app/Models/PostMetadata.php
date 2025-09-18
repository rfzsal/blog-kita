<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostMetadata extends Model
{
    protected $fillable = [
        'view_count',
        'post_id',
        'category_id',
        'published_at',
        'status',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }
}
