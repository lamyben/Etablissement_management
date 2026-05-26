@extends('responsable-filiere.layouts.master')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-body">

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4>Modifier un emploi du temps</h4>
                            <a href="{{ route('responsable-filiere.emplois_temps.index') }}" class="btn btn-primary">
                                <i class="fa-solid fa-arrow-left"></i> Retour à la liste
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

                            <form action="{{ route('responsable-filiere.emplois_temps.update', $emploi->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label for="niveau_id">Niveau</label>
                                    <select name="niveau_id" class="form-control">
                                        <option value="">-- Choisir un niveau --</option>
                                        @foreach($niveaux as $niveau)
                                            <option value="{{ $niveau->id }}" {{ $emploi->niveau_id == $niveau->id ? 'selected' : '' }}>
                                                {{ $niveau->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="semestre">Semestre</label>
                                    <select name="semestre" class="form-control">
                                        @for ($i = 1; $i <= 10; $i++)
                                            <option value="S{{ $i }}" {{ $emploi->semestre == 'S'.$i ? 'selected' : '' }}>
                                                Semestre {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="path">Remplacer le fichier PDF (laisser vide pour garder l'actuel)</label>
                                    <input type="file" name="path" class="form-control" accept=".pdf">
                                    @if ($emploi->path)
                                        <small class="text-muted">Fichier actuel : {{ $emploi->path }}</small>
                                    @endif
                                </div>

                                <button type="submit" class="btn btn-success">Mettre à jour</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection
