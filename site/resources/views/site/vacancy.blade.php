@extends('site.layout')
@section('title', $vacancy->title)

@section('content')
<section class="pagina">
  <div class="wrap">
    <a href="{{ site_link('#vagas') }}" class="voltar">← Vagas</a>
    <div class="vaga-detalhe">
      <div>
        <span class="rotulo">{{ $vacancy->category }}</span>
        <h2>{{ $vacancy->title }}</h2>
        <div class="meta">@if ($vacancy->is_new)<span class="nova">Nova</span>@endif<span>{{ $vacancy->location }}</span><span>{{ $vacancy->modality }}</span><span>{{ $vacancy->contract_type }}</span></div>
        <div class="artigo-corpo">
          @foreach (preg_split('/\n\s*\n/', trim((string) $vacancy->description)) as $paragrafo)
            <p>{!! nl2br(e($paragrafo)) !!}</p>
          @endforeach
        </div>
      </div>
      <div class="vaga-box">
        <b>{{ $vacancy->company?->name ?? 'Ana Tomé Consultoria' }}</b>
        <p>Envie seu currículo informando o nome da vaga. O processo é conduzido com total sigilo.</p>
        <a href="{{ $vacancy->apply_url ?: 'mailto:'.$s['topo_email'].'?subject='.rawurlencode('Candidatura: '.$vacancy->title) }}" class="btn btn-m">Candidatar-se</a>
      </div>
    </div>
  </div>
</section>
@endsection
