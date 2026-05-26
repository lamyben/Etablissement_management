@extends('responsable-filiere.layouts.master')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="container py-5">
            <header class="text-center mb-5 page-header">
                <h1 class="display-4 fw-bold text-dark">Dossier Étudiant</h1>
                <div class="header-underline"></div>
            </header>

            <div class="card mb-5 profile-card">
                <div class="row align-items-center p-4">
                    <div class="col-md-3 col-12 text-center mb-4 mb-md-0">
                        @if($etudiant->image_profile)
                        <img src="{{ asset($etudiant->image_profile) }}" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                        @else
                            <div class="rounded-circle img-profile bg-gradient-placeholder d-flex align-items-center justify-content-center shadow-sm">
                                <span class="text-white fw-bold">{{ $etudiant->nom[0] ?? '' }}{{ $etudiant->prenom[0] ?? '' }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-9 col-12">
                        <h2 class="fw-bold mb-2 text-dark">{{ $etudiant->nom }} {{ $etudiant->prenom }}</h2>
                        <p class="text-muted mb-2 fs-5">{{ $etudiant->niveau->nom ?? '' }} • {{ $etudiant->niveau->filiere->nom ?? '' }}</p>
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fs-6">
                            <i class="fas fa-map-marker-alt me-2"></i>{{ $etudiant->villeNaissanceFR }}, {{ $etudiant->paysFr }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="card mb-5 info-card">
                <div class="card-body p-4">
                    <h4 class="section-title"><i class="fa-solid fa-user-graduate"></i> Informations personnelles</h4>
                    <div class="row gy-3 mt-3">
                        <div class="col-md-6 col-12"><strong>CNI :</strong> {{ $etudiant->cni }}</div>
                        <div class="col-md-6 col-12"><strong>Code Massar :</strong> {{ $etudiant->codeMassar }}</div>
                        <div class="col-md-6 col-12"><strong>Sexe :</strong> {{ $etudiant->sexe }}</div>
                        <div class="col-md-6 col-12"><strong>Handicap :</strong> {{ $etudiant->handicap ? 'Oui' : 'Non' }}</div>
                        <div class="col-md-6 col-12"><strong>Email :</strong> <a href="mailto:{{ $etudiant->email }}" class="text-primary">{{ $etudiant->email }}</a></div>
                        <div class="col-md-6 col-12"><strong>Téléphone :</strong> <a href="tel:{{ $etudiant->telephone }}" class="text-primary">{{ $etudiant->telephone }}</a></div>
                        <div class="col-md-12"><strong>Adresse :</strong> {{ $etudiant->adress }}</div>
                    </div>
                    <hr class="my-4 opacity-25">
                    <div class="row gy-3">
                        <div class="col-md-6 col-12"><strong>Date de naissance :</strong> {{ $etudiant->dateNaissance }}</div>
                        <div class="col-md-6 col-12"><strong>Ville de naissance :</strong> {{ $etudiant->villeNaissanceFR }}</div>
                        <div class="col-md-6 col-12"><strong>Pays de naissance :</strong> {{ $etudiant->paysFr }}</div>
                        <div class="col-md-6 col-12"><strong>Nationalité :</strong> {{ $etudiant->nationaliteFr }}</div>
                        <div class="col-md-6 col-12"><strong>Situation familiale :</strong> {{ $etudiant->situationFamiliale }}</div>
                    </div>
                </div>
            </div>

            <div class="card mb-5 documents-card">
                <div class="card-body p-4">
                    <h4 class="section-title"><i class="fa-solid fa-file-lines"></i> Pièces justificatives</h4>
                    <div class="row gy-4 mt-3">
                        @foreach(['bac' => 'Bac', 'bac_2' => 'Bac _2', 'bac_3' => 'Bac _3'] as $key => $label)
                            <div class="col-md-4 col-12 text-center">
                                <strong class="d-block mb-2">{{ $label }}</strong>
                                @if($etudiant->$key)
                                    <div class="pdf-preview shadow-sm">
                                        <embed src="{{ asset($etudiant->$key) }}#toolbar=0&navpanes=0&scrollbar=0" type="application/pdf" class="rounded" />
                                        <a href="{{ asset($etudiant->$key) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">Voir / Télécharger</a>
                                    </div>
                                @else
                                    <p class="text-muted mt-2">Non fourni</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection