@extends('site.layout')
@section('title', $article->title)

@section('content')
<section class="pagina">
  <div class="wrap">
    <a href="{{ route('site.articles') }}" class="voltar">← {{ $s['artigos_titulo'] }}</a>
    <span class="rotulo">{{ $article->category }}</span>
    <h2>{{ $article->title }}</h2>
    @if ($article->image)
    <div class="foto artigo-capa" style="background-image:url('{{ media_url($article->image) }}')" role="img" aria-label="{{ $article->title }}"></div>
    @endif
    <div class="artigo-corpo">
      @foreach (preg_split('/\n\s*\n/', trim((string) $article->body)) as $paragrafo)
        <p>{!! nl2br(e($paragrafo)) !!}</p>
      @endforeach
    </div>
  </div>
</section>
@endsection
