@extends('layout')

@section('content')
<style>

  
    .partenair-article {
        max-width: 1200px;
        margin: 100px auto;
        padding: 40px;
        background-color: white;
        border-radius: 10px;
        box-shadow: 12px 10px 30px rgba(148, 150, 153, 0.86);
        font-family: 'Georgia', serif;
        color: #333;
    }

    .partenair-title {
        font-size: 2.5rem;
        color: #0b3d91;
        margin-bottom: 20px;
        line-height: 1.3;
    }

    .partenair-meta {
        font-size: 0.9rem;
        color: #888;
        margin-bottom: 30px;
    }
 
             
    .partenair-image {
        /* width: 50%; */
        border-radius: 10px;
        margin-bottom: 30px;
    }

    .partenair-content {
        font-size: 1.1rem;
        line-height: 1.8;
    }

    .partenair-content h3 {
        margin-top: 30px;
        color: #0b3d91;
    }

    .partenair-content p {
        margin-bottom: 20px;
    }

</style>

<div class="partenair-article">
    <h1 class="partenair-title">{{ $partenair->nom }}</h1>
    
    @if ($partenair->logo)
        <img src="{{ asset('storage/' . $partenair->logo) }}" alt="Image de l'partenair" class="partenair-image">
    @endif

    <div class="partenair-content">
        {!! $partenair->description !!}
    </div>
</div>
@endsection
