@extends('layout')

@section('content')

<style>
    body {
        font-family: 'Helvetica Neue', sans-serif;
        color: #2d2d2d;
        margin: 0;
        padding: 0;
        background-color: #f8fafc;
    }

    .header-banner {
        background: linear-gradient(rgba(30, 58, 138, 0.6), rgba(59, 130, 246, 0.6)),
                    url('{{ asset('images/encg-student.jpg') }}') center/cover no-repeat;
        color: white;
        padding: 100px 20px;
        text-align: center;
    }

    .header-banner h1 {
        font-size: 3.2em;
        margin-bottom: 10px;
        letter-spacing: 1px;
    }

    .header-banner p {
        font-size: 1.4em;
        opacity: 0.9;
    }

    section {
        padding: 70px 20px;
        animation: fadeIn 1s ease-in;
    }

    .section-gray {
        background-color: #f1f5f9;
    }

    .container {
        max-width: 1100px;
        margin: 0 auto;
    }

    h2.section-title {
        font-size: 2.2em;
        text-align: center;
        color: #1e3a8a;
        margin-bottom: 40px;
        position: relative;
    }

    h2.section-title::after {
        content: "";
        width: 60px;
        height: 3px;
        background-color: #3b82f6;
        display: block;
        margin: 10px auto 0;
        border-radius: 5px;
    }

    /* Mot du doyen */
    .doyen-section {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        gap: 40px;
    }

    .doyen-section img {
        max-width: 280px;
        border-radius: 10px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    .doyen-text h3 {
        font-size: 1.7em;
        color: #1e3a8a;
        margin-bottom: 15px;
    }

    .doyen-text p {
        font-size: 22px;
        line-height: 1.8;
        margin-bottom: 15px;
        color: #444;
    }

    .presentation-text {
        max-width: 850px;
        text-decoration:bold;
        margin: 0 auto;
        font-size: 22px;
        line-height: 1.9;
        text-align: center;
        color: #333;
    }

    .two-columns {
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
    }

    .two-columns > div {
        flex: 1;
        min-width: 280px;
    }

    .two-columns h3 {
        font-size: 1.4em;
        color: #1e3a8a;
        margin-bottom: 10px;
    }

    .two-columns p, .two-columns ul {
        font-size: 22px;
        line-height: 1.7;
        color: #444;
    }

    .two-columns ul {
        padding-left: 20px;
        list-style-type: disc;
    }

    /* Chiffres clés */
    .stats {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 40px;
        text-align: center;
    }
    .counter {
        font-weight: bold;
        transition: all 0.3s ease-in-out;
    }


    .stat-block h3 {
        font-size: 2.8em;
        color: #1e3a8a;
        margin-bottom: 5px;
    }

    .stat-block p {
        font-size: 22px;
        color: #555;
    }

    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .doyen-section,
        .two-columns,
        .stats {
            flex-direction: column;
            align-items: center;
        }

        .doyen-section img {
            width: 90%;
        }
    }
</style>

<!-- Contenu -->

<!-- Bandeau -->
<section class="header-banner">
    <h1>À propos de l'ENCG</h1>
    <p>Excellence, Innovation, Leadership</p>
</section>

<!-- Mot du Doyen -->
<section class="section-gray">
    <div class="container doyen-section">
        <img src="{{ asset('images/doyen.jpg') }}" alt="Photo du Doyen">
        <div class="doyen-text">
            <h3>Mot du Doyen</h3>
            <p>
                {{ $mot_doyen }}
            </p>
            <p>
                Notre école valorise l’ouverture sur le monde, l’innovation pédagogique et la qualité de la recherche. Nous vous invitons à explorer un environnement académique stimulant et humain.
            </p>
            <p style="margin-top: 10px; font-weight: bold; color: #1e3a8a;">Pr. [Nom du Doyen], Doyen de l’ENCG</p>
        </div>
    </div>
</section>

<!-- Présentation Générale -->
<section>
    <div class="container">
        <h2 class="section-title">Présentation Générale</h2>
        <p class="presentation-text">
            {{ $description }}
    </div>
</section>

<!-- Mission et Valeurs -->
<section class="section-gray">
    <div class="container">
        <h2 class="section-title">Mission & Valeurs</h2>
        <div class="two-columns">
            <div>
                <h3>Notre Mission</h3>
                <p>
                    {{ $mission }}
                </p>
            </div>
            <div>
              <h3>Nos Valeurs</h3>
                @if($values->isNotEmpty())
                    <ul>
                        @foreach($values as $value)
                            <li>{{ $value->nom }}</li>
                        @endforeach
                    </ul>
                @else
                    <p>Aucune valeur enregistrée pour cet établissement.</p>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Chiffres clés -->
<section>
    <div class="container">
        <h2 class="section-title">Quelques chiffres clés</h2>
        <div class="stats">
            <div class="stat-block">
                <h3 class="counter" data-target="{{ $anneesExperience }}">0</h3>     
                <p>Années d’expérience</p>
            </div>
            <div class="stat-block">
                <h3 class="counter" data-target="1500">0</h3>     
                <p>Étudiants formés</p>
            </div>
            <div class="stat-block">
                <h3 class="counter" data-target="50">0</h3>     
                <p>Enseignants et chercheurs</p>
            </div>
            <div class="stat-block">
                <h3 class="counter" data-target="100">0</h3>     
                <p>Partenariats nationaux & internationaux</p>
            </div>
        </div>
    </div>
</section>

<script>
    const counters = document.querySelectorAll('.counter');
    const speed = 200;

    counters.forEach(counter => {
        const target = +counter.getAttribute('data-target');

        const updateCount = () => {
            const count = +counter.innerText.replace('+', '');
            const increment = target / speed;

            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(updateCount, 20);
            } else {
                counter.innerText = target + '+'; // Ajoute le signe +
            }
        };
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    updateCount();
                    observer.unobserve(counter);
                }
            });
        }, { threshold: 0.5 });

        observer.observe(counter);
    });
</script>



@endsection
