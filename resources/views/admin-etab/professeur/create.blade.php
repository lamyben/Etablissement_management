@extends('admin-etab.layouts.master')
@section('content')



<body>
    <div class="main-content">
        <section class="section">
            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h4>Ajouter un professeur</h4>
                                <div class="card-header-action">
                                    <a href="#" class="btn btn-primary">Back to list</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="padding-20">
                                   
    
                                    <div class="tab-content tab-bordered" id="myTab3Content">
    
                                        <!-- Onglet FORMULAIRE (actif par défaut) -->
                                        <div class="tab-pane fade show active" id="formulaire" role="tabpanel" aria-labelledby="profile-tab2">
                                            <form action="{{ route('admin-etab.professeur.store') }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                               
                                                <div class="row">
                                                 
                                                    <div class="col-lg-6">
                                                        <label for="nom">Nom</label>
                                                        <input type="text" class="form-control @error('nom') is-invalid @enderror" name="nom" >
                                                        @error('nom') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                 
                                                    <div class="col-lg-6">
                                                        <label for="prenom">Prénom</label>
                                                        <input type="text" class="form-control @error('prenom') is-invalid @enderror" name="prenom" >
                                                        @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                  
                                                    <div class="col-lg-6">
                                                        <label for="email">E-mail</label>
                                                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email">
                                                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="telephone">Téléphone</label>
                                                        <input type="text" class="form-control @error('telephone') is-invalid @enderror" name="telephone">
                                                        @error('telephone') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                         <div class="col-lg-6">
                                                        <label for="Specialite">Specialite</label>
                                                        <input type="text" class="form-control @error('Specialite') is-invalid @enderror" name="Specialite">
                                                        @error('Specialite') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <label for="DateFct">Date de fonction</label>
                                                        <input type="date" class="form-control @error('DateFct') is-invalid @enderror" name="DateFct">
                                                        @error('DateFct') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>


                                                    <div class="col-lg-6">
                                                        <label for="date_quit">Date de quittance</label>
                                                        <input type="date" class="form-control @error('date_quit') is-invalid @enderror" name="date_quit" value="{{ old('date_quit') }}">
                                                        @error('date_quit') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <label for="retraite">Retraite</label>
                                                        <select name="retraite" class="form-control @error('retraite') is-invalid @enderror">
                                                            <option value="0" {{ old('retraite') == "0" ? 'selected' : '' }}>Non retraité</option>
                                                            <option value="1" {{ old('retraite') == "1" ? 'selected' : '' }}>Retraité</option>
                                                        </select>
                                                        @error('retraite') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>

                                               
                                                    <div class="col-lg-12">
                                                        <label for="password">Mot de passe</label>
                                                        <input type="password" name="password" id="password" class="form-control" placeholder="Mot de passe">
                                                        @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                     
                                                </div>
                                                <br>
                                                <button type="submit" class="btn btn-primary" style="width: 100%">{{ isset($etudiant) ? 'Mettre à jour' : 'Ajouter' }}</button>
                                            </form>
                                        </div>
    
                                    
    
                                    </div> 
                                </div> 
                            </div> 
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    
   

     


    <script src="https://unpkg.com/filepond-plugin-file-validate-type/dist/filepond-plugin-file-validate-type.js"></script>
    <script src="https://unpkg.com/filepond/dist/filepond.js"></script>



<script src="https://code.jquery.com/jquery-2.2.4.js" integrity="sha256-iT6Q9iMJYuQiMWNd9lDyBUStIq/8PuOW33aOqmvFpqI=" crossorigin="anonymous"></script>




</body>

@endsection
