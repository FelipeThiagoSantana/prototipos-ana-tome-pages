<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'slug', 'category', 'excerpt', 'body', 'image', 'is_published', 'published_at', 'sort_order', 'user_id'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Article $article) {
            if (blank($article->slug)) {
                $base = Str::slug($article->title) ?: 'artigo';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->whereKeyNot($article->getKey())->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $article->slug = $slug;
            }
            if ($article->is_published && ! $article->published_at) {
                $article->published_at = now();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderByDesc('published_at');
    }
}
