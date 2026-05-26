@extends('responsable-filiere.layouts.master')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4>Liste des Examens</h4>
                            <a href="{{ route('responsable-filiere.emplois_exam.create') }}" class="btn btn-primary">
                                <i class="fa-solid fa-plus"></i> Ajouter un examen
                            </a>
                        </div>

                        <div class="card-body">  
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>Niveau</th>
                                            <th>Semestre</th>
                                            <th>Session</th>
                                            <th>Date début</th>
                                            <th>Date fin</th>
                                            <th>État</th>
                                            <th>Fichier</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($examens as $examen)
                                            <tr>
                                                <td>{{ $examen->niveau->nom ?? 'N/A' }} ({{ $examen->niveau->filiere->nom ?? '' }})</td>
                                                <td>{{ $examen->semestre }}</td>
                                                <td>{{ $examen->session }}</td>
                                                <td>{{ $examen->date_debut ?? '-' }}</td>
                                                <td>{{ $examen->date_fin ?? '-' }}</td>
                                                <td> 
                                                    @if ($examen->etat)
                                                        <span class="badge badge-success">Actif</span>
                                                    @else
                                                        <span class="badge badge-secondary">Inactif</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($examen->path)
                                                        <a href="{{ asset('storage/' . $examen->path) }}" target="_blank" class="btn btn-outline-danger btn-sm">
                                                            <i class="fa-solid fa-file-pdf"></i> PDF
                                                        </a>
                                                    @else
                                                        <span class="text-muted">Aucun fichier</span>
                                                    @endif
                                                </td>
                                                <td>

                                                    <a href="{{ route('responsable-filiere.emplois_exam.show', $examen->id) }}" class="btn btn-info btn-sm"><i class="fa-solid fa-eye"></i> afficher</a>
                                                    <a href="{{ route('responsable-filiere.emplois_exam.edit', $examen->id) }}" class="btn btn-warning btn-sm">
                                                        <i class="fa-solid fa-pen"></i> Éditer
                                                    </a>

                                                
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center">Aucun examen disponible.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </div> 
                    </div> 
                </div>
            </div>

        </div>
    </section>
</div>

@endsection
