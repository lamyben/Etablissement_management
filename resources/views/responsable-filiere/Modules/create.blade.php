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
                            <h2>Créer un Module</h2>
                        </div>

                        <div class="card-body"> 
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('responsable-filiere.modules.store') }}" method="post">
                                @csrf
                                <input type="hidden" name="niveau_id"
                                        value="{{ $niveau_id ?? request('niveau_id') ?? old('niveau_id') }}">
                                {{-- Champs du module --}}
                                <div class="form-group mb-3">
                                    <label for="intitule">Intitulé</label>
                                    <input type="text" name="intitule" id="intitule" class="form-control @error('intitule') is-invalid @enderror">
                                    @error('intitule')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="description">Description</label>
                                    <textarea name="description" class="form-control @error('description') is-invalid @enderror"></textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="horaire">Volume horaire</label>
                                    <input type="text" name="horaire" class="form-control @error('horaire') is-invalid @enderror">
                                    @error('horaire')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="professeur_id">Professeur du module</label>
                                    <select name="professeur_id" class="form-control @error('professeur_id') is-invalid @enderror">
                                        <option value="">-- Choisir un professeur --</option>
                                        @foreach ($professeurs as $prof)
                                            <option value="{{ $prof->id }}">{{ $prof->user->nom }} {{ $prof->user->prenom }}</option>
                                        @endforeach
                                    </select>
                                    @error('professeur_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Éléments dynamiques --}}
                                <div id="element-modules-container"></div>

                                <button type="button" class="btn btn-secondary mb-3" id="add-element">Ajouter un élément</button>

                                <button type="submit" class="btn btn-primary btn-block">Créer Module</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>            
</div>

<script>
let elementIndex = 0;

document.getElementById('add-element').addEventListener('click', function () {
    const container = document.getElementById('element-modules-container');
    const elementWrapper = document.createElement('div');
    elementWrapper.classList.add('element-module', 'mb-3', 'border', 'p-3', 'rounded', 'position-relative');

    elementWrapper.innerHTML = `
        <button type="button" class="btn btn-danger btn-sm remove-element" style="position: absolute; top: 10px; right: 10px;">×</button>

        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom_element[]" class="form-control">
        </div>

        <div class="form-group">
            <label>Description</label>
            <input type="text" name="description_element[]" class="form-control">
        </div>
        <div class="form-group">
            <label>Pourcentage</label>
            <input type="text" name="pourcentage[]" class="form-control">
        </div>

        <div class="form-group">
            <label>Volume horaire</label>
            <input type="number" name="volume_horaire[]" class="form-control">
        </div>
        <div class="form-group">
            <label>Professeur (élément)</label>
            <select name="professeur_element_id[]" class="form-control">
                <option value="">-- Choisir --</option>
                @foreach ($professeurs as $prof)
                    <option value="{{ $prof->id }}">{{ $prof->user->nom }} {{ $prof->user->prenom }}</option>
                @endforeach
            </select>
        </div>
    `;

    container.appendChild(elementWrapper);
    elementIndex++;
});

document.getElementById('element-modules-container').addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-element')) {
        e.target.closest('.element-module').remove();
    }
});
</script>
</body>
@endsection
