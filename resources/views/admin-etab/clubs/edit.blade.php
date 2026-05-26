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
                            <h2>Modifie le club</h2>
                            <a href="{{ route('admin-etab.clubs.index') }}" class="btn btn-primary">
                                <i class="fa-solid fa-arrow-left"></i> Retour à la liste
                            </a>
                        </div>

                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <form action="{{ route('admin-etab.clubs.update', $club->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="form-group mb-3">
                                    <label for="nom">Nom</label>
                                    <input type="text" name="nom" id="nom" class="form-control" required
                                            value="{{ old('titre', $club->nom) }}">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="summernote">Description (contenu)</label>
                                    <textarea id="summernote" name="description">{{ old('description', $club->description) }}</textarea>
                                </div>
  
                                <div class="form-group mb-3">
                                    <label for="logo">Logo du Club</label>
                                    <input type="file" name="logo" id="logo" class="form-control" accept="image/*">
                                    
                                    @if($club->logo)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $club->logo) }}" alt="Image actuelle" style="max-width: 200px;">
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
