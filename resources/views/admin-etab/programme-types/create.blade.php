@extends('admin-etab.layouts.master')
@section('content')
{{-- @include('responsable-depart.filiere.create', ['responsables' => $responsables]) --}}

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
                    <h4>Ajouter un programme</h4>
                    <div class="card-header-action">
                      <a href="#" class="btn btn-primary">
                        Back to list
                      </a>
                    </div>
                  </div>
                  <div class="card-body">
                    <form action="{{ route('admin-etab.programme-types.store') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="nom">Nom de programme</label>
                                    <input type="text" class="form-control @error('nom') is-invalid @enderror" name="nom" value="{{ old('nom') }}">
                                    @error('nom')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="row align-items-center">
                                        <div class="col-lg-10">
                                            <label for="duree">	Durée du programme en années</label>
                                            <input type="text" class="form-control @error('duree') is-invalid @enderror" name="duree" value="{{ old('duree') }}">
                                            @error('duree')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                           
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
        
           
      </div>


</body>

@endsection