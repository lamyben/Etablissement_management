@extends('admin-etab.layouts.master')

@section('content')

<div class="main-content">
    <section class="section">
        <div class="section-body">

            <div class="row">
                <div class="col-12">
                    <div class="card">


                        <div class="card-header d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin-etab.annonces.index') }}" class="btn btn-primary">
                                <i class="fa-solid fa-arrow-left"></i> Retour a la Liste 
                            </a>
                            <a href="{{ route('admin-etab.annonces.edit', $annonce->id) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen"></i> Editer</a>

                        </div>

                        <div class="card-body">
                            @if($annonce->imageAnnonce)
                                <div class="mb-4 text-center">
                                    <img src="{{ asset('storage/' . $annonce->imageAnnonce) }}" 
                                         alt="Image de l'annonce" 
                                         class="img-fluid rounded shadow" 
                                         style="max-height: 400px;">
                                </div>
                            @endif
                            <h2>{{ $annonce->titre }}</h2>

                            <div class="annonce-description">
                                {!! $annonce->description !!}
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-between">
                            <p><strong>Date de publication :</strong> {{ $annonce->published ? \Carbon\Carbon::parse($annonce->published)->format('d/m/Y') : 'Non définie' }}</p>
                            <p><strong>Date de fin :</strong> {{ $annonce->finished ? \Carbon\Carbon::parse($annonce->finished)->format('d/m/Y') : 'Non définie' }}</p>
                        </div>

                    </div>
                </div> 
            </div>

        </div>
    </section>
</div>

@endsection
