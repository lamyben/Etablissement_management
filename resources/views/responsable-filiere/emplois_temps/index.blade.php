@extends('responsable-filiere.layouts.master')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4>Liste des Emplois_temps</h4>
                            <a href="{{ route('responsable-filiere.emplois_temps.create') }}" class="btn btn-primary">
                                <i class="fa-solid fa-plus"></i> Ajouter un emplois
                            </a>
                        </div>

                        <div class="card-body">  
                       
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="save-stage" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>Niveau</th>
                                            <th>Semestre</th>
                                            <th>File</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($emplois as $emploi)
                                            <tr>
                                                <td>{{ $emploi->niveau->nom }}</td>
                                                <td>{{ $emploi->semestre }}</td>
                                                <td>
                                                    @if($emploi->path)
                                                        <a href="{{ asset('storage/' . $emploi->path) }}" target="_blank" class="btn btn-outline-danger btn-sm">
                                                            <i class="fa-solid fa-file-pdf"></i> PDF
                                                        </a>
                                                    @else
                                                        <span class="text-muted">Aucun fichier</span>
                                                    @endif
                                                </td>



                                                <td>
                                                    <a href="{{ route('responsable-filiere.emplois_temps.show', $emploi->id) }}" class="btn btn-info btn-sm"><i class="fa-solid fa-eye"></i> afficher</a>
                                                    <a href="{{ route('responsable-filiere.emplois_temps.edit', $emploi->id) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen"></i> Editer</a>
                                                
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Aucune club disponible.</td>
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
