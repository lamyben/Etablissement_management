@extends('admin-etab.layouts.master')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Détails du Professeur</h1>
            <div class="section-header-breadcrumb">
                <a href="{{ route('admin-etab.professeur.list') }}" class="btn btn-primary">Retour à la liste</a>
            </div>
        </div>

        <div class="section-body">
            <div class="card">
              
                <div class="card-body">
                    <ul class="list-group">
                        <li class="list-group-item"><strong>Nom :</strong> {{ $professeur->user->nom }}</li>
                        <li class="list-group-item"><strong>Prénom :</strong> {{ $professeur->user->prenom }}</li>
                        <li class="list-group-item"><strong>Email :</strong> {{ $professeur->user->email }}</li>
                        <li class="list-group-item"><strong>Téléphone :</strong> {{ $professeur->user->telephone }}</li>
                        <li class="list-group-item"><strong>Date de fonction :</strong> {{ $professeur->DateFct }}</li>
                        <li class="list-group-item"><strong>Spécialité :</strong> {{ $professeur->Specialite }}</li>
                        <li class="list-group-item">
                            <strong>Date de quittance :</strong> 
                            {{ $professeur->date_quit ? $professeur->date_quit : 'En fonction' }}
                        </li>
                        <li class="list-group-item">
                            <strong>Retraite :</strong> 
                            {{ $professeur->retraite ? 'Retraité' : 'Non retraité' }}
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>
</div>
@endsection
