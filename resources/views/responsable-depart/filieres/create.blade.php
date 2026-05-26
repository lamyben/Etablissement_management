@extends('responsable-depart.layouts.master')
@section('content')

<style>
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 40px;
    
}
.is-invalid {
    border: 2px solid red;
}

</style>
<body>

    <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-12 col-lg-12">
                <div class="card card-primary">
                  <div class="card-header">
                    <h4>Ajouter une filière</h4>
                    <div class="card-header-action">
                      <a href="{{ route('responsable-depart.filieres.index') }}" class="btn btn-primary">
                        Back to list
                      </a>
                    </div>
                  </div>
                  <div class="card-body">
                    <form action="{{ route('responsable-depart.filieres.store') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="nom">Nom</label>
                                    <input type="text" class="form-control @error('nom') is-invalid @enderror" name="nom" value="{{ old('nom') }}">
                                    @error('nom')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="form-group">
                                    <div class="row align-items-center">

                                        <div class="col-lg-5">
                                            <label for="programme">Type :</label>
                                            <select id="ProgrammeTypeDropdown" name="type" class="form-control select2">
                                                <option disabled selected>Choisir un type de programme</option>
                                                @foreach($programmes as $programme)
                                                    <option value="{{ $programme->nom }}" {{ old('programme_id') == $programme->nom ? 'selected' : '' }}>
                                                        {{ $programme->nom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('responsable_id')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-lg-5">
                                            <label for="responsable">Responsable :</label>
                                            <select id="responsableDropdown" name="responsable_id" class="form-control select2 @error('responsable_id') is-invalid @enderror">
                                                <option disabled selected>Choisir un responsable</option>
                                                @foreach($responsables as $responsable)
                                                    <option value="{{ $responsable->id }}" {{ old('responsable_id') == $responsable->id ? 'selected' : '' }}>
                                                        {{ $responsable->user->nom }} {{ $responsable->user->prenom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('responsable_id')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-lg-2 text-center">
                                            <label>&nbsp;</label> 
                                            <div>
                                                <a href="#" data-toggle="modal" data-target="#exampleModal" class="btn btn-primary w-100">
                                                    <i class="fas fa-plus"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="description" cols="30" rows="10" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                                    @error('description')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width: 100%">Ajouter</button>
                        </div>
                    </form>
                    
                    
                  </div>
                </div>
              </div>
            </div>
            
          
          </div>
        </section>
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
           <div class="modal-dialog" role="document">
               <div class="modal-content">
                   <div class="modal-header">
                       <h5 class="modal-title" id="formModal">Nouveau responsable</h5>
                       <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                           <span aria-hidden="true">&times;</span>
                       </button>
                   </div>
                   <div class="modal-body">
                       <form id="userForm" >
                           @csrf
                           <div class="row align-items-center">
                               <div class="form-group col-lg-6">
                                   <label for="nom">Nom :</label>
                                   <input id="nom" name="nom" class="form-control">
                                   <small class="text-danger" id="nomError"></small>
                               </div>
                               <div class="form-group col-lg-6">
                                   <label for="prenom">Prenom :</label>
                                   <input id="prenom" name="prenom" class="form-control">
                                   <small class="text-danger" id="prenomError"></small>
                               </div>
                           </div>
                           <div class="form-group">
                               <label for="email">Email:</label>
                               <input type="email" id="email" name="email" class="form-control" placeholder="mail@mail.com">
                               <small class="text-danger" id="emailError"></small>
                           </div>
                           <div class="form-group">
                               <label for="telephone">Telephone</label>
                               <input type="tel" name="telephone" id="telephone" class="form-control" placeholder="+212 636188875" maxlength="10">
                               <small class="text-danger" id="telephoneError"></small>
                           </div>
                           <div class="form-group">
                               <label for="password">Mot de passe :</label>
                               <input id="password" name="password" class="form-control" placeholder="••••••••">
                               <small class="text-danger" id="passwordError"></small>
                           </div>
                           <div class="form-group">
                               <label for="DateFct">Date de fonctionnement :</label>
                               <input type="date" id="DateFct" name="DateFct" class="form-control">
                               <small class="text-danger" id="DateFctError"></small>
                           </div>
                           <input type="hidden" id="etablissement_id" value="1" name="etablissement_id">
                           <button type="button" id="submitButton" class="btn btn-primary btn-lg m-t-15 waves-effect" style="width:450px;">Ajouter</button>
                       </form>
                   </div>
                   
               </div>
           </div>
        </div>
      </div>


</body>

@endsection