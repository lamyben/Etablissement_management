@extends('responsable-filiere.layouts.master')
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
                    <h4>Ajouter une niveau</h4>
                    <div class="card-header-action">
                      <a href="#" class="btn btn-primary">
                        Back to list
                      </a>
                    </div>
                  </div>
                  <div class="card-body">
                    <form action="{{ route('responsable-filiere.niveaux.store') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="nom">Nom</label>
                                    <input type="text" class="form-control @error('nom') is-invalid @enderror" name="nom" value="{{ old('nom') }}">
                                    @error('nom')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                           
                            {{-- <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="description" cols="30" rows="10" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                                    @error('description')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div> --}}
                            <button type="submit" class="btn btn-primary" style="width: 100%">Ajouter</button>
                        </div>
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