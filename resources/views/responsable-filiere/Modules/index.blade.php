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
                            <a href="{{ route('responsable-filiere.modules.create', ['niveau_id' => $niveau_id]) }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Nouveau Module
                        </a>

                        </div>
                        <div class="card-header">
                            <h4>Listes des Modules </h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                            <table class="table table-striped table-hover" id="save-stage" style="width:100%;">
                                <thead>
                                    <tr>
                                    
                                        <th>Nom de Module </th>
                                        
                                        <th>Action</th>

                                
                                    </tr>
                                </thead>
                                    <tbody>
                                        @foreach ($modules as $module)
                                        
                                        <tr>
                                                <td>{{ $module->intitule }}</td>
                                             
                                                {{-- <td> 
                                                    <a href="{{ route('element-modules.index', $module->id) }}" class="btn btn-outline-primary">
                                                    <i class="fas fa-info-circle"></i> elment-modules </a>
                                                  
                                                             
                                                </td> --}}

                                                <td>
                                                    <a href="{{ route('responsable-filiere.modules.edit', $module->id) }}" class="btn btn-outline-primary">
                                                        <i class="fas fa-edit"></i> Éditer
                                                    </a>

                                                    @if ($module->elementModules->count() > 0)
                                                        <a href="{{ route('responsable-filiere.elements-module.index', $module->id) }}" class="btn btn-outline-primary">
                                                            <i class="fas fa-info-circle"></i> element-modules
                                                        </a>
                                                    @endif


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