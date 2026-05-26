
@extends('layout')

@section('content')
<style>
    
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        color: white;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        overflow-x: hidden;
    }

    .accueil-image-container {
        position: relative;
        width: 100%;
        max-height: 70vh;
        overflow: hidden;
    }

    .accueil-image {
        width: 100%;
        height: auto;
        object-fit: cover;
        display: block;
        filter: brightness(90%);
        transition: transform 0.5s ease;
    }

    .accueil-image-container:hover .accueil-image {
        transform: scale(1.02);
    }

    .overlay-text {
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        background: rgba(0, 0, 0, 0.4);
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        color: #ffffff;
        padding: 20px;
    }

    .overlay-text h1 {
        font-size: 3rem;
        font-weight: bold;
        text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
        line-height: 1.4;
        animation: fadeZoomIn 1.5s ease forwards;
        opacity: 0;
        transform: scale(0.9);
    }

    @keyframes fadeZoomIn {
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .actualites-section {
        background: #f2f2f2;
        padding: 50px 20px 30px;
        text-align: center;
        color: #000;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 70vh;
        margin: 0 auto; 
    }

    .actualites-section h2 {
        font-size: 2rem;
        margin-bottom: 20px;
        color: #002e6d;
    }

    .carousel-wrapper {
        overflow: hidden;
        width: 100%;
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 400px;
    }

    .actualites-carousel {
        display: flex;
        gap: 40px;
        transition: transform 0.5s ease;
        will-change: transform;
    }

   .actualite-item {
    flex: 0 0 auto;
    width: 300px;
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    text-align: left;
    transform: scale(0.8);
    opacity: 0.5;
    transition: all 0.5s ease;
    }

    /* ✅ Modifié pour un zoom + effet de mise en avant */
    .actualite-item.active {
        transform: scale(1.05);
        opacity: 1;
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.3);
        z-index: 2;
    }


    .actualite-item img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
        margin-block: 15px;
    }

    .actualite-item h3 {
        font-size: 1.2rem;
        color: #0b3d91;
        margin-bottom: 10px;
    }

    .actualite-item p {
        font-size: 0.95rem;
        color: #333;
    }

    .date {
        font-size: 0.8rem;
        color: #888;
        margin-top: 10px;
        display: block;
    }

    .carousel-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: rgba(0, 123, 255, 0.8);
        color: #fff;
        border: 1px solid #fff;
        padding: 8px;
        width: 38px;
        height: 38px;
        cursor: pointer;
        border-radius: 50%;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
        z-index: 2;
    }

    .carousel-btn:hover {
        background-color: #0056b3;
        transform: translateY(-50%) scale(1.1);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
    }

    .carousel-btn.left {
        left: 10px;
    }

    .carousel-btn.right {
        right: 10px;
    }

    /* Responsive amélioré */
    @media (max-width: 992px) {
        .overlay-text h1 {
            font-size: 2.2rem;
        }
    }

    @media (max-width: 768px) {
        .overlay-text h1 {
            font-size: 1.8rem;
            padding: 0 10px;
        }

        .actualites-section {
            padding: 20px 10px;
        }

        .carousel-wrapper {
            flex-direction: column;
            min-height: auto;
        }

        .actualites-carousel {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            scroll-behavior: smooth;
            padding-bottom: 20px;
            max-width: 100%;
            box-sizing: border-box;
        }

        .actualites-carousel::-webkit-scrollbar {
            display: none;
        }

        .actualites-carousel {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .actualite-item {
            flex: 0 0 100%;
            max-width: 50%;
            box-sizing: border-box;
            scroll-snap-align: center;
            margin: 0 10px;
            transform: scale(1);
            opacity: 1;
        }

        .carousel-btn {
            display: none;
        }
    }

    @media (max-width: 480px) {
        .accueil-image-container {
            max-height: 50vh;
        }

        .overlay-text {
            padding: 10px;
        }

        .overlay-text h1 {
            font-size: 1.4rem;
        }

        .actualite-item {
            flex: 0 0 100%;  
            max-width: 100vw; 
            box-sizing: border-box;
        }
        .club-card {
            flex: 0 0 100%;  
            max-width: 100vw; 
            box-sizing: border-box;
        }

        .actualite-item h3 {
            font-size: 1rem;
        }

        .actualite-item p {
            font-size: 0.85rem;
        }
    }

    .clubs-section {
   
    padding: 60px 40px;
    text-align: center;
    color: #0b3d91;
    max-width: 1200px; /* largeur maximale pour ne pas prendre 100% */
    margin: 0 auto;     /* centre horizontalement */
    align-content: center;
    }
    .clubs-carousel {
        display: flex;
        overflow-x: auto;
        gap: 20px;
        padding: 20px;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
    }

    .club-card {
        flex: 0 0 auto;
        width: 250px;
        background-color: #ffffff;
        color: #000;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        scroll-snap-align: center;
        text-align: center;
    }

    .club-card img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 10px;
    }
    .club-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .club-card:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    .clubs-carousel {
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none;  /* Internet Explorer 10+ */
    }

    .clubs-carousel::-webkit-scrollbar {
        display: none; /* Chrome, Safari */
    }


    .map-section {
        width: 70%;
        padding: 0;
        margin: 50px auto; /* centre horizontalement */
        background-color: #f9f9f9;
    }

    .map-container {
        position: relative;
        width: 100%;
        padding-bottom: 56.25%; /* ratio 16:9 */
        height: 0;
        overflow: hidden;
    }

    .map-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 0;
    }

</style>

