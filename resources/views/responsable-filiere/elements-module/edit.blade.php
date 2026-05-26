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
                            <h2>Modifier un element-module</h2>
                        </div>

                        <div class="card-body"> 
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <form action="{{ route('responsable-filiere.elements-module.update', $element->id) }}" method="post">
                                @csrf
                                @method('PUT')

                                {{-- Champs du module --}}
                                <div class="form-group mb-3">
                                    <label for="nom">Nom</label>
                                    <input type="text" name="nom" id="nom" class="form-control"
                                           value="{{ old('nom', $element->nom) }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="description">Description</label>
                                    <textarea name="description" class="form-control">{{ old('description', $element->description) }}</textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="horaire">Volume horaire</label>
                                    <input type="text" name="horaire" class="form-control"
                                           value="{{ old('horaire', $element->horaire) }}">
                                </div>

                                {{-- Affectation d'un professeur a l'elememt --}}
                                <div class="form-group mb-3">
                                    <label for="professeur_id">Professeur du l'elememt</label>
                                    <select name="professeur_id" class="form-control">
                                        <option value="">-- Choisir un professeur --</option>
                                        @foreach ($professeurs as $prof)
                                            <option value="{{ $prof->id }}" {{ $element->professeur_id == $prof->id ? 'selected' : '' }}>
                                                {{ $prof->user->nom }} {{ $prof->user->prenom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                           

                                <button type="submit" class="btn btn-primary btn-block">Mettre à jour le Module</button>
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
