@extends('admin-etab.layouts.master')
@section('content')
{{-- <style>
    body {
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #f4f4f4;
        position:absolute;
        top:100px;
        left:300px;
    }
    .container {
        background: white;
        padding: 50px;
        padding-bottom: 100px;

        border-radius: 8px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        width: auto;
    }
    form {
        display: flex;
        align-items: center;
        gap: 30px; /* Espacement entre les champs */
    }
    label {
        font-weight: bold;
    }
    input, select {
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
    button {
        padding: 10px 15px;
        background-color: #28a745;
        border: none;
        color: white;
        font-size: 16px;
        border-radius: 4px;
        cursor: pointer;
        position:relative;
        top:70px;
        right:500px;
    }
    button:hover {
        background-color: #218838;
    }
    .add-icone i { 
        font-size: 20px;
        color:black;

    }
</style> --}}
</head>
<body>

    <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-12 col-lg-12">
                <div class="card card-primary">
                  <div class="card-header">
                    <h4>Ajouter un depart</h4>
                    <div class="card-header-action">
                      <a href="#" class="btn btn-primary">
                        Back to list
                      </a>
                    </div>
                  </div>
                  <div class="card-body">
                    <form action="">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="nom">Nom</label>
                                    <input type="text" class="form-control" id="nom">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="nom">Nom</label>
                                    <input type="text" class="form-control" id="nom">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="" id="" cols="30" rows="10" class="form-control"></textarea>
                                </div>
                            </div>
                            <button class="btn btn-primary" style="width: 100%">Ajouter</button>
                        </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
            
          
          </div>
        </section>
      </div>
{{-- <div class="container">
<h3>Ajouter un Département</h3>
<form action="#" method="POST">
    <label for="nom_departement">Nom :</label>
    <input type="text" id="nom_departement" name="nom_departement" required>

    <label for="description">Description :</label>
    <input type="text" id="description" name="description" required>

    <label for="responsable">Responsable :</label>
    <select id="responsable" name="responsable">
        <option value="">Sélectionnez</option>
        <option value="1">Responsable_A</option>
        <option value="2">Responsable_B</option>
        <option value="3">Responsable_C</option>
    </select>
    <a href="#" data-toggle="modal" data-target="#exampleModal" class="add-icone"><i class="fa-solid fa-square-plus"></i></a>
    
    

    <button type="submit">Enregistrer</button>
</form>
</div> --}}

 <!-- Modal with form -->
 <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formModal">Ajouter un Département</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form>
                 

                    <!-- Sélection d'un Utilisateur -->
                    <div class="form-group">
                        <label for="utilisateur">Utilisateur :</label>
                        @if(isset($users) && $users->count() > 0)
                        <select name="user_id" id="user_id">
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->nom }}</option>
                            @endforeach
                        </select>
                    @else
                        <p>Aucun utilisateur trouvé.</p>
                    @endif
                    
                    @if(isset($users))
                    <p>Nombre d'utilisateurs : {{ $users->count() }}</p>
                    @else
                        <p>La variable $users n'est pas définie.</p>
                    @endif

                        
                    </div>

                    <!-- Sélection de la Date -->
                    <div class="form-group">
                        <label for="date">Date :</label>
                        <input type="date" id="date" name="date" class="form-control" required>
                    </div>

                    <!-- Bouton Ajouter -->
                    <button type="submit" class="btn btn-primary m-t-15 waves-effect">Ajouter</button>
                </form>
            </div>
        </div>
    </div>
</div>


</body>

@endsection