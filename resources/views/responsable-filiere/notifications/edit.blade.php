@extends('responsable-filiere.layouts.master')

@section('content')
<style>
    .note-modal { z-index: 1055 !important; }
    .modal-backdrop { z-index: 1040 !important; }
</style>

<body>
<div class="main-content">
    <section class="section"> 
        <div class="section-body">  
            <div class="row">
                <div class="col-12">
                    <div class="card">  
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h2>Modifier la notification</h2>
                            <a href="{{ route('responsable-filiere.notifications.index') }}" class="btn btn-primary">
                                <i class="fa-solid fa-arrow-left"></i> Retour à la liste
                            </a>
                        </div>

                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <form action="{{ route('responsable-filiere.notifications.update', $notification->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="form-group mb-3">
                                    <label for="title">Titre</label>
                                    <input type="text" name="title" class="form-control" value="{{ old('title', $notification->title) }}">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="description">Description</label>
                                    <textarea name="description" class="form-control" rows="4">{{ old('description', $notification->description) }}</textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="date_debut">Date de début</label>
                                    <input type="date" name="date_debut" class="form-control" value="{{ old('date_debut', $notification->date_debut) }}">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="date_fin">Date de fin</label>
                                    <input type="date" name="date_fin" class="form-control" value="{{ old('date_fin', $notification->date_fin) }}">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="niveau_id">Niveau</label>
                                    <select name="niveau_id" class="form-control">
                                        <option value="">-- Sélectionner un niveau --</option>
                                        @foreach($niveaux as $niveau)
                                            <option value="{{ $niveau->id }}" {{ $notification->niveau_id == $niveau->id ? 'selected' : '' }}>
                                                {{ $niveau->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-warning btn-block">Mettre à jour</button>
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
