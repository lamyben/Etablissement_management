@extends('responsable-filiere.layouts.master')

@section('content')
<div class="main-content">
    <section class="section">
      <div class="section-body">
        <div class="card card-primary">
            <div class="card card-primary">
                <div class="card-header">
                  <h4 class="fw-semibold text-muted">Modification des infos de l'étudiant</h4>
                  <div class="card-header-action">
                    <a href="#" class="btn btn-primary btn-sm">
                      ← Retour à la liste
                    </a>
                  </div>
                </div>
            <div class="card-body">
                <form action="{{ route('responsable-filiere.etudiants.update', $etudiant->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
            
                <div class="row g-3">
                    {{-- Identité --}}
                    <div class="col-md-6">
                        <label for="cni" class="form-label">CIN</label>
                        <input type="text" name="cni" id="cni" class="form-control" value="{{ old('cni', $etudiant->cni) }}">
                        @error('cni') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    <div class="col-md-6">
                        <label for="codeMassar" class="form-label">Code Massar</label>
                        <input type="text" name="codeMassar" class="form-control" value="{{ old('codeMassar', $etudiant->codeMassar) }}">
                        @error('codeMassar') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    <div class="col-md-6">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" name="nom" class="form-control" value="{{ old('nom', $user->nom) }}">
                        @error('nom') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    <div class="col-md-6">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $user->prenom) }}">
                        @error('prenom') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    <div class="col-md-6">
                        <label for="nomArab" class="form-label">الاسم</label>
                        <input type="text" name="nomArab" class="form-control" value="{{ old('nomArab', $etudiant->nomArab) }}">
                        @error('nomArab') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    <div class="col-md-6">
                        <label for="prenomArab" class="form-label">النسب</label>
                        <input type="text" name="prenomArab" class="form-control" value="{{ old('prenomArab', $etudiant->prenomArab) }}">
                        @error('prenomArab') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    {{-- Naissance --}}
                    <div class="col-md-6">
                        <label for="dateNaissance" class="form-label">Date de naissance</label>
                        <input type="date" name="dateNaissance" class="form-control" value="{{ old('dateNaissance', $etudiant->dateNaissance) }}">
                        @error('dateNaissance') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    <div class="col-md-6">
                        <label class="form-label d-block">Sexe</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="sexe" value="Homme" {{ old('sexe', $etudiant->sexe) == 'Homme' ? 'checked' : '' }}>
                            <label class="form-check-label">Homme</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="sexe" value="Femme" {{ old('sexe', $etudiant->sexe) == 'Femme' ? 'checked' : '' }}>
                            <label class="form-check-label">Femme</label>
                        </div>
                        @error('sexe') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    {{-- Naissance : ville et pays --}}
                    <div class="col-md-6">
                        <label for="villeNaissanceFR" class="form-label">Ville de naissance (FR)</label>
                        <input type="text" name="villeNaissanceFR" class="form-control" value="{{ old('villeNaissanceFR', $etudiant->villeNaissanceFR) }}">
                        @error('villeNaissanceFR') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    <div class="col-md-6">
                        <label for="villeNaissanceArb" class="form-label">Ville de naissance (AR)</label>
                        <input type="text" name="villeNaissanceArb" class="form-control" value="{{ old('villeNaissanceArb', $etudiant->villeNaissanceArb) }}">
                        @error('villeNaissanceArb') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    <div class="col-md-6">
                        <label for="paysFr" class="form-label">Pays (FR)</label>
                        <input type="text" name="paysFr" class="form-control" value="{{ old('paysFr', $etudiant->paysFr) }}">
                        @error('paysFr') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    <div class="col-md-6">
                        <label for="paysArab" class="form-label">Pays (AR)</label>
                        <input type="text" name="paysArab" class="form-control" value="{{ old('paysArab', $etudiant->paysArab) }}">
                        @error('paysArab') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    {{-- Contact --}}
                    <div class="col-md-6">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
                        @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    <div class="col-md-6">
                        <label for="telephone" class="form-label">Téléphone</label>
                        <input type="text" name="telephone" class="form-control" value="{{ old('telephone', $user->telephone) }}">
                        @error('telephone') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    <div class="col-md-12">
                        <label for="adress" class="form-label">Adresse</label>
                        <input type="text" name="adress" class="form-control" value="{{ old('adress', $etudiant->adress) }}">
                        @error('adress') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    {{-- Handicap --}}
                    <div class="col-md-6">
                        <div class="form-check">
                            <input type="checkbox" name="handicap" class="form-check-input" value="1" {{ old('handicap', $etudiant->handicap) ? 'checked' : '' }}>
                            <label class="form-check-label">En situation de handicap ?</label>
                        </div>
                        @error('handicap') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    {{-- Uploads --}}
                    <div class="col-md-4">
                        <label for="bac" class="form-label">BAC</label>
                        <input type="file" name="bac" class="form-control">
                        @error('bac') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    <div class="col-md-4">
                        <label for="bac_2" class="form-label">BAC+2</label>
                        <input type="file" name="bac_2" class="form-control">
                        @error('bac_2') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    <div class="col-md-4">
                        <label for="bac_3" class="form-label">BAC+3</label>
                        <input type="file" name="bac_3" class="form-control">
                        @error('bac_3') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    <div class="col-md-12">
                        <label for="image_profile" class="form-label">Photo de profil</label>
                        <input type="file" name="image_profile" class="form-control">
                        @error('image_profile') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
            
                    {{-- Mot de passe --}}
                    <div class="col-md-12">
                        <label for="password" class="form-label" value="disabled" disabled>Mot de passe</label>
                        <input type="password" name="password" class="form-control" placeholder="******" value="disabled" disabled>
                     
                    </div>
            
                    {{-- Champs cachés --}}
                    <input type="hidden" name="niveauId" value="{{ $etudiant->niveau_id }}">
                    <input type="hidden" name="filiereId" value="{{ $etudiant->niveau->filiere_id }}">
            
                    {{-- Bouton --}}
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary w-100">Mettre à jour</button>
                    </div>
                </div>
                </form>
            </div>

        </div>
      </div> 
      </div>
    </section>
</div>   
@endsection