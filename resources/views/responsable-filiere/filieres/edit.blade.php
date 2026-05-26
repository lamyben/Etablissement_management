@extends('responsable-filiere.layouts.master')

@section('content')

<style>
    
 
    .form-group {
        margin-bottom: 25px;
    }

    label {
        font-weight: 600;
        color: #7393af;
        margin-bottom: 8px;
        font-size: 1.2em;
        display: block;
    }

    .form-control {
        width: 100%;
        height: 50px;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1.1em;
        transition: all 0.3s ease;
    }

    textarea.form-control {
        height: auto;
        min-height: 120px;
        resize: vertical;
    }

    .form-control:focus {
        border-color: #3498db;
        box-shadow: 0 0 8px rgba(52, 152, 219, 0.3);
        outline: none;
    }

    .description {
        margin-top: 30px;
        line-height: 1.8;
        color: #555;
        font-size: 1.1em;
        background: #fafafa;
        padding: 25px;
        border-radius: 10px;
        border-left: 6px solid #94b6d4;
    }

    .btn-save {
        width: 100%;
        padding: 15px;
        background: linear-gradient(45deg, #3498db, #1f3a93);
        border: none;
        color: white;
        font-size: 1.2em;
        font-weight: 600;
        cursor: pointer;
        border-radius: 8px;
        margin-top: 35px;
        transition: all 0.3s ease;
    }

    .btn-save:hover {
        background: linear-gradient(45deg, #2980b9, #1a2d6d);
        transform: translateY(-2px);
    }
</style>




<body>
   <div class="main-content">
               
        <section class="section"> 
            <div class="section-body">  
          
                <div class="row">
                
                    <div class="col-12">
                        <div class="card ">
                            
                            <div class="card-header">
                                <h2 class="title">Modifier la filière</h2>
                            </div>      

                            <div class="card-body">
                               
                                   <form action="{{ route('responsable-filiere.filieres.update', $filiere->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                     

                                        <div class="form-group">
                                            <label for="nom">Nom de filiere :</label>
                                            <input type="text" id="nom" name="nom" class="form-control" value="{{ old('nom', $filiere->nom ?? '') }}">
                                        </div>

                                        <div class="form-group description">
                                            <label for="description">Description :</label>
                                            <textarea id="description" name="description" class="form-control">{{ old('description', $filiere->description ?? '') }}</textarea>
                                        </div>

                                        <button type="submit" class="btn-save">Enregistrer les modifications</button>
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
