@extends('responsable-filiere.layouts.master')

@section('content')
<link rel="stylesheet" href="{{ asset('dashboard/bundles/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('dashboard/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">



                      
                            <div class="main-content">
                                <section class="section">
                                    <div class="section-body">

                                                    <form method="GET" action="{{ route('responsable-filiere.notes.index') }}">
                                                        <div class="form-group ">
                                                           Choisir un niveau :
                                                            <div class="col-sm-6">
                                                                <select name="niveau_id" class="form-control" onchange="this.form.submit()">
                                                                    <option value="">-- Sélectionner un niveau --</option>
                                                                    <option value="1">Première année</option>
                                                                    <option value="2">Deuxième année</option>
                                                                    <option value="3">troisième année</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </form>
                                       
                                                <div class="card-header d-flex justify-content-between align-items-center">
                                                    <h4>Notes du Niveau {{ $niveauId }}</h4>
                                                    <a href="{{ route('responsable-filiere.notes.create')}}" class="btn btn-primary">
                                                        <i class="fa-solid fa-plus"></i> Inserer de Notes
                                                    </a>
                                                </div>
                                        @if ($niveauId && $notes->count())
                                            <div class="card mt-4">
                                              

                                               
                                               
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-striped table-hover" id="save-stage" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th>CNI</th>
                                                                    <th>Code Massar</th>
                                                                    <th>Nom</th>
                                                                    <th>Prénom</th>
                                                                    <th>Session</th>
                                                                    <th>Semestre</th>
                                                                    <th>Module</th>
                                                                    <th>Note</th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($notes as $note)
                                                                    <tr>
                                                                        <td>{{ $note->etudiant->cni ?? '-' }}</td>
                                                                        <td>{{ $note->etudiant->codeMassar ?? '-' }}</td>
                                                                        <td>{{ $note->etudiant->user->nom ?? '-' }}</td>
                                                                        <td>{{ $note->etudiant->user->prenom ?? '-' }}</td>
                                                                        <td>{{ $note->session }}</td>
                                                                        <td>{{ $note->semestre }}</td>
                                                                        <td>
                                                                            @if ($note->elementModule)
                                                                                {{ $note->elementModule->nom }}
                                                                                <br>
                                                                                <small class="text-muted">(Module : {{ $note->elementModule->module->intitule ?? '-' }})</small>
                                                                            @elseif ($note->module)
                                                                                {{ $note->module->intitule }}
                                                                            @else
                                                                                <span class="text-muted">Non défini</span>
                                                                            @endif
                                                                        </td>

                                                                        <td>{{ $note->note }}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif($niveauId)
                                            <div class="alert alert-info mt-4">Aucune note trouvée pour ce niveau.</div>
                                        @endif


                                    </div>
                                </section>
                            </div>
                                                


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
<script src="{{ asset('dashboard/js/page/datatables.js') }}"></script>
@endsection
