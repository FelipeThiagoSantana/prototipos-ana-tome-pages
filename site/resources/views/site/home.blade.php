@extends('site.layout')

@section('content')
@php($sec = fn (string $name) => $items->get($name, collect()))

<section class="hero" style="padding:0">
  <div class="wrap">
    <div>
      <span class="tag">{{ $s['hero_tag'] }}</span>
      <h1>{{ $s['hero_titulo_inicio'] }} <span>{{ $s['hero_titulo_destaque'] }}</span> {{ $s['hero_titulo_fim'] }}</h1>
      <p>{{ $s['hero_texto'] }}</p>
      <div class="acoes">
        <a href="{{ site_link($s['hero_botao1_link']) }}" class="btn btn-m">{{ $s['hero_botao1'] }}</a>
        <a href="{{ site_link($s['hero_botao2_link']) }}" class="btn btn-o">{{ $s['hero_botao2'] }}</a>
      </div>
    </div>
    <div style="position:relative">
      <div class="foto" style="background-image:url('{{ media_url($s['hero_foto']) }}')" role="img" aria-label="{{ $s['hero_card_nome'] }}"></div>
      <div class="hero-card"><b>{{ $s['hero_card_nome'] }}</b><small>{{ $s['hero_card_cargo'] }}</small></div>
    </div>
  </div>
</section>

<div class="numeros"><div class="wrap"><div>
  @foreach ($sec('numeros') as $n)
  <div class="numero"><b>{{ $n->title }}</b><span>{{ $n->subtitle }}</span></div>
  @endforeach
</div></div></div>

<section id="sobre">
  <div class="wrap sobre">
    <div>
      <span class="rotulo">{{ $s['sobre_rotulo'] }}</span>
      <h2>{{ $s['sobre_titulo'] }}</h2>
      <p class="txt">{!! nl2br(e($s['sobre_texto'])) !!}</p>
      <div class="form-list">
        @foreach ($sec('formacoes') as $f)
        <div><b>{{ $f->title }}</b><span>{{ $f->subtitle }}</span></div>
        @endforeach
      </div>
    </div>
    <div class="pmv">
      @foreach ($sec('pmv') as $p)
      <div @class(['prop' => $p->highlight])><h3>{{ $p->title }}</h3><p>{!! nl2br(e($p->body)) !!}</p></div>
      @endforeach
    </div>
  </div>
</section>

<section class="cinza" style="padding:80px 0">
  <div class="wrap">
    <div class="cab" style="margin-bottom:0"><div><span class="rotulo">{{ $s['valores_rotulo'] }}</span><h2>{{ $s['valores_titulo'] }}</h2></div></div>
    <div class="valores">
      @foreach ($sec('valores') as $v)
      <div class="valor"><div class="ico"><svg viewBox="0 0 24 24">{!! site_icon($v->icon) !!}</svg></div><h3>{{ $v->title }}</h3><p>{{ $v->body }}</p></div>
      @endforeach
    </div>
  </div>
</section>

<section id="frentes">
  <div class="wrap">
    <div class="cab">
      <div><span class="rotulo">{{ $s['frentes_rotulo'] }}</span><h2>{{ $s['frentes_titulo'] }}</h2></div>
      <p>{{ $s['frentes_texto'] }}</p>
    </div>
    <div class="grid-serv">
      @foreach ($sec('frentes') as $f)
      <div class="card"><div class="ico"><svg viewBox="0 0 24 24">{!! site_icon($f->icon) !!}</svg></div><h3>{{ $f->title }}</h3>
        @if (filled($f->list))
        <ul>@foreach ($f->listLines() as [$bold, $rest])<li><b>{{ $bold }}</b>@if ($rest) · {{ $rest }}@endif</li>@endforeach</ul>
        @else
        <p>{{ $f->body }}</p>
        @endif
      </div>
      @endforeach
    </div>
    @if (filled($s['sigilo_titulo']))
    <div class="sigilo">
      <i><svg viewBox="0 0 24 24"><path d="M12 1a5 5 0 0 0-5 5v3H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V11a2 2 0 0 0-2-2h-1V6a5 5 0 0 0-5-5zm-3 5a3 3 0 0 1 6 0v3H9V6zm3 8a2 2 0 0 1 1 3.7V20h-2v-2.3A2 2 0 0 1 12 14z"/></svg></i>
      <div><b>{{ $s['sigilo_titulo'] }}</b><p>{{ $s['sigilo_texto'] }}</p></div>
    </div>
    @endif
  </div>
</section>

<section id="vagas" class="cinza">
  <div class="wrap recrut">
    <div class="recrut-info">
      <span class="rotulo" style="color:#e9b1a9">{{ $s['vagas_rotulo'] }}</span>
      <h2>{{ $s['vagas_titulo'] }}</h2>
      <p>{{ $s['vagas_texto'] }}</p>
      <ol class="passos">
        @foreach ($sec('passos') as $passo)
        <li>{{ $passo->title }}</li>
        @endforeach
      </ol>
      <a href="{{ site_link($s['vagas_botao_link']) }}" class="btn btn-m">{{ $s['vagas_botao'] }}</a>
    </div>
    <div>
      @if ($vacancies->isEmpty())
        <div class="vazio">{{ $s['vagas_vazio'] }}</div>
      @else
      <div class="filtros" data-filtros>
        <button type="button" class="on" data-cat="">Todas ({{ $vacancies->count() }})</button>
        @foreach (collect(\App\Models\Vacancy::CATEGORIES)->merge($vacancies->pluck('category'))->unique() as $cat)
        <button type="button" data-cat="{{ $cat }}">{{ $cat }}</button>
        @endforeach
      </div>
      @foreach ($vacancies as $vaga)
      <div class="vaga" data-cat="{{ $vaga->category }}"><h3>{{ $vaga->title }}</h3><div class="meta">@if ($vaga->is_new)<span class="nova">Nova</span>@endif<span>{{ $vaga->location }}</span><span>{{ $vaga->modality }}</span><span>{{ $vaga->contract_type }}</span></div><a href="{{ route('site.vacancy', $vaga) }}" class="btn btn-m">Candidatar-se</a></div>
      @endforeach
      @endif
    </div>
  </div>
