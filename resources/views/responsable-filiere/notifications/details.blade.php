@extends('responsable-filiere.layouts.master')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4>Détail de la notification</h4>
                            <a href="{{ route('responsable-filiere.notifications.index') }}" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i> Retour à la liste
                            </a>
                        </div>

                        <div class="card-body">
                            <div class="mb-3">
                                <h5 class="font-weight-bold">Titre :</h5>
                                <p>{{ $notification->title }}</p>
                            </div>

                            <div class="mb-3">
                                <h5 class="font-weight-bold">Description :</h5>
                                <p>{{ $notification->description }}</p>
                            </div>

                            <div class="mb-3">
                                <h5 class="font-weight-bold">Date de début :</h5>
                                <p>{{ \Carbon\Carbon::parse($notification->date_debut)->format('d/m/Y') }}</p>
                            </div>

                            <div class="mb-3">
                                <h5 class="font-weight-bold">Date de fin :</h5>
                                <p>{{ \Carbon\Carbon::parse($notification->date_fin)->format('d/m/Y') }}</p>
                            </div>

                            <div class="mb-3">
                                <h5 class="font-weight-bold">Niveau concerné :</h5>
                                <p>{{ $notification->niveau->nom ?? 'Non défini' }}</p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

@endsection
