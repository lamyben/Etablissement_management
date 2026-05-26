@extends('admin-etab.layouts.master')

@section('content') 

<div class="main-content">
    <section class="section">
        <div class="section-body">

            <div class="row">
                <div class="col-12">
                    <div class="card">


                        <div class="card-header d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin-etab.partenairs.index') }}" class="btn btn-primary">
                                <i class="fa-solid fa-arrow-left"></i> Retour a la Liste 
                            </a>
                            <a href="{{ route('admin-etab.partenairs.edit', $partenair->id) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen"></i> Editer</a>

                        </div>

                        <div class="card-body">
                            @if($partenair->logo)
                                <div class="mb-4 text-center">
                                    <img src="{{ asset('storage/' . $partenair->logo) }}" 
                                         alt="Logo de l'partenair" 
                                         class="img-fluid rounded shadow" 
                                         style="max-height: 400px;">
                                </div>
                            @endif
                            <h2>{{ $partenair->nom }}</h2>

                            <div class="partenair-description">
                                {!! $partenair->description !!}
                            </div>
                        </div>

                        

                    </div>
                </div> 
            </div>

        </div>
    </section>
</div>

@endsection
