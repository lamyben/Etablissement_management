@extends('responsable-filiere.layouts.master')
@section('content')
<style>
    


    .description {
        margin: 30px 0;
        line-height: 1.8;
        color: #7f8c8d;
        font-size: 1.1em;
        font-style: italic;
        background: #fafafa;
        padding: 20px;
        border-radius: 10px;
    }

    .details {
        display: grid;
        gap: 20px;
        padding: 25px;
        background: linear-gradient(45deg, #3498db, #2980b9);
        border-radius: 10px;
        color: white;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .detail-item i {
        font-size: 1.2em;
        width: 25px;
    }

    .detail-item strong {
        font-weight: 600;
        min-width: 130px;
    }

    .detail-item span {
        font-weight: 300;
    }
    .edit{
        text-decoration: underline;
        font-size:16px;

    }
    .maintitle {
        font-size: 30px;
        font-weight: bold;
        color: #2c3e50;
        margin-bottom: 60px;
        text-transform: uppercase;
    }


    @media (max-width: 600px) {
        .container {
            padding: 20px;
        }
        
        .header {
            flex-direction: column;
            text-align: center;
        }
        
        .title {
            font-size: 15px;
        }
    }
</style>

<body>
    

    <div class="main-content">
               
        <section class="section"> 
            <div class="section-body">  
          
                <div class="row">
                
                    <div class="col-12">
                        <div class="card ">
                            
                        <div class="card-header-action" style="position:absolute;top:20px;right:100px;">
                            <a href="{{ route('responsable-filiere.filieres.edit') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Modifier
                            </a>
                        </div>
                            <div class="card-header">
                                <h1 class="title">{{ $filiere->nom ?? '' }}</h1>   

                            </div>      

                            <div class="card-body">
                               
                               <h5> Description : </h3>
                                <p class="description">
                                    
                                    {{ $filiere->description ?? '' }}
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