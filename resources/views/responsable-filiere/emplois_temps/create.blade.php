@extends('responsable-filiere.layouts.master')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-body">

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4>Ajouter un emploi du temps</h4>
                            <a href="{{ route('responsable-filiere.emplois_temps.index') }}" class="btn btn-secondary">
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

                            <form action="{{ route('responsable-filiere.emplois_temps.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="form-group">
                                    <label for="niveau_id">Niveau</label>
                                    <select name="niveau_id" class="form-control">
                                        <option value="">-- Choisir un niveau --</option>
                                        @foreach ($niveaux as $niveau)
                                            <option value="{{ $niveau->id }}">{{ $niveau->libelle }} ({{ $niveau->filiere->nom }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="semestre">Semestre</label>
                                    <select name="semestre" class="form-control">
                                        <option value="">-- Choisir un semestre --</option>
                                        @for ($i = 1; $i <= 10; $i++)
                                            <option value="S{{ $i }}">S{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>


                                <div class="form-group">
                                    <label for="path">Fichier PDF</label>
                                    <input type="file" name="path" id="path" class="filepond" accept="application/pdf">
                                </div>



                                <button type="submit" class="btn btn-primary mt-3">Ajouter</button>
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
        maxFileSize: '250KB', 
        labelMaxFileSizeExceeded: 'Le fichier est trop volumineux.',
        labelMaxFileSize: 'Taille maximale : 250 KB.',

        server: {
            process: {
                url: "{{ route('responsable-filiere.emplois_temps.upload') }}",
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
