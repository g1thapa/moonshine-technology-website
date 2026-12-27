<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentItem extends Model
{
    protected $fillable = [
        'type', 'title', 'slug', 'excerpt', 'body', 'category',
        'featured_image', 'demo_url', 'features', 'data', 'status', 'published_at',
        'seo_title', 'seo_description', 'canonical_url', 'robots_index',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'features' => 'array',
            'published_at' => 'datetime',
            'robots_index' => 'boolean',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }
}
