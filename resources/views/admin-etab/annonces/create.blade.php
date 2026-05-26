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
<body>
    
    <div class="main-content">
                
        <section class="section"> 
            <div class="section-body">  
        
                <div class="row">
                
                    <div class="col-12">
                        <div class="card ">  

                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h2>Créer une annonce </h2>
                                <a href="{{ route('admin-etab.annonces.index') }}" class="btn btn-primary">
                                    <i class="fa-solid fa-arrow-left"></i> Retour a la Liste 
                                </a>
                            </div>

                            {{-- <div class="card-header">
                                <h2>Créer une annonce</h2>
                                <a href="{{ route('admin-etab.annonces.create') }}" class="btn btn-primary">
                                    <i class="fa-solid fa-plus"></i> Nouvelle annonce
                                </a>
                            </div> --}}
                            <div class="card-body">

                                @if(session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif

                                <form action="{{ route('admin-etab.annonces.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="form-group mb-3">
                                        <label for="titre">Titre</label>
                                        <input type="text" name="titre" id="titre" class="form-control" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="summernote">Description (contenu)</label>
                                        <textarea id="summernote" name="description"></textarea>
                                    </div>
                                    
                                    <div class="form-group mb-3">
                                        <label for="published">Date de publication</label>
                                        <input type="date" name="published" id="published" class="form-control">
                                    </div>
                                    
                                    <div class="form-group mb-3">
                                        <label for="finished">Date de fin</label>
                                        <input type="date" name="finished" id="finished" class="form-control">
                                    </div>
                                    

                                    <div class="form-group mb-3">
                                        <label for="imageAnnonce">Image à afficher</label>
                                        <input type="file" name="imageAnnonce" id="imageAnnonce" class="form-control" accept="image/*">
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-lg btn-block">Publier</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>            
    </div>
     
    
</body>

@endsection


