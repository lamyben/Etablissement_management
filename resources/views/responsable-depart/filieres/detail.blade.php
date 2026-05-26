@extends('responsable-depart.layouts.master')
@section('content')
<style>
    body {
        font-family: 'Montserrat', sans-serif;
        margin: 0;
        padding: 0;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        top:50px;
    }

    .container {
        width: 90%;
        max-width: 850px;
        margin: 50px auto;
        background: rgba(255, 255, 255, 0.9);
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(0, 123, 255, 0.2);
        transition: all 0.4s ease;
    }

    .container:hover {
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
        transform: scale(1.02);
    }

    .header {
        display: flex;
        align-items: center;
        gap: 25px;
        padding-bottom: 20px;
        position: relative;
    }

    .header::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 4px;
        background: #007bff;
        border-radius: 2px;
        transition: width 0.5s ease;
    }

    .header:hover::before {
        width: 120px;
    }

    .header i {
        font-size: 45px;
        color: #007bff;
        filter: drop-shadow(0 3px 6px rgba(0, 123, 255, 0.3));
    }

    .header h1 {
        font-size: 30px;
        margin: 0;
        color: #1e272e;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
    }

    .info {
        margin: 18px 0;
        font-size: 15px;
        color: #636e72;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 15px;
        background: rgba(245, 245, 245, 0.7);
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .info:hover {
        background: rgba(0, 123, 255, 0.1);
        color: #1e272e;
    }

 

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-top: 30px;
        padding: 14px 25px;
        background: linear-gradient(90deg, #007bff, #00aaff);
        color: white;
        text-decoration: none;
        border-radius: 30px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 5px 20px rgba(0, 123, 255, 0.4);
        transition: all 0.4s ease;
    }

    .btn-back:hover {
        background: linear-gradient(90deg, #00aaff, #007bff);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 123, 255, 0.6);
    }

    .btn-back i {
        font-size: 18px;
        transition: transform 0.3s ease;
    }

    .btn-back:hover i {
        transform: translateX(-5px);
    }
</style>

<div class="container">
    <div class="header">
        <i class="fa-solid fa-graduation-cap"></i>
        <h1>{{ $filiere->nom }}</h1>
    </div>

    <p class="info">
        <strong>Responsable :</strong> 
        {{ $filiere->responsable->user->nom . ' ' . $filiere->responsable->user->prenom ?? 'N/A' }}
    </p>
    <p class="info">
        <strong>Description:</strong> 
        {{ $filiere->description }}
    </p>
    <p class="info">
        <strong>Nombre d'étudiants :</strong> 
        500
    </p>
    <p class="info">
        <strong>Domaines d'études :</strong> 
        Mécanique des fluides, Automatisme, Matériaux avancés
    </p>
    <p class="info">
        <strong>Contact :</strong> 
        departement-meca@univ-xyz.com
    </p>

    <a href="{{route('responsable-depart.filieres.index') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

@endsection