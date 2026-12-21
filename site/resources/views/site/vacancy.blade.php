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

        <div id="candidatura" class="candidatura">
          <h3>Candidate-se a esta vaga</h3>
          @if (session('candidatura_ok'))
            <div class="alerta alerta-ok">Candidatura enviada! Recebemos seu currículo e entraremos em contato caso seu perfil siga no processo.</div>
          @else
            <form method="POST" action="{{ route('site.vacancy.apply', $vacancy) }}" enctype="multipart/form-data">
              @csrf
              @if ($errors->any())
                <div class="full alerta alerta-erro">Confira os campos destacados abaixo.</div>
              @endif
              <div><label for="a-name">Nome completo</label><input id="a-name" name="name" value="{{ old('name') }}" autocomplete="name" required>@error('name')<span class="erro">{{ $message }}</span>@enderror</div>
              <div><label for="a-email">E-mail</label><input id="a-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<span class="erro">{{ $message }}</span>@enderror</div>
              <div><label for="a-phone">Telefone / WhatsApp</label><input id="a-phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" required>@error('phone')<span class="erro">{{ $message }}</span>@enderror</div>
              <div><label for="a-city">Cidade</label><input id="a-city" name="city" value="{{ old('city') }}" placeholder="Ex.: Uberaba/MG">@error('city')<span class="erro">{{ $message }}</span>@enderror</div>
              <div class="full"><label for="a-linkedin">LinkedIn (opcional)</label><input id="a-linkedin" type="url" name="linkedin_url" value="{{ old('linkedin_url') }}" placeholder="https://www.linkedin.com/in/...">@error('linkedin_url')<span class="erro">{{ $message }}</span>@enderror</div>
              <div class="full"><label for="a-message">Conte um pouco sobre você (opcional)</label><textarea id="a-message" name="message" rows="4">{{ old('message') }}</textarea>@error('message')<span class="erro">{{ $message }}</span>@enderror</div>
              <div class="full"><label for="a-resume">Currículo (PDF, DOC ou DOCX, até 5 MB)</label><input id="a-resume" type="file" name="resume" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required>@error('resume')<span class="erro">{{ $message }}</span>@enderror</div>
              <div class="full consentimento"><label><input type="checkbox" name="consent" value="1" @checked(old('consent')) required> Autorizo a Ana Tomé Consultoria{{ $vacancy->company ? ' e a empresa contratante' : '' }} a usar meus dados e currículo neste processo seletivo, conforme a LGPD.</label>@error('consent')<span class="erro">{{ $message }}</span>@enderror</div>
              <div class="full"><button class="btn btn-m">Enviar candidatura</button></div>
            </form>
          @endif
        </div>
      </div>
      <div class="vaga-box">
        <b>{{ $vacancy->company?->name ?? 'Ana Tomé Consultoria' }}</b>
        <p>Preencha o formulário e envie seu currículo. O processo é conduzido com total sigilo.</p>
        <a href="#candidatura" class="btn btn-m">Candidatar-se</a>
      </div>
    </div>
  </div>
</section>
@endsection
