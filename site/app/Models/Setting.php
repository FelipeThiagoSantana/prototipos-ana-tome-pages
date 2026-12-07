<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public const CACHE_KEY = 'site.settings';

    /** Grupos exibidos no painel, na ordem do site. */
    public const GROUPS = [
        'geral' => 'Geral e cabeçalho',
        'hero' => 'Destaque (topo)',
        'sobre' => 'A consultoria',
        'valores' => 'Valores',
        'frentes' => 'Frentes de trabalho',
        'vagas' => 'Vagas',
        'depoimentos' => 'Depoimentos',
        'artigos' => 'Artigos',
        'cta' => 'Chamada final',
        'contato' => 'Contato',
        'rodape' => 'Rodapé',
    ];

    protected $fillable = ['key', 'group', 'label', 'type', 'value', 'sort_order'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /** @return array<string, string|null> */
    public static function allCached(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => static::query()->pluck('value', 'key')->all());
    }
}