<!-- SECTION ACCUEIL -->
<div class="accueil-image-container">
    @if($image_Accueil)
        <img src="{{ asset($image_Accueil) }}" alt="Image Accueil" class="accueil-image">
        <div class="overlay-text">
            <h1>Bienvenue sur la plateforme ENCG Settat</h1>
        </div>
    @else
        <p style="color:black;">Aucune image d'accueil disponible.</p>
    @endif
</div>

<!-- SECTION ACTUALITÉS -->
<section class="actualites-section">
    <h2>Annonces & Actualités</h2>

    <div class="carousel-wrapper">
        <button id="prevBtn" class="carousel-btn left">
            <i class="fa-solid fa-arrow-left"></i>
        </button>

        <div class="actualites-carousel">
            @foreach($annonces as $annonce)
                <div class="actualite-item">
                    @if($annonce->imageAnnonce)
                        <img src="{{ asset('storage/' . $annonce->imageAnnonce) }}" alt="Image annonce">
                    @endif
                    <h3>{{ $annonce->titre }}</h3>
                    <p>{!! Str::limit(strip_tags($annonce->description), 100) !!}</p>
                    <a href="{{ route('AnnonceDetail', $annonce->id) }}" class="btn btn-link p-0 mt-2" style="color: #007bff; text-decoration: underline;">Lire la suite →</a>
                    <span class="date">{{ $annonce->created_at->format('d/m/Y') }}</span>
                </div>
            @endforeach
        </div>

        <button id="nextBtn" class="carousel-btn right">
            <i class="fa-solid fa-arrow-right"></i>
        </button>
    </div>
</section>

<!-- SECTION CLUBS -->
<section class="clubs-section">
    <h2> Nos Clubs</h2>
    <div class="clubs-carousel">
        @foreach($clubs as $club)
            <div class="club-card">
                <img src="{{ asset('storage/' . $club->logo) }}" alt="Logo du club {{ $club->nom }}">
                <h3>{{ $club->nom }}</h3>
                <p>{{ Str::limit(strip_tags($club->description), 80) }}</p>
                <a href="{{ route('ClubDetail', $club->id) }}" class="btn btn-link p-0 mt-2" style="color: #007bff; text-decoration: underline;">Detail</a>

            </div>
        @endforeach
        @foreach($clubs as $club)
        <div class="club-card">
            <img src="{{ asset('storage/' . $club->logo) }}" alt="Logo du club {{ $club->nom }}">
            <h3>{{ $club->nom }}</h3>
            <p>{{ Str::limit(strip_tags($club->description), 80) }}</p>
            <a href="{{ route('ClubDetail', $club->id) }}" class="btn btn-link p-0 mt-2" style="color: #007bff; text-decoration: underline;">Detail</a>

        </div>
    @endforeach
   

        
    </div>
</section>

<!-- SECTION PARTENAIRS -->
<section class="actualites-section">
    <h2>Nos partenairs</h2>

    <div class="carousel-wrapper">
        <button id="prevPartnerBtn" class="carousel-btn left">
            <i class="fa-solid fa-arrow-left"></i>
        </button>

        <div class="actualites-carousel partenairs-carousel">
            @foreach($partenairs as $partenair)
                <div class="actualite-item">
                    @if($partenair->logo)
                        <img src="{{ asset('storage/' . $partenair->logo) }}" alt="Logo partenair">
                    @endif
                    <h3>{{ $partenair->nom }}</h3>
                    <a href="{{ route('PartenairDetail', $club->id) }}" class="btn btn-link p-0 mt-2" style="color: #007bff; text-decoration: underline;">Detail</a>
                    @if($partenair->site)
                        <a href="{{ $partenair->site }}" target="_blank" class="btn btn-link p-0 mt-2" style="color: #007bff; text-decoration: underline;">
                            Visiter le site →
                        </a>
                    @endif
                </div>
            @endforeach
            
        </div>

        <button id="nextPartnerBtn" class="carousel-btn right">
            <i class="fa-solid fa-arrow-right"></i>
        </button>
    </div>
</section>



<!-- SECTION MAP -->
<section class="map-section">
    <div class="map-container">
        <iframe
            src="https://www.google.com/maps?q={{ urlencode($adress) }}&output=embed"
            width="100%"
            height="450"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</section>


<!-- SCRIPT POUR CAROUSEL -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        function setupCarousel(carouselSelector, itemSelector, prevBtnId, nextBtnId) {
            const carousel = document.querySelector(carouselSelector);
            const items = carousel.querySelectorAll(itemSelector);
            const prevBtn = document.getElementById(prevBtnId);
            const nextBtn = document.getElementById(nextBtnId);

            let currentIndex = 0;
            const itemWidth = items[0].offsetWidth + 40; // largeur + gap
            const visibleItems = Math.floor(carousel.offsetWidth / itemWidth);

            function updateCarousel() {
                const offset = currentIndex * itemWidth;
                carousel.style.transform = `translateX(-${offset}px)`;

                items.forEach((item, index) => {
                    item.classList.toggle('active', index === currentIndex + Math.floor(visibleItems / 2));
                });
            }

            prevBtn.addEventListener('click', () => {
                if (currentIndex > 0) {
                    currentIndex--;
                    updateCarousel();
                }
            });

            nextBtn.addEventListener('click', () => {
                if (currentIndex < items.length - visibleItems) {
                    currentIndex++;
                    updateCarousel();
                }
            });

            window.addEventListener('resize', () => {
                updateCarousel();
            });

            updateCarousel(); // Initial setup
        }

        // 🎯 Appliquer le script aux deux carrousels :
        setupCarousel('.actualites-carousel', '.actualite-item', 'prevBtn', 'nextBtn');
        setupCarousel('.partenairs-carousel', '.actualite-item', 'prevPartnerBtn', 'nextPartnerBtn');
    });
</script>

@endsection

