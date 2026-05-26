@extends('layout')

@section('content')

<style>
    body {
        font-family: 'Helvetica Neue', sans-serif;
        background-color: #f8fafc;
        margin: 0;
        padding: 0;
    }

    .header-banner {
        background: linear-gradient(rgba(30, 58, 138, 0.6), rgba(59, 130, 246, 0.6)),
        url('{{ asset('images/services.jpg') }}') center/cover no-repeat;
        color: white;
        padding: 100px 20px;
        text-align: center;
    }

    .header-banner h1 {
        font-size: 3em;
        margin: 0;
    }

    .section {
        padding: 70px 20px;
    }

    .container {
        max-width: 1100px;
        margin: 0 auto;
    }

    .section-title {
        text-align: center;
        font-size: 2.4em;
        color: #1e3a8a;
        margin-bottom: 20px;
        position: relative;
    }

    .section-title::after {
        content: "";
        width: 60px;
        height: 3px;
        background-color: #3b82f6;
        display: block;
        margin: 10px auto 0;
        border-radius: 5px;
    }

    .section-intro {
        text-align: center;
        font-size: 1.2em;
        color: #444;
        margin-bottom: 50px;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }

    .services-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        justify-content: center;
    }

    .service-card {
        flex: 1 1 300px;
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        text-align: center;
        transition: transform 0.3s ease;
    }

    .service-card:hover {
        transform: translateY(-5px);
    }

    .service-card i {
        font-size: 40px;
        color: #1e3a8a;
        margin-bottom: 20px;
    }

    .service-card h3 {
        font-size: 1.5em;
        color: #1e3a8a;
        margin-bottom: 10px;
    }

    .service-card p {
        font-size: 1.1em;
        color: #555;
        line-height: 1.6;
    }

    @media (max-width: 768px) {
        .services-grid {
            flex-direction: column;
            align-items: center;
        }
    }
</style>

<!-- Bandeau -->
<section class="header-banner">
    <h1>Nos Services</h1>
</section>

<!-- Services -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Ce que nous offrons</h2>
        <p class="section-intro">
            À l’ {{ $nom_etab }}, nous proposons une gamme de services destinés à soutenir nos étudiants, enseignants et partenaires dans leur développement académique et professionnel.
        </p>

        {{-- <div class="services-grid">
            <div class="service-card">
                <i class="fas fa-chalkboard-teacher"></i>
                <h3>Formation de qualité</h3>
                <p>Des programmes spécialisés, encadrés par un corps professoral expérimenté et engagé.</p>
            </div>

            <div class="service-card">
                <i class="fas fa-briefcase"></i>
                <h3>Stage & Insertion</h3>
                <p>Accompagnement dans la recherche de stages, d’emplois et développement de carrière.</p>
            </div>

            <div class="service-card">
                <i class="fas fa-globe"></i>
                <h3>Ouverture internationale</h3>
                <p>Partenariats avec des universités étrangères et opportunités d’échanges académiques.</p>
            </div>

            <div class="service-card">
                <i class="fas fa-book-reader"></i>
                <h3>Bibliothèque moderne</h3>
                <p>Accès à une documentation riche, numérique et physique pour soutenir la recherche.</p>
            </div>

            <div class="service-card">
                <i class="fas fa-users"></i>
                <h3>Clubs & Vie étudiante</h3>
                <p>Encouragement de l’engagement associatif et développement personnel des étudiants.</p>
            </div>
        </div> --}}
        <div class="services-grid">
                @foreach($services as $service)
                    <div class="service-card">
                        <i class="{{ $service->icone }}"></i>
                        <h3>{{ $service->titre }}</h3>
                        <p>{{ $service->description }}</p>
                    </div>
                @endforeach
        </div>

    </div>
</section>



@endsection
