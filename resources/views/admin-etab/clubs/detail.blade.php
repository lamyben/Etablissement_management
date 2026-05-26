@extends('admin-etab.layouts.master')

@section('content') 

<div class="main-content">
    <section class="section">
        <div class="section-body">

            <div class="row">
                <div class="col-12">
                    <div class="card">


                        <div class="card-header d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin-etab.clubs.index') }}" class="btn btn-primary">
                                <i class="fa-solid fa-arrow-left"></i> Retour a la Liste 
                            </a>
                            <a href="{{ route('admin-etab.clubs.edit', $club->id) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen"></i> Editer</a>

                        </div>

                        <div class="card-body">
                            @if($club->logo)
                                <div class="mb-4 text-center">
                                    <img src="{{ asset('storage/' . $club->logo) }}" 
                                         alt="Logo de l'club" 
                                         class="img-fluid rounded shadow" 
                                         style="max-height: 400px;">
                                </div>
                            @endif
                            <h2>{{ $club->nom }}</h2>

                            <div class="club-description">
                                {!! $club->description !!}
                            </div>
                        </div>

                        

                    </div>
                </div> 
            </div>

        </div>
    </section>
</div>

@endsection
