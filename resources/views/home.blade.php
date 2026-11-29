@extends('layouts.app')
@section('titulo', 'Retrô FC - Página inicial')
@section('conteudo')
<div class="home-page">
    <section class="home-hero" aria-labelledby="titulo-home">
        <div class="home-hero-copy">
            <span class="home-kicker"><i class="bi bi-stars" aria-hidden="true"></i> AZUL E AMARELO NO CORAÇÃO</span>
            <h1 id="titulo-home">O Retrô é feito<br><strong>por quem vive essa paixão.</strong></h1>
            <p>Da arquibancada ao campo, cada pessoa faz parte da história do clube. Venha viver o Retrô de perto e fortalecer essa família.</p>
            <div class="home-hero-actions">
                <a class="home-button-primary" href="{{ route('socios.create') }}">
                    Faça parte da torcida <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>
                <a class="home-button-secondary" href="{{ route('produtos.index') }}">Ver benefícios</a>
            </div>
        </div>
    </section>

    <section class="home-story" aria-labelledby="titulo-historia">
        <div class="home-section-heading">
            <div>
                <span class="home-section-kicker">DENTRO E FORA DE CAMPO</span>
                <h2 id="titulo-historia">Uma paixão que se vive junto</h2>
                <p>A força do Retrô aparece na torcida e no trabalho de cada dia.</p>
            </div>
        </div>
        <div class="row g-3 g-md-4 home-story-grid">
            <article class="col-12 col-md-6 col-lg-4">
                <div class="home-story-card h-100">
                <img src="{{ asset('images/torcida.jpg') }}" alt="Torcedores do Retrô reunidos nas arquibancadas em azul e amarelo" loading="lazy">
                <div class="home-story-copy">
                    <span>NA ARQUIBANCADA</span>
                    <h3>As cores que aproximam a torcida</h3>
                    <p>Camisas, bandeiras e vozes diferentes se encontram para apoiar o Retrô. É essa energia que transforma cada partida em um momento de união.</p>
                </div>
                </div>
            </article>
            <article class="col-12 col-md-6 col-lg-4">
                <div class="home-story-card h-100">
                <img src="{{ asset('images/estadio.jpg') }}" alt="Campo de futebol e estrutura de treinamento do Retrô" loading="lazy">
                <div class="home-story-copy">
                    <span>NO CAMPO</span>
                    <h3>O trabalho também faz parte da paixão</h3>
                    <p>É no campo, entre preparação e dedicação, que se constrói o caminho para representar o clube com orgulho a cada oportunidade.</p>
                </div>
                </div>
            </article>
            <article class="col-12 col-md-6 col-lg-4">
                <div class="home-story-card h-100">
                <img src="{{ asset('images/torcida2.jpg') }}" alt="Torcedores do Retrô segurando uma grande bandeira azul e amarela" loading="lazy">
                <div class="home-story-copy">
                    <span>UMA SÓ TORCIDA</span>
                    <h3>Uma bandeira que representa todos</h3>
                    <p>Na arquibancada, a bandeira azul e amarela reúne quem acredita no clube e acompanha cada novo capítulo da sua trajetória.</p>
                </div>
                </div>
            </article>
        </div>

        <article class="row g-0 home-founder-card">
            <div class="col-12 col-md-8 home-founder-copy">
                <span>O FUNDADOR</span>
                <h3>Laércio Guerra e a criação do Retrô Futebol Clube</h3>
                <p>Laércio Guerra foi um dos idealizadores do Retrô Futebol Clube. Sua visão foi criar uma instituição organizada, profissional e conectada à torcida pernambucana, capaz de representar a paixão pelo futebol em campo e fortalecer o vínculo entre o clube e sua comunidade.</p>
                <p>A iniciativa ajudou a dar forma ao projeto azul e amarelo que transforma dedicação, trabalho e união em uma nova história do futebol pernambucano. Desde então, o nome Retrô passou a representar identidade, ambição e pertencimento para milhares de torcedores.</p>
            </div>
            <img class="col-12 col-md-4" src="{{ asset('images/laercio2.jpg') }}" alt="Laércio Guerra, fundador do Retrô Futebol Clube" loading="lazy">
        </article>
    </section>

    <section class="home-categories" aria-labelledby="titulo-categorias">
        <div class="home-section-heading">
            <div>
                <span class="home-section-kicker">MAIS PRÓXIMOS DO RETRÔ</span>
                <h2 id="titulo-categorias">Um clube mais perto da sua torcida</h2>
                <p>Este espaço nasceu para aproximar os torcedores do Retrô, facilitar o acesso às informações e fortalecer o vínculo com o clube. Aqui, a torcida encontra benefícios exclusivos, acompanha novidades e participa de experiências que ajudam a viver a paixão pelo Retrô todos os dias.</p>
            </div>
        </div>

        <div class="row g-3 home-category-grid">
            @forelse($categorias as $categoria)
                <div class="col-12 col-sm-6 col-lg-4">
                <a class="home-category h-100" href="{{ route('produtos.index', ['categoria' => $categoria->id]) }}">
                    <span class="home-category-icon" aria-hidden="true"><i class="bi bi-{{ $categoria->iconeBootstrap() }}"></i></span>
                    <span class="home-category-name">{{ $categoria->nome }}</span>
                    <i class="bi bi-arrow-up-right home-category-arrow" aria-hidden="true"></i>
                </a>
                </div>
            @empty
                <div class="col-12">
                    <p class="home-category-empty">Novas categorias e benefícios estarão disponíveis em breve.</p>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
