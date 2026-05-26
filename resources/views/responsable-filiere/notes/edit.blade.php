@extends('responsable-filiere.layouts.master')
@section('content')

<body>
    <div class="main-content">
        <section class="section"> 
            <div class="section-body">  
                <div class="row">
                    <div class="col-12">
                        <div class="card">  
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h2>Ajouter une note</h2>
                            </div>
                            <div class="card-body">
                                <form id="noteForm" action="" method="POST">
                                    @csrf

                                    <div class="form-group">
                                        <label for="niveau">Niveau</label>
                                        <select id="niveau" name="niveau_id" class="form-control" required>
                                            <option value="">-- Sélectionner un niveau --</option>
                                            <option value="1">Première année</option>
                                            <option value="2">Deuxième année</option>
                                        </select>

                                    </div>

                                    <div class="form-group">
                                        <label for="etudiant">Étudiant</label>
                                        <select id="etudiant" name="etudiant_id" class="form-control" required>
                                            <option value="">-- Sélectionner un étudiant --</option>
                                        </select>
                                    </div>

                                    <div id="notesContainer">
                                        @include('responsable-filiere.notes.partials.note-row', ['index' => 0])
                                    </div>

                                    <button type="button" id="addRowBtn" class="btn btn-secondary mt-2">+ Ajouter une ligne</button>
                                    <button type="submit" class="btn btn-primary btn-block">Enregistrer</button>
                                </form>

                                {{-- ✅ Template caché pour duplication --}}
                                <div id="noteTemplate" style="display: none;">
                                    <div class="note-row mb-3">
                                        <div class="form-row">
                                            <div class="form-group col-md-4">
                                                <label>Module</label>
                                                <select name="notes[__index__][module_id]" class="form-control module-select" required>
                                                    <option value="">-- Sélectionner --</option>
                                                    @foreach($modules as $module)
                                                        <option value="{{ $module->id }}">{{ $module->intitule }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label>Session</label>
                                                <select name="notes[__index__][session]" class="form-control" required>
                                                    <option value="normale">Normale</option>
                                                    <option value="rattrapage">Rattrapage</option>
                                                </select>
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label>Note</label>
                                                <input type="number" name="notes[__index__][note]" class="form-control" step="0.01" required>
                                            </div>
                                        </div>

                                        <div class="elements-container"></div>
                                    </div>
                                </div>

                            </div>    
                        </div>
                                    
                    </div>   
                                    
                </div>  
                            
            </div>      
        </section>
    </div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let index = 1;

// Changement de niveau → charger les étudiants + modules
$('#niveau').change(function () {
    const niveauId = $(this).val();

    if (!niveauId) return;

    $.get("{{ url('/responsable-filiere/notes/etudiants-modules') }}/" + niveauId, function (data) {
        // Met à jour le dropdown des étudiants
        $('#etudiant').empty().append('<option value="">-- Sélectionner --</option>');
        data.etudiants.forEach(e => {
            $('#etudiant').append(`<option value="${e.id}">${e.nom} ${e.prenom}</option>`);
        });

        // Met à jour les dropdowns des modules dans chaque ligne existante
        $('.note-row').each(function () {
            const select = $(this).find('select.module-select');
            select.empty().append('<option value="">-- Sélectionner --</option>');
            data.modules.forEach(m => {
                select.append(`<option value="${m.id}">${m.libelle}</option>`);
            });
        });
    });
});

// Ajout d'une ligne depuis un template caché (sans AJAX)
$('#addRowBtn').click(function () {
    let template = $('#noteTemplate').html();

    // Remplace __index__ par la vraie valeur de l'index
    template = template.replace(/__index__/g, index);

    $('#notesContainer').append(template);
    index++;
});

// Changement de module → charger les éléments associés (si module contient des éléments)
$(document).on('change', '.module-select', function () {
    const moduleId = $(this).val();
    const noteRow = $(this).closest('.note-row');
    const container = noteRow.find('.elements-container');
    container.html('');

    if (!moduleId) return;

$.get("{{ url('/responsable-filiere/notes/etudiants-modules') }}/" + niveauId, function (data) {
        if (data.elements.length) {
            data.elements.forEach((el, i) => {
                const elementRow = `
                    <div class="form-row mt-2">
                        <div class="form-group col-md-4">
                            <label>Élément: ${el.libelle}</label>
                            <input type="hidden" name="elements[${index}][element_module_id]" value="${el.id}">
                        </div>
                        <div class="form-group col-md-3">
                            <select name="elements[${index}][session]" class="form-control" required>
                                <option value="normale">Normale</option>
                                <option value="rattrapage">Rattrapage</option>
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <input type="number" step="0.01" name="elements[${index}][note]" class="form-control" required>
                        </div>
                    </div>`;
                container.append(elementRow);
                index++;
            });
        }
    });
});

// Suppression d'une ligne (optionnel)
$(document).on('click', '.remove-row-btn', function () {
    $(this).closest('.note-row').remove();
});
</script>


</body>    



@endsection
