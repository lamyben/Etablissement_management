@extends('responsable-filiere.layouts.master')
@section('content')



<body>
    <div class="main-content">
        <section class="section">
            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h4>Ajouter un étudiant</h4>
                                <div class="card-header-action">
                                    <a href="#" class="btn btn-primary">Back to list</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="padding-20">
                                    <ul class="nav nav-tabs" id="myTab2" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="profile-tab2" data-toggle="tab" href="#formulaire" role="tab" aria-selected="true">Formulaire</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="home-tab2" data-toggle="tab" href="#excel" role="tab" aria-selected="false">Fichier Excel</a>
                                        </li>
                                    </ul>
    
                                    <div class="tab-content tab-bordered" id="myTab3Content">
    
                                        <!-- Onglet FORMULAIRE (actif par défaut) -->
                                        <div class="tab-pane fade show active" id="formulaire" role="tabpanel" aria-labelledby="profile-tab2">
                                            <form action="{{ route('responsable-filiere.etudiants.storeOrUpdate', $etudiant->id ?? '') }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @if(isset($etudiant))
                                                    @method('PUT')
                                                @endif
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="cni">CIN</label>
                                                        <input type="text" name="cni" id="cni" class="form-control" value="{{ old('cni', $etudiant->cni ?? '') }}">
                                                        @error('cni') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="nom">Nom</label>
                                                        <input type="text" class="form-control @error('nom') is-invalid @enderror" name="nom" value="{{ old('nom', isset($etudiant) ? $etudiant->nom : '') }}" >
                                                        @error('nom') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="prenomArab">النسب</label>
                                                        <input type="text" class="form-control @error('prenomArab') is-invalid @enderror" name="prenomArab" value="{{ old('prenomArab', isset($etudiant) ? $etudiant->prenomArab : '') }}" >
                                                        @error('prenomArab') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="prenom">Prénom</label>
                                                        <input type="text" class="form-control @error('prenom') is-invalid @enderror" name="prenom" value="{{ old('prenom', isset($etudiant) ? $etudiant->prenom : '') }}" required>
                                                        @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="nomArab">الاسم</label>
                                                        <input type="text" class="form-control @error('nomArab') is-invalid @enderror" name="nomArab" value="{{ old('nomArab', isset($etudiant) ? $etudiant->nomArab : '') }}" required>
                                                        @error('nomArab') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="villeNaissanceFR">Ville de naissance (FR)</label>
                                                        <input type="text" class="form-control @error('villeNaissanceFR') is-invalid @enderror" name="villeNaissanceFR" value="{{ old('villeNaissanceFR', isset($etudiant) ? $etudiant->villeNaissanceFR : '') }}" required>
                                                        @error('villeNaissanceFR') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="villeNaissanceArb">Ville de naissance (AR)</label>
                                                        <input type="text" class="form-control @error('villeNaissanceArb') is-invalid @enderror" name="villeNaissanceArb" value="{{ old('villeNaissanceArb', isset($etudiant) ? $etudiant->villeNaissanceArb : '') }}" required>
                                                        @error('villeNaissanceArb') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="paysArab">Pays (AR)</label>
                                                        <input type="text" class="form-control @error('paysArab') is-invalid @enderror" name="paysArab" value="{{ old('paysArab', isset($etudiant) ? $etudiant->paysArab : '') }}" required>
                                                        @error('paysArab') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="paysFr">Pays (FR)</label>
                                                        <input type="text" class="form-control @error('paysFr') is-invalid @enderror" name="paysFr" value="{{ old('paysFr', isset($etudiant) ? $etudiant->paysFr : '') }}" required>
                                                        @error('paysFr') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="dateNaissance">Date de naissance</label>
                                                        <input type="date" class="form-control @error('dateNaissance') is-invalid @enderror" name="dateNaissance" value="{{ old('dateNaissance', isset($etudiant) ? $etudiant->dateNaissance : '') }}" required>
                                                        @error('dateNaissance') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="codeMassar">Code Massar</label>
                                                        <input type="text" class="form-control @error('codeMassar') is-invalid @enderror" name="codeMassar" value="{{ old('codeMassar', isset($etudiant) ? $etudiant->codeMassar : '') }}" required>
                                                        @error('codeMassar') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="email">E-mail</label>
                                                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', isset($etudiant) ? $etudiant->email : '') }}" required>
                                                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="telephone">Téléphone</label>
                                                        <input type="text" class="form-control @error('telephone') is-invalid @enderror" name="telephone" value="{{ old('telephone', isset($etudiant) ? $etudiant->telephone : '') }}" required>
                                                        @error('telephone') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="adress">Adresse</label>
                                                        <input type="text" class="form-control @error('adress') is-invalid @enderror" name="adress" value="{{ old('adress', isset($etudiant) ? $etudiant->adress : '') }}" required>
                                                        @error('adress') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label>Sexe :</label>
                                                        <div>
                                                            <label>
                                                                <input type="radio" name="sexe" value="Homme" {{ old('sexe', isset($etudiant) ? $etudiant->sexe : '') == 'Homme' ? 'checked' : '' }} required>
                                                                Homme
                                                            </label>
                                                            <label style="margin-left: 15px;">
                                                                <input type="radio" name="sexe" value="Femme" {{ old('sexe', isset($etudiant) ? $etudiant->sexe : '') == 'Femme' ? 'checked' : '' }} required>
                                                                Femme
                                                            </label>
                                                        </div>
                                                        @error('sexe') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label>
                                                            <input type="checkbox" name="handicap" value="1" {{ old('handicap', isset($etudiant) ? $etudiant->handicap : '') ? 'checked' : '' }}>
                                                            Êtes-vous en situation de handicap ?
                                                        </label>
                                                        @error('handicap') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <label for="password">Mot de passe</label>
                                                        <input type="password" name="password" id="password" class="form-control" placeholder="Mot de passe">
                                                        @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <label for="bac">BAC (Upload)</label>
                                                        <input type="file" class="form-control @error('bac') is-invalid @enderror" name="bac">
                                                        @error('bac') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <label for="bac_2">BAC+2 (Upload)</label>
                                                        <input type="file" class="form-control @error('bac_2') is-invalid @enderror" name="bac_2">
                                                        @error('bac_2') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <label for="bac_3">BAC+3 (Upload)</label>
                                                        <input type="file" class="form-control @error('bac_3') is-invalid @enderror" name="bac_3">
                                                        @error('bac_3') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <label for="image_profile">Photo de profil</label>
                                                        <input type="file" class="form-control @error('image_profile') is-invalid @enderror" name="image_profile">
                                                        @error('image_profile') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <input type="hidden" value="{{ isset($niveau) ? $niveau->id : '' }}" name="niveau_id">
                                                    <input type="hidden" value="{{ isset($niveau) ? $niveau->filiere_id : '' }}" name="filiere_id">
                                                    
                                                </div>
                                                <br>
                                                <button type="submit" class="btn btn-primary" style="width: 100%">{{ isset($etudiant) ? 'Mettre à jour' : 'Ajouter' }}</button>
                                            </form>
                                        </div>
    
                                        <!-- Onglet EXCEL -->
                                        <div class="tab-pane fade" id="excel" role="tabpanel" aria-labelledby="home-tab2">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <a href="{{ asset('fichiers/Exemplaire_ListeEtudiants.xlsx') }}" class="btn btn-success" download>
                                                        Télécharger un fichier Excel d'exemple
                                                    </a>
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                                    <form action="{{ route('responsable-filiere.import.etudiants') }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" value="{{ $niveau->id }}" name="niveauId">
                                                        <input type="hidden" value="{{ $niveau->filiere_id }}" name="filiereId">
                                                        <input type="hidden" value="1" name="etablissementId">
                                                        <input type="file" class="filepond" name="file" id="filepond" 
                                                            accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" data-max-file-size="400KB">
                                                        <button type="submit">Importer</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
    
                                    </div> 
                                </div> 
                            </div> 
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    
   

     


    <script src="https://unpkg.com/filepond-plugin-file-validate-type/dist/filepond-plugin-file-validate-type.js"></script>
    <script src="https://unpkg.com/filepond/dist/filepond.js"></script>
    <script>
        const input = document.querySelector('input[id="filepond"]');

        FilePond.registerPlugin(
            FilePondPluginFileValidateType,
        );
        const pond=FilePond.create(input,
            {
            labelIdle: `Déposez le descriptif de la filiere ici`,
            labelFileProcessing: 'Traitement en cours',
            labelFileProcessingComplete: 'Traitement terminé',
            labelFileProcessingAborted: 'Traitement annulé',
            labelFileProcessingError: 'Erreur de traitement',
            labelTapToCancel: 'Appuyez pour annuler',
            labelTapToRetry: 'Appuyez pour réessayer',
            labelTapToUndo: 'Appuyez pour annuler',
            labelButtonRemoveItem: 'Supprimer',
            labelFileTypeNotAllowed: 'Type de fichier non autorisé. Seuls les fichiers excel sont autorisés.'
            }
        );


        // pond.addFile(mainPictureUrl);
        FilePond.setOptions({
            server:{
                url:'{{ route('responsable-filiere.filiere.storeMedia') }}',
                headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },

            },
            success: function (file, response) {
                console.log(response.name)
                $('form').append('<input type="hidden" name="file[]" value="' + response.name + '">')

            },

        });
    </script>


