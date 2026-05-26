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
                                <h4>    Modifier un professeur</h4>
                                <div class="card-header-action">
                                    <a href="{{ route('admin-etab.professeur.list')}}" class="btn btn-primary">Back to list</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="padding-20">
                                   
    
    
                                    <!-- Onglet FORMULAIRE (actif par défaut) -->
                                    <div class="tab-pane fade show active" id="formulaire" role="tabpanel" aria-labelledby="profile-tab2">
                                        <form action="{{ route('admin-etab.professeur.update', $professeur->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                             @method('PUT')


                                            <div class="row">

                                                <div class="col-lg-6">
                                                    <label for="nom">Nom</label>
                                                    <input type="text" class="form-control @error('nom') is-invalid @enderror" name="nom"
                                                        value="{{ old('nom', $professeur->user->nom ?? '') }}">
                                                    @error('nom') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="col-lg-6">
                                                    <label for="prenom">Prénom</label>
                                                    <input type="text" class="form-control @error('prenom') is-invalid @enderror" name="prenom"
                                                        value="{{ old('prenom', $professeur->user->prenom ?? '') }}">
                                                    @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="col-lg-6">
                                                    <label for="email">E-mail</label>
                                                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                                                        value="{{ old('email', $professeur->user->email ?? '') }}">
                                                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="col-lg-6">
                                                    <label for="telephone">Téléphone</label>
                                                    <input type="text" class="form-control @error('telephone') is-invalid @enderror" name="telephone"
                                                        value="{{ old('telephone', $professeur->user->telephone ?? '') }}">
                                                    @error('telephone') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="col-lg-6">
                                                    <label for="Specialite">Spécialité</label>
                                                    <input type="text" class="form-control @error('Specialite') is-invalid @enderror" name="Specialite"
                                                        value="{{ old('Specialite', $professeur->Specialite ?? '') }}">
                                                    @error('Specialite') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="col-lg-6">
                                                    <label for="DateFct">Date de fonction</label>
                                                    <input type="date" class="form-control @error('DateFct') is-invalid @enderror" name="DateFct"
                                                        value="{{ old('DateFct', $professeur->DateFct ?? '') }}">
                                                    @error('DateFct') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="col-lg-6">
                                                    <label for="date_quit">Date de départ (facultatif)</label>
                                                    <input type="date" class="form-control @error('date_quit') is-invalid @enderror" name="date_quit"
                                                        value="{{ old('date_quit', $professeur->date_quit) }}">
                                                    @error('date_quit') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="col-lg-6">
                                                    <label for="retraite">Statut retraite</label>
                                                    <select name="retraite" class="form-control @error('retraite') is-invalid @enderror">
                                                        <option value="0" {{ old('retraite', $professeur->retraite) == 0 ? 'selected' : '' }}>Non retraité</option>
                                                        <option value="1" {{ old('retraite', $professeur->retraite) == 1 ? 'selected' : '' }}>Retraité</option>
                                                    </select>
                                                    @error('retraite') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>


                                                <div class="col-lg-12">
                                                    <label for="password">Mot de passe</label>
                                                    <input type="password" name="password" id="password" class="form-control" placeholder="Laisser vide pour ne pas changer">
                                                    @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>

                                            </div>
                                            <br>
                                            <button type="submit" class="btn btn-primary" style="width: 100%">
                                                {{ isset($professeur) ? 'Mettre à jour' : 'Ajouter' }}
                                            </button>
                                        </form>

                                    </div>
    
                                    
    
                                    </div> 
                                
                            </div> 
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    

</body>
