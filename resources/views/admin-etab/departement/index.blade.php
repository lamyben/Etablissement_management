@extends('admin-etab.layouts.master')
@section('content')
<link rel="stylesheet" href="{{asset('dashboard/bundles/datatables/datatables.min.css')}}">
<link rel="stylesheet" href="{{asset('dashboard/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css')}}">





<body>
 
      {{-- <a class="add-department" href="{{ url('admin-etab/departement/create') }}"> 
                  <i class="fas fa-plus"></i>Nouveau département
              </a><br> --}}
             
    {{-- <button type="button" class="add-department" onclick="ajouterDepartement()" data-toggle="modal" data-target="#exampleModal">➕ Ajouter un Département</button>    </div> --}}
    <div class="main-content">
               
        <section class="section"> 
          <div class="section-body">  
          
            <div class="row">
               
                <div class="col-12">
                    <div class="card ">   
                        
                        <div class="card-header-action" style="position:absolute;top:20px;right:100px;">
                          <a href="{{ url('admin-etab/departement/create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i>
                            Nouveau Departement </a>
                        </div>
                        <div class="card-header">
                            <h4>Listes des départements</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                            <table class="table table-striped table-hover" id="save-stage" style="width:100%;">
                                <thead>
                                    <tr>
                                    
                                        <th>Nom de Département </th>
                                        <th>Responsable</th>
                                        <th>Action</th>

                                
                                    </tr>
                                </thead>
                                    <tbody>
                                        @foreach ($departements as $departement)
                                        <tr>
                                            <td>{{ $departement->nom }}</td>
                                            <td>{{ $departement->responsable->user->nom.' '.$departement->responsable->user->prenom ?? 'N/A' }}</td>
                                        
                                            <td>
                                                <a href="{{ route('admin-etab.departement.listFilieres',['id' => $departement->id]) }}" class="btn btn-info" target="_blank">Filières</a>
                                                <a href="{{ route('admin-etab.departement.detail', ['departement' => $departement->id]) }}" class="btn btn-outline-primary">
                                                <i class="fas fa-info-circle"></i> Details</a>
                                                <a href="{{ route('admin-etab.departement.edit',['id' => $departement->id]) }}" class="btn btn-success">Modifier</a>
                                                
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