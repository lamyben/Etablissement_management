@extends('responsable-filiere.layouts.master')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-body">

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4>Modifier un examen</h4>
                            <a href="{{ route('responsable-filiere.emplois_exam.index') }}" class="btn btn-secondary">
                                <i class="fa-solid fa-arrow-left"></i> Retour
                            </a>
                        </div>

                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('responsable-filiere.emplois_exam.update', $examen->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label for="niveau_id">Niveau</label>
                                    <select name="niveau_id" class="form-control">
                                        <option value="">-- Choisir un niveau --</option>
                                        @foreach ($niveaux as $niveau)
                                            <option value="{{ $niveau->id }}" {{ $examen->niveau_id == $niveau->id ? 'selected' : '' }}>
                                                {{ $niveau->libelle }} ({{ $niveau->filiere->nom }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="semestre">Semestre</label>
                                    <select name="semestre" class="form-control">
                                        <option value="">-- Choisir un semestre --</option>
                                        @for ($i = 1; $i <= 10; $i++)
                                            <option value="S{{ $i }}" {{ $examen->semestre === 'S'.$i ? 'selected' : '' }}>S{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="session">Session</label>
                                    <select name="session" class="form-control">
                                        <option value="Normale" {{ $examen->session === 'Normale' ? 'selected' : '' }}>Normale</option>
                                        <option value="Rattrapage" {{ $examen->session === 'Rattrapage' ? 'selected' : '' }}>Rattrapage</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="date_debut">Date de début</label>
                                    <input type="date" name="date_debut" class="form-control" value="{{ $examen->date_debut }}">
                                </div>

                                <div class="form-group">
                                    <label for="date_fin">Date de fin</label>
                                    <input type="date" name="date_fin" class="form-control" value="{{ $examen->date_fin }}">
                                </div>

                                {{-- <div class="form-group form-check">
                                    <input type="checkbox" name="etat" id="etat" class="form-check-input" value="1" {{ $examen->etat ? 'checked' : '' }}>
                                    <label class="form-check-label" for="etat">Actif</label>
                                </div> --}}

                            <div class="form-group">
                                <label for="path">Fichier PDF</label>
                                <input type="file" name="path" class="filepond" accept="application/pdf" />
                                <input type="hidden" name="old_path" value="{{ $examen->path }}">
                            </div>




                                <button type="submit" class="btn btn-primary mt-3">Mettre à jour</button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
<script src="https://unpkg.com/filepond@^4/dist/filepond.js"></script>
<script src="https://unpkg.com/filepond-plugin-file-validate-type/dist/filepond-plugin-file-validate-type.js"></script>
<script src="https://unpkg.com/filepond-plugin-file-validate-size/dist/filepond-plugin-file-validate-size.js"></script>
<script>
    FilePond.registerPlugin(
        FilePondPluginFileValidateType,
        FilePondPluginFileValidateSize
    );

    FilePond.create(document.querySelector('.filepond'));

    FilePond.setOptions({
        acceptedFileTypes: ['application/pdf'],
        labelFileTypeNotAllowed: 'Seuls les fichiers PDF sont autorisés.',
        fileValidateTypeLabelExpectedTypes: 'Types autorisés : PDF',
        maxFileSize: '10MB',
        labelMaxFileSizeExceeded: 'Le fichier est trop volumineux.',
        labelMaxFileSize: 'Taille maximale : 10MB.',
        server: {
            process: {
                url: "{{ route('responsable-filiere.emplois_exam.upload') }}",
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                onload: response => response,
                onerror: err => console.error(err)
            }
        }
    });
</script>

@endsection
