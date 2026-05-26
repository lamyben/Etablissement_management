@extends('responsable-filiere.layouts.master')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10">
                    <div class="card">
                        <div class="card-header">
                            <h4>Visualisation de l'examen</h4>
                        </div>
                        <div class="card-body text-center">

                            <h5>Niveau : {{ $examen->niveau->nom }}</h5>
                            <h6>Semestre : {{ $examen->semestre }}</h6>
                            <p><strong>Session :</strong> {{ $examen->session }}</p>
                            <p><strong>Fin d'Exam :</strong> {{ \Carbon\Carbon::parse($examen->date_fin)->format('d/m/Y H:i') }}</p>
                           

                            @if ($examen->path && file_exists(public_path('storage/' . $examen->path)))
                                <iframe src="{{ asset('storage/' . $examen->path) }}" width="100%" height="600px" frameborder="0"></iframe>
                            @else
                                <div class="alert alert-warning">Aucun fichier disponible.</div>
                            @endif

                            <a href="{{ route('responsable-filiere.emplois_exam.index') }}" class="btn btn-primary mt-3">
                                <i class="fa-solid fa-arrow-left"></i> Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
