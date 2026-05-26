@extends('Etudiant.layouts.master')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Mes Examens</h1>
        </div>

        <div class="section-body">
            @forelse($examens as $semestre => $list)
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>📘 Semestre {{ $semestre }}</h4>
                    </div>
                    <div class="card-body">
                        @foreach($list as $examen)
                            <div class="mb-4">

                                @if($examen->path && file_exists(public_path('storage/' . $examen->path)))
                                    <iframe 
                                        src="{{ asset('storage/' . $examen->path) }}" 
                                        width="100%" 
                                        height="500px" 
                                        style="border: 1px solid #ccc;">
                                    </iframe>
                                @else
                                    <div class="alert alert-warning">
                                        Le fichier PDF est introuvable.
                                    </div>
                                @endif

                                <p class="mt-2">
                                    📅 <strong>Du :</strong> {{ \Carbon\Carbon::parse($examen->date_debut)->format('d/m/Y H:i') }} <br>
                                    🕔 <strong>Au :</strong> {{ \Carbon\Carbon::parse($examen->date_fin)->format('d/m/Y H:i') }} <br>
                                    🔄 <strong>Session :{{ $examen->session }}</strong> 
                                
                                </p>
                            </div>
                            <hr>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="alert alert-info">Aucun examen disponible pour votre niveau.</div>
            @endforelse
        </div>
    </section>
</div>

@endsection
