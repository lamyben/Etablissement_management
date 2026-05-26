@extends('responsable-filiere.layouts.master')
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
                          <a href="{{ url('responsable-filiere/niveaux/create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i>
                            Nouveau Niveau</a>
                        </div>
                        <div class="card-header">
                            <h4>Listes des Niveaux </h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                            <table class="table table-striped table-hover" id="save-stage" style="width:100%;">
                                <thead>
                                    <tr>
                                    
                                        <th>Nom de Niveau </th>
                                        
                                        <th>Action</th>

                                
                                    </tr>
                                </thead>
                                    <tbody>
                                        @foreach ($niveaux as $niveau)
                                        <tr>
                                                <td>{{ $niveau->nom }}</td>
                                             
                                                <td> 
                                                    <a href="{{ route('responsable-filiere.modules.index', [
                                                                'filiere_id' => $niveau->filiere_id,
                                                                'niveau_id'  => $niveau->id
                                                            ]) }}" 
                                                        class="btn btn-outline-primary">
                                                            <i class="fas fa-info-circle"></i> Modules
                                                    </a>
                                                    <a href="{{ route('responsable-filiere.etudiants.index', ['niveau_id' => $niveau->id]) }}" 
                                                        class="btn btn-warning">
                                                         Étudiants
                                                    </a>   
                                                             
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