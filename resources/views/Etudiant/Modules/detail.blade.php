@extends('Etudiant.layouts.master')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <div class="container py-4">

                                @if ($type === 'module')
                                    <h2>Détail du Module : {{ $item->intitule }}</h2>
                                    <p><strong>Nombre d'éléments :</strong> {{ $item->elementModules->count() }}</p>
                                    <p><strong>Volume Horaire :</strong> {{ $item->volumeHoraire }}</p>
                                    <p><strong>Description :</strong> {{ $item->description }}</p>


                                    @if ($item->elementModules->isNotEmpty())
                                        <ul>
                                            @foreach ($item->elementModules as $element)
                                                <li>{{ $element->nom }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p>Aucun élément pour ce module.</p>
                                    @endif

                                @elseif ($type === 'element')
                                    <h2>Détail de l'Élément : {{ $item->nom }}</h2>
                                    <p><strong>Module parent :</strong> {{ $item->module->intitule ?? 'Non défini' }}</p>
                                    <p><strong>Pourcentage :</strong> {{ $item->pourcentage ?? 'Aucune poucentage' }}</p>
                                    <p><strong>Description :</strong> {{ $item->description ?? 'Aucune description' }}</p>
                                @endif

                                <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">⬅ Retour</a>
                            </div>
                        </div>    
                    </div> 
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
