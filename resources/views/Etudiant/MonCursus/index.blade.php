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
                            <h4>Mon Cursus</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                            <!-- Liste des niveaux -->
                            <div class="col-4">
                                <div class="list-group" id="list-tab" role="tablist">
                                @foreach($niveaux as $index => $niveau)
                                    <a 
                                    class="list-group-item list-group-item-action {{ $index === 0 ? 'active' : '' }}" 
                                    id="list-niveau-{{ $niveau->id }}-list"
                                    data-toggle="list" 
                                    href="#list-niveau-{{ $niveau->id }}" 
                                    role="tab">
                                    Niveau : {{ $niveau->nom ?? 'Niveau #' . $niveau->id }}
                                    </a>
                                @endforeach
                                </div>
                            </div>

                            <!-- Contenu : modules et éléments du niveau sélectionné -->
                            <div class="col-8">
                                <div class="tab-content" id="nav-tabContent">
                                @foreach($niveaux as $index => $niveau)
                                    <div 
                                    class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" 
                                    id="list-niveau-{{ $niveau->id }}" 
                                    role="tabpanel" 
                                    aria-labelledby="list-niveau-{{ $niveau->id }}-list">

                                    <h5>Filière : {{ $niveau->filiere->nom ?? 'Non défini' }}</h5>

                                    @forelse($niveau->filiere->modules as $module)
                                        <div class="card mb-3">
                                        <div class="card-body">
                                            <h6><i class="fa-solid fa-book"></i> Module : {{ $module->intitule ?? 'Module #' . $module->id }}</h6>

                                            @if($module->elementModules->isNotEmpty())
                                            <ul class="mt-2">
                                                @foreach($module->elementModules as $element)
                                                <li> <i class="fa-solid fa-book-open"></i> {{ $element->nom ?? 'Élément #' . $element->id }}</li>
                                                @endforeach
                                            </ul>
                                            @else
                                            <p class="text-muted">Aucun élément pour ce module.</p>
                                            @endif
                                        </div>
                                        </div>
                                    @empty
                                        <p class="text-muted">Aucun module pour cette filière.</p>
                                    @endforelse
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