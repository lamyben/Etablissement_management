@extends('responsable-filiere.layouts.master')

@section('content')
<style>
    .note-modal {
        z-index: 1055 !important; 
    }
    .modal-backdrop {
        z-index: 1040 !important;
    }
</style>

<body>
<div class="main-content">
    <section class="section"> 
        <div class="section-body">  
            <div class="row">
                <div class="col-12">
                    <div class="card">  

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h2>Créer une Notification</h2>
                            <a href="{{ route('responsable-filiere.notifications.index') }}" class="btn btn-primary">
                                <i class="fa-solid fa-arrow-left"></i> Retour à la Liste 
                            </a>
                        </div>

                        <div class="card-body">

                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <form action="{{ route('responsable-filiere.notifications.store') }}" method="POST">
                                @csrf

                                <div class="form-group mb-3">
                                    <label for="title">Titre</label>
                                    <input type="text" name="title" id="title" class="form-control" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="description" class="form-control" rows="4"></textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="date_debut">Date de début</label>
                                    <input type="date" name="date_debut" id="date_debut" class="form-control" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="date_fin">Date de fin</label>
                                    <input type="date" name="date_fin" id="date_fin" class="form-control" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="niveau_id">Niveau concerné</label>
                                    <select name="niveau_id" id="niveau_id" class="form-control" required>
                                        <option value="">-- Choisir un niveau --</option>
                                        @foreach ($niveaux as $niveau)
                                            <option value="{{ $niveau->id }}">{{ $niveau->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg btn-block">Publier la notification</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>            
</div>
</body>
@endsection
