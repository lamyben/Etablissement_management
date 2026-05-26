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
                            <h2>Modifier un Module</h2>
                        </div>

                        <div class="card-body"> 
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <form action="{{ route('responsable-filiere.modules.update', $module->id) }}" method="post">
                                @csrf
                                @method('PUT')

                                {{-- Champs du module --}}
                                <div class="form-group mb-3">
                                    <label for="intitule">Intitulé</label>
                                    <input type="text" name="intitule" id="intitule" class="form-control"
                                           value="{{ old('intitule', $module->intitule) }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="description">Description</label>
                                    <textarea name="description" class="form-control">{{ old('description', $module->description) }}</textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="horaire">Volume horaire</label>
                                    <input type="text" name="horaire" class="form-control"
                                           value="{{ old('horaire', $module->horaire) }}">
                                </div>

                                {{-- Affectation d'un professeur au module --}}
                                <div class="form-group mb-3">
                                    <label for="professeur_id">Professeur du module</label>
                                    <select name="professeur_id" class="form-control">
                                        <option value="">-- Choisir un professeur --</option>
                                        @foreach ($professeurs as $prof)
                                            <option value="{{ $prof->id }}" {{ $module->professeur_id == $prof->id ? 'selected' : '' }}>
                                                {{ $prof->user->nom }} {{ $prof->user->prenom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Éléments de module dynamiques --}}
                                <div id="element-modules-container">
                                    @foreach ($module->elementModules as $index => $element)
                                        <div class="element-module mb-3 border p-3 rounded position-relative">
                                            <button type="button" class="btn btn-danger btn-sm remove-element" style="position: absolute; top: 10px; right: 10px;">×</button>

                                            <label>Nom</label>
                                            <input type="text" name="elements[{{ $index }}][nom]" class="form-control mb-2"
                                                   value="{{ old("elements.$index.nom", $element->nom) }}">

                                            <div class="form-group">
                                                <label for="description_element[]">Description</label>
                                                <input type="text" name="description_element[]" class="form-control" >
                                            </div>

                                            <label>Pourcentage</label>
                                            <input type="number" name="elements[{{ $index }}][pourcentage]" class="form-control mb-2"
                                                   value="{{ old("elements.$index.pourcentage", $element->pourcentage) }}">

                                            <label>Professeur</label>
                                            <select name="elements[{{ $index }}][professeur_id]" class="form-control">
                                                <option value="">-- Choisir un professeur --</option>
                                                @foreach ($professeurs as $prof)
                                                    <option value="{{ $prof->id }}"
                                                        {{ $element->professeur_id == $prof->id ? 'selected' : '' }}>
                                                        {{ $prof->user->nom }} {{ $prof->user->prenom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endforeach
                                </div>

                                <button type="button" class="btn btn-secondary mb-3" id="add-element">Ajouter un élément</button>
                                <button type="submit" class="btn btn-primary btn-block">Mettre à jour le Module</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>            
</div>

<script>
    let elementIndex = 1;

    document.getElementById('add-element').addEventListener('click', function () {
        let container = document.getElementById('element-modules-container');
        let newElement = document.createElement('div');
        newElement.classList.add('element-module', 'mb-3', 'border', 'p-3', 'rounded', 'position-relative');

        newElement.innerHTML = `
            <button type="button" class="btn btn-danger btn-sm remove-element" style="position: absolute; top: 10px; right: 10px;">×</button>

            <label>Nom</label>
            <input type="text" name="elements[${elementIndex}][nom]" class="form-control mb-2" required>

            <label>Description</label>
            <textarea name="elements[${elementIndex}][description]" class="form-control mb-2" rows="2"></textarea>

            <label>Pourcentage</label>
            <input type="number" name="elements[${elementIndex}][pourcentage]" class="form-control mb-2">

            <label>Professeur</label>
            <select name="elements[${elementIndex}][professeur_id]" class="form-control">
                <option value="">-- Choisir un professeur --</option>
                @foreach ($professeurs as $prof)
                    <option value="{{ $prof->id }}">{{ $prof->user->nom }} {{ $prof->user->prenom }}</option>
                @endforeach
            </select>
        `;

        container.appendChild(newElement);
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
