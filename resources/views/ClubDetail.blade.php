@extends('layout')

@section('content')
<style>

  
    .club-article {
        max-width: 1200px;
        margin: 100px auto;
        padding: 40px;
        background-color: white;
        border-radius: 10px;
        box-shadow: 12px 10px 30px rgba(148, 150, 153, 0.86);
        font-family: 'Georgia', serif;
        color: #333;
    }

    .club-title {
        font-size: 2.5rem;
        color: #0b3d91;
        margin-bottom: 20px;
        line-height: 1.3;
    }

    .club-meta {
        font-size: 0.9rem;
        color: #888;
        margin-bottom: 30px;
    }
 
    
    .club-image {
        width: 100%;
        border-radius: 10px;
        margin-bottom: 30px;
    }

    .club-content {
        font-size: 1.1rem;
        line-height: 1.8;
    }

    .club-content h3 {
        margin-top: 30px;
        color: #0b3d91;
    }

    .club-content p {
        margin-bottom: 20px;
    }

</style>

<div class="club-article">
    <h1 class="club-title">{{ $club->nom }}</h1>
    
    @if ($club->logo)
        <img src="{{ asset('storage/' . $club->logo) }}" alt="Image de l'club" class="club-image">
    @endif

    <div class="club-content">
        {!! $club->description !!}
    </div>
</div>
@endsection
