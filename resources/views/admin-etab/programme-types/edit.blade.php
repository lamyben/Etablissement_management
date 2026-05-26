@extends('admin-etab.layouts.master')
@section('content')
<div class="main-content">
    <section class="section">
      <div class="section-body">
        <div class="row">
          <div class="col-12 col-md-12 col-lg-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4>Modifier le departement</h4>
                <div class="card-header-action">
                  <a href="#" class="btn btn-primary">
                    Back to list
                  </a>
                </div>
              </div>
              <div class="card-body">
                <form action="{{route('admin-etab.programme-types.update',['id'=>$programme->id]) }}" method="post">

                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="nom">Nom de programme</label>
                                <input type="text" class="form-control" name="nom"  id="nom" value="{{old('nom',$programme->nom ?? '')}}">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <div class="row align-items-center">
                                    <div class="col-lg-10">
                                        <label for="duree">Durée du programme en années</label>
                                        <input type="text" class="form-control" name="duree"  id="duree" value="{{old('duree',$programme->duree ?? '')}}">
                                        
                                    </div>
                                 
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea name="description" id="description"  cols="30" rows="10" class="form-control">{{old('description',$programme->description ?? '')}}</textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%">Enregistrer les modifications</button>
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