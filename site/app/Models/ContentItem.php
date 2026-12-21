<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ContentItem extends Model
{
    protected $fillable = ['section', 'title', 'subtitle', 'body', 'list', 'icon', 'url', 'highlight', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return [
            'highlight' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeSection(Builder $query, string $section): Builder
    {
        return $query->where('section', $section)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Linhas da lista no formato "Destaque · complemento".
     *
     * @return array<int, array{0: string, 1: string|null}>
     */
    public function listLines(): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->list))
            ->map(fn ($l) => trim($l))
            ->filter()
            ->map(function ($line) {
                $parts = array_map('trim', explode('·', $line, 2));

                return [$parts[0], $parts[1] ?? null];
            })
            ->values()
            ->all();
    }

    /** Iniciais do nome (usadas nos depoimentos). */
    public function initials(): string
    {
        return collect(preg_split('/\s+/', trim($this->title)))
            ->filter()
            ->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->implode('');
    }
}
