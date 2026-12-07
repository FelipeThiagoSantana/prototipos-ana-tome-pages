<?php

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

if (! function_exists('media_url')) {
    /**
     * URL pública de uma imagem: aceita URL completa, arquivo em public/ (ex.: img/logo.png)
     * ou arquivo enviado pelo painel (disco "public").
     */
    function media_url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }
        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }
        if (Str::startsWith($path, 'img/')) {
            return asset($path);
        }

        return Storage::disk('public')->url($path);
    }
}

if (! function_exists('site_icon')) {
    /** Conteúdo interno (paths) de um ícone SVG da biblioteca do site. */
    function site_icon(?string $key): string
    {
        return config("site.icons.$key.1", config('site.icons.estrela.1'));
    }
}

if (! function_exists('site_link')) {
    /** Converte âncoras ("#contato") em links para a home, para funcionarem em qualquer página. */
    function site_link(?string $url): string
    {
        if (blank($url)) {
            return '#';
        }
        if (str_starts_with($url, '#')) {
            return request()->is('/') ? $url : url('/').$url;
        }
        if (str_starts_with($url, '/')) {
            return url($url);
        }

        return $url;
    }
}
