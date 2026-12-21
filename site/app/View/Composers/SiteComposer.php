<?php

namespace App\View\Composers;

use App\Models\ContentItem;
use App\Models\Setting;
use Illuminate\Support\Fluent;
use Illuminate\View\View;

/**
 * Disponibiliza os textos do site ($s) e os blocos do cabeçalho/rodapé ($nav)
 * para todas as views em resources/views/site.
 */
class SiteComposer
{
    public function compose(View $view): void
    {
        static $nav = null;

        $nav ??= ContentItem::where('is_active', true)
            ->whereIn('section', ['menu', 'rodape_frentes', 'rodape_institucional', 'rodape_redes'])
            ->orderBy('sort_order')->orderBy('id')
            ->get()
            ->groupBy('section');

        $view->with('s', new Fluent(Setting::allCached()))->with('nav', $nav);
    }
}
