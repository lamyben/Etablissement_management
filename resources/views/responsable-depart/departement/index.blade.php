@extends('responsable-depart.layouts.master')
@section('content')


<body>      
 <div class="main-content">
               
        <section class="section"> 
            <div class="section-body">  
          
                <div class="row">
                
                    <div class="col-12">
                        <div class="card ">
                            
                        <div class="card-header-action" style="position:absolute;top:20px;right:100px;">
                            <a href="{{ route('responsable-depart.departement.edit') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Modifier
                            </a>
                        </div>
                            <div class="card-header">
                                   <h1 class="title">{{ $departement->nom ?? 'Université Prestige' }}</h1>   

                            </div>      

                            <div class="card-body">
                               
                               <h5> Description : </h3>
                                <p class="description">
                                    
                                    {{ $departement->description ?? 'Fondée sur les principes d\'excellence et d\'innovation, l\'Université Prestige offre une expérience éducative transformative dans un cadre inspirant.' }}
                                
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
</div>
    
</body>


@endsection