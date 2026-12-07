<?php

/*
| Estrutura editável do site.
| "sections" descreve os blocos repetíveis (tabela content_items) e quais campos
| cada um usa no painel. "icons" é a biblioteca de ícones SVG do layout.
*/

return [

    'sections' => [
        'menu' => [
            'label' => 'Menu principal',
            'help' => 'Links do menu no topo do site.',
            'fields' => ['title' => ['Texto', 'text'], 'url' => ['Link (ex.: #sobre)', 'text']],
        ],
        'numeros' => [
            'label' => 'Números em destaque',
            'help' => 'Faixa branca logo abaixo do topo.',
            'fields' => ['title' => ['Destaque (ex.: 40 anos)', 'text'], 'subtitle' => ['Descrição', 'text']],
        ],
        'formacoes' => [
            'label' => 'Formação acadêmica',
            'help' => 'Quadros da seção "A consultoria".',
            'fields' => ['title' => ['Curso', 'text'], 'subtitle' => ['Tipo / instituição', 'text']],
        ],
        'pmv' => [
            'label' => 'Propósito, missão e visão',
            'help' => 'Marque "destaque" para o quadro com fundo azul.',
            'fields' => ['title' => ['Título', 'text'], 'body' => ['Texto', 'textarea'], 'highlight' => ['Destaque (fundo azul)', 'checkbox']],
        ],
        'valores' => [
            'label' => 'Valores',
            'fields' => ['icon' => ['Ícone', 'icon'], 'title' => ['Título', 'text'], 'body' => ['Texto', 'textarea']],
        ],
        'frentes' => [
            'label' => 'Frentes de trabalho',
            'help' => 'Use o texto OU a lista. Na lista, uma linha por item no formato "Destaque · complemento".',
            'fields' => ['icon' => ['Ícone', 'icon'], 'title' => ['Título', 'text'], 'body' => ['Texto', 'textarea'], 'list' => ['Lista (opcional)', 'textarea']],
        ],
        'passos' => [
            'label' => 'Passos da candidatura',
            'help' => 'Lista numerada no quadro "Recrutamento e Seleção".',
            'fields' => ['title' => ['Passo', 'text']],
        ],
        'depoimentos' => [
            'label' => 'Depoimentos',
            'fields' => ['body' => ['Depoimento', 'textarea'], 'title' => ['Nome do cliente', 'text'], 'subtitle' => ['Cargo · empresa', 'text']],
        ],
        'contato_info' => [
            'label' => 'Informações de contato',
            'fields' => ['icon' => ['Símbolo (ex.: ⌂ ☏ @ ◎)', 'text'], 'title' => ['Título', 'text'], 'body' => ['Texto', 'text']],
        ],
        'rodape_frentes' => [
            'label' => 'Rodapé · coluna 1',
            'fields' => ['title' => ['Texto', 'text'], 'url' => ['Link (opcional)', 'text']],
        ],
        'rodape_institucional' => [
            'label' => 'Rodapé · coluna 2',
            'fields' => ['title' => ['Texto', 'text'], 'url' => ['Link (opcional)', 'text']],
        ],
        'rodape_redes' => [
            'label' => 'Rodapé · coluna 3',
            'fields' => ['title' => ['Texto', 'text'], 'url' => ['Link (opcional)', 'text']],
        ],
    ],

    'icons' => [
        'estrela' => ['Estrela', '<path d="M12 3l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.4 6.8 19.1l1-5.8L3.5 9.2l5.9-.9z"/>'],
        'alvo' => ['Alvo', '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r=".8"/>'],
        'coracao' => ['Coração', '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>'],
        'camadas' => ['Camadas', '<path d="M12 4 3 8.5l9 4.5 9-4.5L12 4zM3 15l9 4.5 9-4.5"/>'],
        'aperto' => ['Aperto de mãos', '<path d="M8 12l3 3 5-5"/><path d="M3 12l4-4 3 2M21 12l-4-4-3 2M7 16l2 2M17 16l-2 2"/>'],
        'lupa' => ['Lupa', '<circle cx="11" cy="11" r="6"/><path d="m20 20-4.5-4.5"/>'],
        'grafico' => ['Gráfico', '<path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/>'],
        'pessoas' => ['Pessoas', '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.5 3.4-5.5 6.5-5.5s5.7 2 6.5 5.5"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18.5 14.8c1.6.8 2.7 2.6 3 5.2"/>'],
        'capelo' => ['Capelo', '<path d="M12 3 3 8l9 5 9-5-9-5z"/><path d="M7 10.5V16c0 1.5 2.2 3 5 3s5-1.5 5-3v-5.5"/>'],
        'seta' => ['Seta', '<path d="M5 12h14M13 6l6 6-6 6"/>'],
        'casa' => ['Casa', '<path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-5h4v5"/>'],
        'ciclo' => ['Ciclo', '<path d="M20 12a8 8 0 1 1-2.3-5.7"/><path d="M20 4v5h-5"/>'],
        'documento' => ['Documento', '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/>'],
    ],

];
