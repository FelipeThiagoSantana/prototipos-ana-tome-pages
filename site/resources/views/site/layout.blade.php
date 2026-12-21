<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@hasSection('title')@yield('title') · @endif{{ $s['site_titulo'] }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
</head>
<body>

@if (filled($s['aviso_topo']))
<div class="proto">{{ $s['aviso_topo'] }}</div>
@endif

<div class="topbar"><div class="wrap">
  <div><span>{{ $s['topo_cidade'] }}</span><span>{{ $s['topo_email'] }}</span><span>{{ $s['topo_telefone'] }}</span></div>
  <div>{{ $s['topo_redes'] }}</div>
</div></div>

<header><div class="wrap nav">
  <a href="{{ url('/') }}" class="logo"><img src="{{ media_url($s['logo']) }}" alt="Ana Tomé"></a>
  <nav><ul>
    @foreach ($nav->get('menu', []) as $link)
    <li><a href="{{ site_link($link->url) }}">{{ $link->title }}</a></li>
    @endforeach
  </ul></nav>
  <a href="{{ site_link($s['header_botao_link']) }}" class="btn btn-m">{{ $s['header_botao'] }}</a>
</div></header>

@yield('content')

<footer>
  <div class="wrap">
    <div class="fgrid">
      <div><a href="{{ url('/') }}" class="logo"><img src="{{ media_url($s['logo']) }}" alt="Ana Tomé"></a><p style="margin-top:16px;max-width:280px">{{ $s['rodape_slogan'] }}</p></div>
      @foreach (['rodape_frentes' => 'rodape_col1', 'rodape_institucional' => 'rodape_col2', 'rodape_redes' => 'rodape_col3'] as $section => $titleKey)
      <div><h4>{{ $s[$titleKey] }}</h4><ul>
        @foreach ($nav->get($section, []) as $link)
        <li>@if ($link->url)<a href="{{ site_link($link->url) }}">{{ $link->title }}</a>@else{{ $link->title }}@endif</li>
        @endforeach
      </ul></div>
      @endforeach
    </div>
    <div class="copy"><span>{{ $s['rodape_copyright'] }}</span><span>{{ $s['rodape_privacidade'] }}</span></div>
  </div>
</footer>

@if (filled($s['whatsapp_link']))
<a href="{{ $s['whatsapp_link'] }}" class="whats" target="_blank" rel="noopener"><svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3z"/></svg><span>{{ $s['whatsapp_texto'] }}</span></a>
@endif

@stack('scripts')
</body>
</html>
