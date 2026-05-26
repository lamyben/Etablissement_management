@extends('admin-etab.layouts.master')
@section('content')
<style>


    .container {

        max-width: 1200px; /* Augmentation de la largeur */
        background: white;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        position: relative;
        top: 10px;
        left:80px;
    }

    .container:hover {
        transform: translateY(-5px);
    }

    .header {
        display: flex;
        align-items: center;
        gap: 25px;
        padding-bottom: 25px;
        border-bottom: 2px solid #f0f0f0;
    }

    .logo {
        width: 120px;
        height: 120px;
        border-radius: 10px;
        object-fit: cover;
        border: 3px solid #eee;
    }

    .title {
        color: #2c3e50;
        font-size: 2.2em;
        font-weight: 700;
        letter-spacing: 1px;
    }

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

        display: flex; /* Changer grid en flex */
        flex-wrap: wrap; /* Permet aux éléments de passer à la ligne si besoin */
        justify-content: space-between; /* Répartit les éléments sur la ligne */
        padding: 25px;
        background: #94b6d4;
        border-radius: 10px;
        color:#2c3e50;
    }

    .detail-item {
    display: flex;
    align-items: center;
    gap: 15px;
    flex: 1; /* Permet de garder un bon espacement */
    min-width: 300px; /* Évite que les éléments ne deviennent trop petits */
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
        font-size: 25px;
        font-weight: bold;
        color: #2c3e50;
        margin-bottom: 20px;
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
            font-size: 1.8em;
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
                           
                       
                            <div class="card-header">
     

                                <div class="header">
                                    <img src="{{ $etablissement->logo_navbar ? asset($etablissement->logo_navbar) : asset('images/default-logo.png') }}" alt="Logo" class="logo">
                                    <h1 class="title">{{ $etablissement->nom ?? 'Université Prestige' }}</h1>   
                                    <a href="{{ route('admin-etab.etablissement.edit') }}" class="edit">Modifier</a>
                                </div>
                                 
                            </div>      

                            <div class="card-body">
                               
                                <p class="description">
                                        {{ $etablissement->description ?? 'Fondée sur les principes d\'excellence et d\'innovation, l\'Université Prestige offre une expérience éducative transformative dans un cadre inspirant.' }}
                                </p>
    
                                <div class="details">
                                    <div class="detail-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        <strong>Date de fondation :</strong>
                                        <span>{{ $etablissement->dateFondation ? \Carbon\Carbon::parse($etablissement->dateFondation)->format('d M Y') : 'Non renseignée' }}</span>
                                    </div>
                            
                                    <div class="detail-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <strong>Adresse :</strong>
                                        <span>{{ $etablissement->adress ?? 'Non renseignée' }}</span>
                                    </div>
                            
                                    <div class="detail-item">
                                        <i class="fas fa-envelope"></i>
                                        <strong>Email :</strong>
                                        <span>{{ $etablissement->{'e-mail'} ?? 'Non renseigné' }}</span>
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
@endsection