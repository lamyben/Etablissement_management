@extends('layout')

@section('content')

<!-- Styles -->
<style>
    body {
        font-family: 'Helvetica Neue', sans-serif;
        background-color: #f8fafc;
        margin: 0;
        padding: 0;
    }

    .header-banner {
        background: linear-gradient(rgba(30, 58, 138, 0.6), rgba(59, 130, 246, 0.6)),
                    url('{{ asset('images/contact-bg.jpg') }}') center/cover no-repeat;
        color: white;
        padding: 100px 20px;
        text-align: center;
    }

    .header-banner h1 {
        font-size: 3em;
        margin: 0;
    }

    .contact-section {
        padding: 70px 20px;
    }

    .container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .contact-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
    }

    .contact-form, .contact-info {
        flex: 1;
        min-width: 300px;
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .contact-form h2, .contact-info h2 {
        color: #1e3a8a;
        margin-bottom: 20px;
    }

    .contact-form input,
    .contact-form textarea {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 1em;
    }

    .contact-form button {
        background-color: #1e3a8a;
        color: white;
        border: none;
        padding: 12px 24px;
        font-size: 1em;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .contact-form button:hover {
        background-color: #3b82f6;
    }

    .contact-info p {
        font-size: 1.1em;
        margin-bottom: 12px;
        color: #444;
    }

    .contact-info i {
        color: #1e3a8a;
        margin-right: 10px;
    }

    @media (max-width: 768px) {
        .contact-grid {
            flex-direction: column;
        }
    }
</style>

<!-- Bandeau -->
<section class="header-banner">
    <h1>Contactez-nous</h1>
</section>

<!-- Section de contact -->
<section class="contact-section">
    <div class="container contact-grid">

        <!-- Formulaire -->
        <div class="contact-form">
            <h2>Envoyer un message</h2>
            <form action="" method="POST">
                @csrf
                <input type="text" name="name" placeholder="Votre nom" required>
                <input type="email" name="email" placeholder="Votre email" required>
                <input type="text" name="subject" placeholder="Sujet" required>
                <textarea name="message" rows="6" placeholder="Votre message" required></textarea>
                <button type="submit">Envoyer</button>
            </form>
        </div>

        <!-- Informations de contact -->
        <div class="contact-info">
            <h2>Nos coordonnées</h2>
            <p><i class="fas fa-map-marker-alt"></i> ENCG, {{ $adress }}</p>
            <p><i class="fas fa-phone-alt"></i> {{ $telephoneFixe1 }}</p>
            <p><i class="fas fa-phone-alt"></i> {{ $telephoneFixe2 }}</p>
            <p><i class="fas fa-envelope"></i>{{ $email }}</p>
            <p><i class="fas fa-globe"></i> {{ $site_web }}</p>
        </div>

    </div>
</section>


@endsection
