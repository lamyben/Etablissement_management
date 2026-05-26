@extends('layout')

@section('content')
<style>

  
    .annonce-article {
        max-width: 1200px;
        margin: 100px auto;
        padding: 40px;
        background-color: white;
        border-radius: 10px;
        box-shadow: 12px 10px 30px rgba(148, 150, 153, 0.86);
        font-family: 'Georgia', serif;
        color: #333;
    }

    .annonce-title {
        font-size: 2.5rem;
        color: #0b3d91;
        margin-bottom: 20px;
        line-height: 1.3;
    }

    .annonce-meta {
        font-size: 0.9rem;
        color: #888;
        margin-bottom: 30px;
    }
 
    
    .annonce-image {
        width: 100%;
        border-radius: 10px;
        margin-bottom: 30px;
    }

    .annonce-content {
        font-size: 1.1rem;
        line-height: 1.8;
    }

    .annonce-content h3 {
        margin-top: 30px;
        color: #0b3d91;
    }

    .annonce-content p {
        margin-bottom: 20px;
    }

</style>

<div class="annonce-article">
    <h1 class="annonce-title">{{ $annonce->titre }}</h1>
    <div class="annonce-meta">
        Publié le {{ $annonce->created_at->format('d/m/Y à H:i') }}
    </div>

    @if ($annonce->imageAnnonce)
        <img src="{{ asset('storage/' . $annonce->imageAnnonce) }}" alt="Image de l'annonce" class="annonce-image">
    @endif

    <div class="annonce-content">
        {!! $annonce->description !!}
    </div>
</div>
@endsection
