@extends('admin-etab.layouts.master')

@section('content')

<style>
 
    .container {
        max-width: 1000px;
        background: white;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        position: relative;
        top: 100px;
        left:100px;
        transition: all 0.3s ease;
    }

    .container:hover {
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .header {
        display: flex;
        align-items: center;
        gap: 30px;
        padding-bottom: 25px;
        border-bottom: 2px solid #ececec;
        flex-wrap: wrap;
    }

    .logo-container {
        position: relative;
        cursor: pointer;
    }

    .logo {
        width: 170px;
        height: 170px;
        border-radius: 10px;
        object-fit: cover;
        border: 3px solid #ddd;
        transition: transform 0.3s ease-in-out;
        cursor: pointer;
    }

    .logo:hover {
        transform: scale(1.05);
    }

    .title {
        color: #2c3e50;
        font-size: 2em;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .details {
        display: flex;
        flex-wrap: wrap;
        gap: 25px;
        padding: 25px;
        background: #d9e6f2;
        border-radius: 10px;
        color: white;
        margin: 20px 0;
    }

    .detail-item {
        flex: 1;
        min-width: 250px;
        display: flex;
        flex-direction: column;
    }

    label {
        font-weight: 600;
        color: #7393af;
        margin-bottom: 8px;
        font-size: 1.1em;
    }

    .details label {
        color: #000000;
    }

    .form-control {
        width: 100%;
        height: 45px;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 1em;
        transition: all 0.3s ease;
    }

    textarea.form-control {
        height: auto;
        min-height: 100px;
        resize: vertical;
    }

    .form-control:focus {
        border-color: #3498db;
        box-shadow: 0 0 8px rgba(52, 152, 219, 0.3);
        outline: none;
    }

    .description {
        margin: 25px 0;
        line-height: 1.8;
        color: #555;
        font-size: 1em;
        background: #fafafa;
        padding: 20px;
        border-radius: 8px;
        border-left: 5px solid #94b6d4;
    }

    .image-section {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        margin: 25px 0;
        justify-content: space-between;
    }

    .image-item {
        flex: 1;
        min-width: 300px;
        display: flex;
        flex-direction: column;
    }

    .image-preview {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #ddd;
        transition: transform 0.3s ease;
        cursor: pointer;

    }

    .image-preview:hover {
        transform: scale(1.03);
    }

    .btn-save {
        width: 100%;
        padding: 14px;
        background: linear-gradient(45deg, #3498db, #090d82d7);
        border: none;
        color: white;
        font-size: 1.1em;
        font-weight: 600;
        cursor: pointer;
        border-radius: 5px;
        margin-top: 30px;
        transition: all 0.3s ease;
    }

    .btn-save:hover {
        background: linear-gradient(45deg, #2980b9, #2471a3);
        transform: translateY(-2px);
    }

    .error-message {
        color: red;
        font-size: 14px;
        margin-top: 5px;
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
    
                            </div>      

                            <div class="card-body">
                                    <form action="{{ route('admin-etab.etablissement.update', $etablissement->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                    
                                        <div class="header">
                                            <div class="logo-container">

                                                <!-- Logo de tableau de bord -->
                                                <label for="logo_Dashboard">

                                                    <img src="{{ $etablissement->logo_Dashboard ? asset($etablissement->logo_Dashboard) : asset('images/default-logo.png') }}"  
                                                        alt="Logo du tableau de bord"
                                                        class="logo" 
                                                        id="logoDashboardPreview"                 
                                                        data-bs-toggle="tooltip" 
                                                        data-placement="top"
                                                        title="Cliquez pour changer le logo">
                                                </label>
                                                <br>
                                                <label for="logo_Dashboard">* Logo du tableau de bord</label>
                                    
                                                <input type="file" id="logo_Dashboard" name="logo_Dashboard" class="form-control" onchange="previewImage(event, 'logoDashboardPreview')" hidden>
                                                @error('logo_Dashboard')
                                                    <div class="error-message">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div>
                                                <label for="nom">Nom de l'université :</label>
                                                <input type="text" id="nom" name="nom" class="form-control"
                                                        value="{{ old('nom', $etablissement->nom ?? 'Université Prestige') }}">
                                            </div>
                                        </div>
                                    
                                        <div class="description">
                                            <label for="description">Description :</label>
                                            <textarea id="description" name="description" class="form-control">{{ old('description', $etablissement->description ?? '') }}</textarea>
                                        </div>
                                    
                                        <div class="details">
                                            <div class="detail-item">
                                                <label for="dateFondation">Date de fondation :</label>
                                                <input type="date" id="dateFondation" name="dateFondation" class="form-control"
                                                        value="{{ old('dateFondation', $etablissement->dateFondation ?? '') }}">
                                            </div>
                                    
                                            <div class="detail-item">
                                                <label for="adress">Adresse :</label>
                                                <input type="text" id="adress" name="adress" class="form-control"
                                                        value="{{ old('adress', $etablissement->adress ?? '') }}">
                                            </div>
                                    
                                            <div class="detail-item">
                                                <label for="e-mail">E-mail :</label>
                                                <input type="email" id="e-mail" name="e-mail" class="form-control"
                                                        value="{{ old('e-mail', $etablissement->{'e-mail'} ?? '') }}">
                                            </div>
                                        </div>
                                    
                                        <div class="image-section">
                                            <!-- Logo de navigation -->
                                            <div class="image-item">
                                                <label for="logo_navbar">Logo de navigation :</label>
                                                <input type="file" id="logo_navbar" name="logo_navbar" class="form-control" onchange="previewImage(event, 'logoNavbarPreview')" hidden>
                                                
                                                <label for="logo_navbar">
                                                    <img src="{{ $etablissement->logo_navbar ? asset($etablissement->logo_navbar) : asset('images/default-logo.png') }}"
                                                        alt="Logo de navigation" class="image-preview"  
                                                        id="logoNavbarPreview"       
                                                        data-bs-toggle="tooltip" 
                                                        data-placement="top"
                                                        title="Cliquez pour changer le logo">
                                                </label> 
                                                @error('logo_navbar')
                                                    <div class="error-message">{{ $message }}</div>
                                                @enderror
                                            </div>
                                    
                                            <!-- Image d'accueil -->
                                            <div class="image-item">
                                                <label for="image_Accueil">Image d'accueil :</label>
                                                <input type="file" id="image_Accueil" name="image_Accueil" class="form-control" onchange="previewImage(event, 'imageAccueilPreview')" hidden>
                                                
                                                <label for="image_Accueil">
                                                    <img src="{{ $etablissement->image_Accueil ? asset($etablissement->image_Accueil) : asset('images/default-image.png') }}" 
                                                        alt="Image d'accueil"
                                                        class="image-preview" 
                                                        id="imageAccueilPreview" 
                                                        data-bs-toggle="tooltip" 
                                                        data-placement="top"
                                                        title="Cliquez pour changer l'image">
                                                </label> 
                                                @error('image_Accueil')
                                                    <div class="error-message">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    
                                        <button type="submit" class="btn-save">Enregistrer les modifications</button>
                                    </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <script>
        function previewImage(event, previewId) {
            var reader = new FileReader();
            reader.onload = function() {
                var output = document.getElementById(previewId);
                output.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>

    {{-- le script de toot Tip --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>



</body>

@endsection