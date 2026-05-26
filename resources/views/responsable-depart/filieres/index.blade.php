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
                        <div class="card-header-action" style="position:absolute;top:20px;right:100px;">
                          <a href="{{ url('responsable-depart/filieres/create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i>
                            Nouvelle Filiere</a>
                        </div>
                        <div class="card-header">
                            <h4>Listes des Filieres </h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                            <table class="table table-striped table-hover" id="save-stage" style="width:100%;">
                                <thead>
                                    <tr>
                                    
                                        <th>Nom de Filière </th>
                                        <th>Type de Filière </th>
                                        <th>Responsable</th>
                                        <th>Action</th>

                                
                                    </tr>
                                </thead>
                                    <tbody>
                                        @foreach ($filieres as $filiere)
                                        <tr>
                                                <td>{{ $filiere->nom }}</td>
                                                <td>{{ $filiere->type }}</td>
                                                <td>{{ $filiere->responsable->user->nom.' '.$filiere->responsable->user->prenom ?? 'N/A' }}</td> 
                                                <td> 
                                                    <a href="{{ route('responsable-depart.niveaux.index')}}" class="btn btn-warning" target="_blank">Niveaux</a>
                                                    <a href="{{ route('responsable-depart.filieres.detail', ['filiere' => $filiere->id]) }}" class="btn btn-outline-primary">
                                                    <i class="fas fa-info-circle"></i> Details</a>
                                                    <a href="{{ route('responsable-depart.filieres.edit',['id' => $filiere->id]) }}" class="btn btn-success">Modifier</a>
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