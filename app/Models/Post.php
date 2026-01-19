<?php

namespace App\Models;

use App\Models\Comment;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'slug', 'content', 'published', 'published_at'];

    // Casting - Converts published_at to Carbon instance automatically
    protected $casts = [
        'published' => 'boolean',
        'published_at' => 'datetime',
    ];

    // Accessor - Automatically formats title to Title Case
    public function getTitleAttribute($value)
    {
        return Str::title($value);
    }

    // Mutator - Automatically generates slug from title when setting
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    // Scope - Query only published posts
    public function scopePublished($query)
    {
        return $query->where('published', true)
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    // Relationship - A post has many comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Relationship - A post belongs to many categories (Many-to-Many)
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}
