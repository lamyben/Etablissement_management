@extends('responsable-depart.layouts.master')
@section('content')
<link rel="stylesheet" href="{{asset('dashboard/bundles/datatables/datatables.min.css')}}">
<link rel="stylesheet" href="{{asset('dashboard/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css')}}">

<body>
 

    <div class="main-content">
               
        <section class="section"> 
          <div class="section-body">  
          
            <div class="row">
               
                <div class="col-12">
                    <div class="card ">  
                        {{-- <div class="card-header-action" style="position:absolute;top:20px;right:100px;">
                          <a href="" class="btn btn-primary">
                            <i class="fas fa-plus"></i>
                            Nouveau Etudiant</a>
                        </div> --}}
                        <div class="card-header">
                            <h4>Listes des Etudiants </h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                            <table class="table table-striped table-hover" id="save-stage" style="width:100%;">
                                <thead>
                                    <tr>
                                    
                                        <th>CIN </th>
                                        <th>Code Massar </th>
                                        <th>Nom Complet </th>
                                        <th>Sexe </th>
                                        <th>handicap </th>
                                        <th>Filiere</th>
                                        <th>Niveau</th>

                                        <th>Action</th>

                                
                                    </tr>
                                </thead>
                                    <tbody>
                                        @foreach ($etudiants as $etudiant)
                                        <tr>
                                            <td>{{ $etudiant->cni }}</td>  
                                            <td>{{ $etudiant->codeMassar}}</td>
                                            <td>{{ $etudiant->user->nom }}  {{ $etudiant->user->prenom }}</td> 
                                            <td>{{ $etudiant->sexe }}</td>  
                                            <td>{{ $etudiant->handicap ? 'Oui' : 'Non' }}</td>
                                            <td>{{ $etudiant->filiere->nom ?? '-' }}</td>
                                            <td>{{ $etudiant->niveau->nom ?? '-' }}</td>


                                            <td> 
                                                {{-- <a href="" class="btn btn-outline-primary">
                                                    <i class="fas fa-info-circle"></i> Détails</a> --}}

                                                    <a href="{{ route('responsable-depart.etudiants.details', $etudiant->id) }}"  class="btn btn-outline-primary">
                                                        <i class="fas fa-info-circle"></i>  Détails
                                                    </a>    
                                                    {{-- <a href="{{ route('responsable-filiere.etudiants.edit', $etudiant->id) }}"  class="btn btn-outline-success">
                                                        <i class="fa-solid fa-pen"></i>  Modifier
                                                    </a>   --}}
                                            </td>
                                        </tr>
                                        @endforeach
                                    
                                    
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>



<!-- Page Specific JS File -->
<script src="{{ asset('dashboard/js/page/datatables.js') }}"></script>


</body> 
   
@endsection