</section>

<section>
  <div class="wrap">
    <div class="cab"><div><span class="rotulo">{{ $s['depoimentos_rotulo'] }}</span><h2>{{ $s['depoimentos_titulo'] }}</h2></div></div>
    <div class="depos">
      @foreach ($sec('depoimentos') as $d)
      <div class="depo"><p>“{{ $d->body }}”</p><div class="autor"><i>{{ $d->initials() }}</i><div><b>{{ $d->title }}</b><small>{{ $d->subtitle }}</small></div></div></div>
      @endforeach
    </div>
  </div>
</section>

<section id="artigos" class="cinza">
  <div class="wrap">
    <div class="cab"><div><span class="rotulo">{{ $s['artigos_rotulo'] }}</span><h2>{{ $s['artigos_titulo'] }}</h2></div><a href="{{ route('site.articles') }}" class="btn btn-p">{{ $s['artigos_botao'] }}</a></div>
    @if ($articles->isNotEmpty())
    @php($first = $articles->first())
    <div class="artigos">
      <a class="art" href="{{ route('site.article', $first) }}"><div class="foto" style="background-image:url('{{ media_url($first->image) }}')"></div><div class="txt"><small>{{ $first->category }}</small><h3>{{ $first->title }}</h3><p>{{ $first->excerpt }}</p></div></a>
      <div class="art-lista">
        @foreach ($articles->slice(1) as $art)
        <a class="art" href="{{ route('site.article', $art) }}"><div class="foto" style="background-image:url('{{ media_url($art->image) }}')"></div><div class="txt"><small>{{ $art->category }}</small><h3>{{ $art->title }}</h3></div></a>
        @endforeach
      </div>
    </div>
    @endif
  </div>
</section>

<section style="padding-bottom:0">
  <div class="wrap"><div class="cta">
    <div><h2>{{ $s['cta_titulo'] }}</h2><p>{{ $s['cta_texto'] }}</p></div>
    <a href="{{ site_link($s['cta_botao_link']) }}" class="btn btn-b">{{ $s['cta_botao'] }}</a>
  </div></div>
</section>

<section id="contato">
  <div class="wrap contato">
    <div>
      <span class="rotulo">{{ $s['contato_rotulo'] }}</span><h2>{{ $s['contato_titulo'] }}</h2>
      <div class="info" style="margin-top:28px">
        @foreach ($sec('contato_info') as $c)
        <div><i>{{ $c->icon }}</i><p><b>{{ $c->title }}</b><span>{{ $c->body }}</span></p></div>
        @endforeach
      </div>
    </div>
    <form method="POST" action="{{ route('site.contact') }}">
      @csrf
      @if (session('contato_ok'))
      <div class="full alerta alerta-ok">{{ $s['contato_sucesso'] }}</div>
      @endif
      <div><label for="c-name">Nome</label><input id="c-name" name="name" value="{{ old('name') }}" required>@error('name')<span class="erro">{{ $message }}</span>@enderror</div>
      <div><label for="c-company">Empresa</label><input id="c-company" name="company" value="{{ old('company') }}">@error('company')<span class="erro">{{ $message }}</span>@enderror</div>
      <div><label for="c-email">E-mail</label><input id="c-email" type="email" name="email" value="{{ old('email') }}" required>@error('email')<span class="erro">{{ $message }}</span>@enderror</div>
      <div><label for="c-phone">Telefone</label><input id="c-phone" name="phone" value="{{ old('phone') }}">@error('phone')<span class="erro">{{ $message }}</span>@enderror</div>
      <div class="full"><label for="c-subject">Assunto</label><select id="c-subject" name="subject">
        @foreach (preg_split('/\r\n|\r|\n/', (string) $s['contato_assuntos']) as $assunto)
          @if (filled(trim($assunto)))<option @selected(old('subject') === trim($assunto))>{{ trim($assunto) }}</option>@endif
        @endforeach
      </select></div>
      <div class="full"><label for="c-message">Mensagem</label><textarea id="c-message" name="message" rows="4" required>{{ old('message') }}</textarea>@error('message')<span class="erro">{{ $message }}</span>@enderror</div>
      <div class="full"><button class="btn btn-m">{{ $s['contato_botao'] }}</button></div>
    </form>
  </div>
</section>
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-filtros] button').forEach(function (btn) {
  btn.addEventListener('click', function () {
    document.querySelectorAll('[data-filtros] button').forEach(function (b) { b.classList.remove('on'); });
    btn.classList.add('on');
    var cat = btn.dataset.cat;
    document.querySelectorAll('.vaga[data-cat]').forEach(function (v) { v.hidden = cat !== '' && v.dataset.cat !== cat; });
  });
});
</script>
@endpush
