@extends('site.layout')
@section('title', $s['artigos_titulo'])

@section('content')
<section class="cinza pagina">
  <div class="wrap">
    <div class="cab"><div><span class="rotulo">{{ $s['artigos_rotulo'] }}</span><h2>{{ $s['artigos_titulo'] }}</h2></div></div>
    @if ($articles->isEmpty())
      <div class="vazio">Nenhum artigo publicado ainda.</div>
    @else
    <div class="artigos-todos">
      @foreach ($articles as $art)
      <a class="art" href="{{ route('site.article', $art) }}"><div class="foto" style="background-image:url('{{ media_url($art->image) }}')"></div><div class="txt"><small>{{ $art->category }}</small><h3>{{ $art->title }}</h3><p>{{ $art->excerpt }}</p></div></a>
      @endforeach
    </div>
    <div style="margin-top:32px">{{ $articles->links('site.pagination') }}</div>
    @endif
  </div>
</section>
@endsection
