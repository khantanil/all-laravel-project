<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Blog extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'blog_tag');
    }

    // Use slug in URLs like /blog/{slug}
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted()
    {
        // On create: set slug if empty
        static::creating(function (Blog $blog) {
            if (blank($blog->slug)) {
                $blog->slug = static::uniqueSlug($blog->title);
            }
        });

        // OPTIONAL:
        // If you want slug to change when title changes, keep this.
        // If you want slug to stay stable, delete this whole updating() block.
        static::updating(function (Blog $blog) {
            if ($blog->isDirty('title')) {
                $blog->slug = static::uniqueSlug($blog->title, $blog->id);
            }
        });
    }

    // Make a unique slug: my-title, my-title-1, my-title-2...
    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'post';
        $slug = $base;
        $i = 1;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
