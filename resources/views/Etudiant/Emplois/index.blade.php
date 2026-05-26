@extends('Etudiant.layouts.master')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Mes Emplois du Temps</h1>
        </div>

        <div class="section-body">
            @forelse($emplois as $semestre => $list)
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>📅 Semestre {{ $semestre }}</h4>
                    </div>
                    <div class="card-body">
                        @foreach($list as $emploi)
                            <div class="mb-4">
                                <h5>{{ $emploi->titre }}</h5>

                                @if($emploi->path && file_exists(public_path('storage/' . $emploi->path)))
                                    <iframe 
                                        src="{{ asset('storage/' . $emploi->path) }}" 
                                        width="100%" 
                                        height="500px" 
                                        style="border: 1px solid #ccc;">
                                    </iframe>
                                @else
                                    <div class="alert alert-warning">
                                        Le fichier PDF est introuvable.
                                    </div>
                                @endif
                            </div>
                            <hr>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="alert alert-info">Aucun emploi du temps disponible pour votre niveau.</div>
            @endforelse
        </div>
    </section>
</div>

@endsection
