@extends('admin-etab.layouts.master')

@section('content')
<style>
    .note-modal {
        z-index: 1055 !important; 
    }

    .modal-backdrop {
        z-index: 1040 !important;
    }
</style>

<div class="main-content">
    <section class="section"> 
        <div class="section-body">  
            <div class="row">
                <div class="col-12">
                    <div class="card ">  
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h2>Modifier l’annonce</h2>
                            <a href="{{ route('admin-etab.annonces.index') }}" class="btn btn-primary">
                                <i class="fa-solid fa-arrow-left"></i> Retour à la liste
                            </a>
                        </div>

                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <form action="{{ route('admin-etab.annonces.update', $annonce->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="form-group mb-3">
                                    <label for="titre">Titre</label>
                                    <input type="text" name="titre" id="titre" class="form-control" required
                                           value="{{ old('titre', $annonce->titre) }}">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="summernote">Description (contenu)</label>
                                    <textarea id="summernote" name="description">{{ old('description', $annonce->description) }}</textarea>
                                </div>
  

                                <div class="form-group mb-3">
                                    <label for="published">Date de publication</label>
                                    <input type="date" name="published" id="published" class="form-control"
                                    value="{{ old('published', $annonce->published ? \Carbon\Carbon::parse($annonce->published)->format('Y-m-d') : '') }}"
                                    >
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label for="finished">Date de fin</label>
                                    <input type="date" name="finished" id="finished" class="form-control"
                                    value="{{ old('finished', $annonce->finished ? \Carbon\Carbon::parse($annonce->finished)->format('Y-m-d') : '') }}"
                                    >
                                </div>
                                


                                <div class="form-group mb-3">
                                    <label for="imageAnnonce">Image à afficher</label>
                                    <input type="file" name="imageAnnonce" id="imageAnnonce" class="form-control" accept="image/*">
                                    
                                    @if($annonce->imageAnnonce)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $annonce->imageAnnonce) }}" alt="Image actuelle" style="max-width: 200px;">
                                        </div>
                                    @endif
                                </div>



                                <button type="submit" class="btn btn-primary btn-lg btn-block">Mettre à jour</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>            
</div>
@endsection
