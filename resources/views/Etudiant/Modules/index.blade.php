@extends('Etudiant.layouts.master')
@section('content')
<body>
    <div class="main-content">
               
        <section class="section"> 
            <div class="section-body">  
          
                <div class="row">
                
                   <div class="col-12">

                        <div class="card">
                            <div class="card-header">
                                <h4>Modules & Éléments</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                <!-- Liste des modules -->
                                <div class="col-4">
                                    <div class="list-group" id="list-tab-modules" role="tablist">
                                    @foreach($modules as $index => $module)
                                        <a 
                                        class="list-group-item list-group-item-action {{ $index === 0 ? 'active' : '' }}" 
                                        id="list-module-{{ $module->id }}-list"
                                        data-toggle="list" 
                                        href="#list-module-{{ $module->id }}" 
                                        role="tab">
                                        {{ $module->intitule ?? 'Module #' . $module->id }}
                                        </a>
                                    @endforeach
                                    </div>
                                </div>

                                <!-- Contenu des éléments du module sélectionné -->
                                <div class="col-8">
                                    <div class="tab-content" id="nav-tabContent-modules">
                                    @foreach($modules as $index => $module)
                                        <div 
                                        class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" 
                                        id="list-module-{{ $module->id }}" 
                                        role="tabpanel" 
                                        aria-labelledby="list-module-{{ $module->id }}-list">

                                        <h5>📘 Module : {{ $module->intitule }}</h5>
                                        <a href="{{ route('Etudiant.Modules.detail', ['type' => 'module', 'id' => $module->id]) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            Détail
                                        </a>

                                        @if($module->elementModules->isNotEmpty())
                                            <ul class="list-group mt-3">
                                            @foreach($module->elementModules as $element)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                🔹 {{ $element->nom ?? 'Élément #' . $element->id }}

                                                <!-- Lien vers détail dans un nouvel onglet -->
                                              <a href="{{ route('Etudiant.Modules.detail', ['type' => 'element', 'id' => $element->id]) }}"  target="_blank" class="btn btn-sm btn-outline-primary">Détail</a>

                                                </li>
                                            @endforeach
                                            </ul>
                                        @else
                                            <p class="text-muted">Aucun élément pour ce module.</p>
                                        @endif

                                        </div>
                                    @endforeach
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </section>

    </div>
</body>                
@endsection