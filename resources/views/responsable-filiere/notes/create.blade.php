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

                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            @if(session('warning'))
                                <div class="alert alert-warning">{{ session('warning') }}</div>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <b>Erreurs de validation :</b>
                                    <ul>
                                        @foreach($errors->all() as $err)
                                            <li>{{ $err }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if(session('import_errors'))
                                <div class="alert alert-danger">
                                    <b>Erreurs pendant l'import :</b>
                                    <ul>
                                        @foreach(session('import_errors') as $err)
                                            <li>{{ $err }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form id="noteForm" action="{{ route('responsable-filiere.notes.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="niveau">Niveau</label>
                                        <select id="niveau" name="niveau_id" class="form-control" >
                                            <option value="">-- Sélectionner un niveau --</option>
                                            <option value="1">Première année</option>
                                            <option value="2">Deuxième année</option>
                                            <option value="3">troisième année</option>

                                        </select>

                                    </div>

                                    <div class="form-group col-md-4">
                                            <label for="semestre">Semestre</label>
                                            <select name="semestre" class="form-control">
                                                <option value="">-- Choisir un semestre --</option>
                                                @for ($i = 1; $i <= 10; $i++)
                                                    <option value="S{{ $i }}">S{{ $i }}</option>
                                                @endfor
                                            </select>
                                    </div>

                                    <div class="form-group col-md-5">
                                        <label>Session</label>
                                        <select name="session" class="form-control" >
                                            <option value="normale">Normale</option>
                                            <option value="rattrapage">Rattrapage</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-5">
                                            <label>Module</label>
                                            <select id="module" name="module_id" class="form-control module-select" >                                                <option value="">-- Sélectionner --</option>
                                                @foreach($modules as $module)
                                                    <option value="{{ $module->id }}">{{ $module->nom }}</option>
                                                @endforeach

                                            </select>

                                    </div>

                                   <div class="form-group col-md-5" id="element-container" style="display:none;">
                                        <label for="element">Élément de module</label>
                                        <select id="element" name="element_id" class="form-control">
                                            <option value="">-- Sélectionner un élément --</option>
                                        </select>
                                    </div>


                                    <div class="form-group col-md-12">
                                        <button id="downloadExcel" type="button" class="btn btn-success col-md-12" disabled>
                                            <i class="fas fa-file-excel"></i> Télécharger le modèle Excel
                                        </button>
                                    </div>

                                    {{-- <div class="form-group col-md-12 mt-4">
                                        <label for="excel_file">Importer le fichier Excel rempli</label>
                                        <input type="file" name="excel_file" id="excel_file" accept=".xlsx,.xls,.csv">
                                    </div> --}}
                                   <div class="form-group col-md-12 mt-4">
                                        <label for="excel_file">Importer le fichier Excel rempli</label>
                                        <input type="file" name="excel_file" id="excel_file" class="form-control" accept=".xlsx,.xls,.csv">
                                    </div> 


                             

                                    <button type="submit" class="btn btn-primary btn-block">Enregistrer</button>
                                    </div>
                                </form>
                            

                               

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

    $.get("/responsable-filiere/notes/etudiants-modules/" + niveauId, function (data) {
  
        // Met à jour le dropdown des modules
        $('#module').empty().append('<option value="">-- Sélectionner --</option>');
        data.modules.forEach(m => {
            $('#module').append(`<option value="${m.id}">${m.intitule}</option>`);
        });
    });
});





</script>
<script>
$('#downloadExcel').on('click', function () {
    const niveau_id  = $('#niveau').val();
    const module_id  = $('#module').val();
    const session    = $('[name="session"]').val();
    const semestre   = $('[name="semestre"]').val();
    const $eltSelect = $('#element');
    const element_id = $eltSelect.is(':visible') ? $eltSelect.val() : null;

    if (!niveau_id || !module_id || !session || !semestre) {
        alert('Veuillez d\'abord sélectionner le niveau, le module, la session et le semestre.');
        return;
    }

    const url = "{{ route('responsable-filiere.notes.template') }}";
    const qs = $.param({ niveau_id, module_id, session, semestre, element_id });

    window.location = `${url}?${qs}`;
});

</script>
<script>
function checkDropdowns() {
    const niveau   = $('#niveau').val();
    const module   = $('#module').val();
    const session  = $('[name="session"]').val();
    const semestre = $('[name="semestre"]').val();

    let ok = niveau && module && session && semestre;

    if ($('#element-container').is(':visible')) {
        ok = ok && $('#element').val();
    }

    $('#downloadExcel').prop('disabled', !ok);
}


// Vérifier chaque fois qu'un dropdown change
$('#niveau, #module, [name="session"], [name="semestre"]').on('change', checkDropdowns);

// Vérification initiale au chargement
checkDropdowns();
</script>


<!-- FilePond styles -->
<link href="https://unpkg.com/filepond@^4/dist/filepond.css" rel="stylesheet" />

<!-- FilePond scripts -->
<script src="https://unpkg.com/filepond@^4/dist/filepond.js"></script>



<input type="file" name="excel_file" id="excel_file" />

{{-- <script>
    const inputElement = document.querySelector('#excel_file');

    // Créer l'instance FilePond
    const pond = FilePond.create(inputElement, {
        acceptedFileTypes: ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'text/csv'],
        maxFileSize: '2MB',
        server: {
            process: {
                url: "{{ route('responsable-filiere.notes.uploadExcel') }}",
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                onload: (response) => {
                    alert("Importation réussie !");
                },
                onerror: (response) => {
                    alert("Échec de l'import !");
                    return response;
                }
            }
        },
        labelIdle: 'Glissez-déposez un fichier ou <span class="filepond--label-action">Parcourir</span>'
    });
</script> --}}

{{-- charger les éléments dynamiquement --}}
<script>
/**
 * 1) Quand on change de module → charger les éléments
 */
$('#module').on('change', function () {
    const moduleId = $(this).val();

    // reset + cacher
    $('#element').empty().append('<option value="">-- Sélectionner un élément --</option>');
    $('#element-container').hide();

    if (!moduleId) return;

    $.get("/responsable-filiere/notes/elements/" + moduleId)
        .done(function (data) {
            // Sécurité si data.elements est absent
            if (!data.elements || data.elements.length === 0) {
                $('#element-container').hide();
                return;
            }

            data.elements.forEach(e => {
                // e.nom si tu renvoies { id, nom }
                // e.intitule si tu fais select('id','nom as intitule')
                $('#element').append(`<option value="${e.id}">${e.nom ?? e.intitule}</option>`);
            });

            $('#element-container').show();
        })
        .fail(function (xhr) {
            console.error('Erreur AJAX:', xhr.status, xhr.responseText);
            alert('Erreur serveur lors du chargement des éléments. Consulte le log Laravel.');
        });
});

/**
 * 2) (Optionnel) Récupérer l’ID de l’élément sélectionné immédiatement
 */
$('#element').on('change', function () {
    const elementId = $(this).val();
    console.log('Élément sélectionné :', elementId);
});

/**
 * 3) (Optionnel) Vérifier avant submit si on veut forcer la sélection d’un élément
 *    uniquement quand il y a des éléments pour ce module.
 */
$('#noteForm').on('submit', function (e) {
    if ($('#element-container').is(':visible') && !$('#element').val()) {
        e.preventDefault();
        alert('Veuillez sélectionner un élément du module.');
    }
});
</script>



</body>    



@endsection