<script src="https://code.jquery.com/jquery-2.2.4.js" integrity="sha256-iT6Q9iMJYuQiMWNd9lDyBUStIq/8PuOW33aOqmvFpqI=" crossorigin="anonymous"></script>

<script>
    $(document).ready(function () {
        const cniField = $('#cni');
        const passwordField = $('#password'); // Champ de mot de passe

        cniField.on('keyup', function () {
            const cni = $.trim($(this).val());

            if (cni.length > 0) {
                $.ajax({
                    url: '{{ route('responsable-filiere.check-cni.etudiants') }}',
                    method: 'GET',
                    data: { cni: cni },
                    dataType: 'json',
                    success: function (data) {
                        if (data.exists) {
                            const formData = data.etudiant;

                            // Remplir les champs avec les données de l'étudiant
                            $.each(formData, function (key, value) {
                                const $field = $('[name="' + key + '"]');

                                if ($field.length && key !== 'cni') {
                                    if ($field.attr('type') === 'radio') {
                                        $('[name="' + key + '"][value="' + value + '"]').prop('checked', true);
                                    } else if ($field.attr('type') === 'checkbox') {
                                        $field.prop('checked', !!value);
                                    } else {
                                        $field.val(value);
                                    }
                                }
                            });

                            // Désactiver le champ mot de passe si la CNI existe
                            passwordField.prop('disabled', true);
                        } else {
                            // On ne vide que les champs sauf CNI
                            $('form').find(':input').not('#cni, [type="hidden"], [type="submit"]').each(function () {
                                if ($(this).is(':radio') || $(this).is(':checkbox')) {
                                    $(this).prop('checked', false);
                                } else {
                                    $(this).val('');
                                }
                            });

                            // Réactiver le champ mot de passe si la CNI n'existe pas
                            passwordField.prop('disabled', false);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Erreur lors de la vérification de la CNI :", error);

                        // Si une erreur survient, on vide les champs sauf CNI
                        $('form').find(':input').not('#cni, [type="hidden"], [type="submit"]').each(function () {
                            if ($(this).is(':radio') || $(this).is(':checkbox')) {
                                $(this).prop('checked', false);
                            } else {
                                $(this).val('');
                            }
                        });

                        // Réactiver le champ mot de passe en cas d'erreur
                        passwordField.prop('disabled', false);
                    }
                });
            } else {
                // Même logique si champ CNI est vidé
                $('form').find(':input').not('#cni, [type="hidden"], [type="submit"]').each(function () {
                    if ($(this).is(':radio') || $(this).is(':checkbox')) {
                        $(this).prop('checked', false);
                    } else {
                        $(this).val('');
                    }
                });

                // Réactiver le champ mot de passe si CNI est vide
                passwordField.prop('disabled', false);
            }
        });
    });
</script>


 {{-- Activer le champ si la CNI est effacée manuellement --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const cniField = document.getElementById("cni");
        const passwordField = document.getElementById("password");

        function togglePassword() {
            if (cniField.value.trim() !== "") {
                passwordField.disabled = true;
            } else {
                passwordField.disabled = false;
            }
        }

        togglePassword(); // exécute au chargement
        cniField.addEventListener("input", togglePassword); // exécute en live
    });
</script>






    


</body>

@endsection
